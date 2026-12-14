<?php

namespace App\Services;

use App\Enums\HousekeepingStatus;
use App\Enums\UnitStatus;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Support\Str;

class InventoryImportExportService
{
    public function __construct(private readonly AuditService $audit) {}

    public function exportPropertyRoomsCsv(Property $property): string
    {
        $rooms = Room::query()
            ->with('roomType')
            ->where('property_id', $property->id)
            ->orderBy('room_number')
            ->get();

        $lines = ['room_number,category_code,category_name,inventory_unit,base_rate,operational_status,housekeeping_status'];
        foreach ($rooms as $room) {
            $lines[] = implode(',', [
                $this->csvEscape($room->room_number),
                $this->csvEscape($room->roomType?->code ?? ''),
                $this->csvEscape($room->roomType?->name ?? ''),
                $this->csvEscape($room->roomType?->inventory_unit ?? 'room'),
                $room->roomType?->base_rate ?? 0,
                $room->operational_status->value,
                $room->housekeeping_status->value,
            ]);
        }

        return implode("\n", $lines)."\n";
    }

    public function importPropertyRoomsCsv(Property $property, string $csvContents, User $actor): array
    {
        $rows = preg_split('/\r\n|\r|\n/', trim($csvContents));
        if (! $rows || count($rows) < 2) {
            return ['imported' => 0, 'errors' => ['CSV file has no data rows.']];
        }

        $header = str_getcsv(array_shift($rows));
        $imported = 0;
        $errors = [];

        foreach ($rows as $idx => $line) {
            $lineNo = $idx + 2;
            if (trim($line) === '') {
                continue;
            }

            $cols = str_getcsv($line);
            if (count($cols) < 5) {
                $errors[] = "Line {$lineNo}: Expected at least 5 columns (room_number,category_code,category_name,inventory_unit,base_rate).";

                continue;
            }

            [$roomNumber, $catCode, $catName, $unit, $baseRate] = array_pad($cols, 7, null);
            $roomNumber = trim((string) $roomNumber);
            $catCode = strtoupper(trim((string) $catCode));
            $catName = trim((string) $catName);
            $unit = in_array(trim((string) $unit), ['room', 'bed'], true) ? trim((string) $unit) : 'room';
            $baseRateNum = (float) $baseRate;

            if ($roomNumber === '' || $catCode === '' || $baseRateNum <= 0) {
                $errors[] = "Line {$lineNo}: Invalid room_number, category_code, or positive base_rate.";

                continue;
            }

            $roomType = RoomType::query()->firstOrCreate(
                ['property_id' => $property->id, 'code' => $catCode],
                [
                    'organization_id' => $property->organization_id,
                    'slug' => Str::slug($catName ?: $catCode),
                    'name' => $catName ?: $catCode,
                    'inventory_unit' => $unit,
                    'base_rate' => $baseRateNum,
                    'is_active' => true,
                ]
            );

            Room::query()->updateOrCreate(
                ['property_id' => $property->id, 'room_number' => $roomNumber],
                [
                    'organization_id' => $property->organization_id,
                    'room_type_id' => $roomType->id,
                    'operational_status' => UnitStatus::Available->value,
                    'housekeeping_status' => HousekeepingStatus::Inspected->value,
                ]
            );

            $imported++;
        }

        $this->audit->record('inventory.csv_imported', $actor, $property->organization_id, $property->id, $property, null, [
            'imported_count' => $imported,
            'error_count' => count($errors),
        ]);

        return ['imported' => $imported, 'errors' => $errors];
    }

    private function csvEscape(string $value): string
    {
        return '"'.str_replace('"', '""', $value).'"';
    }
}
