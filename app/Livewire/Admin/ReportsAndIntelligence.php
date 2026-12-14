<?php

namespace App\Livewire\Admin;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Enums\HousekeepingStatus;
use App\Enums\PaymentMethod;
use App\Enums\RoleSlug;
use App\Enums\UnitStatus;
use App\Models\Bed;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\Room;
use App\Services\AuditService;
use App\Services\PropertyContext;
use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.admin')]
#[Title('Reports & Analytics | HCN Control Centre')]
class ReportsAndIntelligence extends Component
{
    public string $periodMode = 'custom'; // custom | monthly | yearly

    public int $reportMonth = 0;

    public int $reportYear = 0;

    public string $quickPreset = 'this_month';

    public string $fromDate = '';

    public string $toDate = '';

    public string $activeTab = 'executive';

    public string $filterPropertyId = '';

    public string $filterStatus = '';

    public string $filterChannel = '';

    public string $filterPaymentMethod = '';

    public string $searchQuery = '';

    // Admin View / Edit Modal State (Strictly restricted to Admin)
    public bool $showRecordModal = false;

    public string $modalMode = 'view'; // view | edit

    public string $modalEntity = ''; // property | room | bed | booking | invoice

    public int $modalRecordId = 0;

    public array $modalSnapshot = [];

    // Editable fields in Admin Record Modal
    public string $editTitle = '';

    public string $editArea = '';

    public string $editPhone = '';

    public string $editEmail = '';

    public bool $editIsActive = true;

    public string $editStatus = '';

    public string $editSecondaryStatus = '';

    public string $editDateOne = '';

    public string $editDateTwo = '';

    public string $editNotes = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    private function canViewReports(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        return $user->isAdminOnly()
            || $user->hasRoleSlug([RoleSlug::PropertyManager->value])
            || $user->hasPermission('reports.view', $user->current_property_id);
    }

    public function mount(): void
    {
        abort_unless($this->canViewReports(), 403);
        $this->reportMonth = (int) now()->month;
        $this->reportYear = (int) now()->year;
        $this->fromDate = now()->startOfMonth()->toDateString();
        $this->toDate = now()->endOfMonth()->toDateString();
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, [
            'executive',
            'units',
            'bookings',
            'gst_finance',
            'payments_cashbook',
            'dining_activities',
            'expenses_ops',
        ], true)) {
            $this->activeTab = $tab;
        }
    }

    public function setPeriodMode(string $mode): void
    {
        if (! in_array($mode, ['custom', 'monthly', 'yearly'], true)) {
            return;
        }

        $this->periodMode = $mode;
        if ($mode === 'monthly') {
            $this->quickPreset = 'monthly';
            $this->syncDatesFromMonthYear();
        } elseif ($mode === 'yearly') {
            $this->quickPreset = 'this_year';
            $this->syncDatesFromMonthYear();
        } else {
            $this->quickPreset = 'custom';
        }
    }

    public function updatedReportMonth(): void
    {
        if ($this->periodMode === 'monthly') {
            $this->syncDatesFromMonthYear();
        }
    }

    public function updatedReportYear(): void
    {
        if (in_array($this->periodMode, ['monthly', 'yearly'], true)) {
            $this->syncDatesFromMonthYear();
        }
    }

    public function updatedFromDate(): void
    {
        $this->periodMode = 'custom';
        $this->quickPreset = 'custom';
        if ($this->fromDate !== '' && $this->toDate !== '' && $this->fromDate > $this->toDate) {
            [$this->fromDate, $this->toDate] = [$this->toDate, $this->fromDate];
        }
    }

    public function updatedToDate(): void
    {
        $this->periodMode = 'custom';
        $this->quickPreset = 'custom';
        if ($this->fromDate !== '' && $this->toDate !== '' && $this->fromDate > $this->toDate) {
            [$this->fromDate, $this->toDate] = [$this->toDate, $this->fromDate];
        }
    }

    public function applyQuickPreset(string $preset): void
    {
        $now = now();
        $this->quickPreset = $preset;

        switch ($preset) {
            case 'today':
                $this->periodMode = 'custom';
                $this->fromDate = $now->toDateString();
                $this->toDate = $now->toDateString();
                break;
            case 'yesterday':
                $y = $now->copy()->subDay();
                $this->periodMode = 'custom';
                $this->fromDate = $y->toDateString();
                $this->toDate = $y->toDateString();
                break;
            case 'last_7_days':
                $this->periodMode = 'custom';
                $this->fromDate = $now->copy()->subDays(6)->toDateString();
                $this->toDate = $now->toDateString();
                break;
            case 'last_30_days':
                $this->periodMode = 'custom';
                $this->fromDate = $now->copy()->subDays(29)->toDateString();
                $this->toDate = $now->toDateString();
                break;
            case 'this_month':
                $this->periodMode = 'monthly';
                $this->reportMonth = (int) $now->month;
                $this->reportYear = (int) $now->year;
                $this->syncDatesFromMonthYear();
                break;
            case 'last_month':
                $lm = $now->copy()->subMonthNoOverflow();
                $this->periodMode = 'monthly';
                $this->reportMonth = (int) $lm->month;
                $this->reportYear = (int) $lm->year;
                $this->syncDatesFromMonthYear();
                break;
            case 'this_quarter':
                $this->periodMode = 'custom';
                $this->fromDate = $now->copy()->firstOfQuarter()->toDateString();
                $this->toDate = $now->copy()->lastOfQuarter()->toDateString();
                break;
            case 'this_year':
                $this->periodMode = 'yearly';
                $this->reportYear = (int) $now->year;
                $this->syncDatesFromMonthYear();
                break;
            case 'fy_india':
                $fyStartYear = $now->month >= 4 ? (int) $now->year : (int) $now->year - 1;
                $this->periodMode = 'custom';
                $this->fromDate = sprintf('%04d-04-01', $fyStartYear);
                $this->toDate = sprintf('%04d-03-31', $fyStartYear + 1);
                break;
        }
    }

    public function resetReportFilters(): void
    {
        $this->filterPropertyId = '';
        $this->filterStatus = '';
        $this->filterChannel = '';
        $this->filterPaymentMethod = '';
        $this->searchQuery = '';
        $this->applyQuickPreset('this_month');
    }

    private function syncDatesFromMonthYear(): void
    {
        $month = max(1, min(12, $this->reportMonth ?: (int) now()->month));
        $year = max(2020, min(2035, $this->reportYear ?: (int) now()->year));
        $this->reportMonth = $month;
        $this->reportYear = $year;

        if ($this->periodMode === 'monthly') {
            $anchor = Carbon::create($year, $month, 1);
            $this->fromDate = $anchor->copy()->startOfMonth()->toDateString();
            $this->toDate = $anchor->copy()->endOfMonth()->toDateString();
        } elseif ($this->periodMode === 'yearly') {
            $this->fromDate = sprintf('%04d-01-01', $year);
            $this->toDate = sprintf('%04d-12-31', $year);
        }
    }

    private function assertAdminOnly(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403, 'Only Super Admin / Global Admin may inspect, edit, or delete report ledger records.');
    }

    public function openRecordModal(string $entity, int $id, string $mode = 'view'): void
    {
        $this->assertAdminOnly();
        $this->errorMessage = null;
        $this->modalMode = in_array($mode, ['view', 'edit'], true) ? $mode : 'view';
        $this->modalEntity = $entity;
        $this->modalRecordId = $id;
        $this->modalSnapshot = [];

        if ($entity === 'property') {
            $prop = Property::query()->findOrFail($id);
            $this->editTitle = (string) $prop->name;
            $this->editArea = (string) ($prop->area ?? '');
            $this->editPhone = (string) ($prop->contact_phone ?? '');
            $this->editEmail = (string) ($prop->contact_email ?? '');
            $this->editIsActive = (bool) $prop->is_active;
            $this->editNotes = (string) ($prop->short_summary ?? '');
            $this->modalSnapshot = [
                'Code' => $prop->code,
                'Property Name' => $prop->name,
                'Area / City' => trim("{$prop->area}, {$prop->city}", ', '),
                'Inventory Mode' => $prop->inventory_mode?->label() ?? '',
                'Phone' => $prop->contact_phone ?? '—',
                'Email' => $prop->contact_email ?? '—',
                'GSTIN' => $prop->gstin ?: 'Unregistered / Group',
                'Status' => $prop->is_active ? 'Active' : 'Inactive',
            ];
        } elseif ($entity === 'room') {
            $room = Room::query()->with(['property:id,code,name', 'roomType:id,name,base_rate'])->findOrFail($id);
            $this->editTitle = (string) $room->room_number;
            $this->editStatus = $room->operational_status->value;
            $this->editSecondaryStatus = $room->housekeeping_status->value;
            $this->editNotes = (string) ($room->notes ?? '');
            $this->modalSnapshot = [
                'Property' => "{$room->property?->code} — {$room->property?->name}",
                'Room Number' => $room->room_number,
                'Category' => $room->roomType?->name ?? 'Standard',
                'Base Tariff' => '₹'.number_format((float) ($room->roomType?->base_rate ?? 0), 2),
                'Operational Status' => strtoupper($room->operational_status->value),
                'Housekeeping' => strtoupper($room->housekeeping_status->value),
                'Floor / Wing' => $room->floor_label ?: 'Main Wing',
                'Notes' => $room->notes ?: '—',
            ];
        } elseif ($entity === 'bed') {
            $bed = Bed::query()->with(['property:id,code,name', 'room.roomType:id,name,base_rate'])->findOrFail($id);
            $this->editTitle = (string) $bed->bed_code;
            $this->editStatus = $bed->operational_status->value;
            $this->editSecondaryStatus = $bed->housekeeping_status->value;
            $this->editNotes = (string) ($bed->notes ?? '');
            $this->modalSnapshot = [
                'Property' => "{$bed->property?->code} — {$bed->property?->name}",
                'Dormitory Bed / Pod' => $bed->bed_code,
                'Dorm Room' => $bed->room?->room_number ?? '—',
                'Category' => $bed->room?->roomType?->name ?? 'Dormitory',
                'Operational Status' => strtoupper($bed->operational_status->value),
                'Housekeeping' => strtoupper($bed->housekeeping_status->value),
                'Notes' => $bed->notes ?: '—',
            ];
        } elseif ($entity === 'booking') {
            $booking = Booking::query()->with(['property:id,code,name', 'guest:id,full_name,phone,email'])->findOrFail($id);
            $this->editTitle = $booking->booking_number;
            $this->editStatus = $booking->status->value;
            $this->editDateOne = $booking->check_in_date?->toDateString() ?? '';
            $this->editDateTwo = $booking->check_out_date?->toDateString() ?? '';
            $this->editNotes = (string) ($booking->special_requests ?? '');
            $this->modalSnapshot = [
                'Booking #' => $booking->booking_number,
                'Property' => "{$booking->property?->code} — {$booking->property?->name}",
                'Primary Guest' => "{$booking->guest?->full_name} ({$booking->guest?->phone})",
                'Stay Window' => ($booking->check_in_date?->toDateString() ?? '').' → '.($booking->check_out_date?->toDateString() ?? '')." ({$booking->nights}N)",
                'Status' => $booking->status->label(),
                'Channel' => $booking->channel->label(),
                'Pricing Mode' => $booking->pricingModeLabel(),
                'Grand Total' => '₹'.number_format((float) $booking->total_amount, 2),
                'Paid / Balance Due' => '₹'.number_format((float) $booking->paid_amount, 2).' / ₹'.number_format((float) $booking->balance_due, 2),
                'Special Requests' => $booking->special_requests ?: '—',
                'Folio Link' => route('admin.bookings.show', $booking),
            ];
        } elseif ($entity === 'invoice') {
            $inv = Invoice::query()->with(['property:id,code,name', 'booking:id,booking_number', 'guest:id,full_name,company_name,company_gstin'])->findOrFail($id);
            $this->editTitle = $inv->invoice_number;
            $this->editStatus = (string) $inv->status;
            $this->editArea = (string) ($inv->place_of_supply_state ?? 'West Bengal');
            $this->editDateOne = $inv->issue_date?->toDateString() ?? '';
            $this->editNotes = (string) ($inv->notes ?? '');
            $this->modalSnapshot = [
                'Invoice #' => $inv->invoice_number,
                'Booking #' => $inv->booking?->booking_number ?? '—',
                'Property' => $inv->property?->code ?? '—',
                'Billed Party' => $inv->guest?->company_name ?: ($inv->guest?->full_name ?? 'Guest'),
                'GSTIN' => $inv->guest?->company_gstin ?: 'B2C Unregistered',
                'Issue Date' => $inv->issue_date?->toDateString() ?? '',
                'Taxable Value' => '₹'.number_format((float) $inv->taxable_amount, 2),
                'CGST / SGST / IGST' => '₹'.number_format((float) $inv->cgst_amount, 2).' / ₹'.number_format((float) $inv->sgst_amount, 2).' / ₹'.number_format((float) $inv->igst_amount, 2),
                'Invoice Total' => '₹'.number_format((float) $inv->total_amount, 2),
                'Status' => strtoupper((string) $inv->status),
                'Print Link' => route('admin.invoices.print', $inv),
            ];
        }

        $this->showRecordModal = true;
    }

    public function closeRecordModal(): void
    {
        $this->showRecordModal = false;
    }

    public function saveRecordChanges(AuditService $audit): void
    {
        $this->assertAdminOnly();
        $user = auth()->user();

        if ($this->modalEntity === 'property') {
            $this->validate([
                'editTitle' => ['required', 'string', 'max:150'],
                'editArea' => ['nullable', 'string', 'max:100'],
                'editPhone' => ['nullable', 'string', 'max:32'],
                'editEmail' => ['nullable', 'email', 'max:150'],
            ]);
            $prop = Property::query()->findOrFail($this->modalRecordId);
            $before = $prop->only(['name', 'area', 'contact_phone', 'contact_email', 'is_active', 'short_summary']);
            $prop->update([
                'name' => trim($this->editTitle),
                'area' => trim($this->editArea) ?: $prop->area,
                'contact_phone' => trim($this->editPhone) ?: $prop->contact_phone,
                'contact_email' => trim($this->editEmail) ?: $prop->contact_email,
                'is_active' => $this->editIsActive,
                'short_summary' => trim($this->editNotes) ?: $prop->short_summary,
            ]);
            $audit->record('reports.property_updated', $user, $prop->organization_id, $prop->id, $prop, $before, $prop->only(array_keys($before)));
            $this->flashMessage = "Property '{$prop->name}' updated from Intelligence Register.";
        } elseif ($this->modalEntity === 'room') {
            $room = Room::query()->findOrFail($this->modalRecordId);
            $this->validate([
                'editTitle' => ['required', 'string', 'max:32'],
                'editStatus' => ['required', 'string'],
                'editSecondaryStatus' => ['required', 'string'],
            ]);
            $room->update([
                'room_number' => trim($this->editTitle),
                'operational_status' => $this->editStatus,
                'housekeeping_status' => $this->editSecondaryStatus,
                'notes' => trim($this->editNotes) ?: null,
            ]);
            $audit->record('reports.room_updated', $user, $room->organization_id, $room->property_id, $room);
            $this->flashMessage = "Room {$room->room_number} updated.";
        } elseif ($this->modalEntity === 'bed') {
            $bed = Bed::query()->findOrFail($this->modalRecordId);
            $this->validate([
                'editTitle' => ['required', 'string', 'max:32'],
                'editStatus' => ['required', 'string'],
                'editSecondaryStatus' => ['required', 'string'],
            ]);
            $bed->update([
                'bed_code' => strtoupper(trim($this->editTitle)),
                'operational_status' => $this->editStatus,
                'housekeeping_status' => $this->editSecondaryStatus,
                'notes' => trim($this->editNotes) ?: null,
            ]);
            $audit->record('reports.bed_updated', $user, $bed->organization_id, $bed->property_id, $bed);
            $this->flashMessage = "Dorm Bed {$bed->bed_code} updated.";
        } elseif ($this->modalEntity === 'booking') {
            $booking = Booking::query()->findOrFail($this->modalRecordId);
            $this->validate([
                'editStatus' => ['required', 'string'],
            ]);
            $before = $booking->only(['status', 'special_requests']);
            $booking->update([
                'status' => $this->editStatus,
                'special_requests' => trim($this->editNotes) ?: null,
            ]);
            $audit->record('reports.booking_updated', $user, $booking->organization_id, $booking->property_id, $booking, $before, ['status' => $this->editStatus, 'special_requests' => $booking->special_requests]);
            $this->flashMessage = "Booking {$booking->booking_number} updated.";
        } elseif ($this->modalEntity === 'invoice') {
            $inv = Invoice::query()->findOrFail($this->modalRecordId);
            $this->validate([
                'editStatus' => ['required', 'string', 'max:32'],
                'editArea' => ['required', 'string', 'max:80'],
                'editDateOne' => ['required', 'date'],
            ]);
            $inv->update([
                'status' => strtolower(trim($this->editStatus)),
                'place_of_supply_state' => trim($this->editArea),
                'issue_date' => $this->editDateOne,
                'notes' => trim($this->editNotes) ?: null,
            ]);
            $audit->record('reports.invoice_updated', $user, $inv->organization_id, $inv->property_id, $inv);
            $this->flashMessage = "Invoice {$inv->invoice_number} updated.";
        }

        $this->showRecordModal = false;
    }

    public function deleteReportRecord(string $entity, int $id, AuditService $audit): void
    {
        $this->assertAdminOnly();
        $user = auth()->user();

        try {
            DB::transaction(function () use ($entity, $id, $user, $audit): void {
                if ($entity === 'property') {
                    $prop = Property::query()->findOrFail($id);
                    $hasCheckedIn = Booking::query()
                        ->where('property_id', $prop->id)
                        ->where('status', BookingStatus::CheckedIn->value)
                        ->exists();
                    if ($hasCheckedIn) {
                        $prop->update(['is_active' => false]);
                        $audit->record('reports.property_archived', $user, $prop->organization_id, $prop->id, $prop);
                        $this->flashMessage = "Property '{$prop->name}' has active checked-in guests — marked Inactive safely.";

                        return;
                    }
                    $name = $prop->name;
                    $orgId = $prop->organization_id;
                    $prop->delete();
                    $audit->record('reports.property_deleted', $user, $orgId, null, null, ['id' => $id, 'name' => $name], null);
                    $this->flashMessage = "Property '{$name}' deleted permanently.";
                } elseif ($entity === 'room') {
                    $room = Room::query()->findOrFail($id);
                    $num = $room->room_number;
                    $orgId = $room->organization_id;
                    $propId = $room->property_id;
                    $room->delete();
                    $audit->record('reports.room_deleted', $user, $orgId, $propId, null, ['id' => $id, 'room_number' => $num], null);
                    $this->flashMessage = "Room {$num} deleted.";
                } elseif ($entity === 'bed') {
                    $bed = Bed::query()->findOrFail($id);
                    $code = $bed->bed_code;
                    $orgId = $bed->organization_id;
                    $propId = $bed->property_id;
                    $bed->delete();
                    $audit->record('reports.bed_deleted', $user, $orgId, $propId, null, ['id' => $id, 'bed_code' => $code], null);
                    $this->flashMessage = "Dorm Bed {$code} deleted.";
                } elseif ($entity === 'booking') {
                    $booking = Booking::query()->findOrFail($id);
                    $num = $booking->booking_number;
                    $orgId = $booking->organization_id;
                    $propId = $booking->property_id;
                    $booking->allocations()->delete();
                    $booking->items()->delete();
                    $booking->delete();
                    $audit->record('reports.booking_deleted', $user, $orgId, $propId, null, ['id' => $id, 'booking_number' => $num], null);
                    $this->flashMessage = "Booking {$num} deleted.";
                } elseif ($entity === 'invoice') {
                    $inv = Invoice::query()->findOrFail($id);
                    $num = $inv->invoice_number;
                    $orgId = $inv->organization_id;
                    $propId = $inv->property_id;
                    $inv->delete();
                    $audit->record('reports.invoice_deleted', $user, $orgId, $propId, null, ['id' => $id, 'invoice_number' => $num], null);
                    $this->flashMessage = "GST Invoice {$num} deleted.";
                }
            });
            $this->showRecordModal = false;
        } catch (\Throwable $e) {
            $this->errorMessage = 'Could not delete record: '.$e->getMessage();
        }
    }

    private function resolvedScopeIds(PropertyContext $context): array
    {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);
        if ($this->filterPropertyId !== '' && in_array((int) $this->filterPropertyId, $scopeIds, true)) {
            return [(int) $this->filterPropertyId];
        }

        return $scopeIds;
    }

    public function exportCsv(PropertyContext $context, ReportingService $reports): StreamedResponse
    {
        abort_unless($this->canViewReports(), 403);
        $scopeIds = $this->resolvedScopeIds($context);
        $from = Carbon::parse($this->fromDate ?: now()->startOfMonth()->toDateString());
        $to = Carbon::parse($this->toDate ?: now()->endOfMonth()->toDateString());

        $tab = $this->activeTab;

        return response()->streamDownload(function () use ($reports, $scopeIds, $from, $to, $tab): void {
            $out = fopen('php://output', 'w');

            if ($tab === 'units') {
                fputcsv($out, ['S.No.', 'Property Code', 'Property Name', 'Physical Unit', 'Unit Type', 'Category', 'HK Status', 'Op Status', 'Available Nights', 'Occupied Nights', 'Occupancy %', 'Attributed Revenue']);
                foreach ($reports->unitUtilizationReport($scopeIds, $from, $to) as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1, $row['property_code'], $row['property_name'], $row['unit_label'], $row['unit_type'],
                        $row['room_type'], $row['hk_status'], $row['op_status'], $row['available_nights'],
                        $row['nights_sold'], $row['occupancy_percent'], $row['revenue'],
                    ]);
                }
            } elseif ($tab === 'bookings') {
                fputcsv($out, ['S.No.', 'Booking #', 'Property', 'Guest', 'Phone', 'Units', 'Check-In', 'Check-Out', 'Nights', 'Channel', 'Status', 'Pricing Mode', 'Room Subtotal', 'Extra Charges (F&B/Act)', 'Discount', 'Advance Paid', 'GST', 'Total', 'Paid', 'Balance Due']);
                foreach ($reports->detailedBookingsRegister($scopeIds, $from, $to, $this->filterStatus, $this->filterChannel, $this->searchQuery) as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1, $row['booking_number'], $row['property_code'], $row['guest_name'], $row['guest_phone'],
                        $row['units'], $row['check_in'], $row['check_out'], $row['nights'], $row['channel'],
                        $row['status'], $row['pricing_mode'], $row['subtotal'], $row['extra_charges'], $row['discount'],
                        $row['advance_paid'], $row['tax_amount'], $row['total_amount'], $row['paid_amount'], $row['balance_due'],
                    ]);
                }
            } elseif ($tab === 'gst_finance') {
                fputcsv($out, ['S.No.', 'Invoice #', 'Type', 'Issue Date', 'Property', 'Booking #', 'Billed Party', 'GSTIN', 'Supply State', 'Taxable Value', 'CGST', 'SGST', 'IGST', 'Total Tax', 'Invoice Total', 'Paid', 'Due', 'Status']);
                $gst = $reports->gstAndFinanceRegister($scopeIds, $from, $to, $this->searchQuery);
                foreach ($gst['rows'] as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1, $row['invoice_number'], $row['invoice_type'], $row['issue_date'], $row['property_code'],
                        $row['booking_number'], $row['guest_name'], $row['gstin'], $row['place_of_supply'],
                        $row['taxable_amount'], $row['cgst_amount'], $row['sgst_amount'], $row['igst_amount'],
                        $row['total_tax'], $row['total_amount'], $row['paid_amount'], $row['due_amount'], $row['status'],
                    ]);
                }
            } elseif ($tab === 'payments_cashbook') {
                fputcsv($out, ['S.No.', 'Receipt #', 'Payment Ref', 'Paid At', 'Property', 'Booking #', 'Guest', 'Phone', 'Payment Mode', 'Advance?', 'UTR / External Ref', 'Amount', 'Status']);
                $cashbook = $reports->paymentsCashbookRegister($scopeIds, $from, $to, $this->filterPaymentMethod, $this->searchQuery);
                foreach ($cashbook['rows'] as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1, $row['receipt_number'], $row['payment_reference'], $row['paid_at'], $row['property_code'],
                        $row['booking_number'], $row['guest_name'], $row['guest_phone'], $row['method_label'],
                        $row['is_advance'] ? 'YES' : 'NO', $row['external_reference'], $row['amount'], $row['status'],
                    ]);
                }
            } elseif ($tab === 'dining_activities') {
                $dining = $reports->diningAndActivitiesRegister($scopeIds, $from, $to, $this->searchQuery);
                fputcsv($out, ['S.No.', 'Order #', 'Bill #', 'Date/Time', 'Property', 'Guest', 'Zone', 'Spot/Table/Room', 'Payment Mode', 'Subtotal', 'Discount', 'GST', 'Grand Total', 'Status']);
                foreach ($dining['orders'] as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1, $row['order_number'], $row['bill_number'], $row['created_at'], $row['property_code'],
                        $row['guest_name'], $row['zone'], $row['location'], $row['payment_mode'],
                        $row['subtotal'], $row['discount'], $row['tax'], $row['total'], $row['status'],
                    ]);
                }
            } elseif ($tab === 'expenses_ops') {
                $ops = $reports->expensesAndOperationsRegister($scopeIds, $from, $to);
                fputcsv($out, ['S.No.', 'Expense Date', 'Property', 'Category', 'Title / Description', 'Vendor', 'Payment Mode', 'Amount', 'Tax', 'Approval Status', 'Recorded By']);
                foreach ($ops['expenses'] as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1, $row['expense_date'], $row['property_code'], $row['category'], $row['title'],
                        $row['vendor_name'], $row['payment_method'], $row['amount'], $row['tax_amount'],
                        $row['approval_status'], $row['recorded_by'],
                    ]);
                }
            } else {
                fputcsv($out, ['S.No.', 'Property Code', 'Property Name', 'Mode', 'Total Units', 'Occupied Nights', 'Occupancy %', 'ADR', 'RevPAR', 'Booked Revenue', 'Net Collected', 'Outstanding Balance', 'Expenses']);
                foreach ($reports->propertyComparison($scopeIds, $from, $to) as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1,
                        $row['property']->code,
                        $row['property']->name,
                        $row['property']->inventory_mode->value,
                        $row['total_units'],
                        $row['occupied_nights'],
                        $row['occupancy_percent'],
                        $row['adr'],
                        $row['revpar'],
                        $row['booked_revenue'],
                        $row['net_collected'],
                        $row['outstanding_balances'],
                        $row['approved_expenses'],
                    ]);
                }
            }

            fclose($out);
        }, "hcn-detailed-{$tab}-report-".$from->format('Ymd').'-to-'.$to->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportMasterWorkbookCsv(PropertyContext $context, ReportingService $reports): StreamedResponse
    {
        abort_unless($this->canViewReports(), 403);
        $user = auth()->user();
        $scopeIds = $this->resolvedScopeIds($context);
        $from = Carbon::parse($this->fromDate ?: now()->startOfMonth()->toDateString());
        $to = Carbon::parse($this->toDate ?: now()->endOfMonth()->toDateString());

        return response()->streamDownload(function () use ($reports, $scopeIds, $from, $to, $user): void {
            $out = fopen('php://output', 'w');

            $kpis = $reports->kpiSummary($scopeIds, $from, $to);
            $trend = $reports->periodTrendBreakdown($scopeIds, $from, $to);
            $comparison = $reports->propertyComparison($scopeIds, $from, $to);
            $bookings = $reports->detailedBookingsRegister($scopeIds, $from, $to, $this->filterStatus, $this->filterChannel, $this->searchQuery);
            $gst = $reports->gstAndFinanceRegister($scopeIds, $from, $to, $this->searchQuery);
            $cashbook = $reports->paymentsCashbookRegister($scopeIds, $from, $to, $this->filterPaymentMethod, $this->searchQuery);
            $dining = $reports->diningAndActivitiesRegister($scopeIds, $from, $to, $this->searchQuery);
            $ops = $reports->expensesAndOperationsRegister($scopeIds, $from, $to);

            fputcsv($out, ['HCN HOSPITALITY — MASTER INTELLIGENCE & FINANCIAL REPORT']);
            fputcsv($out, ['Period Mode', strtoupper($this->periodMode), 'From Date', $from->toDateString(), 'To Date', $to->toDateString(), 'Exported By', $user?->name ?? 'Staff']);
            fputcsv($out, []);

            fputcsv($out, ['SECTION 1: EXECUTIVE KPI SUMMARY']);
            fputcsv($out, ['Occupancy %', 'Occupied Nights', 'Sellable Nights', 'ADR', 'RevPAR', 'ALOS', 'Booked Revenue', 'Discounts', 'GST Taxes', 'Net Cash Collected', 'Outstanding Due', 'Approved Expenses']);
            fputcsv($out, [
                $kpis['occupancy_percent'], $kpis['occupied_nights'], $kpis['sellable_unit_nights'],
                $kpis['adr'], $kpis['revpar'], $kpis['alos'], $kpis['booked_revenue'],
                $kpis['discounts'], $kpis['taxes'], $kpis['net_collected'],
                $kpis['outstanding_balances'], $kpis['approved_expenses'],
            ]);
            fputcsv($out, []);

            fputcsv($out, ['SECTION 2: '.strtoupper($trend['granularity']).' PERIOD TREND BREAKDOWN']);
            fputcsv($out, ['S.No.', 'Period', 'Occupied Nights', 'Check-Ins', 'Room Booked Revenue', 'F&B Revenue', 'GST Tax', 'Cash Collected', 'Expenses', 'Net Cash Surplus']);
            foreach ($trend['rows'] as $idx => $tr) {
                fputcsv($out, [
                    $idx + 1, $tr['period_label'], $tr['occupied_nights'], $tr['checkins_count'],
                    $tr['booked_revenue'], $tr['fnb_revenue'], $tr['tax_amount'],
                    $tr['collected_cash'], $tr['expenses'], $tr['net_surplus'],
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['SECTION 3: PROPERTY-WISE COMPARISON']);
            fputcsv($out, ['S.No.', 'Code', 'Property Name', 'Units', 'Occupied Nights', 'Occ %', 'ADR', 'RevPAR', 'Booked Revenue', 'Net Collected', 'Outstanding', 'Expenses']);
            foreach ($comparison as $idx => $row) {
                fputcsv($out, [
                    $idx + 1, $row['property']->code, $row['property']->name, $row['total_units'],
                    $row['occupied_nights'], $row['occupancy_percent'], $row['adr'], $row['revpar'],
                    $row['booked_revenue'], $row['net_collected'], $row['outstanding_balances'], $row['approved_expenses'],
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['SECTION 4: DETAILED BOOKINGS REGISTER']);
            fputcsv($out, ['S.No.', 'Booking #', 'Property', 'Guest', 'Check-In', 'Check-Out', 'Nights', 'Channel', 'Status', 'Total', 'Paid', 'Due']);
            foreach ($bookings as $idx => $br) {
                fputcsv($out, [
                    $idx + 1, $br['booking_number'], $br['property_code'], $br['guest_name'],
                    $br['check_in'], $br['check_out'], $br['nights'], $br['channel'],
                    $br['status'], $br['total_amount'], $br['paid_amount'], $br['balance_due'],
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['SECTION 5: GST TAX & INVOICE COMPLIANCE REGISTER']);
            fputcsv($out, ['S.No.', 'Invoice #', 'Issue Date', 'Property', 'Billed Party', 'GSTIN', 'Taxable', 'CGST', 'SGST', 'IGST', 'Grand Total']);
            foreach ($gst['rows'] as $idx => $gr) {
                fputcsv($out, [
                    $idx + 1, $gr['invoice_number'], $gr['issue_date'], $gr['property_code'],
                    $gr['guest_name'], $gr['gstin'], $gr['taxable_amount'], $gr['cgst_amount'],
                    $gr['sgst_amount'], $gr['igst_amount'], $gr['total_amount'],
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['SECTION 6: PAYMENT CASHBOOK REGISTER']);
            fputcsv($out, ['S.No.', 'Receipt #', 'Paid At', 'Property', 'Booking #', 'Guest', 'Mode', 'Advance?', 'Amount', 'Status']);
            foreach ($cashbook['rows'] as $idx => $pr) {
                fputcsv($out, [
                    $idx + 1, $pr['receipt_number'], $pr['paid_at'], $pr['property_code'],
                    $pr['booking_number'], $pr['guest_name'], $pr['method_label'],
                    $pr['is_advance'] ? 'YES' : 'NO', $pr['amount'], $pr['status'],
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['SECTION 7: F&B DINING & ACTIVITIES SUMMARY']);
            fputcsv($out, ['Orders Count', 'F&B Subtotal', 'F&B Discount', 'F&B Tax', 'F&B Grand Total', 'Posted to Room Folio', 'Table Reservations', 'Activity Passes', 'Activity Revenue']);
            $ds = $dining['summary'];
            fputcsv($out, [
                $ds['orders_count'], $ds['fnb_subtotal'], $ds['fnb_discount'], $ds['fnb_tax'],
                $ds['fnb_total'], $ds['folio_posted'], $ds['table_reservations'],
                $ds['activity_passes'], $ds['activity_revenue'],
            ]);
            fputcsv($out, []);

            fputcsv($out, ['SECTION 8: EXPENSES & OPERATIONS REGISTER']);
            fputcsv($out, ['S.No.', 'Date', 'Property', 'Category', 'Title', 'Vendor', 'Amount', 'Status']);
            foreach ($ops['expenses'] as $idx => $ex) {
                fputcsv($out, [
                    $idx + 1, $ex['expense_date'], $ex['property_code'], $ex['category'],
                    $ex['title'], $ex['vendor_name'], $ex['amount'], $ex['approval_status'],
                ]);
            }

            fclose($out);
        }, 'hcn-master-intelligence-workbook-'.$from->format('Ymd').'-to-'.$to->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function render(PropertyContext $context, ReportingService $reports): View
    {
        $user = auth()->user();
        $accessibleProps = $context->accessibleProperties($user);
        $scopeIds = $this->resolvedScopeIds($context);
        $from = Carbon::parse($this->fromDate ?: now()->startOfMonth()->toDateString());
        $to = Carbon::parse($this->toDate ?: now()->endOfMonth()->toDateString());
        $currentYear = (int) now()->year;

        return view('livewire.admin.reports-and-intelligence', [
            'isAdminOnly' => (bool) $user?->isAdminOnly(),
            'isPropertyManager' => (bool) $user?->hasRoleSlug([RoleSlug::PropertyManager->value]),
            'properties' => $accessibleProps,
            'fromCarbon' => $from,
            'toCarbon' => $to,
            'periodDays' => max(1, $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1),
            'kpis' => $reports->kpiSummary($scopeIds, $from, $to),
            'comparison' => $reports->propertyComparison($scopeIds, $from, $to),
            'periodTrend' => $this->activeTab === 'executive' ? $reports->periodTrendBreakdown($scopeIds, $from, $to) : ['granularity' => 'daily', 'rows' => []],
            'unitRows' => $this->activeTab === 'units' ? $reports->unitUtilizationReport($scopeIds, $from, $to) : [],
            'bookingRows' => $this->activeTab === 'bookings' ? $reports->detailedBookingsRegister($scopeIds, $from, $to, $this->filterStatus, $this->filterChannel, $this->searchQuery) : [],
            'gstReport' => $this->activeTab === 'gst_finance' ? $reports->gstAndFinanceRegister($scopeIds, $from, $to, $this->searchQuery) : ['summary' => [], 'rows' => []],
            'paymentsReport' => $this->activeTab === 'payments_cashbook' ? $reports->paymentsCashbookRegister($scopeIds, $from, $to, $this->filterPaymentMethod, $this->searchQuery) : ['summary' => [], 'rows' => []],
            'diningReport' => $this->activeTab === 'dining_activities' ? $reports->diningAndActivitiesRegister($scopeIds, $from, $to, $this->searchQuery) : ['available' => false, 'summary' => [], 'orders' => [], 'activities' => []],
            'expensesReport' => $this->activeTab === 'expenses_ops' ? $reports->expensesAndOperationsRegister($scopeIds, $from, $to) : ['summary' => [], 'expenses' => []],
            'statuses' => BookingStatus::cases(),
            'channels' => BookingChannel::cases(),
            'paymentMethods' => PaymentMethod::cases(),
            'unitStatuses' => UnitStatus::cases(),
            'hkStatuses' => HousekeepingStatus::cases(),
            'years' => range($currentYear - 4, $currentYear + 2),
            'months' => [
                1 => 'January',
                2 => 'February',
                3 => 'March',
                4 => 'April',
                5 => 'May',
                6 => 'June',
                7 => 'July',
                8 => 'August',
                9 => 'September',
                10 => 'October',
                11 => 'November',
                12 => 'December',
            ],
        ]);
    }
}
