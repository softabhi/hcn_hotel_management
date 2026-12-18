<?php

namespace App\Livewire\PublicSite;

use App\Models\Amenity;
use App\Models\Property;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Explore Kolkata Properties & Hostels | Booking Hai')]
class PropertyDiscovery extends Component
{
    #[Url(as: 'area')]
    public string $area = '';

    #[Url(as: 'check_in')]
    public string $checkIn = '';

    #[Url(as: 'check_out')]
    public string $checkOut = '';

    #[Url(as: 'adults')]
    public int $adults = 2;

    #[Url(as: 'children')]
    public int $children = 0;

    #[Url(as: 'type')]
    public string $propertyType = '';

    #[Url(as: 'mode')]
    public string $inventoryMode = '';

    public int $maxPrice = 10000;

    public array $selectedAmenities = [];

    public function mount(): void
    {
        if ($this->checkIn === '') {
            $this->checkIn = now()->addDays(0)->toDateString();
        }
        if ($this->checkOut === '') {
            $this->checkOut = now()->addDays(1)->toDateString();
        }
    }

    public function resetFilters(): void
    {
        $this->area = '';
        $this->propertyType = '';
        $this->inventoryMode = '';
        $this->maxPrice = 10000;
        $this->selectedAmenities = [];
    }

    public function render(AvailabilityService $availability, PricingService $pricing)
    {
        $checkInCarbon = Carbon::parse($this->checkIn ?: now()->addDays(0));
        $checkOutCarbon = Carbon::parse($this->checkOut ?: now()->addDays(1));
        if ($checkOutCarbon->lte($checkInCarbon)) {
            $checkOutCarbon = $checkInCarbon->copy()->addDay();
            $this->checkOut = $checkOutCarbon->toDateString();
        }

        $query = Property::query()
            ->active()
            ->with(['amenities', 'taxProfile', 'roomTypes' => fn ($q) => $q->where('is_active', true)->orderBy('base_rate')])
            ->when($this->area !== '', fn ($q) => $q->where(function ($sub) {
                $sub->where('area', 'like', '%'.$this->area.'%')
                    ->orWhere('city', 'like', '%'.$this->area.'%')
                    ->orWhere('name', 'like', '%'.$this->area.'%');
            }))
            ->when($this->propertyType !== '', fn ($q) => $q->where('type', $this->propertyType))
            ->when($this->inventoryMode !== '', function ($q) {
                $q->whereHas('roomTypes', fn ($rt) => $rt->where('is_active', true)->where('inventory_unit', $this->inventoryMode));
            });

        if (! empty($this->selectedAmenities)) {
            foreach ($this->selectedAmenities as $amenityId) {
                $query->whereHas('amenities', fn ($aq) => $aq->where('amenities.id', (int) $amenityId));
            }
        }

        $results = $query->orderByDesc('is_featured')->get()->map(function (Property $property) use ($availability, $pricing, $checkInCarbon, $checkOutCarbon) {
            $avail = $availability->searchPropertyAvailability(
                $property,
                $checkInCarbon,
                $checkOutCarbon,
                $this->adults,
                $this->children,
                $this->inventoryMode ?: null
            )->filter(fn ($row) => $row['room_type']->base_rate <= $this->maxPrice);

            $bestOffer = $avail->filter(fn ($row) => $row['available_count'] > 0)->sortBy(fn ($row) => $row['room_type']->base_rate)->first()
                ?? $avail->sortBy(fn ($row) => $row['room_type']->base_rate)->first();

            $sampleQuote = $bestOffer ? $pricing->calculateQuote(
                $property,
                $bestOffer['room_type'],
                $checkInCarbon,
                $checkOutCarbon,
                1,
                $this->adults,
                $this->children
            ) : null;

            return [
                'property' => $property,
                'matching_categories' => $avail,
                'total_available_units' => $avail->sum('available_count'),
                'lowest_rate' => $bestOffer ? $bestOffer['room_type']->base_rate : null,
                'sample_quote' => $sampleQuote,
            ];
        })->filter(fn ($row) => $row['matching_categories']->isNotEmpty())->values();

        return view('livewire.public-site.property-discovery', [
            'results' => $results,
            'amenities' => Amenity::query()->orderBy('name')->get(),
            'nights' => max(1, $checkInCarbon->diffInDays($checkOutCarbon)),
        ]);
    }
}
