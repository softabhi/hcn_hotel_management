<?php

namespace App\Services;

use App\Enums\HousekeepingStatus;
use App\Enums\UnitStatus;
use App\Models\AvailabilityBlock;
use App\Models\Bed;
use App\Models\HousekeepingTask;
use App\Models\MaintenanceTicket;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OperationsService
{
    public function __construct(
        private readonly AuditService $audit,
        private readonly NotificationCentreService $notifications
    ) {}

    public function updateHousekeepingStatus(
        HousekeepingTask $task,
        string $newTaskStatus,
        User $actor,
        ?string $notes = null
    ): HousekeepingTask {
        return DB::transaction(function () use ($task, $newTaskStatus, $actor, $notes): HousekeepingTask {
            $unitStatus = match ($newTaskStatus) {
                'in_progress' => HousekeepingStatus::Cleaning,
                'completed' => HousekeepingStatus::Clean,
                'inspected' => HousekeepingStatus::Inspected,
                default => HousekeepingStatus::Dirty,
            };

            $task->update([
                'status' => $newTaskStatus,
                'completed_at' => in_array($newTaskStatus, ['completed', 'inspected'], true) ? ($task->completed_at ?? now()) : null,
                'inspected_by_user_id' => $newTaskStatus === 'inspected' ? $actor->id : $task->inspected_by_user_id,
                'notes' => $notes ?? $task->notes,
            ]);

            if ($task->bed_id) {
                Bed::query()->whereKey($task->bed_id)->update(['housekeeping_status' => $unitStatus->value]);
            } elseif ($task->room_id) {
                Room::query()->whereKey($task->room_id)->update(['housekeeping_status' => $unitStatus->value]);
            }

            $this->audit->record('housekeeping.task_updated', $actor, $task->organization_id, $task->property_id, $task, null, [
                'task_status' => $newTaskStatus,
                'unit_housekeeping_status' => $unitStatus->value,
            ]);

            return $task->fresh();
        });
    }

    public function createMaintenanceTicket(Property $property, array $data, User $actor): MaintenanceTicket
    {
        $ticket = DB::transaction(function () use ($property, $data, $actor): MaintenanceTicket {
            $blocksInventory = (bool) ($data['blocks_inventory'] ?? false);

            $ticket = MaintenanceTicket::query()->create([
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'room_id' => $data['room_id'] ?? null,
                'bed_id' => $data['bed_id'] ?? null,
                'ticket_number' => 'MNT-'.$property->code.'-'.strtoupper(Str::random(5)),
                'category' => $data['category'] ?? 'general',
                'severity' => $data['severity'] ?? 'medium',
                'title' => $data['title'],
                'description' => $data['description'],
                'status' => 'open',
                'blocks_inventory' => $blocksInventory,
                'out_of_service_from' => $data['out_of_service_from'] ?? now()->toDateString(),
                'out_of_service_to' => $data['out_of_service_to'] ?? now()->addDays(2)->toDateString(),
                'assigned_to_user_id' => $data['assigned_to_user_id'] ?? null,
                'reported_by_user_id' => $actor->id,
                'estimated_cost' => (float) ($data['estimated_cost'] ?? 0),
            ]);

            if ($blocksInventory && ($ticket->room_id || $ticket->bed_id)) {
                AvailabilityBlock::query()->create([
                    'organization_id' => $property->organization_id,
                    'property_id' => $property->id,
                    'room_id' => $ticket->room_id,
                    'bed_id' => $ticket->bed_id,
                    'block_type' => 'out_of_order',
                    'start_date' => $ticket->out_of_service_from,
                    'end_date' => $ticket->out_of_service_to,
                    'reason' => "Maintenance Ticket {$ticket->ticket_number}: {$ticket->title}",
                    'maintenance_ticket_id' => $ticket->id,
                    'created_by' => $actor->id,
                ]);

                if ($ticket->bed_id) {
                    Bed::query()->whereKey($ticket->bed_id)->update(['operational_status' => UnitStatus::OutOfOrder->value]);
                } elseif ($ticket->room_id) {
                    Room::query()->whereKey($ticket->room_id)->update(['operational_status' => UnitStatus::OutOfOrder->value]);
                }
            }

            $this->audit->record('maintenance.ticket_created', $actor, $property->organization_id, $property->id, $ticket, null, $ticket->toArray());

            return $ticket;
        });

        if (in_array($ticket->severity, ['high', 'critical'], true)) {
            try {
                $this->notifications->dispatchEvent('ops.critical_alert', $property, [
                    'organization_id' => $property->organization_id,
                    'property_name' => $property->name,
                    'booking_number' => $ticket->ticket_number,
                    'status_label' => 'Critical Maintenance: '.$ticket->title,
                ], MaintenanceTicket::class, $ticket->id);
            } catch (\Throwable) {
            }
        }

        return $ticket;
    }

    public function resolveMaintenanceTicket(MaintenanceTicket $ticket, string $resolutionNotes, float $actualCost, User $actor): MaintenanceTicket
    {
        return DB::transaction(function () use ($ticket, $resolutionNotes, $actualCost, $actor): MaintenanceTicket {
            $ticket->update([
                'status' => 'resolved',
                'actual_cost' => round($actualCost, 2),
                'resolution_notes' => $resolutionNotes,
                'resolved_at' => now(),
            ]);

            AvailabilityBlock::query()
                ->where('maintenance_ticket_id', $ticket->id)
                ->whereNull('released_at')
                ->update(['released_at' => now()]);

            if ($ticket->blocks_inventory) {
                if ($ticket->bed_id) {
                    Bed::query()->whereKey($ticket->bed_id)->update(['operational_status' => UnitStatus::Available->value]);
                } elseif ($ticket->room_id) {
                    Room::query()->whereKey($ticket->room_id)->update(['operational_status' => UnitStatus::Available->value]);
                }
            }

            $this->audit->record('maintenance.ticket_resolved', $actor, $ticket->organization_id, $ticket->property_id, $ticket);

            return $ticket->fresh();
        });
    }
}
