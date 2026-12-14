<?php

namespace App\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Enums\RoleSlug;
use App\Models\Booking;
use App\Models\HousekeepingTask;
use App\Models\MaintenanceTicket;
use App\Models\NotificationLog;
use App\Models\Property;
use App\Services\PropertyContext;
use App\Services\ReportingService;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Overview Dashboard | HCN Control Centre')]
class Dashboard extends Component
{
    public function mount(): void
    {
        $user = auth()->user();
        if (! $user) {
            return;
        }

        $primaryRole = $user->primaryRoleSlug($user->current_property_id);
        if (in_array($primaryRole, [
            RoleSlug::SeoMarketer->value,
            RoleSlug::KitchenChef->value,
            RoleSlug::ServiceSteward->value,
            RoleSlug::SecurityGuard->value,
        ], true)) {
            $target = $user->defaultLandingRouteName();
            if ($target !== 'admin.dashboard' && Route::has($target)) {
                $this->redirectRoute($target, navigate: true);
            }
        }
    }

    public function render(PropertyContext $context, ReportingService $reports)
    {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);
        $activeProperty = $context->activeProperty($user);
        $today = now()->toDateString();

        $canViewFinance = $user->hasPermission('finance.view', $activeProperty?->id ?? ($scopeIds[0] ?? null))
            || $user->hasPermission('reports.view', $activeProperty?->id ?? ($scopeIds[0] ?? null));

        $kpis = $reports->kpiSummary($scopeIds, now()->startOfMonth(), now()->endOfMonth());

        $arrivalsToday = Booking::query()
            ->with(['guest:id,full_name,phone', 'property:id,code,name'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->whereDate('check_in_date', $today)
            ->whereIn('status', [BookingStatus::Confirmed->value, BookingStatus::PendingConfirmation->value, BookingStatus::Hold->value])
            ->get();

        $departuresToday = Booking::query()
            ->with(['guest:id,full_name', 'property:id,code,name'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->whereDate('check_out_date', $today)
            ->where('status', BookingStatus::CheckedIn->value)
            ->get();

        $inHouseCount = Booking::query()
            ->whereIn('property_id', $scopeIds ?: [0])
            ->where('status', BookingStatus::CheckedIn->value)
            ->count();

        $pendingEnquiriesCount = Booking::query()
            ->whereIn('property_id', $scopeIds ?: [0])
            ->where('status', BookingStatus::Enquiry->value)
            ->count();

        $openHousekeeping = HousekeepingTask::query()
            ->whereIn('property_id', $scopeIds ?: [0])
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();

        $openMaintenance = MaintenanceTicket::query()
            ->whereIn('property_id', $scopeIds ?: [0])
            ->whereIn('status', ['open', 'in_progress'])
            ->count();

        $propertyComparison = ($canViewFinance && count($scopeIds) > 1)
            ? $reports->propertyComparison($scopeIds, now()->startOfMonth(), now()->endOfMonth())
            : [];

        $recentBookings = Booking::query()
            ->with(['guest:id,full_name', 'property:id,code,name'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->latest()
            ->limit(6)
            ->get();

        return view('livewire.admin.dashboard', [
            'activeProperty' => $activeProperty,
            'isGlobalMode' => $activeProperty === null && $user->hasGlobalPropertyScope(),
            'canViewFinance' => $canViewFinance,
            'kpis' => $kpis,
            'arrivalsToday' => $arrivalsToday,
            'departuresToday' => $departuresToday,
            'inHouseCount' => $inHouseCount,
            'pendingEnquiriesCount' => $pendingEnquiriesCount,
            'openHousekeeping' => $openHousekeeping,
            'openMaintenance' => $openMaintenance,
            'propertyComparison' => $propertyComparison,
            'recentBookings' => $recentBookings,
            'propertiesCount' => Property::query()->whereIn('id', $scopeIds ?: [0])->count(),
            'failedNotifications' => NotificationLog::query()->whereIn('property_id', $scopeIds ?: [0])->where('status', 'failed')->count(),
        ]);
    }
}
