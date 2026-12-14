<?php

namespace Modules\HrmsAndPayroll\Models;

use App\Models\Property;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrPayroll extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'present_days' => 'decimal:1',
            'paid_leave_days' => 'decimal:1',
            'lop_days' => 'decimal:1',
            'overtime_hours' => 'decimal:2',
            'basic_earned' => 'decimal:2',
            'hra_earned' => 'decimal:2',
            'allowances_earned' => 'decimal:2',
            'overtime_pay' => 'decimal:2',
            'bonus_amount' => 'decimal:2',
            'gross_earnings' => 'decimal:2',
            'pf_deduction' => 'decimal:2',
            'esi_deduction' => 'decimal:2',
            'pt_deduction' => 'decimal:2',
            'lop_deduction' => 'decimal:2',
            'other_deduction' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_payable' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(HrEmployee::class, 'hr_employee_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
