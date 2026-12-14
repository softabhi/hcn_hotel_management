<?php

namespace Modules\HrmsAndPayroll\Models;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HrEmployee extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
            'basic_salary' => 'decimal:2',
            'hra_amount' => 'decimal:2',
            'special_allowance' => 'decimal:2',
            'pf_deduction' => 'decimal:2',
            'esi_deduction' => 'decimal:2',
            'professional_tax' => 'decimal:2',
        ];
    }

    public function monthlyGrossCtc(): float
    {
        return round((float) $this->basic_salary + (float) $this->hra_amount + (float) $this->special_allowance, 2);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(HrAttendance::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(HrLeaveRequest::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(HrPayroll::class);
    }
}
