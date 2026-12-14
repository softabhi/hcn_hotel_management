<?php

namespace App\Livewire\PublicSite;

use App\Models\Property;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class PropertyMicrosite extends Component
{
    public Property $property;

    public string $checkIn = '';

    public string $checkOut = '';

    public int $adults = 2;

    public int $children = 0;

    public string $activePhoto = '';

    public function mount(string $slug): void
    {
        $this->property = Property::query()
            ->active()
            ->with(['amenities', 'taxProfile', 'reviews' => fn ($q) => $q->where('is_published', true)->latest()])
            ->where('slug', $slug)
            ->firstOrFail();

        $this->checkIn = request()->query('check_in', now()->addDays(2)->toDateString());
        $this->checkOut = request()->query('check_out', now()->addDays(4)->toDateString());
        $this->adults = max(1, (int) request()->query('adults', 2));
        $this->children = max(0, (int) request()->query('children', 0));
        $this->activePhoto = $this->property->hero_image ?: '/images/hospitality/hero-sanctuary.svg';
    }

    public function selectPhoto(string $url): void
    {
        $this->activePhoto = $url;
    }

    public function render(AvailabilityService $availability, PricingService $pricing)
    {
        $checkInCarbon = Carbon::parse($this->checkIn ?: now()->addDays(2));
        $checkOutCarbon = Carbon::parse($this->checkOut ?: now()->addDays(4));
        if ($checkOutCarbon->lte($checkInCarbon)) {
            $checkOutCarbon = $checkInCarbon->copy()->addDay();
            $this->checkOut = $checkOutCarbon->toDateString();
        }

        $categories = $availability->searchPropertyAvailability(
            $this->property,
            $checkInCarbon,
            $checkOutCarbon,
            $this->adults,
            $this->children
        )->map(function (array $item) use ($checkInCarbon, $checkOutCarbon, $pricing) {
            $quote = $pricing->calculateQuote(
                $this->property,
                $item['room_type'],
                $checkInCarbon,
                $checkOutCarbon,
                1,
                $this->adults,
                $this->children
            );
            $item['quote'] = $quote;

            return $item;
        });

        $seo = $this->property->seo_metadata_json ?? [];
        $title = $seo['title'] ?? "{$this->property->name} | {$this->property->area}, {$this->property->city}";
        $description = $seo['description'] ?? ($this->property->short_summary ?: $this->property->name);

        return view('livewire.public-site.property-microsite', [
            'categories' => $categories,
            'nights' => max(1, $checkInCarbon->diffInDays($checkOutCarbon)),
            'whatsappUrl' => $this->property->whatsappClickToChatUrl("Hello {$this->property->name}, I would like to enquire about availability from {$this->checkIn} to {$this->checkOut} for {$this->adults} guest(s)."),
        ])->layoutData([
            'title' => $title,
            'metaDescription' => $description,
        ]);
    }
}
