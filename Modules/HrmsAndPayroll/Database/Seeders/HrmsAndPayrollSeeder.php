<?php

namespace Modules\HrmsAndPayroll\Database\Seeders;

use App\Models\Organization;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\HrmsAndPayroll\Models\HrPayroll;
use Modules\HrmsAndPayroll\Services\HrmsAndPayrollService;

class HrmsAndPayrollSeeder extends Seeder
{
    public function run(?int $organizationId = null): void
    {
        $org = $organizationId ? Organization::query()->find($organizationId) : Organization::query()->first();
        if (! $org || HrPayroll::query()->where('organization_id', $org->id)->exists()) {
            return;
        }

        $props = Property::query()->where('organization_id', $org->id)->get()->keyBy('code');
        $muk = $props->get('HCN-MUK') ?? $props->first();
        $slk = $props->get('HCN-SLK') ?? $muk;
        $bly = $props->get('HCN-BALLY') ?? $muk;
        $owner = User::query()->where('organization_id', $org->id)->where('is_super_admin', true)->first();

        /** @var HrmsAndPayrollService $service */
        $service = app(HrmsAndPayrollService::class);

        $staffSeed = [
            ['EMP-HCN-001', 'Ananya Roy', 'manager.mukundapur@hcnguesthouse.com', '+919830020101', 'Front Office & Reservations', 'Property General Manager', $muk?->id, 'General (09:30 - 18:30)', 32000, 12800, 7200, 1800, 0, 200, 'HDFC Bank', '50100442299101', 'HDFC0001234'],
            ['EMP-HCN-002', 'Sayan Dutta', 'frontdesk.muk@hcnguesthouse.com', '+919830020102', 'Front Office & Reservations', 'Senior Guest Relations Executive', $muk?->id, 'Morning (07:00 - 15:00)', 16500, 6600, 3900, 1800, 0, 150, 'State Bank of India', '38910022114', 'SBIN0004412'],
            ['EMP-HCN-003', 'Mousumi Halder', 'housekeeping.muk@hcnguesthouse.com', '+919830020103', 'Housekeeping & Linen', 'Executive Housekeeper', $muk?->id, 'Morning (07:00 - 15:00)', 14000, 5600, 2900, 1680, 169, 130, 'Axis Bank', '9190100334421', 'UTIB0000411'],
            ['EMP-HCN-004', 'Rohan Dasgupta', 'manager.saltlake@hcnguesthouse.com', '+919830020104', 'Front Office & Reservations', 'Hostel Community & Ops Manager', $slk?->id, 'General (10:00 - 19:00)', 28000, 11200, 5800, 1800, 0, 200, 'ICICI Bank', '000601544210', 'ICIC0000006'],
            ['EMP-HCN-005', 'Chef Debashis Maiti', 'chef.ballygunge@hcnguesthouse.com', '+919830020105', 'Culinary, Kitchen & Poolside F&B', 'Head Sous Chef — Heritage Kitchen', $bly?->id, 'Split Culinary Shift', 26000, 10400, 6600, 1800, 0, 200, 'HDFC Bank', '50100881231102', 'HDFC0000018'],
            ['EMP-HCN-006', 'Bikram Thapa', 'security.muk@hcnguesthouse.com', '+919830020106', 'Security, Porch & Valet', 'Head Porch Security & Valet Marshal', $muk?->id, 'Night (23:00 - 07:00)', 13500, 5400, 2600, 1620, 162, 130, 'Punjab National Bank', '0199000109921', 'PUNB0019900'],
        ];

        $employees = [];
        foreach ($staffSeed as [$code, $name, $email, $phone, $dept, $desig, $propId, $shift, $basic, $hra, $allow, $pf, $esi, $pt, $bank, $acc, $ifsc]) {
            $employees[$code] = $service->saveEmployee([
                'organization_id' => $org->id,
                'property_id' => $propId,
                'employee_code' => $code,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'department' => $dept,
                'designation' => $desig,
                'shift_name' => $shift,
                'basic_salary' => $basic,
                'hra_amount' => $hra,
                'special_allowance' => $allow,
                'pf_deduction' => $pf,
                'esi_deduction' => $esi,
                'professional_tax' => $pt,
                'bank_name' => $bank,
                'bank_account_number' => $acc,
                'bank_ifsc' => $ifsc,
            ], $owner);
        }

        $service->bulkMarkPresentForDate(now()->toDateString(), $org->id, [], $owner);

        if (isset($employees['EMP-HCN-002'])) {
            $service->markAttendance($employees['EMP-HCN-002'], [
                'attendance_date' => now()->toDateString(),
                'status' => 'present',
                'clock_in_time' => '06:55',
                'clock_out_time' => '16:30',
                'worked_hours' => 9.5,
                'overtime_hours' => 1.5,
                'remarks' => 'Assisted extra medical family check-in',
            ], $owner);
        }

        if (isset($employees['EMP-HCN-003'])) {
            $service->createLeaveRequest($employees['EMP-HCN-003'], [
                'leave_type' => 'casual_leave',
                'start_date' => now()->addDays(4)->toDateString(),
                'end_date' => now()->addDays(5)->toDateString(),
                'reason' => 'Family puja ceremony in Diamond Harbour',
            ]);
        }

        $payrolls = $service->generateMonthlyPayroll(now()->format('Y-m'), $org->id, [], $owner);
        if ($payrolls->isNotEmpty()) {
            $service->markPayrollPaid($payrolls->first(), 'neft_imps', 'HDFCN26319881204', $owner);
        }
    }
}
