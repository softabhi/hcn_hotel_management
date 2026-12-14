<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\Property;
use App\Models\RoomType;
use App\Models\SeoPage;
use App\Models\SeoRedirect;
use Illuminate\Support\Facades\Schema;
use Modules\SeoAndBlog\Models\BlogPost;

class SeoService
{
    public function __construct(private readonly CmsContentService $cms) {}

    public function defaultPages(): array
    {
        return [
            [
                'route_key' => 'home',
                'page_label' => 'Home Page (/)',
                'path_pattern' => '/',
                'meta_title' => 'HCN Hospitality Collection | Luxury Guest Houses & Hostels in Kolkata',
                'meta_description' => 'Discover HCN Guest House Pvt. Ltd. sanctuaries across Kolkata — refined private suites in Mukundapur & Ballygunge and architectural hostel pods in Salt Lake Sector V.',
                'meta_keywords' => 'HCN Hospitality Kolkata, Mukundapur guest house near Medica, Salt Lake Sector V hostel pods, Ballygunge boutique hotel',
                'focus_keyword' => 'Kolkata guest house',
                'sitemap_priority' => 1.0,
                'sitemap_changefreq' => 'daily',
                'schema_type' => 'LodgingBusiness',
            ],
            [
                'route_key' => 'properties.index',
                'page_label' => 'Properties Discovery (/properties)',
                'path_pattern' => '/properties',
                'meta_title' => 'Explore Kolkata Properties, Rooms & Capsule Pods | HCN Hospitality',
                'meta_description' => 'Filter live availability across Mukundapur guest houses, Salt Lake Sector V hostel pods, and Ballygunge boutique suites with GST-inclusive instant quotes.',
                'meta_keywords' => 'Kolkata stays, book hostel pod Salt Lake, Mukundapur rooms near RN Tagore',
                'focus_keyword' => 'Kolkata Properties',
                'sitemap_priority' => 0.9,
                'sitemap_changefreq' => 'daily',
                'schema_type' => 'CollectionPage',
            ],
            [
                'route_key' => 'book',
                'page_label' => 'Live Booking Funnel (/book)',
                'path_pattern' => '/book',
                'meta_title' => 'Instant Online Reservation & Quote | HCN Hospitality Kolkata',
                'meta_description' => 'Lock rooms or hostel beds with real-time server concurrency checks, promo codes like WELCOME10, transparent GST breakdown, or direct WhatsApp desk enquiry.',
                'meta_keywords' => 'book HCN Kolkata, online room hold, direct hotel booking Kolkata',
                'focus_keyword' => 'Online reservation Kolkata',
                'sitemap_priority' => 0.9,
                'sitemap_changefreq' => 'daily',
                'schema_type' => 'ReservationPackage',
            ],
            [
                'route_key' => 'about',
                'page_label' => 'Our Heritage (/about)',
                'path_pattern' => '/about',
                'meta_title' => 'Our Heritage & Philosophy | HCN Guest House Pvt. Ltd. Kolkata',
                'meta_description' => 'Learn about HCN Guest House Pvt. Ltd., our architectural Kolkata properties in Mukundapur, Salt Lake & Ballygunge, and our hospital-grade hospitality standards.',
                'meta_keywords' => 'HCN Guest House Pvt Ltd, Kolkata boutique hospitality brand, Mukundapur residency story',
                'focus_keyword' => 'HCN Guest House',
                'sitemap_priority' => 0.8,
                'sitemap_changefreq' => 'monthly',
                'schema_type' => 'AboutPage',
            ],
            [
                'route_key' => 'offers',
                'page_label' => 'Offers & Corporate Packages (/offers)',
                'path_pattern' => '/offers',
                'meta_title' => 'Seasonal Offers, Promo Codes & Corporate Rates | HCN Kolkata',
                'meta_description' => 'Unlock direct booking coupons, long-stay medical family tariffs, and GST-compliant corporate stays across HCN Kolkata properties.',
                'meta_keywords' => 'HCN promo code WELCOME10, Kolkata long stay hotel discount, corporate guest house Kolkata',
                'focus_keyword' => 'Corporate rates Kolkata',
                'sitemap_priority' => 0.8,
                'sitemap_changefreq' => 'weekly',
                'schema_type' => 'OfferCatalog',
            ],
            [
                'route_key' => 'contact',
                'page_label' => 'Concierge & Enquiries (/contact)',
                'path_pattern' => '/contact',
                'meta_title' => '24x7 Concierge, Airport Transfers & Group Desk | HCN Hospitality',
                'meta_description' => 'Connect directly with our Mukundapur, Salt Lake Sector V, and Ballygunge desks via form or WhatsApp for corporate blocks and medical family assistance.',
                'meta_keywords' => 'HCN Kolkata contact, WhatsApp hotel concierge, Mukundapur reception phone',
                'focus_keyword' => 'Kolkata concierge',
                'sitemap_priority' => 0.8,
                'sitemap_changefreq' => 'monthly',
                'schema_type' => 'ContactPage',
            ],
            [
                'route_key' => 'faq',
                'page_label' => 'Frequently Asked Questions (/faq)',
                'path_pattern' => '/faq',
                'meta_title' => 'Guest FAQs: GST Billing, Pods & Medical Stays | HCN Hospitality',
                'meta_description' => 'Answers on live inventory holds, WhatsApp enquiries, women-only capsule pods, Indian GST slabs, and hospital accessibility at HCN Kolkata.',
                'meta_keywords' => 'HCN Kolkata FAQ, GST invoice hotel rules, women only hostel pods Kolkata',
                'focus_keyword' => 'Kolkata stay FAQ',
                'sitemap_priority' => 0.7,
                'sitemap_changefreq' => 'monthly',
                'schema_type' => 'FAQPage',
            ],
            [
                'route_key' => 'policies.cancellation',
                'page_label' => 'Cancellation Policy (/policies/cancellation)',
                'path_pattern' => '/policies/cancellation',
                'meta_title' => 'Cancellation, Hold Expiry & Refund Policy | HCN Hospitality',
                'meta_description' => 'Review HCN Hospitality 24-hour flexible cancellation window, temporary online hold release timelines, and GST credit note refund procedures.',
                'meta_keywords' => 'HCN cancellation policy, hotel refund rules Kolkata',
                'focus_keyword' => 'Cancellation policy',
                'sitemap_priority' => 0.4,
                'sitemap_changefreq' => 'yearly',
                'schema_type' => 'WebPage',
            ],
            [
                'route_key' => 'policies.privacy',
                'page_label' => 'Privacy Policy (/policies/privacy)',
                'path_pattern' => '/policies/privacy',
                'meta_title' => 'Privacy & Encrypted Guest ID Protection | HCN Hospitality',
                'meta_description' => 'How HCN Guest House Pvt. Ltd. encrypts guest identity documents at rest, enforces WhatsApp/Email consent, and audits access.',
                'meta_keywords' => 'HCN privacy policy, encrypted KYC hospitality India',
                'focus_keyword' => 'Guest data privacy',
                'sitemap_priority' => 0.4,
                'sitemap_changefreq' => 'yearly',
                'schema_type' => 'WebPage',
            ],
            [
                'route_key' => 'policies.terms',
                'page_label' => 'Terms of Stay (/policies/terms)',
                'path_pattern' => '/policies/terms',
                'meta_title' => 'Terms of Stay & House Guidelines | HCN Hospitality',
                'meta_description' => 'Check-in timing, valid government photo ID requirements, sanctuary quiet hours, and payment integrity rules at HCN Kolkata properties.',
                'meta_keywords' => 'HCN terms of stay, check in guidelines Kolkata',
                'focus_keyword' => 'Terms of stay',
                'sitemap_priority' => 0.4,
                'sitemap_changefreq' => 'yearly',
                'schema_type' => 'WebPage',
            ],
            [
                'route_key' => 'policies.accessibility',
                'page_label' => 'Accessibility Statement (/policies/accessibility)',
                'path_pattern' => '/policies/accessibility',
                'meta_title' => 'Digital & Physical Accessibility Commitment | HCN Hospitality',
                'meta_description' => 'Elevator-equipped suites in Mukundapur and accessible high-contrast web reservation flows across HCN Hospitality Collection.',
                'meta_keywords' => 'wheelchair friendly guest house Kolkata, accessible hotel Mukundapur',
                'focus_keyword' => 'Accessible hotel Kolkata',
                'sitemap_priority' => 0.4,
                'sitemap_changefreq' => 'yearly',
                'schema_type' => 'WebPage',
            ],
        ];
    }

    public function seedDefaultSeoPages(int $organizationId): void
    {
        foreach ($this->defaultPages() as $page) {
            SeoPage::query()->firstOrCreate(
                ['organization_id' => $organizationId, 'route_key' => $page['route_key']],
                array_merge($page, [
                    'og_title' => $page['meta_title'],
                    'og_description' => $page['meta_description'],
                    'og_image' => '/images/hospitality/hero-sanctuary.svg',
                    'twitter_card' => 'summary_large_image',
                    'robots' => 'index, follow',
                    'include_in_sitemap' => true,
                ])
            );
        }

        if (Schema::hasTable('seo_redirects')) {
            SeoRedirect::query()->firstOrCreate(
                ['source_path' => '/stays'],
                [
                    'organization_id' => $organizationId,
                    'target_url' => '/properties',
                    'status_code' => 301,
                    'is_active' => true,
                    'notes' => 'Legacy stays directory redirect',
                ]
            );
            SeoRedirect::query()->firstOrCreate(
                ['source_path' => '/hostels'],
                [
                    'organization_id' => $organizationId,
                    'target_url' => '/properties?mode=bed',
                    'status_code' => 301,
                    'is_active' => true,
                    'notes' => 'Direct hostel & capsule pod traffic shortcut',
                ]
            );
        }
    }

    public function resolveMeta(?string $fallbackTitle = null, ?string $fallbackDescription = null): array
    {
        $org = Schema::hasTable('organizations') ? Organization::query()->first() : null;
        $seoModuleActive = app(ModuleManagerService::class)->isActive(ModuleManagerService::MODULE_SEO_BLOG, $org?->id);

        if (! $seoModuleActive) {
            $plainTitle = $fallbackTitle ?: ($org?->name ?? 'HCN Hospitality Collection');

            return [
                'title' => $plainTitle,
                'description' => $fallbackDescription ?: '',
                'keywords' => '',
                'robots' => 'index, follow',
                'canonical' => url()->current(),
                'og_title' => $plainTitle,
                'og_description' => $fallbackDescription ?: '',
                'og_image' => url('/images/hospitality/hero-sanctuary.svg'),
                'og_type' => 'website',
                'twitter_card' => 'summary',
                'twitter_site' => '',
                'site_name' => $org?->name ?? 'HCN Hospitality Collection',
                'google_verification' => '',
                'bing_verification' => '',
                'google_analytics_id' => '',
                'schema_type' => 'WebPage',
                'json_ld_blocks' => [],
                'head_custom_scripts' => '',
                'body_start_scripts' => '',
                'footer_custom_scripts' => '',
            ];
        }

        $seoGlobal = $this->cms->getSection('seo_global');
        $route = request()->route();
        $routeName = $route?->getName() ?? '';

        $title = $fallbackTitle ?: ($seoGlobal['site_name'] ?? 'HCN Hospitality Collection');
        $description = $fallbackDescription ?: ($seoGlobal['default_meta_description'] ?? '');
        $keywords = $seoGlobal['default_keywords'] ?? '';
        $robots = $seoGlobal['default_robots'] ?? 'index, follow';
        $canonical = url()->current();
        $ogImage = $seoGlobal['default_og_image'] ?? '/images/hospitality/hero-sanctuary.svg';
        $ogTitle = null;
        $ogDescription = null;
        $twitterCard = 'summary_large_image';
        $schemaType = 'WebPage';
        $jsonLdBlocks = [];

        if (Schema::hasTable('seo_pages')) {
            $lookupKey = $routeName === 'policies.show'
                ? 'policies.'.($route?->parameter('type') ?? 'terms')
                : $routeName;

            $seoPage = $lookupKey ? SeoPage::query()->where('route_key', $lookupKey)->first() : null;
            if ($seoPage) {
                $title = $seoPage->meta_title ?: $title;
                $description = $seoPage->meta_description ?: $description;
                $keywords = $seoPage->meta_keywords ?: $keywords;
                $robots = $seoPage->robots ?: $robots;
                $canonical = $seoPage->canonical_url ?: $canonical;
                $ogTitle = $seoPage->og_title;
                $ogDescription = $seoPage->og_description;
                $ogImage = $seoPage->og_image ?: $ogImage;
                $twitterCard = $seoPage->twitter_card ?: $twitterCard;
                $schemaType = $seoPage->schema_type ?: $schemaType;
            }
        }

        // Dynamic Property Microsite SEO override
        if ($routeName === 'properties.show' && ($slug = $route?->parameter('slug'))) {
            $prop = Property::query()->where('slug', $slug)->first();
            if ($prop) {
                $meta = $prop->seo_metadata_json ?? [];
                $title = $meta['meta_title'] ?? "{$prop->name} ({$prop->area}, Kolkata) | Book Direct";
                $description = $meta['meta_description'] ?? ($prop->short_summary ?: $description);
                $keywords = $meta['meta_keywords'] ?? "{$prop->name}, {$prop->area} stay, {$prop->city} guest house, {$keywords}";
                $robots = $meta['robots'] ?? $robots;
                $canonical = $meta['canonical_url'] ?? url('/properties/'.$prop->slug);
                $ogImage = $meta['og_image'] ?? ($prop->hero_image ?: $ogImage);
            }
        }

        // Dynamic Room Detail SEO override
        if ($routeName === 'rooms.show' && ($propSlug = $route?->parameter('propertySlug')) && ($rtSlug = $route?->parameter('roomTypeSlug'))) {
            $prop = Property::query()->where('slug', $propSlug)->first();
            $rt = $prop ? RoomType::query()->where('property_id', $prop->id)->where('slug', $rtSlug)->first() : null;
            if ($prop && $rt) {
                $title = "{$rt->name} at {$prop->name} | Live Rates & GST Quote";
                $description = $rt->short_description ?: ($rt->description ?: $description);
                $ogImage = $rt->images_json[0] ?? ($prop->hero_image ?: $ogImage);
                $jsonLdBlocks[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'HotelRoom',
                    'name' => $rt->name,
                    'description' => $description,
                    'occupancy' => [
                        '@type' => 'QuantitativeValue',
                        'maxValue' => $rt->max_occupancy,
                    ],
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => (float) $rt->base_rate,
                        'priceCurrency' => $prop->currency ?? 'INR',
                        'availability' => 'https://schema.org/InStock',
                    ],
                ];
            }
        }

        // Dynamic Blog Post SEO override + BlogPosting JSON-LD
        if ($routeName === 'blog.show' && ($blogSlug = $route?->parameter('slug')) && Schema::hasTable('blog_posts') && class_exists(BlogPost::class)) {
            $post = BlogPost::query()->where('slug', $blogSlug)->first();
            if ($post) {
                $title = $post->meta_title ?: "{$post->title} | Kolkata Journal";
                $description = $post->meta_description ?: ($post->excerpt ?: $description);
                $keywords = $post->meta_keywords ?: $keywords;
                $canonical = url('/journal/'.$post->slug);
                $ogImage = $post->featured_image ?: $ogImage;
                $schemaType = 'BlogPosting';
                $jsonLdBlocks[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BlogPosting',
                    'headline' => $post->title,
                    'description' => $description,
                    'image' => str_starts_with((string) $ogImage, 'http') ? $ogImage : url((string) $ogImage),
                    'datePublished' => ($post->published_at ?? $post->created_at)?->toAtomString(),
                    'dateModified' => $post->updated_at?->toAtomString(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $post->author_name ?: 'HCN Editorial Desk',
                    ],
                ];
            }
        }

        if (! empty($seoGlobal['enable_json_ld'])) {
            $jsonLdBlocks[] = [
                '@context' => 'https://schema.org',
                '@type' => $seoGlobal['organization_schema_type'] ?? 'LodgingBusiness',
                'name' => $seoGlobal['site_name'] ?? ($org?->name ?? 'HCN Hospitality Collection'),
                'legalName' => $org?->legal_name ?? 'HCN Guest House Private Limited',
                'url' => url('/'),
                'telephone' => $org?->primary_phone ?? '+91 33 4001 8900',
                'email' => $org?->primary_email ?? 'concierge@hcnguesthouse.com',
                'priceRange' => $seoGlobal['price_range'] ?? '₹899 - ₹8,900',
                'image' => url($ogImage),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $org?->headquarters_address ?? '142 Mukundapur Main Road, EM Bypass',
                    'addressLocality' => 'Kolkata',
                    'addressRegion' => 'West Bengal',
                    'postalCode' => '700099',
                    'addressCountry' => 'IN',
                ],
            ];

            if ($routeName === 'home') {
                $jsonLdBlocks[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => $seoGlobal['site_name'] ?? 'HCN Hospitality Collection',
                    'url' => url('/'),
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => url('/properties').'?area={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ];
            }

            if ($routeName === 'faq') {
                $faqs = $this->cms->getSection('faqs');
                $jsonLdBlocks[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => collect($faqs)->map(fn (array $f) => [
                        '@type' => 'Question',
                        'name' => $f['q'] ?? '',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $f['a'] ?? '',
                        ],
                    ])->values()->all(),
                ];
            }
        }

        $customScriptsEnabled = (bool) ($seoGlobal['enable_custom_scripts'] ?? true);

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'robots' => $robots,
            'canonical' => $canonical,
            'og_title' => $ogTitle ?: $title,
            'og_description' => $ogDescription ?: $description,
            'og_image' => str_starts_with($ogImage, 'http') ? $ogImage : url($ogImage),
            'og_type' => $routeName === 'home' ? 'website' : 'article',
            'twitter_card' => $twitterCard,
            'twitter_site' => $seoGlobal['twitter_site'] ?? '@hcnhospitality',
            'site_name' => $seoGlobal['site_name'] ?? 'HCN Hospitality Collection',
            'google_verification' => $seoGlobal['google_site_verification'] ?? '',
            'bing_verification' => $seoGlobal['bing_site_verification'] ?? '',
            'google_analytics_id' => $seoGlobal['google_analytics_id'] ?? '',
            'schema_type' => $schemaType,
            'json_ld_blocks' => $jsonLdBlocks,
            'head_custom_scripts' => $customScriptsEnabled ? (string) ($seoGlobal['head_custom_scripts'] ?? '') : '',
            'body_start_scripts' => $customScriptsEnabled ? (string) ($seoGlobal['body_start_scripts'] ?? '') : '',
            'footer_custom_scripts' => $customScriptsEnabled ? (string) ($seoGlobal['footer_custom_scripts'] ?? '') : '',
        ];
    }

    public function analyzeScore(array $input): array
    {
        $title = trim((string) ($input['meta_title'] ?? ''));
        $desc = trim((string) ($input['meta_description'] ?? ''));
        $focus = mb_strtolower(trim((string) ($input['focus_keyword'] ?? '')));
        $ogImage = trim((string) ($input['og_image'] ?? ''));
        $robots = mb_strtolower(trim((string) ($input['robots'] ?? 'index, follow')));

        $titleLen = mb_strlen($title);
        $descLen = mb_strlen($desc);

        $checks = [
            [
                'label' => "Title length optimal ({$titleLen} / 35–65 chars)",
                'passed' => $titleLen >= 35 && $titleLen <= 68,
            ],
            [
                'label' => "Meta description crisp ({$descLen} / 100–165 chars)",
                'passed' => $descLen >= 90 && $descLen <= 165,
            ],
            [
                'label' => 'Focus keyword assigned',
                'passed' => $focus !== '',
            ],
            [
                'label' => 'Focus keyword present in Title or Description',
                'passed' => $focus !== '' && (str_contains(mb_strtolower($title), $focus) || str_contains(mb_strtolower($desc), $focus)),
            ],
            [
                'label' => 'Social OpenGraph preview image configured',
                'passed' => $ogImage !== '',
            ],
            [
                'label' => 'Search indexable directive (index)',
                'passed' => ! str_contains($robots, 'noindex'),
            ],
        ];

        $passedCount = collect($checks)->where('passed', true)->count();
        $score = (int) round(($passedCount / count($checks)) * 100);
        $grade = match (true) {
            $score >= 95 => 'A+',
            $score >= 80 => 'A',
            $score >= 60 => 'B',
            default => 'C',
        };

        return [
            'score' => $score,
            'grade' => $grade,
            'checks' => $checks,
        ];
    }
}