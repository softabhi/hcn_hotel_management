<?php

namespace App\Livewire\PublicSite;

use App\Models\Property;
use App\Models\RoomType;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class RoomDetailPage extends Component
{
    public Property $property;

    public RoomType $roomType;

    public string $checkIn = '';

    public string $checkOut = '';

    public int $adults = 2;

    public int $children = 0;

    public int $quantity = 1;

    public string $activePhoto = '';

    public function mount(string $propertySlug, string $roomTypeSlug): void
    {
        $this->property = Property::query()->active()->with('taxProfile')->where('slug', $propertySlug)->firstOrFail();
        $this->roomType = RoomType::query()
            ->with(['amenities', 'rooms.beds', 'cancellationPolicy', 'ratePlans' => fn ($q) => $q->where('is_active', true)])
            ->where('property_id', $this->property->id)
            ->where('slug', $roomTypeSlug)
            ->where('is_active', true)
            ->firstOrFail();

        $gallery = $this->roomType->allGalleryImages();
        $this->activePhoto = $gallery[0] ?? '/images/hospitality/mukundapur-suite.svg';
        $this->checkIn = now()->addDays(2)->toDateString();
        $this->checkOut = now()->addDays(4)->toDateString();
        $this->adults = $this->roomType->isBedInventory() ? 1 : min(2, $this->roomType->max_adults);
    }

    public function selectPhoto(string $url): void
    {
        $this->activePhoto = $url;
    }

    public function render(AvailabilityService $availability, PricingService $pricing)
    {
        $checkInCarbon = Carbon::parse($this->checkIn);
        $checkOutCarbon = Carbon::parse($this->checkOut);
        if ($checkOutCarbon->lte($checkInCarbon)) {
            $checkOutCarbon = $checkInCarbon->copy()->addDay();
            $this->checkOut = $checkOutCarbon->toDateString();
        }

        $units = $availability->getAvailableUnitsForRoomType($this->roomType, $checkInCarbon, $checkOutCarbon);
        $ratePlan = $this->roomType->ratePlans->first();
        $quote = $pricing->calculateQuote(
            $this->property,
            $this->roomType,
            $checkInCarbon,
            $checkOutCarbon,
            $this->quantity,
            $this->adults,
            $this->children,
            0,
            $ratePlan
        );

        // Next 7 days live snapshot
        $sevenDayStrip = [];
        for ($i = 0; $i < 7; $i++) {
            $day = now()->addDays($i);
            $cnt = $availability->getAvailableUnitsForRoomType($this->roomType, $day, $day->copy()->addDay())->count();
            $sevenDayStrip[] = ['date' => $day, 'available' => $cnt];
        }

        return view('livewire.public-site.room-detail-page', [
            'availableCount' => $units->count(),
            'quote' => $quote,
            'sevenDayStrip' => $sevenDayStrip,
        ])->layoutData([
            'title' => "{$this->roomType->name} · {$this->property->name}",
            'metaDescription' => $this->roomType->short_description ?: $this->roomType->name,
        ]);
    }
}
