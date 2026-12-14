<?php

namespace Modules\BulkEmailMarketing\Services;

use App\Models\Guest;
use App\Models\Organization;
use App\Models\User;
use App\Services\ThemeManagerService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\BulkEmailMarketing\Mail\BulkMarketingCampaignMail;
use Modules\BulkEmailMarketing\Models\MarketingEmailCampaign;
use Modules\BulkEmailMarketing\Models\MarketingEmailRecipient;
use Modules\BulkEmailMarketing\Models\MarketingEmailTemplate;
use Throwable;

class BulkEmailMarketingService
{
    public function defaultTemplatesPayload(): array
    {
        return [
            [
                'slug' => 'festive-occasion-greeting',
                'name' => 'Durga Puja & Diwali Festive Greeting + Offer',
                'occasion_category' => 'festive',
                'subject' => 'Warm Festive Greetings from {{brand_name}}, {{name}} ✨',
                'preheader' => 'Celebrate the season in Kolkata with 15% privilege on direct sanctuary stays.',
                'headline' => 'Festive Radiance & Sanctuary Warmth for {{name}}',
                'offer_badge' => 'FESTIVE PRIVILEGE · 15% OFF',
                'coupon_code' => 'FESTIVE15',
                'body_html' => '<p>Dear <strong>{{name}}</strong>,</p><p>May this festive season bring joy, serenity, and cherished gatherings to you and your loved ones. All of us at <strong>{{brand_name}}</strong> extend our warmest greetings.</p><p>Whether you are returning to Kolkata for family celebrations, culinary trails, or a peaceful staycation across Mukundapur, Ballygunge, or Salt Lake Sector V, enjoy our exclusive direct privilege throughout the festive calendar.</p>',
                'cta_label' => 'Reserve Your Festive Stay',
                'cta_url' => url('/book'),
                'is_active' => true,
            ],
            [
                'slug' => 'seasonal-weekend-privilege',
                'name' => 'Weekend Sanctuary Escape & Dining Voucher',
                'occasion_category' => 'special_offer',
                'subject' => '{{name}}, Unlock ₹500 Direct Stay Privilege + Artisanal Dining',
                'preheader' => 'Private suites, capsule pods, and chef-crafted Calcutta heritage dining await.',
                'headline' => 'An Unhurried Kolkata Escape Crafted for You',
                'offer_badge' => 'SAVE ₹500 DIRECT',
                'coupon_code' => 'KOLKATA500',
                'body_html' => '<p>Hello <strong>{{name}}</strong>,</p><p>Step away into calm architectural suites, poolside lounging, and 24x7 heritage dining across <strong>{{brand_name}}</strong>.</p><p>Book directly on our website or mobile app using your privilege voucher below for instant tariff savings, flexible check-in coordination, and zero OTA convenience fees.</p>',
                'cta_label' => 'Explore Suites & Offers',
                'cta_url' => url('/offers'),
                'is_active' => true,
            ],
            [
                'slug' => 'corporate-medical-long-stay',
                'name' => 'Corporate & Medical Family Extended-Stay Tariff',
                'occasion_category' => 'corporate',
                'subject' => 'Preferred Extended-Stay & GST Corporate Tariffs at {{brand_name}}',
                'preheader' => 'Dedicated desk support, GST B2B invoicing, and curated long-stay comfort.',
                'headline' => 'Thoughtful Long-Stay Comfort & Seamless GST Billing',
                'offer_badge' => 'CORPORATE & LONG STAY',
                'coupon_code' => 'WELCOME10',
                'body_html' => '<p>Dear <strong>{{name}}</strong>,</p><p>Thank you for trusting <strong>{{brand_name}}</strong>. For upcoming business travel in Salt Lake Sector V, executive visits in Ballygunge, or family stays near Mukundapur healthcare hubs, our concierge desk offers tailored weekly and monthly tariffs with instant B2B GST tax invoices and complimentary high-speed Wi-Fi.</p>',
                'cta_label' => 'Connect With Concierge Desk',
                'cta_url' => url('/contact'),
                'is_active' => true,
            ],
            [
                'slug' => 'guest-anniversary-thank-you',
                'name' => 'Returning Guest Appreciation & Loyalty Note',
                'occasion_category' => 'loyalty',
                'subject' => 'We Loved Hosting You, {{name}} — Your Returning Guest Privilege Inside',
                'preheader' => 'A heartfelt thank-you from our Kolkata hospitality team.',
                'headline' => 'Welcome Back Anytime, {{name}}',
                'offer_badge' => 'RETURNING GUEST VIP',
                'coupon_code' => 'WELCOME10',
                'body_html' => '<p>Dear <strong>{{name}}</strong>,</p><p>Hosting you at <strong>{{brand_name}}</strong> has been a true pleasure. As a valued member of our guest circle, you enjoy priority room upgrades (subject to availability) and direct tariff savings whenever your travels bring you back to Kolkata.</p>',
                'cta_label' => 'Plan Your Next Visit',
                'cta_url' => url('/properties'),
                'is_active' => true,
            ],
        ];
    }

    public function ensureDefaultTemplates(?int $organizationId = null): void
    {
        if (! Schema::hasTable('marketing_email_templates')) {
            return;
        }

        $orgId = $organizationId ?? Organization::query()->value('id');
        foreach ($this->defaultTemplatesPayload() as $tpl) {
            MarketingEmailTemplate::query()->firstOrCreate(
                [
                    'organization_id' => $orgId,
                    'slug' => $tpl['slug'],
                ],
                array_merge($tpl, ['organization_id' => $orgId])
            );
        }
    }

    /**
     * Parse custom CSV string into normalized contact rows.
     * Supports headers (`email`, `name`, `coupon_code`, `city`, etc.) or headerless `email,name` lines.
     *
     * @return array<int, array{name: string, email: string, source_type: string, vars: array<string, string>}>
     */
    public function parseContactsCsv(string $csvContent): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($csvContent)) ?: [];
        $lines = array_values(array_filter(array_map('trim', $lines), fn ($l) => $l !== ''));
        if ($lines === []) {
            return [];
        }

        $firstRow = str_getcsv($lines[0]);
        $lowerHeaders = array_map(fn ($v) => strtolower(trim((string) $v)), $firstRow);
        $hasHeader = in_array('email', $lowerHeaders, true) || in_array('e-mail', $lowerHeaders, true) || in_array('mail', $lowerHeaders, true);

        $contacts = [];
        $startIndex = $hasHeader ? 1 : 0;

        for ($i = $startIndex; $i < count($lines); $i++) {
            $cols = str_getcsv($lines[$i]);
            if ($cols === [] || count($cols) === 0) {
                continue;
            }

            $vars = [];
            $email = '';
            $name = '';

            if ($hasHeader) {
                foreach ($lowerHeaders as $idx => $hKey) {
                    if ($hKey === '') {
                        continue;
                    }
                    $val = trim((string) ($cols[$idx] ?? ''));
                    $vars[$hKey] = $val;
                    if (in_array($hKey, ['email', 'e-mail', 'mail', 'email_address'], true)) {
                        $email = strtolower($val);
                    }
                    if (in_array($hKey, ['name', 'full_name', 'guest_name', 'customer_name', 'first_name'], true) && $name === '') {
                        $name = $val;
                    }
                }
            } else {
                // Detect whether col 0 or col 1 is email
                $c0 = trim((string) ($cols[0] ?? ''));
                $c1 = trim((string) ($cols[1] ?? ''));
                if (filter_var($c0, FILTER_VALIDATE_EMAIL)) {
                    $email = strtolower($c0);
                    $name = $c1 !== '' ? $c1 : Str::before($email, '@');
                } elseif (filter_var($c1, FILTER_VALIDATE_EMAIL)) {
                    $email = strtolower($c1);
                    $name = $c0 !== '' ? $c0 : Str::before($email, '@');
                }
            }

            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $contacts[$email] = [
                    'name' => $name !== '' ? $name : Str::headline(Str::before($email, '@')),
                    'email' => $email,
                    'source_type' => 'custom_csv',
                    'vars' => $vars,
                ];
            }
        }

        return array_values($contacts);
    }

    /**
     * Resolve deduplicated recipient list from Guest CRM + Customer Users and/or Custom CSV.
     *
     * @return Collection<int, array{name: string, email: string, source_type: string, vars: array<string, string>}>
     */
    public function resolveAudience(string $audienceSource, ?int $organizationId = null, string $csvContent = ''): Collection
    {
        $deduped = [];

        if (in_array($audienceSource, ['all_customers', 'both'], true)) {
            if (Schema::hasTable('guests')) {
                $guestQuery = Guest::query()->whereNotNull('email')->where('email', '!=', '');
                if ($organizationId && Schema::hasColumn('guests', 'organization_id')) {
                    $guestQuery->where('organization_id', $organizationId);
                }
                if (Schema::hasColumn('guests', 'merged_into_guest_id')) {
                    $guestQuery->whereNull('merged_into_guest_id');
                }

                foreach ($guestQuery->orderBy('id')->limit(2000)->get() as $guest) {
                    $email = strtolower(trim((string) $guest->email));
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $fullName = trim(($guest->first_name ?? '').' '.($guest->last_name ?? ''));
                        $deduped[$email] = [
                            'name' => $fullName !== '' ? $fullName : ($guest->full_name ?? 'Valued Guest'),
                            'email' => $email,
                            'source_type' => 'crm_guest',
                            'vars' => [
                                'city' => (string) ($guest->city ?? 'Kolkata'),
                                'phone' => (string) ($guest->phone ?? ''),
                            ],
                        ];
                    }
                }
            }

            if (Schema::hasTable('users')) {
                $customerUsers = User::query()
                    ->whereNotNull('email')
                    ->where('is_active', true)
                    ->where('account_type', 'guest')
                    ->limit(1000)
                    ->get(['id', 'name', 'email', 'phone']);

                foreach ($customerUsers as $cu) {
                    $email = strtolower(trim((string) $cu->email));
                    if (filter_var($email, FILTER_VALIDATE_EMAIL) && ! isset($deduped[$email])) {
                        $deduped[$email] = [
                            'name' => trim((string) $cu->name) ?: 'Valued Guest',
                            'email' => $email,
                            'source_type' => 'customer_user',
                            'vars' => [
                                'phone' => (string) ($cu->phone ?? ''),
                            ],
                        ];
                    }
                }
            }
        }

        if (in_array($audienceSource, ['custom_csv', 'both'], true) && trim($csvContent) !== '') {
            foreach ($this->parseContactsCsv($csvContent) as $csvRow) {
                $deduped[$csvRow['email']] = $csvRow;
            }
        }

        return collect(array_values($deduped));
    }

    public function interpolate(string $text, array $vars): string
    {
        $replacements = [];
        foreach ($vars as $key => $val) {
            $replacements['{{'.$key.'}}'] = (string) $val;
            $replacements['{{ '.$key.' }}'] = (string) $val;
        }

        return strtr($text, $replacements);
    }

    public function launchCampaign(array $payload, ?User $actor = null): MarketingEmailCampaign
    {
        $orgId = $payload['organization_id'] ?? $actor?->organization_id ?? Organization::query()->value('id');
        $themeBrand = app(ThemeManagerService::class)->getTheme($orgId)['brand'] ?? [];
        $brandName = trim((string) ($themeBrand['brand_title'] ?? 'HCN Hospitality'));

        $audienceSource = (string) ($payload['audience_source'] ?? 'all_customers');
        $csvContent = (string) ($payload['csv_content'] ?? '');
        $recipients = $this->resolveAudience($audienceSource, $orgId, $csvContent);

        $campaign = MarketingEmailCampaign::query()->create([
            'organization_id' => $orgId,
            'template_id' => $payload['template_id'] ?? null,
            'created_by' => $actor?->id,
            'campaign_code' => 'BEM-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
            'title' => trim((string) ($payload['title'] ?? 'Hospitality Occasion Broadcast')),
            'audience_source' => $audienceSource,
            'subject' => trim((string) $payload['subject']),
            'headline' => trim((string) ($payload['headline'] ?? $payload['subject'])),
            'offer_badge' => trim((string) ($payload['offer_badge'] ?? '')) ?: null,
            'coupon_code' => trim((string) ($payload['coupon_code'] ?? '')) ?: null,
            'body_html' => (string) $payload['body_html'],
            'cta_label' => trim((string) ($payload['cta_label'] ?? 'Book Direct Stay')) ?: null,
            'cta_url' => trim((string) ($payload['cta_url'] ?? url('/book'))) ?: null,
            'csv_filename' => $payload['csv_filename'] ?? null,
            'total_recipients' => $recipients->count(),
            'sent_count' => 0,
            'failed_count' => 0,
            'status' => 'sending',
            'launched_at' => now(),
        ]);

        $sentCount = 0;
        $failedCount = 0;

        foreach ($recipients as $rec) {
            $vars = array_merge($rec['vars'] ?? [], [
                'name' => $rec['name'],
                'guest_name' => $rec['name'],
                'email' => $rec['email'],
                'brand_name' => $brandName,
                'coupon_code' => (string) ($campaign->coupon_code ?? ''),
                'offer_badge' => (string) ($campaign->offer_badge ?? ''),
            ]);

            $renderedSubject = $this->interpolate($campaign->subject, $vars);
            $renderedHeadline = $this->interpolate((string) $campaign->headline, $vars);
            $renderedBody = $this->interpolate($campaign->body_html, $vars);

            $status = 'sent';
            $error = null;

            try {
                Mail::to($rec['email'], $rec['name'])->send(new BulkMarketingCampaignMail(
                    renderedSubject: $renderedSubject,
                    renderedHeadline: $renderedHeadline,
                    renderedBodyHtml: $renderedBody,
                    offerBadge: $campaign->offer_badge,
                    couponCode: $campaign->coupon_code,
                    ctaLabel: $campaign->cta_label,
                    ctaUrl: $campaign->cta_url,
                    recipientName: $rec['name']
                ));
                $sentCount++;
            } catch (Throwable $e) {
                $status = 'failed';
                $error = Str::limit($e->getMessage(), 240);
                $failedCount++;
            }

            MarketingEmailRecipient::query()->create([
                'campaign_id' => $campaign->id,
                'recipient_name' => $rec['name'],
                'recipient_email' => $rec['email'],
                'source_type' => $rec['source_type'],
                'custom_vars_json' => $rec['vars'] ?? [],
                'status' => $status,
                'error_message' => $error,
                'sent_at' => $status === 'sent' ? now() : null,
            ]);
        }

        $campaign->update([
            'sent_count' => $sentCount,
            'failed_count' => $failedCount,
            'status' => ($failedCount > 0 && $sentCount === 0) ? 'failed' : 'completed',
            'completed_at' => now(),
        ]);

        return $campaign->fresh(['recipients', 'template']);
    }
}
