<?php

namespace Modules\DiningAndActivities\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PropertyContext;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\DiningAndActivities\Models\RestaurantKot;
use Modules\DiningAndActivities\Models\RestaurantOrder;

class DiningThermalPrintController extends Controller
{
    public function printKot(Request $request, RestaurantKot $kot, PropertyContext $context): View
    {
        $user = $request->user();
        abort_unless(
            $user && (
                $user->isAdminOnly()
                || $user->hasRoleSlug(['kitchen_chef', 'service_steward', 'front_desk', 'property_manager'])
                || $user->hasPermission('dining.kot', $kot->property_id)
                || $user->hasPermission('dining.pos', $kot->property_id)
            ),
            403
        );
        $context->assertCanAccessProperty($user, (int) $kot->property_id, 'properties.view', 'print_kot');

        $kot->increment('printed_count');
        $kot->load(['items', 'order.stayBooking', 'property.organization']);

        return view('dining-activities::print.kot-thermal', [
            'kot' => $kot,
        ]);
    }

    public function printOrderBill(Request $request, RestaurantOrder $order, PropertyContext $context): View
    {
        $user = $request->user();
        abort_unless(
            $user && (
                $user->isAdminOnly()
                || $user->hasRoleSlug(['service_steward', 'front_desk', 'property_manager', 'accountant'])
                || $user->hasPermission('dining.pos', $order->property_id)
                || $user->hasPermission('finance.view', $order->property_id)
            ),
            403
        );
        $context->assertCanAccessProperty($user, (int) $order->property_id, 'properties.view', 'print_fnb_bill');

        $order->load(['items', 'kots', 'property.organization', 'stayBooking']);

        return view('dining-activities::print.bill-thermal', [
            'order' => $order,
        ]);
    }
}
