<?php

namespace Modules\HrmsAndPayroll\Services;

use App\Models\Organization;
use App\Models\User;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\HrmsAndPayroll\Models\HrAttendance;
use Modules\HrmsAndPayroll\Models\HrEmployee;
use Modules\HrmsAndPayroll\Models\HrLeaveRequest;
use Modules\HrmsAndPayroll\Models\HrPayroll;

class HrmsAndPayrollService
{
    public function __construct(
        private readonly AuditService $audit
    ) {}

    /**
     * @return array<int, string>
     */
    public function departments(): array
    {
        return [
            'Front Office & Reservations',
            'Housekeeping & Linen',
            'Culinary, Kitchen & Poolside F&B',
            'Security, Porch & Valet',
            'Engineering & IT Maintenance',
            'Finance, HR & Administration',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function leaveTypes(): array
    {
        return [
            'casual_leave' => 'Casual Leave (CL - Paid)',
            'sick_leave' => 'Medical / Sick Leave (SL - Paid)',
            'earned_leave' => 'Privilege / Earned Leave (EL - Paid)',
            'comp_off' => 'Festival / Shift Comp-Off (Paid)',
            'loss_of_pay' => 'Unpaid Leave (LOP)',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function saveEmployee(array $data, ?User $actor = null): HrEmployee
    {
        $orgId = (int) ($data['organization_id'] ?? $actor?->organization_id ?? Organization::query()->value('id'));
        $code = strtoupper(trim((string) ($data['employee_code'] ?? '')));
        if ($code === '') {
            $nextSeq = HrEmployee::query()->where('organization_id', $orgId)->count() + 1;
            $code = 'EMP-HCN-'.str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);
        }

        $emp = HrEmployee::query()->updateOrCreate(
            ['employee_code' => $code],
            [
                'organization_id' => $orgId,
                'property_id' => ! empty($data['property_id']) ? (int) $data['property_id'] : null,
                'user_id' => ! empty($data['user_id']) ? (int) $data['user_id'] : null,
                'full_name' => trim((string) $data['full_name']),
                'email' => ! empty($data['email']) ? trim((string) $data['email']) : null,
                'phone' => ! empty($data['phone']) ? trim((string) $data['phone']) : null,
                'department' => trim((string) ($data['department'] ?? 'Front Office & Reservations')),
                'designation' => trim((string) ($data['designation'] ?? 'Hospitality Associate')),
                'employment_type' => (string) ($data['employment_type'] ?? 'full_time'),
                'shift_name' => trim((string) ($data['shift_name'] ?? 'Morning (07:00 - 15:00)')),
                'joining_date' => ! empty($data['joining_date']) ? $data['joining_date'] : now()->subMonths(6)->toDateString(),
                'basic_salary' => max(0, (float) ($data['basic_salary'] ?? 15000)),
                'hra_amount' => max(0, (float) ($data['hra_amount'] ?? 6000)),
                'special_allowance' => max(0, (float) ($data['special_allowance'] ?? 4000)),
                'pf_deduction' => max(0, (float) ($data['pf_deduction'] ?? 1800)),
                'esi_deduction' => max(0, (float) ($data['esi_deduction'] ?? 0)),
                'professional_tax' => max(0, (float) ($data['professional_tax'] ?? 150)),
                'pan_number' => ! empty($data['pan_number']) ? strtoupper(trim((string) $data['pan_number'])) : null,
                'uan_number' => ! empty($data['uan_number']) ? trim((string) $data['uan_number']) : null,
                'bank_name' => ! empty($data['bank_name']) ? trim((string) $data['bank_name']) : null,
                'bank_account_number' => ! empty($data['bank_account_number']) ? trim((string) $data['bank_account_number']) : null,
                'bank_ifsc' => ! empty($data['bank_ifsc']) ? strtoupper(trim((string) $data['bank_ifsc'])) : null,
                'emergency_contact' => ! empty($data['emergency_contact']) ? trim((string) $data['emergency_contact']) : null,
                'status' => (string) ($data['status'] ?? 'active'),
            ]
        );

        $this->audit->record('hrms.employee_saved', $actor, $orgId, $emp->property_id, $emp);

        return $emp;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function markAttendance(HrEmployee $employee, array $data, ?User $actor = null): HrAttendance
    {
        $date = Carbon::parse((string) ($data['attendance_date'] ?? now()->toDateString()))->toDateString();
        $status = (string) ($data['status'] ?? 'present');

        $payload = [
            'organization_id' => $employee->organization_id,
            'property_id' => $employee->property_id,
            'status' => $status,
            'clock_in_time' => $data['clock_in_time'] ?? ($status === 'absent' ? null : '09:00'),
            'clock_out_time' => $data['clock_out_time'] ?? ($status === 'absent' ? null : '18:00'),
            'worked_hours' => $status === 'absent' ? 0 : ($status === 'half_day' ? 4.0 : (float) ($data['worked_hours'] ?? 8.5)),
            'overtime_hours' => max(0, (float) ($data['overtime_hours'] ?? 0)),
            'remarks' => ! empty($data['remarks']) ? trim((string) $data['remarks']) : null,
            'marked_by_user_id' => $actor?->id,
        ];

        $existing = HrAttendance::query()
            ->where('hr_employee_id', $employee->id)
            ->whereDate('attendance_date', $date)
            ->first();

        if ($existing) {
            $existing->update($payload);

            return $existing->fresh();
        }

        return HrAttendance::query()->create(array_merge([
            'hr_employee_id' => $employee->id,
            'attendance_date' => $date,
        ], $payload));
    }

    /**
     * @param  array<int, int>  $propertyIds
     */
    public function bulkMarkPresentForDate(string $date, int $organizationId, array $propertyIds = [], ?User $actor = null): int
    {
        $cleanDate = Carbon::parse($date)->toDateString();
        $employees = HrEmployee::query()
            ->where('organization_id', $organizationId)
            ->where('status', 'active')
            ->when(! empty($propertyIds), fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhereIn('property_id', $propertyIds)))
            ->get();

        $count = 0;
        foreach ($employees as $emp) {
            $exists = HrAttendance::query()
                ->where('hr_employee_id', $emp->id)
                ->whereDate('attendance_date', $cleanDate)
                ->exists();

            if (! $exists) {
                HrAttendance::query()->create([
                    'hr_employee_id' => $emp->id,
                    'attendance_date' => $cleanDate,
                    'organization_id' => $emp->organization_id,
                    'property_id' => $emp->property_id,
                    'status' => 'present',
                    'clock_in_time' => '09:00',
                    'clock_out_time' => '18:00',
                    'worked_hours' => 8.5,
                    'overtime_hours' => 0,
                    'marked_by_user_id' => $actor?->id,
                ]);
            }
            $count++;
        }

        return $count;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createLeaveRequest(HrEmployee $employee, array $data): HrLeaveRequest
    {
        $start = Carbon::parse((string) $data['start_date'])->startOfDay();
        $end = Carbon::parse((string) $data['end_date'])->startOfDay();
        $days = max(0.5, (float) ($start->diffInDays($end) + 1));

        return HrLeaveRequest::query()->create([
            'organization_id' => $employee->organization_id,
            'property_id' => $employee->property_id,
            'hr_employee_id' => $employee->id,
            'leave_code' => 'LV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'leave_type' => (string) ($data['leave_type'] ?? 'casual_leave'),
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'days_count' => $days,
            'reason' => trim((string) $data['reason']),
            'status' => 'pending',
        ]);
    }

    public function reviewLeaveRequest(HrLeaveRequest $leave, string $decision, ?string $remarks = null, ?User $actor = null): HrLeaveRequest
    {
        $leave->update([
            'status' => in_array($decision, ['approved', 'rejected'], true) ? $decision : 'pending',
            'reviewed_by_user_id' => $actor?->id,
            'reviewed_at' => now(),
            'admin_remarks' => $remarks,
        ]);

        $this->audit->record('hrms.leave_reviewed', $actor, $leave->organization_id, $leave->property_id, $leave);

        return $leave->fresh();
    }

    /**
     * Generate or recalculate monthly payslips for active employees for YYYY-MM.
     *
     * @param  array<int, int>  $propertyIds
     */
    public function generateMonthlyPayroll(string $salaryMonth, int $organizationId, array $propertyIds = [], ?User $actor = null): Collection
    {
        $monthStart = Carbon::createFromFormat('Y-m', $salaryMonth)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();
        $workingDays = (int) $monthStart->daysInMonth;

        $employees = HrEmployee::query()
            ->where('organization_id', $organizationId)
            ->where('status', 'active')
            ->when(! empty($propertyIds), fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhereIn('property_id', $propertyIds)))
            ->get();

        return DB::transaction(function () use ($employees, $salaryMonth, $monthStart, $monthEnd, $workingDays, $actor, $organizationId): Collection {
            $generated = collect();

            foreach ($employees as $emp) {
                $attRows = HrAttendance::query()
                    ->where('hr_employee_id', $emp->id)
                    ->whereDate('attendance_date', '>=', $monthStart->toDateString())
                    ->whereDate('attendance_date', '<=', $monthEnd->toDateString())
                    ->get();

                $absentDays = (float) $attRows->where('status', 'absent')->count();
                $halfDays = (float) $attRows->where('status', 'half_day')->count() * 0.5;
                $overtimeHours = (float) $attRows->sum('overtime_hours');

                $approvedLeaves = HrLeaveRequest::query()
                    ->where('hr_employee_id', $emp->id)
                    ->where('status', 'approved')
                    ->whereDate('start_date', '<=', $monthEnd->toDateString())
                    ->whereDate('end_date', '>=', $monthStart->toDateString())
                    ->get();

                $paidLeaveDays = (float) $approvedLeaves->where('leave_type', '!=', 'loss_of_pay')->sum('days_count');
                $unpaidLeaveDays = (float) $approvedLeaves->where('leave_type', 'loss_of_pay')->sum('days_count');

                $lopDays = round(min($workingDays, $absentDays + $halfDays + $unpaidLeaveDays), 1);
                $presentDays = round(max(0, $workingDays - $lopDays - $paidLeaveDays), 1);

                $grossFixed = $emp->monthlyGrossCtc();
                $perDayRate = $workingDays > 0 ? ($grossFixed / $workingDays) : 0.0;
                $lopDeduction = round($lopDays * $perDayRate, 2);

                $hourlyRate = $workingDays > 0 ? (($emp->basic_salary / $workingDays) / 8) : 0.0;
                $overtimePay = round($overtimeHours * $hourlyRate * 1.5, 2);

                $grossEarnings = round($grossFixed + $overtimePay, 2);
                $pf = round((float) $emp->pf_deduction, 2);
                $esi = round((float) $emp->esi_deduction, 2);
                $pt = round((float) $emp->professional_tax, 2);
                $totalDeductions = round($pf + $esi + $pt + $lopDeduction, 2);
                $netPayable = round(max(0, $grossEarnings - $totalDeductions), 2);

                $existing = HrPayroll::query()
                    ->where('hr_employee_id', $emp->id)
                    ->where('salary_month', $salaryMonth)
                    ->first();

                $payroll = HrPayroll::query()->updateOrCreate(
                    [
                        'hr_employee_id' => $emp->id,
                        'salary_month' => $salaryMonth,
                    ],
                    [
                        'organization_id' => $organizationId,
                        'property_id' => $emp->property_id,
                        'payroll_number' => $existing?->payroll_number ?? ('PS-'.str_replace('-', '', $salaryMonth).'-'.strtoupper(Str::random(4))),
                        'working_days' => $workingDays,
                        'present_days' => $presentDays,
                        'paid_leave_days' => $paidLeaveDays,
                        'lop_days' => $lopDays,
                        'overtime_hours' => $overtimeHours,
                        'basic_earned' => $emp->basic_salary,
                        'hra_earned' => $emp->hra_amount,
                        'allowances_earned' => $emp->special_allowance,
                        'overtime_pay' => $overtimePay,
                        'gross_earnings' => $grossEarnings,
                        'pf_deduction' => $pf,
                        'esi_deduction' => $esi,
                        'pt_deduction' => $pt,
                        'lop_deduction' => $lopDeduction,
                        'total_deductions' => $totalDeductions,
                        'net_payable' => $netPayable,
                        'generated_by_user_id' => $actor?->id,
                    ]
                );

                $generated->push($payroll);
            }

            $this->audit->record('hrms.payroll_generated', $actor, $organizationId, null, null, null, [
                'salary_month' => $salaryMonth,
                'count' => $generated->count(),
            ]);

            return $generated;
        });
    }

    public function markPayrollPaid(HrPayroll $payroll, string $mode = 'neft_imps', ?string $ref = null, ?User $actor = null): HrPayroll
    {
        $payroll->update([
            'payment_status' => 'paid',
            'payment_mode' => $mode,
            'transaction_ref' => $ref ?: ('UTR'.now()->format('YmdHis')),
            'paid_at' => now(),
        ]);

        $this->audit->record('hrms.payroll_disbursed', $actor, $payroll->organization_id, $payroll->property_id, $payroll);

        return $payroll->fresh();
    }
}
