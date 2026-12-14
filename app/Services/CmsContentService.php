<?php

namespace App\Services;

use App\Models\CmsSetting;
use App\Models\Organization;
use Illuminate\Support\Facades\Schema;

class CmsContentService
{
    public function defaults(): array
    {
        return [
            'global_bar' => [
                'announcement_enabled' => true,
                'announcement_badge' => 'DIRECT BOOKING PRIVILEGE',
                'announcement_text' => 'Save up to 15% on Direct Multi-Night Stays + Complimentary Late Check-out with code WELCOME10',
                'announcement_cta_label' => 'Claim Privilege',
                'announcement_cta_url' => '/offers',
                'reserve_button_label' => 'Reserve Stay',
                'concierge_hours' => '24×7 Kolkata Desk · IST',
                'footer_tagline' => 'Architectural guest houses, boutique heritage suites, and acoustic hostel capsule pods across Mukundapur, Salt Lake Sector V, and Ballygunge — engineered with server-verified availability and transparent GST billing.',
                'newsletter_heading' => 'Join the HCN Kolkata Insider Circle',
                'newsletter_subtext' => 'Receive seasonal Puja & Winter tariff privileges, corporate GST rate decks, and priority suite upgrades.',
                'social_instagram' => 'https://instagram.com',
                'social_facebook' => 'https://facebook.com',
                'social_linkedin' => 'https://linkedin.com',
                'social_youtube' => 'https://youtube.com',
            ],
            'home_hero' => [
                'eyebrow' => 'HCN Guest House Pvt. Ltd. · Kolkata Collection',
                'headline_prefix' => 'Quiet luxury suites, heritage stays &',
                'headline_gradient' => 'architectural hostel pods',
                'headline_suffix' => 'across Kolkata.',
                'subtitle' => 'From serene elevator-equipped sanctuaries beside Mukundapur’s premier medical corridor to acoustic capsule pods in Salt Lake Sector V and restored teak verandas in Ballygunge — book live with server-verified room & bed inventory.',
                'promo_code' => 'WELCOME10',
                'promo_label' => 'for 10% instant savings on direct reservations',
                'hero_image' => '/images/hospitality/hero-sanctuary.svg',
                'trust_badges' => [
                    'Real-Time Room & Bed Inventory',
                    'Automated CGST / SGST & IGST Invoices',
                    '24×7 Concierge & WhatsApp Hold Support',
                ],
            ],
            'home_marquee' => [
                'Mukundapur Medical & Family Suites · 280m from Medica',
                'Salt Lake Sector V Acoustic Bunk Pods · Female-Only Sanctuary Wing',
                'Ballygunge Heritage Verandas · South Kolkata Boutique Living',
                'Atomic Concurrency Locks · Zero Double-Booking Guarantee',
                'Hospital-Grade HEPA Sanitization · Inspected Before Every Key Handover',
                '300 Mbps Symmetrical Fiber · Dedicated Co-Working Studios',
                'Corporate GSTIN Itemized Invoices · Split UPI & Card Folios',
                'Direct WhatsApp Concierge · Instant Hold Confirmation',
            ],
            'home_stats' => [
                ['value' => 3, 'decimals' => 0, 'suffix' => '', 'label' => 'Kolkata Properties', 'note' => 'Mukundapur · Salt Lake · Ballygunge', 'accent' => 'emerald'],
                ['value' => 4.9, 'decimals' => 1, 'suffix' => '/5', 'label' => 'Verified Guest Score', 'note' => 'Across 2,400+ completed stays', 'accent' => 'indigo'],
                ['value' => 24, 'decimals' => 0, 'suffix' => '/7', 'label' => 'Concierge & Front Desk', 'note' => 'Medical & red-eye arrivals ready', 'accent' => 'brass'],
                ['value' => 100, 'decimals' => 0, 'suffix' => '%', 'label' => 'Server-Verified Stock', 'note' => 'Real-time room & bed ledger locks', 'accent' => 'rose'],
            ],
            'home_pillars' => [
                [
                    'number' => '01',
                    'tag' => 'Medical & Family Care',
                    'title' => '5 Minutes from Medica, RN Tagore & AMRI',
                    'description' => 'Our Mukundapur residence delivers elevator access, wheelchair-ready ground suites, calm dining service, and seamless long-stay extensions for families visiting Kolkata hospitals.',
                    'accent' => 'emerald',
                ],
                [
                    'number' => '02',
                    'tag' => 'Co-Living & Capsule Pods',
                    'title' => 'Privacy Curtains, Power & Female-Only Dorms',
                    'description' => 'At Salt Lake Sector V, choose between acoustic mixed pods and women-only sanctuary dormitories — fitted with dimmable reading lamps, RFID luggage lockers, and ergonomic lounges.',
                    'accent' => 'indigo',
                ],
                [
                    'number' => '03',
                    'tag' => 'Bengali & Continental Dining',
                    'title' => 'Fresh In-House Kitchen & Diet Accommodations',
                    'description' => 'Warm home-style Bengali meals, low-oil patient-friendly khichdi, freshly brewed Darjeeling first flush, and room-service folios posted transparently to your bill.',
                    'accent' => 'brass',
                ],
                [
                    'number' => '04',
                    'tag' => 'Verified Hygiene Gates',
                    'title' => 'Inspected Before Every Check-In Key Handover',
                    'description' => 'Our live housekeeping state machine blocks keys until rooms and pods pass supervisor sanitization checks — ensuring spotless crisp linens on arrival.',
                    'accent' => 'rose',
                ],
                [
                    'number' => '05',
                    'tag' => 'Transparent GST Billing',
                    'title' => 'Auto Slab GST & Corporate Tax Invoices',
                    'description' => 'Automated Indian hospitality GST slabs (0%, 12%, 18%), state-aware CGST/SGST vs. IGST splits, SAC 996311 coding, and instant printable corporate invoices.',
                    'accent' => 'teal',
                ],
                [
                    'number' => '06',
                    'tag' => 'Encrypted KYC Vault',
                    'title' => 'Privacy-First Check-In & AES Encrypted IDs',
                    'description' => 'Guest government IDs are encrypted at rest inside private vaults with masked everyday views and immutable audit logging for complete peace of mind.',
                    'accent' => 'violet',
                ],
            ],
            'home_experiences' => [
                [
                    'tag' => 'Medical Sanctuary · Mukundapur',
                    'title' => 'Calm Recovery & Restorative Family Suites',
                    'description' => 'Quiet acoustic glazing, ground-level step-free arrival, proximity to EM Bypass hospitals, and caring 24-hour caretaker assistance.',
                    'highlight' => '3 min walk to Medica & NH RN Tagore',
                    'cta_label' => 'Explore Mukundapur',
                    'cta_url' => '/properties/hcn-guest-house-mukundapur',
                    'accent' => 'emerald',
                ],
                [
                    'tag' => 'Startup & Solo Hub · Salt Lake Sector V',
                    'title' => 'Architectural Pods & Sprint Studios',
                    'description' => 'Designed for IT consultants, remote engineers, and solo travelers seeking community warmth without compromising personal sanctuary.',
                    'highlight' => '300 Mbps Fiber + Women-Only Wing',
                    'cta_label' => 'Explore Urban Pods',
                    'cta_url' => '/properties/hcn-urban-pods-salt-lake',
                    'accent' => 'indigo',
                ],
                [
                    'tag' => 'Heritage Living · Ballygunge Place',
                    'title' => 'Botanical Verandas & Executive Residency',
                    'description' => 'Louvered colonial teak doors, leafy courtyard mornings, curated art corners, and swift access to Gariahat, Park Street, and Victoria Memorial.',
                    'highlight' => 'Curated South Kolkata Townhouse',
                    'cta_label' => 'Explore Ballygunge',
                    'cta_url' => '/properties/hcn-heritage-residency-ballygunge',
                    'accent' => 'brass',
                ],
                [
                    'tag' => 'Corporate & Long Stays · Pan-Kolkata',
                    'title' => 'Priority Group Blocks & GST Monthly Billing',
                    'description' => 'Consolidated invoicing, multi-stay transfer flexibility between Kolkata neighbourhoods, and dedicated relationship managers.',
                    'highlight' => 'Save up to 18% on 7+ night blocks',
                    'cta_label' => 'Request Corporate Desk',
                    'cta_url' => '/contact',
                    'accent' => 'rose',
                ],
            ],
            'home_craft' => [
                'eyebrow' => 'Operational Craftsmanship',
                'heading' => 'How Every Stay Unfolds Without Friction',
                'subtitle' => 'Behind the calm aesthetics sits an institutional Hospitality OS uniting real-time database locks, inspected housekeeping, and instant digital documentation.',
                'steps' => [
                    ['step' => '01', 'title' => 'Live Inventory Lock', 'detail' => 'Select dates and see exact room or bunk counts — instant 30-minute holds eliminate overbooking risk.'],
                    ['step' => '02', 'title' => 'Verified Room Prep', 'detail' => 'Housekeeping sanitizes, inspects linens, and clears every unit through our digital readiness gate before check-in.'],
                    ['step' => '03', 'title' => 'Encrypted Express Check-In', 'detail' => 'Scan ID once across all HCN Kolkata properties; repeat stays recognize preferences automatically.'],
                    ['step' => '04', 'title' => 'One-Click GST & Check-Out', 'detail' => 'Split UPI, card, or cash settlements generate itemized CGST/SGST or IGST invoices immediately.'],
                ],
                'comparison_rows' => [
                    ['feature' => 'Booking Unit Granularity', 'private_suites' => 'Whole Private Room / Suite', 'capsule_pods' => 'Individual Bunk Pod or Studio'],
                    ['feature' => 'Acoustic Privacy & Sleep Tech', 'private_suites' => 'Double-glazed windows + Ortho King bed', 'capsule_pods' => 'Sound-baffled pod + blackout privacy screen'],
                    ['feature' => 'Dedicated High-Speed Fiber', 'private_suites' => '300 Mbps Private Mesh AP per Suite', 'capsule_pods' => '300 Mbps Mesh + Coworking Hub Access'],
                    ['feature' => 'Security & Luggage Storage', 'private_suites' => 'Keycard Entry + In-Room Digital Safe', 'capsule_pods' => 'RFID Smart Under-Bunk Vault Locker'],
                    ['feature' => 'Gender-Safe Options', 'private_suites' => 'Private Lockable Family / Executive Suites', 'capsule_pods' => 'Dedicated Women-Only Sanctuary Wing'],
                    ['feature' => 'Billing & Corporate Compliance', 'private_suites' => 'Full SAC 996311 GST Tax Invoice', 'capsule_pods' => 'Full SAC 996311 GST Invoice (0% ≤ ₹1,000)'],
                ],
            ],
            'about_page' => [
                'eyebrow' => 'Our Heritage & Vision',
                'heading' => 'HCN Guest House Private Limited',
                'lead' => 'Headquartered in Mukundapur along Kolkata’s EM Bypass, HCN Hospitality Collection unites warm Bengali residential hospitality with disciplined multi-property technology.',
                'story_body' => 'Founded to eliminate the stressful gap between sterile business hotels and inconsistent budget lodges, HCN operates three distinct architectural addresses in Kolkata. Whether a family is traveling from Siliguri for medical care, a founder is shipping product in Salt Lake Sector V, or an executive is hosting meetings near Ballygunge, every HCN property shares one uncompromising standard of cleanliness, honest pricing, and heartfelt care.',
                'milestones' => [
                    ['year' => '2019', 'title' => 'Mukundapur Sanctuary Opens', 'description' => 'Launched our flagship medical & family guest house steps from Medica Superspecialty Hospital with lift access and home-style dining.'],
                    ['year' => '2022', 'title' => 'Ballygunge Heritage Townhouse', 'description' => 'Restored a South Kolkata colonial residence with teak louvers, shaded courtyard verandas, and boutique executive suites.'],
                    ['year' => '2024', 'title' => 'Salt Lake Urban Capsule Pods', 'description' => 'Introduced architectural pod dormitories, RFID smart lockers, co-working lounges, and a dedicated women-only wing in Sector V.'],
                    ['year' => '2026', 'title' => 'Unified Hospitality OS', 'description' => 'Deployed real-time multi-property inventory concurrency, automated GST billing, encrypted KYC vaults, and instant digital concierge.'],
                ],
                'values' => [
                    ['title' => 'Hospital-Grade Cleanliness', 'description' => 'Every turnover is tracked in our operations board and inspected before check-in.', 'accent' => 'emerald'],
                    ['title' => 'Radical Tariff Honesty', 'description' => 'Zero hidden resort fees — every rupee of base tariff and GST slab is itemized upfront.', 'accent' => 'indigo'],
                    ['title' => 'Safety by Design', 'description' => '24/7 manned receptions, CCTV corridors, RFID pod lockers, and AES-encrypted KYC storage.', 'accent' => 'brass'],
                    ['title' => 'Empathy First', 'description' => 'Flexible check-ins, custom diet meals, and seamless extensions when plans evolve.', 'accent' => 'rose'],
                ],
            ],
            'faqs' => [
                [
                    'category' => 'Booking & Inventory',
                    'q' => 'Does a WhatsApp enquiry confirm my room or hostel bed immediately?',
                    'a' => 'No. A WhatsApp request creates an explicit Enquiry record so our desk can assist you personally. Inventory is only locked when you choose Online Hold / Checkout or when a front-desk agent confirms availability.',
                ],
                [
                    'category' => 'Stay Types',
                    'q' => 'Do you offer both private hotel rooms and individual hostel beds?',
                    'a' => 'Yes. Mukundapur and Ballygunge offer whole private rooms and suites, while Salt Lake Urban Pods offers both individual hostel capsule beds (including Women-Only Sanctuary Pods) and private studio lofts.',
                ],
                [
                    'category' => 'GST & Billing',
                    'q' => 'What GST tax rates and corporate invoice options are provided?',
                    'a' => 'India Hospitality GST slabs (0% up to ₹1,000, 12% up to ₹7,500, and 18% above ₹7,500) are calculated automatically with intra-state CGST/SGST or inter-state IGST splits. You can add your Company GSTIN for itemized tax invoices.',
                ],
                [
                    'category' => 'Medical Stays',
                    'q' => 'Are medical families near Mukundapur hospitals supported for stay extensions?',
                    'a' => 'Yes. Front desk can extend stays seamlessly subject to real-time availability, and lift-accessible or ground-floor suites are prioritized alongside home-style diet meals upon request.',
                ],
                [
                    'category' => 'Hostel & Pods',
                    'q' => 'How are Women-Only Sanctuary Pods enforced and secured?',
                    'a' => 'Gender policy rules are validated both during online pod selection and at physical check-in. Access to the Women-Only wing is keycard-restricted with individual RFID luggage lockers inside the room.',
                ],
                [
                    'category' => 'Payments & Refunds',
                    'q' => 'Which payment methods are accepted online and at the front desk?',
                    'a' => 'You can settle folios via UPI QR, credit/debit cards, net banking, bank transfer (NEFT/IMPS), or front-desk cash. Split payments across multiple tenders automatically generate unified receipts.',
                ],
                [
                    'category' => 'Transfers',
                    'q' => 'Can I move between Mukundapur, Salt Lake, and Ballygunge mid-trip?',
                    'a' => 'Yes! Because all three sanctuaries run on one unified ledger, our desk can perform a clean cross-property transfer carrying your verified guest profile and folio continuity.',
                ],
                [
                    'category' => 'Connectivity',
                    'q' => 'Is the Wi-Fi fast enough for remote tech work and video calls?',
                    'a' => 'Every HCN property is wired with 300 Mbps dual-ISP enterprise fiber, backup UPS power, and dedicated acoustic work nooks so Zoom calls and deployments never drop.',
                ],
            ],
            'policies' => [
                'cancellation' => [
                    'subtitle' => 'Fair, transparent hold expiries, cancellation notice windows, and credit-note issuance.',
                    'paragraphs' => [
                        'Standard Flexible Stays: Complimentary cancellation up to 24 hours prior to property check-in time (13:00 IST). Cancellations inside 24 hours incur the configured policy tariff displayed prior to checkout.',
                        'Temporary Online Holds: Unpaid online holds automatically release after 30 minutes (or 45 minutes at Heritage Residency Ballygunge), returning units cleanly to live inventory.',
                        'Refunds & Credit Notes: Eligible refunds are processed back to the original payment method or settled via official GST Credit Notes within 3–5 working days.',
                    ],
                ],
                'privacy' => [
                    'subtitle' => 'Encryption at rest, masked front-desk views, and explicit WhatsApp & Email communication consent.',
                    'paragraphs' => [
                        'Guest Identity Document Protection: Required government ID scans collected at check-in are encrypted at rest inside private non-public storage, masked in everyday desk views, and strictly access-audited.',
                        'Explicit Communication Consent: WhatsApp updates and promotional emails are governed by per-guest consent flags stored in our CRM ledger.',
                        'Zero Raw Card Storage: Hosted gateway transactions tokenize payment instruments cleanly and verify webhook signatures with HMAC-SHA256.',
                    ],
                ],
                'terms' => [
                    'subtitle' => 'Check-in registration guidelines, quiet hours, and property-specific conduct.',
                    'paragraphs' => [
                        'Check-In & Registration: Valid government photo identification (Aadhaar, Passport, Driving License, or Voter ID) is mandatory for every adult guest at check-in under Indian hospitality regulations.',
                        'Check-In / Check-Out Timings: Standard check-in opens at 13:00 IST (14:00 IST at Ballygunge) and check-out closes at 11:00 IST. Early check-in and late check-out are accommodated subject to live readiness.',
                        'Sanctuary Quiet Hours: To respect convalescing guests and resting travelers, quiet hours are observed across corridors and pod bays between 22:30 and 07:00 IST.',
                    ],
                ],
                'accessibility' => [
                    'subtitle' => 'Inclusive digital booking and physical property mobility across Kolkata.',
                    'paragraphs' => [
                        'Digital Accessibility: Our public website and booking engine adhere to semantic HTML landmarks, keyboard navigation, high-contrast typography, and reduced-motion preferences.',
                        'Physical Mobility: HCN Mukundapur provides elevator access to every floor, ramp entryways, and wheelchair-friendly ground suites equipped with support rails upon advance request.',
                    ],
                ],
            ],
            'seo_global' => [
                'site_name' => 'HCN Hospitality Collection',
                'title_separator' => '|',
                'title_suffix' => 'HCN Hospitality Kolkata',
                'default_meta_description' => 'Book luxury guest houses in Mukundapur, architectural hostel capsule pods in Salt Lake Sector V, and boutique heritage suites in Ballygunge Kolkata with live availability & GST invoices.',
                'default_keywords' => 'HCN Guest House Kolkata, Mukundapur hotel near Medica, Salt Lake Sector V hostel pods, Ballygunge boutique hotel, Kolkata luxury guest house',
                'default_og_image' => '/images/hospitality/hero-sanctuary.svg',
                'twitter_site' => '@hcnhospitality',
                'default_robots' => 'index, follow',
                'google_site_verification' => '',
                'bing_site_verification' => '',
                'google_analytics_id' => '',
                'enable_json_ld' => true,
                'organization_schema_type' => 'LodgingBusiness',
                'price_range' => '₹899 - ₹8,900',
                'robots_custom_rules' => '',
                'enable_custom_scripts' => true,
                'head_custom_scripts' => '',
                'body_start_scripts' => '',
                'footer_custom_scripts' => '',
            ],
        ];
    }

    public function getSection(string $key, ?int $organizationId = null): array
    {
        $defaults = $this->defaults();
        $base = $defaults[$key] ?? [];

        if (! Schema::hasTable('cms_settings')) {
            return $base;
        }

        $orgId = $organizationId ?? Organization::query()->value('id');
        if (! $orgId) {
            return $base;
        }

        $row = CmsSetting::query()
            ->where('organization_id', $orgId)
            ->where('section_key', $key)
            ->first();

        if (! $row || ! is_array($row->content_json) || empty($row->content_json)) {
            return $base;
        }

        // Sequential list sections (marquee, stats, pillars, experiences, faqs) are replaced cleanly when stored
        if (array_is_list($base) && array_is_list($row->content_json)) {
            return $row->content_json;
        }

        return $this->mergeAssociativePreservingLists($base, $row->content_json);
    }

    public function getAll(?int $organizationId = null): array
    {
        $defaults = $this->defaults();
        $result = $defaults;

        if (! Schema::hasTable('cms_settings')) {
            return $result;
        }

        $orgId = $organizationId ?? Organization::query()->value('id');
        if (! $orgId) {
            return $result;
        }

        $rows = CmsSetting::query()->where('organization_id', $orgId)->get();
        foreach ($rows as $row) {
            if (! is_array($row->content_json) || empty($row->content_json)) {
                continue;
            }
            $base = $defaults[$row->section_key] ?? [];
            if (array_is_list($base) && array_is_list($row->content_json)) {
                $result[$row->section_key] = $row->content_json;
            } else {
                $result[$row->section_key] = $this->mergeAssociativePreservingLists($base, $row->content_json);
            }
        }

        return $result;
    }

    public function saveSection(string $key, array $content, ?int $organizationId = null, ?int $userId = null): CmsSetting
    {
        $orgId = $organizationId ?? Organization::query()->value('id');

        return CmsSetting::query()->updateOrCreate(
            ['organization_id' => $orgId, 'section_key' => $key],
            ['content_json' => $content, 'updated_by_user_id' => $userId]
        );
    }

    public function seedDefaultsForOrganization(int $organizationId): void
    {
        foreach ($this->defaults() as $key => $content) {
            CmsSetting::query()->firstOrCreate(
                ['organization_id' => $organizationId, 'section_key' => $key],
                ['content_json' => $content]
            );
        }
    }

    private function mergeAssociativePreservingLists(array $base, array $override): array
    {
        $merged = $base;
        foreach ($override as $k => $val) {
            if (is_array($val) && isset($merged[$k]) && is_array($merged[$k]) && ! array_is_list($val) && ! array_is_list($merged[$k])) {
                $merged[$k] = $this->mergeAssociativePreservingLists($merged[$k], $val);
            } else {
                $merged[$k] = $val;
            }
        }

        return $merged;
    }
}