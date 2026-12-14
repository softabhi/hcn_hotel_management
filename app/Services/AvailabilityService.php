<?php

namespace App\Services;

use App\Enums\UnitStatus;
use App\Models\AvailabilityBlock;
use App\Models\Bed;
use App\Models\BookingAllocation;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\SeasonalRate;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function stayDates(Carbon $checkIn, Carbon $checkOut): array
    {
        $start = $checkIn->copy()->startOfDay();
        $end = $checkOut->copy()->startOfDay();
        if ($end->lte($start)) {
            return [];
        }

        $dates = [];
        foreach (CarbonPeriod::create($start, $end->copy()->subDay()) as $day) {
            $dates[] = $day->toDateString();
        }

        return $dates;
    }

    public function isRoomTypeClosedForDates(RoomType $roomType, Carbon $checkIn, Carbon $checkOut): bool
    {
        $dates = $this->stayDates($checkIn, $checkOut);
        if (empty($dates)) {
            return true;
        }

        $closedRules = SeasonalRate::query()
            ->where('property_id', $roomType->property_id)
            ->where('is_active', true)
            ->where('is_closed', true)
            ->where(fn ($q) => $q->whereNull('room_type_id')->orWhere('room_type_id', $roomType->id))
            ->whereDate('start_date', '<=', end($dates))
            ->whereDate('end_date', '>=', $dates[0])
            ->get();

        if ($closedRules->isEmpty()) {
            return false;
        }

        foreach ($dates as $dateStr) {
            $dayOfWeek = Carbon::parse($dateStr)->dayOfWeek;
            foreach ($closedRules as $rule) {
                if ($dateStr >= $rule->start_date->toDateString() && $dateStr <= $rule->end_date->toDateString()) {
                    $days = $rule->days_of_week_json;
                    if (empty($days) || in_array($dayOfWeek, $days, true)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    public function getAvailableUnitsForRoomType(
        RoomType $roomType,
        Carbon $checkIn,
        Carbon $checkOut,
        ?int $excludeBookingId = null,
        bool $requireCleanForCheckIn = false,
        ?string $guestGender = null
    ): Collection {
        $dates = $this->stayDates($checkIn, $checkOut);
        if (empty($dates) || ! $roomType->is_active || $this->isRoomTypeClosedForDates($roomType, $checkIn, $checkOut)) {
            return collect();
        }

        if ($guestGender && in_array($roomType->dorm_gender_policy, ['female_only', 'male_only'], true)) {
            $expected = $roomType->dorm_gender_policy === 'female_only' ? 'female' : 'male';
            if (strtolower($guestGender) !== $expected) {
                return collect();
            }
        }

        $firstNight = $dates[0];
        $lastNight = end($dates);

        // Property/Category/Unit level blocks overlapping the stay nights
        $blocks = AvailabilityBlock::query()
            ->where('property_id', $roomType->property_id)
            ->whereNull('released_at')
            ->whereDate('start_date', '<=', $lastNight)
            ->whereDate('end_date', '>=', $firstNight)
            ->get();

        // Check category-wide closed block
        $categoryBlocked = $blocks->contains(function (AvailabilityBlock $block) use ($roomType): bool {
            return $block->room_id === null
                && $block->bed_id === null
                && ($block->room_type_id === null || (int) $block->room_type_id === (int) $roomType->id);
        });

        if ($categoryBlocked) {
            return collect();
        }

        $allocatedKeys = BookingAllocation::query()
            ->where('property_id', $roomType->property_id)
            ->whereDate('stay_date', '>=', $firstNight)
            ->whereDate('stay_date', '<=', $lastNight)
            ->when($excludeBookingId, fn ($q) => $q->where('booking_id', '!=', $excludeBookingId))
            ->pluck('unit_key')
            ->unique()
            ->flip();

        if ($roomType->isBedInventory()) {
            $blockedRoomIds = $blocks->pluck('room_id')->filter()->unique()->flip();
            $blockedBedIds = $blocks->pluck('bed_id')->filter()->unique()->flip();

            return Bed::query()
                ->with('room')
                ->where('property_id', $roomType->property_id)
                ->whereHas('room', function ($q) use ($roomType): void {
                    $q->where('room_type_id', $roomType->id)
                        ->whereIn('operational_status', [
                            UnitStatus::Available->value,
                            UnitStatus::Reserved->value,
                            UnitStatus::Occupied->value,
                        ]);
                })
                ->whereIn('operational_status', [
                    UnitStatus::Available->value,
                    UnitStatus::Reserved->value,
                    UnitStatus::Occupied->value,
                ])
                ->orderBy('bed_code')
                ->get()
                ->filter(function (Bed $bed) use ($blockedRoomIds, $blockedBedIds, $allocatedKeys, $requireCleanForCheckIn, $guestGender): bool {
                    if ($blockedRoomIds->has($bed->room_id) || $blockedBedIds->has($bed->id)) {
                        return false;
                    }
                    if ($allocatedKeys->has('bed:'.$bed->id)) {
                        return false;
                    }
                    if ($requireCleanForCheckIn && ! $bed->housekeeping_status->isReadyForCheckIn()) {
                        return false;
                    }
                    if ($guestGender && in_array($bed->gender_restriction, ['female', 'male'], true) && strtolower($guestGender) !== $bed->gender_restriction) {
                        return false;
                    }

                    return true;
                })
                ->values();
        }

        $blockedRoomIds = $blocks->pluck('room_id')->filter()->unique()->flip();

        return Room::query()
            ->where('property_id', $roomType->property_id)
            ->where('room_type_id', $roomType->id)
            ->whereIn('operational_status', [
                UnitStatus::Available->value,
                UnitStatus::Reserved->value,
                UnitStatus::Occupied->value,
            ])
            ->orderBy('room_number')
            ->get()
            ->filter(function (Room $room) use ($blockedRoomIds, $allocatedKeys, $requireCleanForCheckIn): bool {
                if ($blockedRoomIds->has($room->id)) {
                    return false;
                }
                if ($allocatedKeys->has('room:'.$room->id)) {
                    return false;
                }
                if ($requireCleanForCheckIn && ! $room->housekeeping_status->isReadyForCheckIn()) {
                    return false;
                }

                return true;
            })
            ->values();
    }

    public function searchPropertyAvailability(
        Property $property,
        Carbon $checkIn,
        Carbon $checkOut,
        int $adults = 1,
        int $children = 0,
        ?string $inventoryUnit = null
    ): Collection {
        $nights = count($this->stayDates($checkIn, $checkOut));
        if ($nights <= 0) {
            return collect();
        }

        $roomTypes = RoomType::query()
            ->with(['amenities', 'cancellationPolicy', 'ratePlans' => fn ($q) => $q->where('is_active', true)])
            ->where('property_id', $property->id)
            ->where('is_active', true)
            ->when($inventoryUnit, fn ($q) => $q->where('inventory_unit', $inventoryUnit))
            ->get();

        return $roomTypes->map(function (RoomType $roomType) use ($checkIn, $checkOut, $nights, $adults, $children) {
            $units = $this->getAvailableUnitsForRoomType($roomType, $checkIn, $checkOut);
            $maxPerUnit = max(1, (int) $roomType->max_occupancy);
            $requiredUnits = (int) ceil(($adults + $children) / $maxPerUnit);

            // Check min/max stay against seasonal rules or active default rate plan
            $minStayViolation = false;
            $ratePlan = $roomType->ratePlans->first();
            if ($ratePlan && ($nights < $ratePlan->min_stay_nights || $nights > $ratePlan->max_stay_nights)) {
                $minStayViolation = true;
            }

            return [
                'room_type' => $roomType,
                'available_count' => $minStayViolation ? 0 : $units->count(),
                'available_units' => $minStayViolation ? collect() : $units,
                'recommended_quantity' => max(1, $requiredUnits),
                'fits_single_unit' => ($adults <= $roomType->max_adults && $children <= $roomType->max_children && ($adults + $children) <= $roomType->max_occupancy),
                'min_stay_violation' => $minStayViolation,
            ];
        });
    }
}
