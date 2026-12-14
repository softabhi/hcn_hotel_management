<?php

namespace Modules\HrmsAndPayroll\Livewire\Admin;

use App\Models\Property;
use App\Services\AuditService;
use App\Services\ModuleManagerService;
use App\Services\PropertyContext;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\HrmsAndPayroll\Models\HrAttendance;
use Modules\HrmsAndPayroll\Models\HrEmployee;
use Modules\HrmsAndPayroll\Models\HrLeaveRequest;
use Modules\HrmsAndPayroll\Models\HrPayroll;
use Modules\HrmsAndPayroll\Services\HrmsAndPayrollService;

#[Layout('layouts.admin')]
#[Title('HRMS, Attendance, Leave & Payroll | HCN Control Centre')]
class HrmsAndPayrollConsole extends Component
{
    public string $activeTab = 'employees';

    public int $propertyId = 0;

    // Employee Form
    public string $empCode = '';

    public string $empName = '';

    public string $empEmail = '';

    public string $empPhone = '';

    public string $empDept = 'Front Office & Reservations';

    public string $empDesignation = 'Guest Relations Executive';

    public string $empShift = 'Morning (07:00 - 15:00)';

    public string $empJoiningDate = '';

    public string $empBasic = '16000';

    public string $empHra = '6400';

    public string $empAllowance = '3600';

    public string $empPf = '1800';

    public string $empPt = '150';

    public string $empBankName = '';

    public string $empBankAccount = '';

    public string $empBankIfsc = '';

    // Attendance Controls
    public string $attendanceDate = '';

    public int $attEmployeeId = 0;

    public string $attStatus = 'present';

    public string $attClockIn = '09:00';

    public string $attClockOut = '18:00';

    public string $attOvertime = '0';

    public string $attRemarks = '';

    // Leave Form
    public int $leaveEmployeeId = 0;

    public string $leaveType = 'casual_leave';

    public string $leaveStartDate = '';

    public string $leaveEndDate = '';

    public string $leaveReason = '';

    // Payroll Controls
    public string $salaryMonth = '';

    // Admin Modal
    public ?string $modalEntity = null;

    public ?string $modalMode = null;

    public ?int $modalId = null;

    /** @var array<string, mixed> */
    public array $editForm = [];

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(PropertyContext $context, ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);
        abort_unless($modules->isActive(ModuleManagerService::MODULE_HRMS_PAYROLL, $user->organization_id), 403);

        $active = $context->activeProperty($user);
        $this->propertyId = $active?->id ?? 0;
        $this->attendanceDate = now()->toDateString();
        $this->empJoiningDate = now()->toDateString();
        $this->leaveStartDate = now()->addDay()->toDateString();
        $this->leaveEndDate = now()->addDays(2)->toDateString();
        $this->salaryMonth = now()->format('Y-m');
    }

    public function submitEmployee(HrmsAndPayrollService $service): void
    {
        $this->validate([
            'empName' => ['required', 'string', 'min:2', 'max:140'],
            'empBasic' => ['required', 'numeric', 'min:0'],
        ]);

        $user = auth()->user();
        $emp = $service->saveEmployee([
            'organization_id' => $user->organization_id,
            'property_id' => $this->propertyId > 0 ? $this->propertyId : null,
            'employee_code' => $this->empCode,
            'full_name' => $this->empName,
            'email' => $this->empEmail,
            'phone' => $this->empPhone,
            'department' => $this->empDept,
            'designation' => $this->empDesignation,
            'shift_name' => $this->empShift,
            'joining_date' => $this->empJoiningDate,
            'basic_salary' => (float) $this->empBasic,
            'hra_amount' => (float) $this->empHra,
            'special_allowance' => (float) $this->empAllowance,
            'pf_deduction' => (float) $this->empPf,
            'professional_tax' => (float) $this->empPt,
            'bank_name' => $this->empBankName,
            'bank_account_number' => $this->empBankAccount,
            'bank_ifsc' => $this->empBankIfsc,
        ], $user);

        $this->reset(['empCode', 'empName', 'empEmail', 'empPhone', 'empBankName', 'empBankAccount', 'empBankIfsc']);
        $this->flashMessage = "Employee {$emp->full_name} ({$emp->employee_code}) enrolled in HRMS.";
    }

    public function bulkMarkTodayPresent(HrmsAndPayrollService $service, PropertyContext $context): void
    {
        $user = auth()->user();
        $scopeIds = $this->propertyId > 0 ? [$this->propertyId] : $context->scopedPropertyIds($user);
        $count = $service->bulkMarkPresentForDate($this->attendanceDate, $user->organization_id, $scopeIds, $user);
        $this->flashMessage = "Bulk attendance recorded for {$count} active staff on {$this->attendanceDate}.";
    }

    public function submitAttendancePunch(HrmsAndPayrollService $service): void
    {
        $this->validate([
            'attEmployeeId' => ['required', 'integer', 'exists:hr_employees,id'],
            'attendanceDate' => ['required', 'date'],
        ]);

        $emp = HrEmployee::query()->findOrFail($this->attEmployeeId);
        $service->markAttendance($emp, [
            'attendance_date' => $this->attendanceDate,
            'status' => $this->attStatus,
            'clock_in_time' => $this->attClockIn,
            'clock_out_time' => $this->attClockOut,
            'overtime_hours' => (float) $this->attOvertime,
            'remarks' => $this->attRemarks,
        ], auth()->user());

        $this->reset(['attRemarks']);
        $this->attOvertime = '0';
        $this->flashMessage = "Attendance updated for {$emp->full_name} ({$this->attStatus}).";
    }

    public function submitLeaveRequest(HrmsAndPayrollService $service): void
    {
        $this->validate([
            'leaveEmployeeId' => ['required', 'integer', 'exists:hr_employees,id'],
            'leaveStartDate' => ['required', 'date'],
            'leaveEndDate' => ['required', 'date', 'after_or_equal:leaveStartDate'],
            'leaveReason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $emp = HrEmployee::query()->findOrFail($this->leaveEmployeeId);
        $lv = $service->createLeaveRequest($emp, [
            'leave_type' => $this->leaveType,
            'start_date' => $this->leaveStartDate,
            'end_date' => $this->leaveEndDate,
            'reason' => $this->leaveReason,
        ]);

        $this->reset(['leaveReason']);
        $this->flashMessage = "Leave application {$lv->leave_code} submitted ({$lv->days_count} days).";
    }

    public function reviewLeave(int $leaveId, string $decision, HrmsAndPayrollService $service): void
    {
        $lv = HrLeaveRequest::query()->findOrFail($leaveId);
        $service->reviewLeaveRequest($lv, $decision, null, auth()->user());
        $this->flashMessage = "Leave {$lv->leave_code} marked as ".strtoupper($decision).'.';
    }

    public function runMonthlyPayroll(HrmsAndPayrollService $service, PropertyContext $context): void
    {
        $this->validate([
            'salaryMonth' => ['required', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $user = auth()->user();
        $scopeIds = $this->propertyId > 0 ? [$this->propertyId] : $context->scopedPropertyIds($user);
        $generated = $service->generateMonthlyPayroll($this->salaryMonth, $user->organization_id, $scopeIds, $user);
        $this->flashMessage = "Generated / refreshed {$generated->count()} payslips for {$this->salaryMonth}.";
    }

    public function disbursePayslip(int $payrollId, HrmsAndPayrollService $service): void
    {
        $p = HrPayroll::query()->findOrFail($payrollId);
        $service->markPayrollPaid($p, 'neft_imps', null, auth()->user());
        $this->flashMessage = "Payslip {$p->payroll_number} marked as PAID via NEFT/IMPS.";
    }

    public function openRecordModal(string $entity, int $id, string $mode = 'view'): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $this->modalEntity = $entity;
        $this->modalMode = $mode;
        $this->modalId = $id;

        if ($entity === 'employee') {
            $e = HrEmployee::query()->findOrFail($id);
            $this->editForm = [
                'employee_code' => $e->employee_code,
                'full_name' => $e->full_name,
                'department' => $e->department,
                'designation' => $e->designation,
                'shift_name' => $e->shift_name,
                'basic_salary' => (string) $e->basic_salary,
                'hra_amount' => (string) $e->hra_amount,
                'special_allowance' => (string) $e->special_allowance,
                'pf_deduction' => (string) $e->pf_deduction,
                'status' => $e->status,
            ];
        } elseif ($entity === 'attendance') {
            $a = HrAttendance::query()->with('employee')->findOrFail($id);
            $this->editForm = [
                'employee' => $a->employee?->full_name ?? '',
                'attendance_date' => $a->attendance_date?->toDateString() ?? '',
                'status' => $a->status,
                'clock_in_time' => (string) ($a->clock_in_time ?? ''),
                'clock_out_time' => (string) ($a->clock_out_time ?? ''),
                'overtime_hours' => (string) $a->overtime_hours,
                'remarks' => (string) ($a->remarks ?? ''),
            ];
        } elseif ($entity === 'leave') {
            $l = HrLeaveRequest::query()->with('employee')->findOrFail($id);
            $this->editForm = [
                'leave_code' => $l->leave_code,
                'employee' => $l->employee?->full_name ?? '',
                'leave_type' => $l->leave_type,
                'days_count' => (string) $l->days_count,
                'status' => $l->status,
                'reason' => $l->reason,
            ];
        } elseif ($entity === 'payroll') {
            $p = HrPayroll::query()->with('employee')->findOrFail($id);
            $this->editForm = [
                'payroll_number' => $p->payroll_number,
                'employee' => $p->employee?->full_name ?? '',
                'salary_month' => $p->salary_month,
                'bonus_amount' => (string) $p->bonus_amount,
                'other_deduction' => (string) $p->other_deduction,
                'net_payable' => (string) $p->net_payable,
                'payment_status' => $p->payment_status,
            ];
        }
    }

    public function closeRecordModal(): void
    {
        $this->modalEntity = null;
        $this->modalMode = null;
        $this->modalId = null;
        $this->editForm = [];
    }

    public function saveRecordModal(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        if ($this->modalEntity === 'employee' && $this->modalId) {
            $e = HrEmployee::query()->findOrFail($this->modalId);
            $e->update([
                'full_name' => trim((string) ($this->editForm['full_name'] ?? $e->full_name)),
                'department' => trim((string) ($this->editForm['department'] ?? $e->department)),
                'designation' => trim((string) ($this->editForm['designation'] ?? $e->designation)),
                'shift_name' => trim((string) ($this->editForm['shift_name'] ?? $e->shift_name)),
                'basic_salary' => max(0, (float) ($this->editForm['basic_salary'] ?? $e->basic_salary)),
                'hra_amount' => max(0, (float) ($this->editForm['hra_amount'] ?? $e->hra_amount)),
                'special_allowance' => max(0, (float) ($this->editForm['special_allowance'] ?? $e->special_allowance)),
                'pf_deduction' => max(0, (float) ($this->editForm['pf_deduction'] ?? $e->pf_deduction)),
                'status' => (string) ($this->editForm['status'] ?? $e->status),
            ]);
            $audit->record('hrms.employee_updated', $user, $e->organization_id, $e->property_id, $e);
            $this->flashMessage = "Updated employee {$e->full_name}.";
        } elseif ($this->modalEntity === 'attendance' && $this->modalId) {
            $a = HrAttendance::query()->findOrFail($this->modalId);
            $a->update([
                'status' => (string) ($this->editForm['status'] ?? $a->status),
                'clock_in_time' => trim((string) ($this->editForm['clock_in_time'] ?? '')) ?: null,
                'clock_out_time' => trim((string) ($this->editForm['clock_out_time'] ?? '')) ?: null,
                'overtime_hours' => max(0, (float) ($this->editForm['overtime_hours'] ?? 0)),
                'remarks' => trim((string) ($this->editForm['remarks'] ?? '')) ?: null,
            ]);
            $audit->record('hrms.attendance_updated', $user, $a->organization_id, $a->property_id, $a);
            $this->flashMessage = 'Updated attendance record.';
        } elseif ($this->modalEntity === 'leave' && $this->modalId) {
            $l = HrLeaveRequest::query()->findOrFail($this->modalId);
            $l->update([
                'leave_type' => (string) ($this->editForm['leave_type'] ?? $l->leave_type),
                'days_count' => max(0.5, (float) ($this->editForm['days_count'] ?? $l->days_count)),
                'status' => (string) ($this->editForm['status'] ?? $l->status),
                'reason' => trim((string) ($this->editForm['reason'] ?? $l->reason)),
            ]);
            $audit->record('hrms.leave_updated', $user, $l->organization_id, $l->property_id, $l);
            $this->flashMessage = "Updated leave {$l->leave_code}.";
        } elseif ($this->modalEntity === 'payroll' && $this->modalId) {
            $p = HrPayroll::query()->findOrFail($this->modalId);
            $bonus = max(0, (float) ($this->editForm['bonus_amount'] ?? 0));
            $otherDed = max(0, (float) ($this->editForm['other_deduction'] ?? 0));
            $gross = round((float) $p->basic_earned + (float) $p->hra_earned + (float) $p->allowances_earned + (float) $p->overtime_pay + $bonus, 2);
            $totDed = round((float) $p->pf_deduction + (float) $p->esi_deduction + (float) $p->pt_deduction + (float) $p->lop_deduction + $otherDed, 2);
            $p->update([
                'bonus_amount' => $bonus,
                'other_deduction' => $otherDed,
                'gross_earnings' => $gross,
                'total_deductions' => $totDed,
                'net_payable' => max(0, round($gross - $totDed, 2)),
                'payment_status' => (string) ($this->editForm['payment_status'] ?? $p->payment_status),
            ]);
            $audit->record('hrms.payroll_updated', $user, $p->organization_id, $p->property_id, $p);
            $this->flashMessage = "Updated payslip {$p->payroll_number}.";
        }

        $this->closeRecordModal();
    }

    public function deleteRecord(string $entity, int $id, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $model = match ($entity) {
            'employee' => HrEmployee::query()->findOrFail($id),
            'attendance' => HrAttendance::query()->findOrFail($id),
            'leave' => HrLeaveRequest::query()->findOrFail($id),
            'payroll' => HrPayroll::query()->findOrFail($id),
        };
        $audit->record("hrms.{$entity}_deleted", $user, $model->organization_id, $model->property_id, $model);
        $model->delete();
        $this->flashMessage = ucfirst($entity).' record deleted.';
    }

    public function render(PropertyContext $context, HrmsAndPayrollService $service): View
    {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);
        $properties = Property::query()->whereIn('id', $scopeIds ?: [0])->orderBy('id')->get();
        $filterPropIds = $this->propertyId > 0 ? [$this->propertyId] : ($scopeIds ?: []);

        $employees = HrEmployee::query()
            ->with('property:id,code,name')
            ->where('organization_id', $user->organization_id)
            ->when($this->propertyId > 0, fn ($q) => $q->where('property_id', $this->propertyId))
            ->when($this->propertyId === 0 && ! $user->hasGlobalPropertyScope(), fn ($q) => $q->whereIn('property_id', $filterPropIds ?: [0]))
            ->orderBy('employee_code')
            ->get();

        if ($this->attEmployeeId === 0 && $employees->isNotEmpty()) {
            $this->attEmployeeId = $employees->first()->id;
            $this->leaveEmployeeId = $employees->first()->id;
        }

        $attendances = HrAttendance::query()
            ->with(['employee:id,employee_code,full_name,department,shift_name', 'property:id,code'])
            ->where('organization_id', $user->organization_id)
            ->whereDate('attendance_date', $this->attendanceDate)
            ->when($this->propertyId > 0, fn ($q) => $q->where('property_id', $this->propertyId))
            ->orderBy('id')
            ->get();

        $leaves = HrLeaveRequest::query()
            ->with(['employee:id,employee_code,full_name,department', 'property:id,code'])
            ->where('organization_id', $user->organization_id)
            ->when($this->propertyId > 0, fn ($q) => $q->where('property_id', $this->propertyId))
            ->latest('id')
            ->limit(100)
            ->get();

        $payrolls = HrPayroll::query()
            ->with(['employee:id,employee_code,full_name,department,designation', 'property:id,code'])
            ->where('organization_id', $user->organization_id)
            ->where('salary_month', $this->salaryMonth)
            ->when($this->propertyId > 0, fn ($q) => $q->where('property_id', $this->propertyId))
            ->orderBy('id')
            ->get();

        return view('hrms-payroll::admin.hrms-and-payroll-console', [
            'properties' => $properties,
            'employees' => $employees,
            'attendances' => $attendances,
            'leaves' => $leaves,
            'payrolls' => $payrolls,
            'departments' => $service->departments(),
            'leaveTypes' => $service->leaveTypes(),
            'isAdminOnly' => $user?->isAdminOnly() ?? false,
        ]);
    }
}
