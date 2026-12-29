<?php

namespace App\Services;

use App\Mail\HospitalityNotificationMail;
use App\Models\Booking;
use App\Models\GuestConsent;
use App\Models\IntegrationConfig;
use App\Models\NotificationLog;
use App\Models\NotificationRule;
use App\Models\NotificationTemplate;
use App\Models\Organization;
use App\Models\OutboxEvent;
use App\Models\Property;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class NotificationCentreService
{
    public function dispatchEvent(
        string $eventKey,
        ?Property $property,
        array $payload,
        ?string $aggregateType = null,
        ?int $aggregateId = null
    ): OutboxEvent {
        $orgId = $property?->organization_id
            ?? $payload['organization_id']
            ?? Organization::query()->value('id');

        $outbox = OutboxEvent::query()->create([
            'organization_id' => $orgId,
            'property_id' => $property?->id,
            'event_key' => $eventKey,
            'aggregate_type' => $aggregateType,
            'aggregate_id' => $aggregateId,
            'payload_json' => $payload,
            'status' => 'pending',
            'attempts' => 0,
        ]);

        // Process fault-isolated so external mail/WhatsApp failures NEVER roll back booking transactions
        $this->processOutboxEvent($outbox, $property);

        return $outbox->fresh(['logs']);
    }

    public function processOutboxEvent(OutboxEvent $outbox, ?Property $property = null): void
    {
        $property ??= $outbox->property_id ? Property::query()->find($outbox->property_id) : null;
        $payload = $outbox->payload_json ?? [];
        $orgId = (int) $outbox->organization_id;

        $rule = NotificationRule::query()
            ->where('organization_id', $orgId)
            ->where('event_key', $outbox->event_key)
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('property_id', $property?->id)->orWhereNull('property_id'))
            ->orderByDesc('property_id')
            ->first();

        $outbox->increment('attempts');
        $anyFailure = false;
        $lastError = null;

        try {
            $targets = $this->resolveTargets($rule, $property, $payload);

            foreach ($targets as $target) {
                if (empty($target['address'])) {
                    continue;
                }

                $template = $this->resolveTemplate($orgId, $property?->id, $outbox->event_key, $target['channel']);
                $rendered = $this->renderTemplate($template?->body ?? $this->fallbackBody($outbox->event_key, $payload), $payload);
                $subject = $this->renderTemplate($template?->subject ?? $this->fallbackSubject($outbox->event_key, $payload), $payload);

                $idempotencyKey = sha1($outbox->id.'|'.$target['channel'].'|'.$target['recipient_type'].'|'.$target['address']);

                if (NotificationLog::query()->where('idempotency_key', $idempotencyKey)->exists()) {
                    continue;
                }

                // Respect WhatsApp Opt-In for guests
                if ($target['channel'] === 'whatsapp' && $target['recipient_type'] === 'guest' && ! empty($payload['guest_id'])) {
                    $hasOptIn = GuestConsent::query()
                        ->where('guest_id', $payload['guest_id'])
                        ->where('channel', 'whatsapp')
                        ->where('granted', true)
                        ->whereNull('revoked_at')
                        ->exists();

                    if (! $hasOptIn) {
                        NotificationLog::query()->create([
                            'organization_id' => $orgId,
                            'property_id' => $property?->id,
                            'outbox_event_id' => $outbox->id,
                            'event_key' => $outbox->event_key,
                            'channel' => 'whatsapp',
                            'recipient_type' => 'guest',
                            'recipient_address' => $target['address'],
                            'template_name' => $template?->provider_template_name ?? $outbox->event_key,
                            'status' => 'skipped_no_consent',
                            'provider_name' => 'policy_guard',
                            'rendered_content' => $rendered,
                            'failure_reason' => 'Guest has not opted in to WhatsApp notifications.',
                            'idempotency_key' => $idempotencyKey,
                        ]);

                        continue;
                    }
                }

                $booking = ! empty($payload['booking_number'])
                    ? Booking::query()->where('booking_number', $payload['booking_number'])->first()
                    : ($outbox->aggregate_type === Booking::class && $outbox->aggregate_id ? Booking::query()->find($outbox->aggregate_id) : null);

                $result = $this->deliver($target['channel'], $target['address'], $subject, $rendered, $template, $orgId, $property, $outbox->event_key, $booking);

                if ($result['status'] === 'failed') {
                    $anyFailure = true;
                    $lastError = $result['failure_reason'];
                }

                NotificationLog::query()->create([
                    'organization_id' => $orgId,
                    'property_id' => $property?->id,
                    'outbox_event_id' => $outbox->id,
                    'event_key' => $outbox->event_key,
                    'channel' => $target['channel'],
                    'recipient_type' => $target['recipient_type'],
                    'recipient_address' => $target['address'],
                    'template_name' => $template?->provider_template_name ?? $template?->name ?? $outbox->event_key,
                    'status' => $result['status'],
                    'provider_name' => $result['provider_name'],
                    'provider_message_id' => $result['provider_message_id'],
                    'rendered_content' => $rendered,
                    'click_to_chat_url' => $result['click_to_chat_url'],
                    'failure_reason' => $result['failure_reason'],
                    'idempotency_key' => $idempotencyKey,
                    'sent_at' => in_array($result['status'], ['sent_live', 'sent_sandbox', 'click_to_chat_fallback'], true) ? now() : null,
                ]);
            }

            $outbox->update([
                'status' => $anyFailure ? 'partial_failure' : 'processed',
                'last_error' => $lastError,
                'processed_at' => now(),
            ]);
        } catch (Throwable $e) {
            $outbox->update([
                'status' => 'failed',
                'last_error' => $e->getMessage(),
            ]);
        }
    }

    public function retryLog(NotificationLog $log): NotificationLog
    {
        if (in_array($log->status, ['sent_live', 'sent_sandbox'], true)) {
            return $log; // Duplicate prevention on already delivered messages
        }

        $property = $log->property_id ? Property::query()->find($log->property_id) : null;
        $template = $this->resolveTemplate((int) $log->organization_id, $log->property_id, $log->event_key, $log->channel);
        $subject = $template?->subject ?? 'HCN Hospitality Notification';
        $result = $this->deliver($log->channel, $log->recipient_address, $subject, (string) $log->rendered_content, $template, (int) $log->organization_id, $property, $log->event_key);

        $log->update([
            'status' => $result['status'],
            'provider_name' => $result['provider_name'],
            'provider_message_id' => $result['provider_message_id'],
            'click_to_chat_url' => $result['click_to_chat_url'],
            'failure_reason' => $result['failure_reason'],
            'retry_count' => $log->retry_count + 1,
            'sent_at' => in_array($result['status'], ['sent_live', 'sent_sandbox', 'click_to_chat_fallback'], true) ? now() : $log->sent_at,
        ]);

        return $log->fresh();
    }

    public function sendTestNotification(int $organizationId, ?Property $property, string $channel, string $recipient, string $eventKey, array $samplePayload): NotificationLog
    {
        $template = $this->resolveTemplate($organizationId, $property?->id, $eventKey, $channel);
        $rendered = $this->renderTemplate($template?->body ?? $this->fallbackBody($eventKey, $samplePayload), $samplePayload);
        $subject = $this->renderTemplate($template?->subject ?? $this->fallbackSubject($eventKey, $samplePayload), $samplePayload);

        $result = $this->deliver($channel, $recipient, $subject, $rendered, $template, $organizationId, $property, $eventKey);

        return NotificationLog::query()->create([
            'organization_id' => $organizationId,
            'property_id' => $property?->id,
            'event_key' => $eventKey.'.test',
            'channel' => $channel,
            'recipient_type' => 'test_send',
            'recipient_address' => $recipient,
            'template_name' => $template?->name ?? $eventKey,
            'status' => $result['status'],
            'provider_name' => $result['provider_name'],
            'provider_message_id' => $result['provider_message_id'],
            'rendered_content' => $rendered,
            'click_to_chat_url' => $result['click_to_chat_url'],
            'failure_reason' => $result['failure_reason'],
            'idempotency_key' => 'test_'.Str::uuid()->toString(),
            'sent_at' => now(),
        ]);
    }

    public function buildClickToChatUrl(string $phone, string $message): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 10) {
            $digits = '91'.$digits;
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }

    public function isWhatsAppLiveConfigured(?int $organizationId = null, ?int $propertyId = null): bool
    {
        $config = $this->activeWhatsAppConfig($organizationId, $propertyId);
        if ($config && $config->mode === 'live' && $config->is_enabled) {
            $creds = $config->encrypted_credentials_json ?? [];

            return ! empty($creds['phone_number_id']) && ! empty($creds['access_token']);
        }

        return config('hospitality.whatsapp.driver') === 'cloud_api'
            && ! empty(config('hospitality.whatsapp.phone_number_id'))
            && ! empty(config('hospitality.whatsapp.access_token'));
    }

    private function activeWhatsAppConfig(?int $organizationId, ?int $propertyId): ?IntegrationConfig
    {
        if (! $organizationId) {
            return null;
        }

        return IntegrationConfig::query()
            ->where('organization_id', $organizationId)
            ->where('provider_key', 'whatsapp_cloud')
            ->where(fn ($q) => $q->where('property_id', $propertyId)->orWhereNull('property_id'))
            ->orderByDesc('property_id')
            ->first();
    }

    private function deliver(
        string $channel,
        string $recipient,
        string $subject,
        string $body,
        ?NotificationTemplate $template,
        int $orgId,
        ?Property $property,
        string $eventKey = 'booking.update',
        ?Booking $booking = null
    ): array {
        if ($channel === 'sms') {
            $modManager = app(ModuleManagerService::class);
            if ($modManager->isActive(ModuleManagerService::MODULE_SMS_WHATSAPP, $orgId) && ($smsSvc = $modManager->smsWhatsappService())) {
                $msgLog = $smsSvc->dispatchMessage('sms', $recipient, $body, $eventKey, $orgId, $property?->id);

                return [
                    'status' => $msgLog->status,
                    'provider_name' => $msgLog->provider_code,
                    'provider_message_id' => $msgLog->provider_message_id,
                    'click_to_chat_url' => null,
                    'failure_reason' => $msgLog->status === 'failed' ? $msgLog->response_summary : null,
                ];
            }

            return [
                'status' => 'sent_sandbox',
                'provider_name' => 'sms_sandbox_log',
                'provider_message_id' => 'sbx_sms_'.Str::random(10),
                'click_to_chat_url' => null,
                'failure_reason' => null,
            ];
        }

        if ($channel === 'whatsapp') {
            $clickToChat = $this->buildClickToChatUrl($recipient, $body);
            $modManager = app(ModuleManagerService::class);

            if ($modManager->isActive(ModuleManagerService::MODULE_SMS_WHATSAPP, $orgId) && ($smsSvc = $modManager->smsWhatsappService())) {
                $activeWa = $smsSvc->activeProviderForChannel('whatsapp', $orgId);
                if ($activeWa && $activeWa->is_enabled) {
                    $msgLog = $smsSvc->dispatchMessage('whatsapp', $recipient, $body, $eventKey, $orgId, $property?->id, $activeWa->provider_code);
                    // Also mirror SMS if an SMS provider is enabled in the module
                    $activeSms = $smsSvc->activeProviderForChannel('sms', $orgId);
                    if ($activeSms && $activeSms->is_enabled) {
                        $smsSvc->dispatchMessage('sms', $recipient, $body, $eventKey, $orgId, $property?->id, $activeSms->provider_code);
                    }

                    return [
                        'status' => $msgLog->status,
                        'provider_name' => $msgLog->provider_code,
                        'provider_message_id' => $msgLog->provider_message_id,
                        'click_to_chat_url' => $msgLog->click_to_chat_url ?: $clickToChat,
                        'failure_reason' => $msgLog->status === 'failed' ? $msgLog->response_summary : null,
                    ];
                }
            }

            if ($this->isWhatsAppLiveConfigured($orgId, $property?->id)) {
                try {
                    $config = $this->activeWhatsAppConfig($orgId, $property?->id);
                    $creds = $config?->encrypted_credentials_json ?? [];
                    $phoneNumberId = $creds['phone_number_id'] ?? config('hospitality.whatsapp.phone_number_id');
                    $token = $creds['access_token'] ?? config('hospitality.whatsapp.access_token');
                    $version = config('hospitality.whatsapp.api_version', 'v21.0');

                    $response = Http::withToken($token)
                        ->timeout(10)
                        ->post("https://graph.facebook.com/{$version}/{$phoneNumberId}/messages", [
                            'messaging_product' => 'whatsapp',
                            'to' => preg_replace('/\D+/', '', $recipient),
                            'type' => 'text',
                            'text' => ['body' => $body],
                        ]);

                    if ($response->successful()) {
                        return [
                            'status' => 'sent_live',
                            'provider_name' => 'whatsapp_cloud_api',
                            'provider_message_id' => $response->json('messages.0.id') ?? 'wamid_'.Str::random(12),
                            'click_to_chat_url' => $clickToChat,
                            'failure_reason' => null,
                        ];
                    }

                    return [
                        'status' => 'failed',
                        'provider_name' => 'whatsapp_cloud_api',
                        'provider_message_id' => null,
                        'click_to_chat_url' => $clickToChat,
                        'failure_reason' => 'HTTP '.$response->status().': '.$response->body(),
                    ];
                } catch (Throwable $e) {
                    return [
                        'status' => 'failed',
                        'provider_name' => 'whatsapp_cloud_api',
                        'provider_message_id' => null,
                        'click_to_chat_url' => $clickToChat,
                        'failure_reason' => $e->getMessage(),
                    ];
                }
            }

            // Explicitly labelled Sandbox + Click-to-Chat fallback (never fake live delivery!)
            return [
                'status' => 'sent_sandbox',
                'provider_name' => 'whatsapp_sandbox_click_to_chat',
                'provider_message_id' => 'sandbox_wa_'.Str::random(10),
                'click_to_chat_url' => $clickToChat,
                'failure_reason' => null,
            ];
        }

        // Email delivery (Ultra-Premium Luxury HTML Mailable)
        try {
            $mailer = config('mail.default', 'log');
            $fromAddress = config('mail.from.address');
            $fromName = $property?->name ?: config('mail.from.name');
            $replyToEmail = $property?->contact_email ?: null;

            Mail::to($recipient)->send(new HospitalityNotificationMail(
                mailSubject: $subject,
                messageBody: $body,
                eventKey: $eventKey,
                booking: $booking,
                property: $property,
                senderEmail: $fromAddress ?: null,
                senderName: $fromName ?: null,
                replyToEmail: $replyToEmail,
            ));

            $isSandbox = in_array($mailer, ['log', 'array'], true);

            return [
                'status' => $isSandbox ? 'sent_sandbox' : 'sent_live',
                'provider_name' => $isSandbox ? 'mail_'.$mailer.'_sandbox' : 'smtp_'.$mailer,
                'provider_message_id' => 'mail_'.Str::random(12),
                'click_to_chat_url' => null,
                'failure_reason' => null,
            ];
        } catch (Throwable $e) {
            return [
                'status' => 'failed',
                'provider_name' => 'smtp_error',
                'provider_message_id' => null,
                'click_to_chat_url' => null,
                'failure_reason' => $e->getMessage(),
            ];
        }
    }

    private function resolveTargets(?NotificationRule $rule, ?Property $property, array $payload): array
    {
        $org = $property?->organization ?? Organization::query()->first();

        $guestEmail = $payload['guest_email'] ?? null;
        $guestPhone = $payload['guest_phone'] ?? null;
        $propEmails = array_filter(array_map('trim', explode(',', (string) ($rule?->property_email_recipients ?: $property?->contact_email))));
        $propWhatsApps = array_filter(array_map('trim', explode(',', (string) ($rule?->property_whatsapp_recipients ?: $property?->whatsapp_number ?: $property?->contact_phone))));
        $ownerEmails = array_filter(array_map('trim', explode(',', (string) ($rule?->owner_email_recipients ?: $org?->primary_email))));
        $ownerWhatsApps = array_filter(array_map('trim', explode(',', (string) ($rule?->owner_whatsapp_recipients ?: $org?->whatsapp_number ?: $org?->primary_phone))));

        $targets = [];

        if ($rule === null || $rule->notify_guest_email) {
            $targets[] = ['channel' => 'email', 'recipient_type' => 'guest', 'address' => $guestEmail];
        }
        if ($rule === null || $rule->notify_guest_whatsapp) {
            $targets[] = ['channel' => 'whatsapp', 'recipient_type' => 'guest', 'address' => $guestPhone];
        }
        if ($rule === null || $rule->notify_property_team_email) {
            foreach ($propEmails as $email) {
                $targets[] = ['channel' => 'email', 'recipient_type' => 'property_team', 'address' => $email];
            }
        }
        if ($rule === null || $rule->notify_property_team_whatsapp) {
            foreach ($propWhatsApps as $phone) {
                $targets[] = ['channel' => 'whatsapp', 'recipient_type' => 'property_team', 'address' => $phone];
            }
        }
        if ($rule?->notify_owner_email) {
            foreach ($ownerEmails as $email) {
                $targets[] = ['channel' => 'email', 'recipient_type' => 'owner', 'address' => $email];
            }
        }
        if ($rule?->notify_owner_whatsapp) {
            foreach ($ownerWhatsApps as $phone) {
                $targets[] = ['channel' => 'whatsapp', 'recipient_type' => 'owner', 'address' => $phone];
            }
        }

        return $targets;
    }

    private function resolveTemplate(int $orgId, ?int $propertyId, string $eventKey, string $channel): ?NotificationTemplate
    {
        return NotificationTemplate::query()
            ->where('organization_id', $orgId)
            ->where('event_key', $eventKey)
            ->where('channel', $channel)
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('property_id', $propertyId)->orWhereNull('property_id'))
            ->orderByDesc('property_id')
            ->first();
    }

    public function renderTemplate(string $template, array $payload): string
    {
        if (! isset($payload['amount']) || $payload['amount'] === '') {
            $fallbackAmount = $payload['amount_paid'] ?? $payload['total_amount'] ?? null;
            if ($fallbackAmount !== null && $fallbackAmount !== '') {
                $strAmount = (string) $fallbackAmount;
                $payload['amount'] = str_starts_with($strAmount, '₹') ? $strAmount : '₹'.$strAmount;
            }
        }
        if (! isset($payload['amout']) && isset($payload['amount'])) {
            $payload['amout'] = $payload['amount'];
        }

        $replacements = [];
        foreach ($payload as $key => $value) {
            if (is_scalar($value) || $value === null) {
                $replacements['{{'.$key.'}}'] = (string) ($value ?? '');
            }
        }

        return strtr($template, $replacements);
    }

    private function fallbackSubject(string $eventKey, array $payload): string
    {
        $prop = $payload['property_name'] ?? 'HCN Hospitality';
        $ref = $payload['booking_number'] ?? '';

        return trim("[{$prop}] Notification: {$eventKey} {$ref}");
    }

    private function fallbackBody(string $eventKey, array $payload): string
    {
        $guest = $payload['guest_name'] ?? 'Guest';
        $prop = $payload['property_name'] ?? 'HCN Hospitality';
        $ref = $payload['booking_number'] ?? '';
        $status = $payload['status_label'] ?? $eventKey;

        return "Dear {$guest}, update from {$prop}: {$ref} status is {$status}. Check-in: ".($payload['check_in'] ?? 'N/A').', Check-out: '.($payload['check_out'] ?? 'N/A').'.';
    }
}
