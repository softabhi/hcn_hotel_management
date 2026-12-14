<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Property;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';

    public function render()
    {
        $user = auth()->user();
        $term = trim($this->query);
        $bookings = collect();
        $guests = collect();
        $invoices = collect();
        $properties = collect();

        if ($user && strlen($term) >= 2) {
            $scopeIds = $user->accessiblePropertyIds();

            if (! empty($scopeIds)) {
                $bookings = Booking::query()
                    ->with(['guest:id,full_name', 'property:id,code'])
                    ->whereIn('property_id', $scopeIds)
                    ->where(fn ($q) => $q->where('booking_number', 'like', "%{$term}%")
                        ->orWhereHas('guest', fn ($gq) => $gq->where('full_name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%")))
                    ->limit(5)
                    ->get();

                if ($user->hasPermission('crm.view', $scopeIds[0])) {
                    $guests = Guest::query()
                        ->where('organization_id', $user->organization_id)
                        ->whereNull('merged_into_guest_id')
                        ->where(fn ($q) => $q->where('full_name', 'like', "%{$term}%")
                            ->orWhere('phone', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%"))
                        ->where(function ($q) use ($user, $scopeIds) {
                            if ($user->hasGlobalPropertyScope()) {
                                return;
                            }
                            $q->whereIn('primary_property_id', $scopeIds)
                                ->orWhereHas('bookings', fn ($bq) => $bq->whereIn('property_id', $scopeIds));
                        })
                        ->limit(4)
                        ->get();
                }

                if ($user->hasPermission('finance.view', $scopeIds[0])) {
                    $invoices = Invoice::query()
                        ->whereIn('property_id', $scopeIds)
                        ->where('invoice_number', 'like', "%{$term}%")
                        ->limit(4)
                        ->get();
                }

                $properties = Property::query()
                    ->whereIn('id', $scopeIds)
                    ->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('code', 'like', "%{$term}%"))
                    ->limit(3)
                    ->get();
            }
        }

        return view('livewire.admin.global-search', [
            'bookings' => $bookings,
            'guests' => $guests,
            'invoices' => $invoices,
            'properties' => $properties,
            'hasResults' => $bookings->isNotEmpty() || $guests->isNotEmpty() || $invoices->isNotEmpty() || $properties->isNotEmpty(),
        ]);
    }
}
