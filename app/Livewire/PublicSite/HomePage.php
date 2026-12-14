<?php

namespace App\Livewire\PublicSite;

use App\Models\Coupon;
use App\Models\Property;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\AvailabilityService;
use App\Services\CmsContentService;
use App\Services\ModuleManagerService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('HCN Hospitality Collection | Luxury Properties, Suites & Boutique Hostels in Kolkata')]
class HomePage extends Component
{
    public string $searchProperty = '';

    public string $searchKeyword = '';

    public string $stayMode = 'all'; // all | room | bed

    public string $checkIn = '';

    public string $checkOut = '';

    public int $adults = 2;

    public int $children = 0;

    public string $collectionFilter = 'all'; // all | guest_house | hotel | hostel

    public int $activeShowcaseIndex = 0;

    public int $activeShowcaseImageIndex = 0;

    public ?int $openFaqIndex = 0;

    public bool $promoCopied = false;

    public function selectPropertyOption(string $slug, string $label = ''): void
    {
        $this->searchProperty = $slug;
        $this->searchKeyword = $slug === '' ? '' : $label;
    }

    public function clearPropertySearch(): void
    {
        $this->searchProperty = '';
        $this->searchKeyword = '';
        $this->collectionFilter = 'all';
    }

    public function setShowcase(int $index): void
    {
        $this->activeShowcaseIndex = max(0, $index);
        $this->activeShowcaseImageIndex = 0;
    }

    public function setShowcaseImage(int $imgIndex): void
    {
        $this->activeShowcaseImageIndex = max(0, $imgIndex);
    }

    public function nextShowcase(int $count): void
    {
        if ($count > 0) {
            $this->activeShowcaseIndex = ($this->activeShowcaseIndex + 1) % $count;
            $this->activeShowcaseImageIndex = 0;
        }
    }

    public function prevShowcase(int $count): void
    {
        if ($count > 0) {
            $this->activeShowcaseIndex = ($this->activeShowcaseIndex - 1 + $count) % $count;
            $this->activeShowcaseImageIndex = 0;
        }
    }

    public function toggleFaq(int $index): void
    {
        $this->openFaqIndex = $this->openFaqIndex === $index ? null : $index;
    }

    public function copyPromoCode(): void
    {
        $this->promoCopied = true;
    }

    public function mount(): void
    {
        $this->checkIn = now()->addDays(2)->toDateString();
        $this->checkOut = now()->addDays(4)->toDateString();
    }

    public function searchAvailability(): void
    {
        $params = array_filter([
            'check_in' => $this->checkIn,
            'check_out' => $this->checkOut,
            'adults' => $this->adults,
            'children' => $this->children,
            'mode' => $this->stayMode === 'all' ? '' : $this->stayMode,
            'q' => trim($this->searchKeyword),
        ], fn ($v) => $v !== '' && $v !== null);

        if ($this->searchProperty !== '') {
            $params['property'] = $this->searchProperty;
            $this->redirectRoute('book', $params, navigate: true);

            return;
        }

        $this->redirectRoute('properties.index', $params, navigate: true);
    }

    public function render(
        AvailabilityService $availability,
        CmsContentService $cms,
        ModuleManagerService $modules
    ) {
        $checkInCarbon = Carbon::parse($this->checkIn ?: now()->addDays(2));
        $checkOutCarbon = Carbon::parse($this->checkOut ?: now()->addDays(4));
        if ($checkOutCarbon->lte($checkInCarbon)) {
            $checkOutCarbon = $checkInCarbon->copy()->addDay();
        }

        $baseProperties = Property::query()
            ->active()
            ->with([
                'amenities',
                'roomTypes' => fn ($q) => $q->where('is_active', true)->orderBy('base_rate'),
                'rooms' => fn ($q) => $q->select(['id', 'property_id', 'room_type_id', 'room_number', 'images_json'])->limit(12),
            ])
            ->when($this->collectionFilter !== 'all', fn ($q) => $q->where('type', $this->collectionFilter))
            ->orderByDesc('is_featured')
            ->get()
            ->map(function (Property $property) use ($availability, $checkInCarbon, $checkOutCarbon) {
                $availSummary = $availability->searchPropertyAvailability($property, $checkInCarbon, $checkOutCarbon, $this->adults, $this->children);
                $property->setAttribute('live_available_units', $availSummary->sum('available_count'));
                $property->setAttribute('starting_rate', $property->roomTypes->min('base_rate') ?? 0);

                return $property;
            });

        $needle = mb_strtolower(trim($this->searchKeyword));
        $showingFallbackExisting = false;

        if ($this->searchProperty !== '') {
            $matchedProperties = $baseProperties->filter(fn (Property $p) => $p->slug === $this->searchProperty)->values();
            if ($matchedProperties->isEmpty()) {
                $matchedProperties = $baseProperties;
                $showingFallbackExisting = true;
            }
        } elseif ($needle !== '') {
            $matchedProperties = $baseProperties->filter(function (Property $p) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [
                    $p->name,
                    $p->area,
                    $p->city,
                    $p->short_summary,
                    $p->type?->label() ?? '',
                    $p->amenities->pluck('name')->implode(' '),
                    $p->roomTypes->pluck('name')->implode(' '),
                ]));

                return str_contains($haystack, $needle);
            })->values();

            // If no exact match, keep showing existing properties so UI never looks empty
            if ($matchedProperties->isEmpty()) {
                $matchedProperties = $baseProperties;
                $showingFallbackExisting = true;
            }
        } else {
            $matchedProperties = $baseProperties;
        }

        $relatedRoomMatches = collect();
        if ($needle !== '' || $this->searchProperty !== '') {
            $relatedRoomMatches = RoomType::query()
                ->with('property:id,name,slug,area,hero_image')
                ->where('is_active', true)
                ->whereHas('property', fn ($q) => $q->where('status', 'active'))
                ->when($this->searchProperty !== '', fn ($q) => $q->whereHas('property', fn ($pq) => $pq->where('slug', $this->searchProperty)))
                ->when($this->searchProperty === '' && $needle !== '', function ($q) use ($needle) {
                    $q->where(function ($sub) use ($needle) {
                        $sub->where('name', 'like', "%{$needle}%")
                            ->orWhere('short_description', 'like', "%{$needle}%")
                            ->orWhereHas('property', fn ($pq) => $pq->where('name', 'like', "%{$needle}%")->orWhere('area', 'like', "%{$needle}%"));
                    });
                })
                ->orderBy('base_rate')
                ->limit(4)
                ->get();
        }

        $featuredCategories = RoomType::query()
            ->with([
                'property',
                'rooms' => fn ($q) => $q->select(['id', 'property_id', 'room_type_id', 'room_number', 'images_json'])->limit(6),
            ])
            ->where('is_active', true)
            ->whereHas('property', fn ($q) => $q->where('status', 'active'))
            ->orderByDesc('is_featured')
            ->orderBy('base_rate')
            ->limit(6)
            ->get();

        $featuredUnits = Room::query()
            ->with([
                'property:id,name,slug,area,hero_image,gallery_json',
                'roomType:id,name,slug,base_rate,images_json',
            ])
            ->whereHas('property', fn ($q) => $q->where('status', 'active'))
            ->latest('id')
            ->limit(8)
            ->get();

        $reviews = Review::query()
            ->with('property:id,name,slug,area,hero_image,gallery_json')
            ->where('is_published', true)
            ->orderByDesc('rating')
            ->latest()
            ->limit(18)
            ->get();

        $coupons = Coupon::query()
            ->with('property:id,name,slug,code,hero_image,gallery_json')
            ->where('is_active', true)
            ->where('is_public', true)
            ->orderByDesc('discount_value')
            ->limit(12)
            ->get();

        $cmsAll = $cms->getAll();
        $diningModuleActive = $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES);
        $diningService = $diningModuleActive ? $modules->diningService() : null;
        $diningCatalog = $diningService ? $diningService->publicCatalogPayload() : ['menu_items' => collect(), 'activities' => collect()];
        $gmbService = $modules->isActive(ModuleManagerService::MODULE_GOOGLE_REVIEWS) ? $modules->googleReviewsService() : null;
        $gmbShowcase = $gmbService ? $gmbService->publicShowcaseData(null, null, 6) : ['enabled' => false, 'summary' => null, 'reviews' => []];
        $seoBlogActive = $modules->isActive(ModuleManagerService::MODULE_SEO_BLOG);
        $seoBlogService = $seoBlogActive ? $modules->seoBlogService() : null;
        $featuredBlogPosts = $seoBlogService ? $seoBlogService->publicPostsPayload(null, null, 3) : [];

        $sectionVisuals = [
            'hero_thumbs' => [
                '/images/hospitality/hero-sanctuary.svg',
                '/images/hospitality/rooftop-infinity-pool.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
                '/images/hospitality/mukundapur-suite.svg',
            ],
            'stats' => [
                '/images/hospitality/mukundapur-suite.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
                '/images/hospitality/concierge-welcome.svg',
                '/images/hospitality/rooftop-infinity-pool.svg',
            ],
            'pillars' => [
                '/images/hospitality/concierge-welcome.svg',
                '/images/hospitality/mukundapur-suite.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
                '/images/hospitality/culinary-thali-art.svg',
                '/images/hospitality/rooftop-infinity-pool.svg',
                '/images/hospitality/hero-sanctuary.svg',
            ],
            'experiences' => [
                '/images/hospitality/mukundapur-suite.svg',
                '/images/hospitality/hero-sanctuary.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
                '/images/hospitality/culinary-thali-art.svg',
            ],
            'craft_steps' => [
                '/images/hospitality/concierge-welcome.svg',
                '/images/hospitality/mukundapur-suite.svg',
                '/images/hospitality/culinary-thali-art.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
            ],
            'dining_dishes' => [
                '/images/hospitality/culinary-thali-art.svg',
                '/images/hospitality/rooftop-infinity-pool.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
                '/images/hospitality/concierge-welcome.svg',
            ],
            'activities' => [
                '/images/hospitality/rooftop-infinity-pool.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
                '/images/hospitality/culinary-thali-art.svg',
            ],
            'coupons' => [
                '/images/hospitality/hero-sanctuary.svg',
                '/images/hospitality/rooftop-infinity-pool.svg',
                '/images/hospitality/kolkata-heritage-lounge.svg',
            ],
        ];

        return view('livewire.public-site.home-page', [
            'properties' => $matchedProperties,
            'showingFallbackExisting' => $showingFallbackExisting,
            'relatedRoomMatches' => $relatedRoomMatches,
            'allActiveProperties' => Property::query()->active()->orderBy('name')->get(['id', 'name', 'slug', 'area', 'hero_image', 'type']),
            'featuredCategories' => $featuredCategories,
            'featuredUnits' => $featuredUnits,
            'reviews' => $reviews,
            'coupons' => $coupons,
            'diningModuleActive' => $diningModuleActive,
            'featuredMenuItems' => collect($diningCatalog['menu_items'] ?? [])->take(4)->values(),
            'featuredActivities' => collect($diningCatalog['activities'] ?? [])->take(3)->values(),
            'gmbShowcase' => $gmbShowcase,
            'seoBlogActive' => $seoBlogActive,
            'featuredBlogPosts' => $featuredBlogPosts,
            'sectionVisuals' => $sectionVisuals,
            'cmsHero' => $cmsAll['home_hero'] ?? [],
            'cmsMarquee' => $cmsAll['home_marquee'] ?? [],
            'cmsStats' => $cmsAll['home_stats'] ?? [],
            'cmsPillars' => $cmsAll['home_pillars'] ?? [],
            'cmsExperiences' => $cmsAll['home_experiences'] ?? [],
            'cmsCraft' => $cmsAll['home_craft'] ?? [],
            'cmsFaqs' => array_slice($cmsAll['faqs'] ?? [], 0, 6),
        ]);
    }
}
