<?php

namespace App\Livewire\Admin;

use App\Models\Bed;
use App\Models\HousekeepingSupply;
use App\Models\HousekeepingTask;
use App\Models\LostAndFoundItem;
use App\Models\MaintenanceTicket;
use App\Models\Room;
use App\Services\OperationsService;
use App\Services\PropertyContext;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Housekeeping, Maintenance & Supplies | HCN Control Centre')]
class OperationsBoard extends Component
{
    public int $propertyId = 0;

    // Create maintenance ticket
    public ?int $ticketRoomId = null;

    public ?int $ticketBedId = null;

    public string $ticketCategory = 'plumbing';

    public string $ticketSeverity = 'high';

    public string $ticketTitle = '';

    public string $ticketDescription = '';

    public bool $blocksInventory = true;

    public string $oooFrom = '';

    public string $oooTo = '';

    // Lost & Found
    public string $lfItemName = '';

    public string $lfLocation = '';

    public ?string $flashMessage = null;

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('ops.view', $user->current_property_id), 403);
        $props = $context->accessibleProperties($user);
        $this->propertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
        $this->oooFrom = now()->toDateString();
        $this->oooTo = now()->addDays(2)->toDateString();
    }

    public function advanceHousekeeping(int $taskId, string $nextStatus, OperationsService $ops, PropertyContext $context): void
    {
        $user = auth()->user();
        $task = HousekeepingTask::query()->findOrFail($taskId);
        $context->assertCanAccessProperty($user, $task->property_id, 'ops.housekeeping', 'update_hk_task');

        $ops->updateHousekeepingStatus($task, $nextStatus, $user);
        $this->flashMessage = "Housekeeping task updated to {$nextStatus}.";
    }

    public function createTicket(OperationsService $ops, PropertyContext $context): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'ops.maintenance', 'create_maintenance_ticket');

        $this->validate([
            'ticketTitle' => ['required', 'string', 'max:150'],
            'ticketDescription' => ['required', 'string', 'max:1000'],
        ]);

        $ticket = $ops->createMaintenanceTicket($prop, [
            'room_id' => $this->ticketRoomId ?: null,
            'bed_id' => $this->ticketBedId ?: null,
            'category' => $this->ticketCategory,
            'severity' => $this->ticketSeverity,
            'title' => $this->ticketTitle,
            'description' => $this->ticketDescription,
            'blocks_inventory' => $this->blocksInventory,
            'out_of_service_from' => $this->oooFrom,
            'out_of_service_to' => $this->oooTo,
        ], $user);

        $this->reset(['ticketTitle', 'ticketDescription']);
        $this->flashMessage = "Ticket {$ticket->ticket_number} created".($ticket->blocks_inventory ? ' (inventory locked OOO).' : '.');
    }

    public function resolveTicket(int $ticketId, OperationsService $ops, PropertyContext $context): void
    {
        $user = auth()->user();
        $ticket = MaintenanceTicket::query()->findOrFail($ticketId);
        $context->assertCanAccessProperty($user, $ticket->property_id, 'ops.maintenance', 'resolve_maintenance_ticket');

        $ops->resolveMaintenanceTicket($ticket, 'Repaired & verified by engineering desk', (float) $ticket->estimated_cost, $user);
        $this->flashMessage = "Ticket {$ticket->ticket_number} resolved and unit restored to service.";
    }

    public function logLostAndFound(PropertyContext $context): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'ops.housekeeping', 'log_lost_found');

        $this->validate(['lfItemName' => ['required', 'string', 'max:140']]);

        LostAndFoundItem::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'item_name' => $this->lfItemName,
            'found_location' => $this->lfLocation ?: 'Lobby / Floor',
            'found_date' => now()->toDateString(),
            'status' => 'stored',
            'logged_by_user_id' => $user->id,
        ]);

        $this->reset(['lfItemName', 'lfLocation']);
        $this->flashMessage = 'Lost & Found item logged.';
    }

    public function adjustSupply(int $supplyId, int $delta, PropertyContext $context): void
    {
        $user = auth()->user();
        $supply = HousekeepingSupply::query()->findOrFail($supplyId);
        $context->assertCanAccessProperty($user, $supply->property_id, 'ops.housekeeping', 'adjust_supply');
        $supply->update(['quantity_on_hand' => max(0, $supply->quantity_on_hand + $delta)]);
    }

    public function render(PropertyContext $context)
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        $scopeIds = $context->scopedPropertyIds($user);

        if (! $properties->contains('id', $this->propertyId)) {
            $this->propertyId = $properties->first()?->id ?? 0;
        }

        return view('livewire.admin.operations-board', [
            'properties' => $properties,
            'hkTasks' => HousekeepingTask::query()->with(['property:id,code', 'room:id,room_number', 'bed:id,bed_code'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(30)->get(),
            'tickets' => MaintenanceTicket::query()->with(['property:id,code', 'room:id,room_number', 'bed:id,bed_code'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(25)->get(),
            'lostFound' => LostAndFoundItem::query()->with(['property:id,code'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(15)->get(),
            'supplies' => HousekeepingSupply::query()->with(['property:id,code'])
                ->whereIn('property_id', $scopeIds ?: [0])->orderBy('item_name')->get(),
            'rooms' => Room::query()->where('property_id', $this->propertyId)->orderBy('room_number')->get(),
            'beds' => Bed::query()->where('property_id', $this->propertyId)->orderBy('bed_code')->get(),
        ]);
    }
}
