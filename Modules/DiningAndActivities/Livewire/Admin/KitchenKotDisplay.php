<?php

namespace Modules\DiningAndActivities\Livewire\Admin;

use App\Services\ModuleManagerService;
use App\Services\PropertyContext;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\DiningAndActivities\Models\RestaurantKot;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;

#[Layout('layouts.admin')]
#[Title('Live Kitchen KOT Display (KDS) | HCN Control Centre')]
class KitchenKotDisplay extends Component
{
    public string $filterPropertyId = '';

    public string $statusFilter = 'active'; // active, queued, preparing, ready, served

    public string $zoneFilter = '';

    public bool $showStockDrawer = false;

    public string $stockSearch = '';

    public ?string $flashMessage = null;

    public function mount(PropertyContext $context, ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless(
            $user && (
                $user->isAdminOnly()
                || $user->hasRoleSlug(['kitchen_chef', 'property_manager'])
                || $user->hasPermission('dining.kot', $user->current_property_id)
            ),
            403
        );
        abort_unless($modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $user->organization_id), 403);

        $activePropId = $context->activePropertyId($user);
        if ($activePropId) {
            $this->filterPropertyId = (string) $activePropId;
        }
    }

    public function setStatusFilter(string $filter): void
    {
        if (in_array($filter, ['active', 'queued', 'preparing', 'ready', 'served'], true)) {
            $this->statusFilter = $filter;
        }
    }

    public function advanceKotStatus(int $kotId, string $status, PropertyContext $context, DiningAndActivitiesService $dining): void
    {
        $user = auth()->user();
        $kot = RestaurantKot::query()->findOrFail($kotId);
        $context->assertCanAccessProperty($user, (int) $kot->property_id, 'properties.view', 'update_kot_status');

        $updated = $dining->updateKotStatus($kot, $status, $user);
        $this->flashMessage = "KOT {$updated->kot_number} ({$updated->delivery_location_label}) marked ".strtoupper($updated->status).'.';
    }

    public function toggleDishStock(int $menuItemId, PropertyContext $context): void
    {
        $user = auth()->user();
        $item = RestaurantMenuItem::query()
            ->where('organization_id', $user->organization_id)
            ->findOrFail($menuItemId);

        if ($item->property_id) {
            $context->assertCanAccessProperty($user, (int) $item->property_id, 'properties.view', 'kitchen_toggle_stock');
        }

        $item->update(['is_available' => ! $item->is_available]);
        $this->flashMessage = "{$item->name} marked ".($item->is_available ? 'AVAILABLE' : 'SOLD OUT').'.';
    }

    public function render(PropertyContext $context, DiningAndActivitiesService $dining): View
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        $scopeIds = $context->scopedPropertyIds($user);

        if ($this->filterPropertyId !== '' && in_array((int) $this->filterPropertyId, $scopeIds, true)) {
            $scopeIds = [(int) $this->filterPropertyId];
        }

        $kotsQuery = RestaurantKot::query()
            ->with(['items', 'order.stayBooking:id,booking_number', 'property:id,code,name'])
            ->whereIn('property_id', $scopeIds ?: [0]);

        if ($this->statusFilter === 'active') {
            $kotsQuery->whereIn('status', ['queued', 'preparing', 'ready']);
        } else {
            $kotsQuery->where('status', $this->statusFilter);
        }

        if ($this->zoneFilter !== '') {
            $kotsQuery->where('source_type', $this->zoneFilter);
        }

        $kots = $kotsQuery
            ->orderByRaw("CASE status WHEN 'queued' THEN 1 WHEN 'preparing' THEN 2 WHEN 'ready' THEN 3 ELSE 4 END")
            ->orderBy('created_at')
            ->limit(80)
            ->get();

        $countsBase = RestaurantKot::query()->whereIn('property_id', $scopeIds ?: [0]);
        $kpis = [
            'queued' => (clone $countsBase)->where('status', 'queued')->count(),
            'preparing' => (clone $countsBase)->where('status', 'preparing')->count(),
            'ready' => (clone $countsBase)->where('status', 'ready')->count(),
            'served_today' => (clone $countsBase)->where('status', 'served')->whereDate('updated_at', now()->toDateString())->count(),
        ];

        $menuStock = RestaurantMenuItem::query()
            ->with('category:id,name')
            ->where('organization_id', $user->organization_id)
            ->where(fn ($q) => $q->whereNull('property_id')->orWhereIn('property_id', $scopeIds ?: [0]))
            ->when($this->stockSearch !== '', fn ($q) => $q->where('name', 'like', '%'.trim($this->stockSearch).'%'))
            ->orderBy('name')
            ->limit(60)
            ->get();

        return view('dining-activities::admin.kitchen-kot-display', [
            'properties' => $properties,
            'kots' => $kots,
            'kpis' => $kpis,
            'menuStock' => $menuStock,
            'deliveryZones' => $dining->deliveryZones(),
        ]);
    }
}
