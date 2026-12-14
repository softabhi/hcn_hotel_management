<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Modular People, Roster &amp; Compliance Suite</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Hospitality HRMS, Attendance, Leave &amp; Payroll</h1>
            <p class="mt-1 text-sm text-obsidian/70">Manage multi-property staff master, shift punches, leave approvals, PF/ESI/PT deductions, and printable monthly payslips.</p>
        </div>
        <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian">
            <option value="0">All Authorized Sanctuaries</option>
            @foreach($properties as $prop)
                <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- KPI Strip --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Active Staff Roster</p>
            <p class="mt-1 font-mono text-2xl font-bold text-obsidian">{{ $employees->where('status', 'active')->count() }}</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Present on {{ $attendanceDate }}</p>
            <p class="mt-1 font-mono text-2xl font-bold text-emerald-deep">{{ $attendances->whereIn('status', ['present', 'late', 'half_day'])->count() }}</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Pending Leave Approvals</p>
            <p class="mt-1 font-mono text-2xl font-bold text-amber-700">{{ $leaves->where('status', 'pending')->count() }}</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Net Payroll ({{ $salaryMonth }})</p>
            <p class="mt-1 font-mono text-2xl font-bold text-indigo-700">₹{{ number_format((float) $payrolls->sum('net_payable'), 0) }}</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 rounded-2xl border border-sandstone bg-alabaster p-2">
        @foreach([
            'employees' => 'Staff Directory & CTC Master',
            'attendance' => 'Daily Shift Attendance & Overtime',
            'leaves' => 'Leave Applications & Approvals',
            'payroll' => 'Monthly Payroll & Printable Payslips',
        ] as $tKey => $tLabel)
            <button type="button" wire:click="$set('activeTab', '{{ $tKey }}')" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $activeTab === $tKey ? 'bg-obsidian text-alabaster shadow-sm' : 'text-obsidian/70 hover:bg-linen' }}">
                {{ $tLabel }}
            </button>
        @endforeach
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif

    @if($activeTab === 'employees')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th class="px-4 py-3">S.No.</th>
                                    <th class="px-4 py-3">Code &amp; Staff Name</th>
                                    <th class="px-4 py-3">Department &amp; Shift</th>
                                    <th class="px-4 py-3">Monthly Gross</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/60">
                                @forelse($employees as $idx => $emp)
                                    <tr class="hover:bg-linen/40">
                                        <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-obsidian">{{ $emp->full_name }}</div>
                                            <div class="font-mono text-[10px] text-obsidian/60">{{ $emp->employee_code }} · {{ $emp->designation }} ({{ $emp->property?->code ?? 'HQ' }})</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div>{{ $emp->department }}</div>
                                            <div class="text-[10px] text-obsidian/60">{{ $emp->shift_name }}</div>
                                        </td>
                                        <td class="px-4 py-3 font-mono font-semibold text-obsidian">
                                            ₹{{ number_format($emp->monthlyGrossCtc(), 0) }}
                                            <span class="block text-[10px] font-normal text-obsidian/55">PF ₹{{ number_format((float) $emp->pf_deduction, 0) }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full bg-emerald-deep/15 px-2.5 py-0.5 text-[10px] font-bold uppercase text-emerald-deep">{{ $emp->status }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @if($isAdminOnly)
                                                <div class="inline-flex gap-1.5">
                                                    <button type="button" wire:click="openRecordModal('employee', {{ $emp->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                    <button type="button" wire:click="openRecordModal('employee', {{ $emp->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                    <button type="button" wire:click="deleteRecord('employee', {{ $emp->id }})" wire:confirm="Delete employee record?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="p-6 text-center text-obsidian/60">No employees found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <form wire:submit="submitEmployee" class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass">Onboard Staff Member</p>
                    <h3 class="font-serif text-xl font-semibold text-obsidian">Create Employee &amp; Salary Structure</h3>
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" wire:model="empCode" placeholder="Code (Auto if blank)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                        <input type="date" wire:model="empJoiningDate" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <input type="text" wire:model="empName" placeholder="Full Legal Name *" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" wire:model="empPhone" placeholder="Mobile" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <input type="email" wire:model="empEmail" placeholder="Email" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>
                    <select wire:model="empDept" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}">{{ $dept }}</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" wire:model="empDesignation" placeholder="Designation *" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <input type="text" wire:model="empShift" placeholder="Shift Timing" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">Basic ₹</label>
                            <input type="number" wire:model="empBasic" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-1.5 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">HRA ₹</label>
                            <input type="number" wire:model="empHra" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-1.5 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">Allow. ₹</label>
                            <input type="number" wire:model="empAllowance" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-1.5 font-mono">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">PF Ded. ₹</label>
                            <input type="number" wire:model="empPf" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-1.5 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">Prof. Tax ₹</label>
                            <input type="number" wire:model="empPt" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-1.5 font-mono">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" wire:model="empBankName" placeholder="Bank" class="rounded-xl border border-sandstone bg-linen px-2.5 py-1.5">
                        <input type="text" wire:model="empBankAccount" placeholder="A/C No." class="rounded-xl border border-sandstone bg-linen px-2.5 py-1.5 font-mono">
                        <input type="text" wire:model="empBankIfsc" placeholder="IFSC" class="rounded-xl border border-sandstone bg-linen px-2.5 py-1.5 font-mono uppercase">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-emerald-deep">+ Enroll Staff Member</button>
                </form>
            </div>
        </div>
    @elseif($activeTab === 'attendance')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sandstone bg-alabaster p-4">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-semibold">Attendance Date:</span>
                        <input type="date" wire:model.live="attendanceDate" class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 font-mono">
                    </div>
                    <button type="button" wire:click="bulkMarkTodayPresent" class="rounded-xl bg-emerald-deep px-4 py-2 text-xs font-bold uppercase tracking-wider text-alabaster hover:bg-obsidian">
                        ✓ Bulk Mark All Active Present
                    </button>
                </div>

                <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th class="px-4 py-3">S.No.</th>
                                <th class="px-4 py-3">Employee</th>
                                <th class="px-4 py-3">Punch In / Out</th>
                                <th class="px-4 py-3">OT Hrs</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @forelse($attendances as $idx => $att)
                                <tr class="hover:bg-linen/40">
                                    <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-obsidian">{{ $att->employee?->full_name }}</div>
                                        <div class="font-mono text-[10px] text-obsidian/60">{{ $att->employee?->employee_code }} · {{ $att->employee?->shift_name }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono">{{ $att->clock_in_time ?: '--:--' }} → {{ $att->clock_out_time ?: '--:--' }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $att->overtime_hours }}h</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $att->status === 'absent' ? 'bg-rose-500/15 text-rose-700' : 'bg-emerald-deep/15 text-emerald-deep' }}">
                                            {{ str_replace('_', ' ', $att->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if($isAdminOnly)
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" wire:click="openRecordModal('attendance', {{ $att->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                <button type="button" wire:click="openRecordModal('attendance', {{ $att->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                <button type="button" wire:click="deleteRecord('attendance', {{ $att->id }})" wire:confirm="Delete attendance entry?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-obsidian/60">No punches marked for {{ $attendanceDate }} — click Bulk Mark All Active Present above.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-4">
                <form wire:submit="submitAttendancePunch" class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                    <h3 class="font-serif text-xl font-semibold text-obsidian">Record Individual Shift Punch</h3>
                    <select wire:model="attEmployeeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} — {{ $emp->full_name }}</option>
                        @endforeach
                    </select>
                    <select wire:model="attStatus" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <option value="present">Present (Full Shift)</option>
                        <option value="late">Late Arrival</option>
                        <option value="half_day">Half Day (0.5 LOP)</option>
                        <option value="absent">Absent (1.0 LOP)</option>
                        <option value="weekly_off">Weekly Roster Off</option>
                    </select>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">Clock In</label>
                            <input type="time" wire:model="attClockIn" class="w-full rounded-xl border border-sandstone bg-linen px-2 py-1.5 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">Clock Out</label>
                            <input type="time" wire:model="attClockOut" class="w-full rounded-xl border border-sandstone bg-linen px-2 py-1.5 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-semibold">OT Hours</label>
                            <input type="number" step="0.5" wire:model="attOvertime" class="w-full rounded-xl border border-sandstone bg-linen px-2 py-1.5 font-mono">
                        </div>
                    </div>
                    <input type="text" wire:model="attRemarks" placeholder="Shift handover remarks..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <button type="submit" class="w-full rounded-xl bg-obsidian py-2.5 font-bold uppercase tracking-wider text-alabaster">Save Shift Punch</button>
                </form>
            </div>
        </div>
    @elseif($activeTab === 'leaves')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th class="px-4 py-3">S.No.</th>
                                <th class="px-4 py-3">Leave # &amp; Staff</th>
                                <th class="px-4 py-3">Type &amp; Dates</th>
                                <th class="px-4 py-3">Reason</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @forelse($leaves as $idx => $lv)
                                <tr class="hover:bg-linen/40">
                                    <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-obsidian">{{ $lv->employee?->full_name }}</div>
                                        <div class="font-mono text-[10px] text-obsidian/60">{{ $lv->leave_code }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold uppercase text-[10px] text-brass">{{ str_replace('_', ' ', $lv->leave_type) }} ({{ $lv->days_count }}d)</div>
                                        <div class="font-mono text-[11px]">{{ $lv->start_date?->format('d M') }} → {{ $lv->end_date?->format('d M Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3 max-w-xs truncate">{{ $lv->reason }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $lv->status === 'approved' ? 'bg-emerald-deep/15 text-emerald-deep' : ($lv->status === 'rejected' ? 'bg-rose-500/15 text-rose-700' : 'bg-amber-500/15 text-amber-800') }}">
                                            {{ $lv->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex flex-wrap justify-end gap-1.5">
                                            @if($lv->status === 'pending')
                                                <button type="button" wire:click="reviewLeave({{ $lv->id }}, 'approved')" class="rounded-lg bg-emerald-deep px-2 py-1 text-[10px] font-bold text-alabaster">Approve</button>
                                                <button type="button" wire:click="reviewLeave({{ $lv->id }}, 'rejected')" class="rounded-lg bg-rose-600 px-2 py-1 text-[10px] font-bold text-white">Reject</button>
                                            @endif
                                            @if($isAdminOnly)
                                                <button type="button" wire:click="openRecordModal('leave', {{ $lv->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                <button type="button" wire:click="openRecordModal('leave', {{ $lv->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                <button type="button" wire:click="deleteRecord('leave', {{ $lv->id }})" wire:confirm="Delete leave request?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-obsidian/60">No leave requests logged.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-4">
                <form wire:submit="submitLeaveRequest" class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                    <h3 class="font-serif text-xl font-semibold text-obsidian">Apply Staff Leave</h3>
                    <select wire:model="leaveEmployeeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} — {{ $emp->full_name }}</option>
                        @endforeach
                    </select>
                    <select wire:model="leaveType" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        @foreach($leaveTypes as $lk => $ll)
                            <option value="{{ $lk }}">{{ $ll }}</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="date" wire:model="leaveStartDate" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <input type="date" wire:model="leaveEndDate" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <textarea rows="2" wire:model="leaveReason" placeholder="Reason for leave *" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-obsidian py-2.5 font-bold uppercase tracking-wider text-alabaster">Submit Leave Application</button>
                </form>
            </div>
        </div>
    @elseif($activeTab === 'payroll')
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sandstone bg-alabaster p-4">
                <div class="flex items-center gap-3 text-xs">
                    <span class="font-semibold">Salary Month:</span>
                    <input type="month" wire:model.live="salaryMonth" class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 font-mono">
                </div>
                <button type="button" wire:click="runMonthlyPayroll" class="rounded-xl bg-emerald-deep px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster hover:bg-obsidian">
                    ⚡ Compute / Refresh {{ $salaryMonth }} Payroll &amp; Payslips
                </button>
            </div>

            <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th class="px-4 py-3">S.No.</th>
                                <th class="px-4 py-3">Payslip # &amp; Employee</th>
                                <th class="px-4 py-3">Days / OT</th>
                                <th class="px-4 py-3">Gross Earnings</th>
                                <th class="px-4 py-3">PF/PT/LOP Ded.</th>
                                <th class="px-4 py-3">Net Payable</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @forelse($payrolls as $idx => $pr)
                                <tr class="hover:bg-linen/40">
                                    <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-obsidian">{{ $pr->employee?->full_name }}</div>
                                        <div class="font-mono text-[10px] text-obsidian/60">{{ $pr->payroll_number }} · {{ $pr->employee?->designation }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-[11px]">
                                        P: {{ $pr->present_days }}/{{ $pr->working_days }} · LOP: {{ $pr->lop_days }} · OT: {{ $pr->overtime_hours }}h
                                    </td>
                                    <td class="px-4 py-3 font-mono">₹{{ number_format((float) $pr->gross_earnings, 2) }}</td>
                                    <td class="px-4 py-3 font-mono text-rose-700">-₹{{ number_format((float) $pr->total_deductions, 2) }}</td>
                                    <td class="px-4 py-3 font-mono font-bold text-emerald-deep">₹{{ number_format((float) $pr->net_payable, 2) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $pr->payment_status === 'paid' ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-amber-500/15 text-amber-800' }}">
                                            {{ $pr->payment_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex flex-wrap justify-end gap-1.5">
                                            <a href="{{ route('admin.hrms.payslip', $pr->id) }}" target="_blank" class="rounded-lg bg-obsidian px-2.5 py-1 text-[10px] font-bold text-alabaster hover:bg-brass hover:text-obsidian">Payslip PDF/Print ↗</a>
                                            @if($pr->payment_status !== 'paid')
                                                <button type="button" wire:click="disbursePayslip({{ $pr->id }})" class="rounded-lg bg-emerald-deep px-2.5 py-1 text-[10px] font-bold text-alabaster">Mark Paid</button>
                                            @endif
                                            @if($isAdminOnly)
                                                <button type="button" wire:click="openRecordModal('payroll', {{ $pr->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                <button type="button" wire:click="openRecordModal('payroll', {{ $pr->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                <button type="button" wire:click="deleteRecord('payroll', {{ $pr->id }})" wire:confirm="Delete payslip?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="p-6 text-center text-obsidian/60">Click Compute / Refresh Payroll above to generate payslips for {{ $salaryMonth }}.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    @if($modalEntity && $isAdminOnly)
        <div wire:key="hrms-record-modal" data-modal-root="true" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
            <div wire:key="hrms-record-modal-card" class="w-full max-w-lg rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-sandstone pb-3">
                    <h3 class="font-serif text-xl font-semibold text-obsidian">{{ ucfirst((string) $modalMode) }} {{ ucfirst((string) $modalEntity) }}</h3>
                    <button type="button" wire:click="closeRecordModal" class="rounded-lg px-2 py-1 text-sm hover:bg-linen">✕</button>
                </div>
                @if($modalMode === 'view')
                    <dl class="mt-4 space-y-2 text-xs">
                        @foreach($editForm as $k => $v)
                            <div class="flex justify-between border-b border-sandstone/40 py-1.5">
                                <dt class="font-semibold uppercase text-obsidian/60">{{ str_replace('_', ' ', $k) }}</dt>
                                <dd class="font-mono font-semibold text-obsidian">{{ $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <form wire:submit="saveRecordModal" class="mt-4 space-y-3 text-xs">
                        @foreach($editForm as $k => $v)
                            @if(!in_array($k, ['employee_code', 'payroll_number', 'leave_code', 'employee', 'net_payable', 'salary_month', 'attendance_date'], true))
                                <div>
                                    <label class="mb-1 block font-semibold uppercase text-obsidian/70">{{ str_replace('_', ' ', $k) }}</label>
                                    <input type="text" wire:model="editForm.{{ $k }}" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                            @endif
                        @endforeach
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" wire:click="closeRecordModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Cancel</button>
                            <button type="submit" class="rounded-xl bg-emerald-deep px-4 py-2 font-bold text-alabaster">Save Changes</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
