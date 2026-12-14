<?php

namespace Modules\HrmsAndPayroll\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Services\ModuleManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Modules\HrmsAndPayroll\Models\HrAttendance;
use Modules\HrmsAndPayroll\Models\HrEmployee;
use Modules\HrmsAndPayroll\Models\HrLeaveRequest;
use Modules\HrmsAndPayroll\Models\HrPayroll;

class HrmsAndPayrollApiController extends Controller
{
    public function summary(ModuleManagerService $modules): JsonResponse
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_HRMS_PAYROLL, $orgId)) {
            return response()->json([
                'success' => false,
                'message' => 'HRMS & Payroll module is not active.',
            ], 403);
        }

        $today = now()->toDateString();

        return response()->json([
            'success' => true,
            'message' => 'HRMS summary retrieved.',
            'data' => [
                'active_employees' => HrEmployee::query()->where('organization_id', $orgId)->where('status', 'active')->count(),
                'present_today' => HrAttendance::query()->where('organization_id', $orgId)->whereDate('attendance_date', $today)->whereIn('status', ['present', 'late', 'half_day'])->count(),
                'pending_leaves' => HrLeaveRequest::query()->where('organization_id', $orgId)->where('status', 'pending')->count(),
                'current_month_payslips' => HrPayroll::query()->where('organization_id', $orgId)->where('salary_month', now()->format('Y-m'))->count(),
            ],
        ]);
    }

    public function printPayslip(HrPayroll $payroll): View
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);
        $payroll->load(['employee', 'property.organization']);

        return view('hrms-payroll::admin.payslip-print', [
            'payroll' => $payroll,
            'employee' => $payroll->employee,
        ]);
    }
}
