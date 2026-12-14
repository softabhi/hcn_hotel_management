<?php

namespace Modules\SeoAndBlog\Database\Seeders;

use App\Models\Organization;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Modules\SeoAndBlog\Models\BlogCategory;
use Modules\SeoAndBlog\Models\BlogComment;
use Modules\SeoAndBlog\Models\BlogPost;
use Modules\SeoAndBlog\Models\SeoKeywordTracker;
use Modules\SeoAndBlog\Models\SeoPageAudit;
use Modules\SeoAndBlog\Services\SeoAndBlogService;

class SeoAndBlogSeeder extends Seeder
{
    public function run(): void
    {
        $orgId = Organization::query()->value('id');
        $mukProp = Property::query()->where('code', 'HCN-MUK')->first();
        $slkProp = Property::query()->where('code', 'HCN-SLK')->first();
        $balProp = Property::query()->where('code', 'HCN-BALLY')->first();

        $categories = [
            ['slug' => 'kolkata-neighbourhoods', 'name' => 'Kolkata Neighbourhood Guides', 'description' => 'Curated guides to Mukundapur, Ballygunge & Salt Lake Sector V.', 'sort_order' => 1],
            ['slug' => 'culinary-heritage', 'name' => 'Culinary & Bengal Heritage', 'description' => 'Chef notes, Calcutta club classics, and artisanal dining.', 'sort_order' => 2],
            ['slug' => 'medical-corporate-stays', 'name' => 'Medical & Executive Travel', 'description' => 'Stress-free hospital corridor stays and Sector V remote-work tips.', 'sort_order' => 3],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $row = BlogCategory::query()->firstOrCreate(
                ['organization_id' => $orgId, 'slug' => $cat['slug']],
                array_merge($cat, ['organization_id' => $orgId, 'is_active' => true])
            );
            $catMap[$cat['slug']] = $row->id;
        }

        $posts = [
            [
                'slug' => 'calm-family-stays-near-mukundapur-hospital-corridor-kolkata',
                'category_id' => $catMap['medical-corporate-stays'],
                'property_id' => $mukProp?->id,
                'author_name' => 'Editorial Concierge · Mukundapur',
                'title' => 'Designing Calm Recovery Stays Along Kolkata’s Mukundapur Healthcare Corridor',
                'excerpt' => 'How HCN Guest House Mukundapur blends hospital-grade hygiene, 24x7 home-style recovery meals, and serene sunlit suites steps from Medica and RN Tagore.',
                'body_html' => '<p>Families visiting Kolkata’s <strong>Mukundapur healthcare hub</strong> need far more than a standard hotel room—they need quiet reassurance, elevator-accessible suites, flexible check-in hours, and light custom-spiced meals available round the clock.</p><figure><img src="/images/hospitality/wellness-veranda.svg" alt="Sunlit recovery veranda at Mukundapur sanctuary" /><figcaption>Quiet sunlit courtyard veranda and elevator-accessible suites designed for long-stay medical families.</figcaption></figure><h2>Minutes From Leading Superspeciality Hospitals</h2><p>Located just off the EM Bypass, HCN Guest House Mukundapur places families within five minutes of Medica Superspecialty, Rabindranath Tagore International Institute of Cardiac Sciences (RTIICS), and Sankara Nethralaya.</p><h2>24x7 Recovery Dining &amp; Transparent GST Folios</h2><p>Our in-house kitchen prepares low-oil Bengali comfort meals, fresh broths, and herbal infusions delivered straight to your suite, while our front desk provides instant B2B/insurance-ready GST invoices.</p>',
                'thumbnail_image' => '/images/hospitality/mukundapur-suite.svg',
                'featured_image' => '/images/hospitality/mukundapur-suite.svg',
                'featured_image_alt' => 'Sunlit Mukundapur comfort suite near EM Bypass hospitals',
                'inline_images_json' => ['/images/hospitality/wellness-veranda.svg'],
                'tags_json' => ['Mukundapur', 'Medical Travel', 'EM Bypass', 'Family Suites'],
                'focus_keyword' => 'mukundapur guest house',
                'meta_title' => 'Best Family Guest House in Mukundapur Near Medica & RTIICS | HCN Kolkata',
                'meta_description' => 'Discover calm elevator-equipped recovery suites, 24x7 custom meals, and transparent GST billing at HCN Guest House Mukundapur, Kolkata.',
                'seo_score' => 96,
                'reading_minutes' => 4,
                'is_featured' => true,
                'views_count' => 342,
                'likes_count' => 48,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'architectural-hostel-pods-coworking-salt-lake-sector-v',
                'category_id' => $catMap['kolkata-neighbourhoods'],
                'property_id' => $slkProp?->id,
                'author_name' => 'Design & Community Team',
                'title' => 'Inside Sector V’s Architectural Capsule Pods: Built for Founders & Remote Creators',
                'excerpt' => 'Privacy blackout blinds, individual acoustic insulation, gigabit Wi-Fi, and artisanal hostel café platters in the heart of Salt Lake Sector V.',
                'body_html' => '<p>Modern solo travellers and tech founders visiting <strong>Salt Lake Sector V</strong> shouldn’t have to choose between an overpriced business hotel and a noisy backpacker dorm.</p><figure><img src="/images/hospitality/courtyard-dining.svg" alt="Artisanal café lounge at Salt Lake Sector V Pods" /><figcaption>Coworking commons and artisanal hostel café open late for remote engineers and founders.</figcaption></figure><h2>Acoustic Privacy Meets Community Energy</h2><p>Each HCN capsule pod features dedicated reading luminaires, universal power &amp; USB-C docks, biometric locker security, and dedicated women-only wings—paired with a sunlit coworking lounge and late-night café kitchen.</p>',
                'thumbnail_image' => '/images/hospitality/saltlake-pods.svg',
                'featured_image' => '/images/hospitality/saltlake-pods.svg',
                'featured_image_alt' => 'Architectural luxury hostel capsule pods in Salt Lake Sector V Kolkata',
                'inline_images_json' => ['/images/hospitality/courtyard-dining.svg'],
                'tags_json' => ['Salt Lake Sector V', 'Capsule Pods', 'Digital Nomads', 'Coworking'],
                'focus_keyword' => 'salt lake sector v hostel pods',
                'meta_title' => 'Luxury Hostel Capsule Pods in Salt Lake Sector V Kolkata | HCN Pods',
                'meta_description' => 'Book private architectural capsule beds and women-only hostel pods in Salt Lake Sector V with coworking lounges and café dining.',
                'seo_score' => 92,
                'reading_minutes' => 3,
                'is_featured' => true,
                'views_count' => 289,
                'likes_count' => 63,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'ballygunge-heritage-trails-and-calcutta-club-cuisine',
                'category_id' => $catMap['culinary-heritage'],
                'property_id' => $balProp?->id,
                'author_name' => 'Chef Debashis & Ballygunge Desk',
                'title' => 'Ballygunge Evenings: Gondhoraj Coolers, Crumb-Fried Bhetki & Tree-Lined Walks',
                'excerpt' => 'Explore South Kolkata’s most storied residential enclave and taste chef-crafted Calcutta heritage plates served across our dining room and poolside deck.',
                'body_html' => '<p>Tree-lined avenues, art galleries, and timeless bungalows make <strong>Ballygunge</strong> one of India’s most evocative neighbourhoods.</p><figure><img src="/images/hospitality/courtyard-dining.svg" alt="Calcutta heritage dining platter in Ballygunge" /><figcaption>Chef-crafted Calcutta club plates and Gondhoraj lime coolers served on our teak courtyard veranda.</figcaption></figure><h2>From Daab Chingri to Artisanal Gondhoraj Coolers</h2><p>At HCN Heritage Residency Ballygunge, every evening celebrates Bengal’s culinary craft—whether you reserve a table for Kolkata crumb-fried bhetki or order fresh Darjeeling first-flush tea and sandesh straight to your private veranda.</p>',
                'thumbnail_image' => '/images/hospitality/ballygunge-heritage.svg',
                'featured_image' => '/images/hospitality/ballygunge-heritage.svg',
                'featured_image_alt' => 'Ballygunge boutique heritage suite and Calcutta dining platter',
                'inline_images_json' => ['/images/hospitality/courtyard-dining.svg'],
                'tags_json' => ['Ballygunge', 'Calcutta Cuisine', 'Boutique Stay', 'South Kolkata'],
                'focus_keyword' => 'ballygunge boutique stay',
                'meta_title' => 'Ballygunge Boutique Heritage Stay & Calcutta Dining | HCN Hospitality',
                'meta_description' => 'Experience South Kolkata charm at HCN Heritage Residency Ballygunge with veranda suites, poolside lounging, and authentic Calcutta club dining.',
                'seo_score' => 94,
                'reading_minutes' => 4,
                'is_featured' => true,
                'views_count' => 418,
                'likes_count' => 79,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($posts as $pData) {
            $post = BlogPost::query()->updateOrCreate(
                ['slug' => $pData['slug']],
                array_merge($pData, [
                    'organization_id' => $orgId,
                    'status' => 'published',
                    'allow_comments' => true,
                ])
            );

            if ($post->comments()->count() === 0) {
                BlogComment::query()->create([
                    'post_id' => $post->id,
                    'author_name' => 'Dr. Subhajit Chatterjee',
                    'author_email' => 'subhajit.guest@example.com',
                    'rating' => 5,
                    'comment_body' => 'Spot-on guide! Our family stayed 6 nights and the in-room dining + instant desk assistance made everything effortless.',
                    'admin_reply' => 'Warmest thanks Dr. Chatterjee — we are honoured to host your family anytime in Kolkata.',
                    'replied_at' => now(),
                    'status' => 'approved',
                ]);
            }
        }

        $keywords = [
            ['keyword' => 'mukundapur guest house', 'target_url' => '/journal/calm-family-stays-near-mukundapur-hospital-corridor-kolkata', 'search_volume_estimate' => 2400, 'current_rank' => 3, 'previous_rank' => 5, 'best_rank' => 2],
            ['keyword' => 'kolkata guest house', 'target_url' => '/', 'search_volume_estimate' => 5400, 'current_rank' => 5, 'previous_rank' => 7, 'best_rank' => 4],
            ['keyword' => 'salt lake sector v hostel pods', 'target_url' => '/journal/architectural-hostel-pods-coworking-salt-lake-sector-v', 'search_volume_estimate' => 1600, 'current_rank' => 2, 'previous_rank' => 4, 'best_rank' => 2],
            ['keyword' => 'ballygunge boutique hotel', 'target_url' => '/properties/hcn-heritage-residency-ballygunge', 'search_volume_estimate' => 1900, 'current_rank' => 4, 'previous_rank' => 6, 'best_rank' => 3],
        ];

        foreach ($keywords as $kw) {
            SeoKeywordTracker::query()->firstOrCreate(
                ['organization_id' => $orgId, 'keyword' => $kw['keyword']],
                array_merge($kw, [
                    'organization_id' => $orgId,
                    'location_market' => 'Kolkata, IN',
                    'keyword_in_page' => true,
                    'density_percent' => 1.65,
                    'rank_history_json' => [
                        ['date' => now()->subDays(14)->toDateString(), 'rank' => $kw['previous_rank'] + 2],
                        ['date' => now()->subDays(7)->toDateString(), 'rank' => $kw['previous_rank']],
                        ['date' => now()->toDateString(), 'rank' => $kw['current_rank']],
                    ],
                    'last_checked_at' => now(),
                ])
            );
        }

        if (SeoPageAudit::query()->count() === 0) {
            $svc = app(SeoAndBlogService::class);
            $svc->runPageSpeedAudit('/', 'mobile', $orgId);
            $svc->runPageSpeedAudit('/properties', 'desktop', $orgId);
        }
    }
}
