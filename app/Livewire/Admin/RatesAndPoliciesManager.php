<?php

namespace App\Livewire\Admin;

use App\Models\CancellationPolicy;
use App\Models\Coupon;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Models\SeasonalRate;
use App\Models\TaxProfile;
use App\Services\AuditService;
use App\Services\PropertyContext;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Rates, Coupons & GST Taxes | HCN Control Centre')]
class RatesAndPoliciesManager extends Component
{
    public int $propertyId = 0;

    // Rate Plan
    public string $rpCode = '';

    public string $rpName = '';

    public string $rpMealPlan = 'room_only';

    public string $rpAdjType = 'percentage';

    public float $rpAdjValue = 0;

    public float $rpDepositPct = 25;

    // Seasonal Rate / Blackout
    public ?int $srRoomTypeId = null;

    public string $srName = '';

    public string $srStart = '';

    public string $srEnd = '';

    public string $srType = 'percentage';

    public float $srValue = 15;

    public bool $srClosed = false;

    // Coupon
    public string $cpCode = '';

    public string $cpTitle = '';

    public string $cpType = 'percentage';

    public float $cpValue = 10;

    public float $cpMinBooking = 1000;

    public bool $cpPublic = true;

    // GST Profile Slabs Update
    public ?int $taxProfileId = null;

    public float $tier1Max = 1000;

    public float $tier1Rate = 0;

    public float $tier2Max = 7500;

    public float $tier2Rate = 12;

    public float $tier3Rate = 18;

    public ?string $flashMessage = null;

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('rates.view', $user->current_property_id), 403);
        $props = $context->accessibleProperties($user);
        $this->propertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
        $this->srStart = now()->addDays(7)->toDateString();
        $this->srEnd = now()->addDays(14)->toDateString();

        $tp = TaxProfile::query()->where('organization_id', $user->organization_id)->first();
        if ($tp) {
            $this->taxProfileId = $tp->id;
            $slabs = $tp->rules_json['slabs'] ?? [];
            $this->tier1Max = (float) ($slabs[0]['max_tariff'] ?? 1000);
            $this->tier1Rate = (float) ($slabs[0]['rate_percent'] ?? 0);
            $this->tier2Max = (float) ($slabs[1]['max_tariff'] ?? 7500);
            $this->tier2Rate = (float) ($slabs[1]['rate_percent'] ?? 12);
            $this->tier3Rate = (float) ($slabs[2]['rate_percent'] ?? 18);
        }
    }

    public function createRatePlan(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'rates.manage', 'create_rate_plan');

        $this->validate([
            'rpCode' => ['required', 'string', 'max:32'],
            'rpName' => ['required', 'string', 'max:120'],
        ]);

        $rp = RatePlan::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'cancellation_policy_id' => CancellationPolicy::query()->where('organization_id', $prop->organization_id)->value('id'),
            'code' => strtoupper($this->rpCode),
            'name' => $this->rpName,
            'meal_plan' => $this->rpMealPlan,
            'adjustment_type' => $this->rpAdjType,
            'adjustment_value' => $this->rpAdjValue,
            'deposit_percentage' => $this->rpDepositPct,
            'is_active' => true,
        ]);

        $audit->record('rate_plan.created', $user, $prop->organization_id, $prop->id, $rp);
        $this->reset(['rpCode', 'rpName']);
        $this->flashMessage = "Rate plan {$rp->name} created.";
    }

    public function createSeasonalRate(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'rates.manage', 'create_seasonal_rate');

        $this->validate([
            'srName' => ['required', 'string', 'max:120'],
            'srStart' => ['required', 'date'],
            'srEnd' => ['required', 'date', 'after_or_equal:srStart'],
        ]);

        $sr = SeasonalRate::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'room_type_id' => $this->srRoomTypeId ?: null,
            'name' => $this->srName,
            'start_date' => $this->srStart,
            'end_date' => $this->srEnd,
            'override_type' => $this->srType,
            'override_value' => $this->srValue,
            'is_closed' => $this->srClosed,
            'is_active' => true,
        ]);

        $audit->record('seasonal_rate.created', $user, $prop->organization_id, $prop->id, $sr);
        $this->reset(['srName']);
        $this->srClosed = false;
        $this->flashMessage = "Seasonal rule '{$sr->name}' saved.";
    }

    public function createCoupon(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'rates.manage', 'create_coupon');

        $this->validate([
            'cpCode' => ['required', 'string', 'max:32', 'unique:coupons,code'],
            'cpTitle' => ['required', 'string', 'max:120'],
            'cpValue' => ['required', 'numeric', 'min:1'],
        ]);

        $cp = Coupon::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'code' => strtoupper(Str::slug($this->cpCode, '')),
            'title' => $this->cpTitle,
            'discount_type' => $this->cpType,
            'discount_value' => $this->cpValue,
            'min_booking_amount' => $this->cpMinBooking,
            'is_public' => $this->cpPublic,
            'is_active' => true,
        ]);

        $audit->record('coupon.created', $user, $prop->organization_id, $prop->id, $cp);
        $this->reset(['cpCode', 'cpTitle']);
        $this->flashMessage = "Promo coupon {$cp->code} created.";
    }

    public function toggleCoupon(int $id): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('rates.manage', $this->propertyId), 403);
        $cp = Coupon::query()->where('organization_id', $user->organization_id)->findOrFail($id);
        $cp->update(['is_active' => ! $cp->is_active]);
        $this->flashMessage = "Coupon {$cp->code} updated.";
    }

    public function saveTaxProfile(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasGlobalPropertyScope() || $user->hasPermission('rates.manage', $this->propertyId), 403);

        $tp = TaxProfile::query()->where('organization_id', $user->organization_id)->findOrFail($this->taxProfileId);
        $rules = [
            'default_rate_percent' => $this->tier2Rate,
            'slabs' => [
                ['min_tariff' => 0, 'max_tariff' => $this->tier1Max, 'rate_percent' => $this->tier1Rate],
                ['min_tariff' => $this->tier1Max + 0.01, 'max_tariff' => $this->tier2Max, 'rate_percent' => $this->tier2Rate],
                ['min_tariff' => $this->tier2Max + 0.01, 'max_tariff' => null, 'rate_percent' => $this->tier3Rate],
            ],
        ];
        $tp->update(['rules_json' => $rules]);
        $audit->record('tax_profile.updated', $user, $user->organization_id, null, $tp, null, ['rules_json' => $rules]);
        $this->flashMessage = 'GST rate slabs updated dynamically across future quotes and invoices.';
    }

    public function render(PropertyContext $context)
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        if (! $properties->contains('id', $this->propertyId)) {
            $this->propertyId = $properties->first()?->id ?? 0;
        }

        $property = $properties->firstWhere('id', $this->propertyId);

        return view('livewire.admin.rates-and-policies-manager', [
            'properties' => $properties,
            'property' => $property,
            'roomTypes' => $property ? RoomType::query()->where('property_id', $property->id)->get() : collect(),
            'ratePlans' => $property ? RatePlan::query()->where('property_id', $property->id)->get() : collect(),
            'seasonalRates' => $property ? SeasonalRate::query()->with('roomType')->where('property_id', $property->id)->latest()->get() : collect(),
            'coupons' => Coupon::query()->where('organization_id', $user->organization_id)
                ->when($property && ! $user->hasGlobalPropertyScope(), fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhere('property_id', $property->id)))
                ->latest()
                ->get(),
            'policies' => CancellationPolicy::query()->where('organization_id', $user->organization_id)->get(),
        ]);
    }
}
