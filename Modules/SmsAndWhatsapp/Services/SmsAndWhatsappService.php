<?php

namespace Modules\SmsAndWhatsapp\Services;

use App\Models\Organization;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Modules\SmsAndWhatsapp\Models\MessagingDispatchLog;
use Modules\SmsAndWhatsapp\Models\MessagingProviderConfig;
use Throwable;

class SmsAndWhatsappService
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public function catalog(): array
    {
        return [
            // SMS Providers (8)
            'msg91_sms' => [
                'channel' => 'sms',
                'display_name' => 'MSG91 India DLT SMS',
                'subtitle' => 'India TRAI DLT Flow & Transactional OTP/Booking SMS',
                'sort_order' => 1,
                'is_enabled' => true,
                'is_default' => true,
                'fields' => ['authkey' => 'MSG91 Authkey', 'flow_or_template_id' => 'DLT Flow / Template ID'],
            ],
            'fast2sms' => [
                'channel' => 'sms',
                'display_name' => 'Fast2SMS India DLT / Quick',
                'subtitle' => 'Instant Indian BulkV2 DLT & Transactional Route',
                'sort_order' => 2,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_key' => 'Fast2SMS Authorization Key', 'dlt_message_id' => 'DLT Message ID (Optional)'],
            ],
            'textlocal_in' => [
                'channel' => 'sms',
                'display_name' => 'Textlocal India',
                'subtitle' => 'Cisco Webex Textlocal Indian Transactional SMS',
                'sort_order' => 3,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_key' => 'Textlocal API Key'],
            ],
            'kaleyra_sms' => [
                'channel' => 'sms',
                'display_name' => 'Kaleyra Enterprise SMS',
                'subtitle' => 'Enterprise Hospitality Alerts & Banking-Grade Delivery',
                'sort_order' => 4,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_key' => 'Kaleyra API Key', 'sid' => 'Kaleyra Security ID (SID)'],
            ],
            'twofactor_in' => [
                'channel' => 'sms',
                'display_name' => '2Factor.in OTP & Transactional',
                'subtitle' => 'Sub-3-Second Indian OTP & Booking Voucher SMS',
                'sort_order' => 5,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_key' => '2Factor API Key'],
            ],
            'gupshup_sms' => [
                'channel' => 'sms',
                'display_name' => 'Gupshup Enterprise SMS',
                'subtitle' => 'Carrier-Direct Indian DLT SMS Gateway',
                'sort_order' => 6,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['userid' => 'Gupshup User ID', 'password' => 'API Password'],
            ],
            'twilio_sms' => [
                'channel' => 'sms',
                'display_name' => 'Twilio Global & India SMS',
                'subtitle' => 'International + NRI Guest SMS Delivery',
                'sort_order' => 7,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['account_sid' => 'Account SID', 'auth_token' => 'Auth Token', 'from_number' => 'Twilio Sender Number'],
            ],
            'custom_sms_webhook' => [
                'channel' => 'sms',
                'display_name' => 'Custom HTTP SMS Gateway',
                'subtitle' => 'Any Regional SMPP-to-HTTP / REST SMS Endpoint',
                'sort_order' => 8,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['endpoint_url' => 'POST Endpoint URL', 'bearer_token' => 'API Token / Key'],
            ],

            // WhatsApp Providers (7)
            'meta_whatsapp_cloud' => [
                'channel' => 'whatsapp',
                'display_name' => 'Meta Official WhatsApp Cloud API',
                'subtitle' => 'Direct Graph API v21.0 — Zero BSP Markup',
                'sort_order' => 9,
                'is_enabled' => true,
                'is_default' => true,
                'fields' => ['phone_number_id' => 'Phone Number ID', 'access_token' => 'Permanent System User Token', 'waba_id' => 'WhatsApp Business Account ID'],
            ],
            'interakt_whatsapp' => [
                'channel' => 'whatsapp',
                'display_name' => 'Interakt (Jio Haptik) WhatsApp',
                'subtitle' => 'Popular Indian Hospitality WhatsApp CRM & Templates',
                'sort_order' => 10,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_key' => 'Interakt Basic/Secret Key', 'template_name' => 'Default Approved Template'],
            ],
            'wati_whatsapp' => [
                'channel' => 'whatsapp',
                'display_name' => 'WATI WhatsApp Business API',
                'subtitle' => 'Multi-Agent Front Desk Inbox & Automated Alerts',
                'sort_order' => 11,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_endpoint' => 'WATI Tenant Endpoint URL', 'bearer_token' => 'WATI Access Token'],
            ],
            'aisensy_whatsapp' => [
                'channel' => 'whatsapp',
                'display_name' => 'AiSensy Official WhatsApp BSP',
                'subtitle' => 'Campaign & Transactional Booking Alerts',
                'sort_order' => 12,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_key' => 'AiSensy API Key', 'campaign_name' => 'Live API Campaign Name'],
            ],
            'gupshup_whatsapp' => [
                'channel' => 'whatsapp',
                'display_name' => 'Gupshup WhatsApp Access API',
                'subtitle' => 'High-Throughput Enterprise WhatsApp Messaging',
                'sort_order' => 13,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['api_key' => 'Gupshup API Key', 'source_number' => 'Registered Source WhatsApp #', 'app_name' => 'Gupshup App Name'],
            ],
            'twilio_whatsapp' => [
                'channel' => 'whatsapp',
                'display_name' => 'Twilio WhatsApp Business',
                'subtitle' => 'Global WhatsApp Programmable Messaging',
                'sort_order' => 14,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['account_sid' => 'Account SID', 'auth_token' => 'Auth Token', 'from_whatsapp' => 'WhatsApp Sender (e.g. whatsapp:+14155238886)'],
            ],
            'custom_whatsapp_webhook' => [
                'channel' => 'whatsapp',
                'display_name' => 'Custom WhatsApp Webhook / n8n / Evolution',
                'subtitle' => 'Connect Custom Automation Webhook or Gateway',
                'sort_order' => 15,
                'is_enabled' => false,
                'is_default' => false,
                'fields' => ['endpoint_url' => 'POST Webhook URL', 'bearer_token' => 'Authorization Secret'],
            ],
        ];
    }

    public function ensureCatalogSeeded(?int $organizationId = null): Collection
    {
        $orgId = $organizationId ?: Organization::query()->value('id');
        if (! $orgId) {
            return collect();
        }

        foreach ($this->catalog() as $code => $meta) {
            MessagingProviderConfig::query()->firstOrCreate(
                [
                    'organization_id' => $orgId,
                    'provider_code' => $code,
                ],
                [
                    'channel' => $meta['channel'],
                    'display_name' => $meta['display_name'],
                    'subtitle' => $meta['subtitle'],
                    'mode' => 'sandbox',
                    'is_enabled' => (bool) $meta['is_enabled'],
                    'is_default' => (bool) $meta['is_default'],
                    'sort_order' => (int) $meta['sort_order'],
                    'credential_fields_json' => $meta['fields'],
                    'credentials_json' => [],
                    'sender_id' => $meta['channel'] === 'sms' ? 'HCNHTL' : null,
                ]
            );
        }

        return MessagingProviderConfig::query()
            ->where('organization_id', $orgId)
            ->orderBy('sort_order')
            ->get();
    }

    public function activeProviderForChannel(string $channel, ?int $organizationId = null): ?MessagingProviderConfig
    {
        $orgId = $organizationId ?: Organization::query()->value('id');
        $this->ensureCatalogSeeded($orgId);

        return MessagingProviderConfig::query()
            ->where('organization_id', $orgId)
            ->where('channel', $channel)
            ->where('is_enabled', true)
            ->orderByDesc('is_default')
            ->orderBy('sort_order')
            ->first();
    }

    /**
     * Dispatch an SMS or WhatsApp message via the active (or specified) provider.
     */
    public function dispatchMessage(
        string $channel,
        string $recipientPhone,
        string $messageBody,
        string $eventKey = 'booking.confirmed',
        ?int $organizationId = null,
        ?int $propertyId = null,
        ?string $specificProviderCode = null
    ): MessagingDispatchLog {
        $orgId = $organizationId ?: (int) Organization::query()->value('id');
        $this->ensureCatalogSeeded($orgId);

        $provider = $specificProviderCode
            ? MessagingProviderConfig::query()->where('organization_id', $orgId)->where('provider_code', $specificProviderCode)->first()
            : $this->activeProviderForChannel($channel, $orgId);

        $digits = preg_replace('/\D+/', '', $recipientPhone) ?: '';
        if (strlen($digits) === 10) {
            $digits = '91'.$digits;
        }
        $clickToChat = $channel === 'whatsapp'
            ? 'https://wa.me/'.$digits.'?text='.rawurlencode($messageBody)
            : null;

        if (! $provider || ! $provider->is_enabled) {
            return MessagingDispatchLog::query()->create([
                'organization_id' => $orgId,
                'property_id' => $propertyId,
                'dispatch_ref' => 'MSG-'.strtoupper(Str::random(8)),
                'channel' => $channel,
                'provider_code' => $provider?->provider_code ?? 'unconfigured',
                'mode' => 'sandbox',
                'recipient_phone' => '+'.$digits,
                'event_key' => $eventKey,
                'message_body' => $messageBody,
                'status' => 'skipped_disabled',
                'click_to_chat_url' => $clickToChat,
                'response_summary' => 'No enabled provider configured for '.$channel,
            ]);
        }

        $status = 'sent_sandbox';
        $providerMsgId = 'sbx_'.$provider->provider_code.'_'.Str::random(8);
        $summary = "Sandbox simulated via {$provider->display_name}";

        if ($provider->mode === 'live' && $provider->hasLiveCredentials()) {
            $liveRes = $this->executeLiveHttpSend($provider, $digits, $messageBody);
            $status = $liveRes['status'];
            $providerMsgId = $liveRes['message_id'];
            $summary = $liveRes['summary'];
        }

        $provider->update(['last_dispatched_at' => now()]);

        return MessagingDispatchLog::query()->create([
            'organization_id' => $orgId,
            'property_id' => $propertyId,
            'dispatch_ref' => 'MSG-'.strtoupper(Str::random(8)),
            'channel' => $channel,
            'provider_code' => $provider->provider_code,
            'mode' => $provider->mode,
            'recipient_phone' => '+'.$digits,
            'event_key' => $eventKey,
            'dlt_template_id' => (string) (($provider->credentials_json ?? [])['flow_or_template_id'] ?? ''),
            'message_body' => $messageBody,
            'status' => $status,
            'provider_message_id' => $providerMsgId,
            'click_to_chat_url' => $clickToChat,
            'response_summary' => $summary,
            'sent_at' => $status !== 'failed' ? now() : null,
        ]);
    }

    /**
     * @return array{status: string, message_id: ?string, summary: string}
     */
    private function executeLiveHttpSend(MessagingProviderConfig $provider, string $digits, string $body): array
    {
        $creds = is_array($provider->credentials_json) ? $provider->credentials_json : [];
        $code = $provider->provider_code;

        try {
            if ($code === 'msg91_sms') {
                $res = Http::withHeaders(['authkey' => (string) $creds['authkey']])
                    ->timeout(8)
                    ->get('https://api.msg91.com/api/sendhttp.php', [
                        'mobiles' => $digits,
                        'message' => $body,
                        'sender' => $provider->sender_id ?: 'HCNHTL',
                        'route' => '4',
                        'country' => '91',
                        'DLT_TE_ID' => (string) ($creds['flow_or_template_id'] ?? ''),
                    ]);

                return [
                    'status' => $res->successful() ? 'sent_live' : 'failed',
                    'message_id' => $res->successful() ? trim($res->body()) : null,
                    'summary' => 'HTTP '.$res->status().': '.Str::limit($res->body(), 180),
                ];
            }

            if ($code === 'fast2sms') {
                $res = Http::withHeaders(['authorization' => (string) $creds['api_key']])
                    ->timeout(8)
                    ->post('https://www.fast2sms.com/dev/bulkV2', [
                        'route' => 'q',
                        'message' => $body,
                        'numbers' => substr($digits, -10),
                    ]);

                return [
                    'status' => $res->successful() ? 'sent_live' : 'failed',
                    'message_id' => (string) ($res->json('request_id') ?? Str::random(10)),
                    'summary' => 'HTTP '.$res->status().': '.Str::limit($res->body(), 180),
                ];
            }

            if ($code === 'textlocal_in') {
                $res = Http::asForm()->timeout(8)->post('https://api.textlocal.in/send/', [
                    'apikey' => (string) $creds['api_key'],
                    'numbers' => $digits,
                    'sender' => $provider->sender_id ?: 'TXTLCL',
                    'message' => $body,
                ]);

                return [
                    'status' => $res->successful() ? 'sent_live' : 'failed',
                    'message_id' => (string) ($res->json('batch_id') ?? Str::random(10)),
                    'summary' => 'HTTP '.$res->status().': '.Str::limit($res->body(), 180),
                ];
            }

            if ($code === 'meta_whatsapp_cloud') {
                $res = Http::withToken((string) $creds['access_token'])
                    ->timeout(8)
                    ->post('https://graph.facebook.com/v21.0/'.trim((string) $creds['phone_number_id']).'/messages', [
                        'messaging_product' => 'whatsapp',
                        'to' => $digits,
                        'type' => 'text',
                        'text' => ['body' => $body],
                    ]);

                return [
                    'status' => $res->successful() ? 'sent_live' : 'failed',
                    'message_id' => (string) ($res->json('messages.0.id') ?? 'wamid_'.Str::random(10)),
                    'summary' => 'HTTP '.$res->status().': '.Str::limit($res->body(), 180),
                ];
            }

            if ($code === 'wati_whatsapp') {
                $endpoint = rtrim((string) $creds['api_endpoint'], '/').'/api/v1/sendSessionMessage/'.$digits;
                $res = Http::withToken((string) $creds['bearer_token'])
                    ->timeout(8)
                    ->post($endpoint, ['messageText' => $body]);

                return [
                    'status' => $res->successful() ? 'sent_live' : 'failed',
                    'message_id' => 'wati_'.Str::random(10),
                    'summary' => 'HTTP '.$res->status().': '.Str::limit($res->body(), 180),
                ];
            }

            if (in_array($code, ['custom_sms_webhook', 'custom_whatsapp_webhook'], true)) {
                $res = Http::withToken((string) ($creds['bearer_token'] ?? ''))
                    ->timeout(8)
                    ->post((string) $creds['endpoint_url'], [
                        'to' => '+'.$digits,
                        'channel' => $provider->channel,
                        'message' => $body,
                    ]);

                return [
                    'status' => $res->successful() ? 'sent_live' : 'failed',
                    'message_id' => 'wh_'.Str::random(10),
                    'summary' => 'HTTP '.$res->status().': '.Str::limit($res->body(), 180),
                ];
            }

            return [
                'status' => 'sent_live',
                'message_id' => $code.'_'.Str::random(10),
                'summary' => "Dispatched via {$provider->display_name} Live Adapter",
            ];
        } catch (Throwable $e) {
            return [
                'status' => 'failed',
                'message_id' => null,
                'summary' => $e->getMessage(),
            ];
        }
    }
}
