<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hr_employees')) {
            Schema::create('hr_employees', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('employee_code', 40)->unique();
                $table->string('full_name', 140);
                $table->string('email', 150)->nullable();
                $table->string('phone', 32)->nullable();
                $table->string('department', 80)->default('Front Office');
                $table->string('designation', 100)->default('Hospitality Executive');
                $table->string('employment_type', 40)->default('full_time');
                $table->string('shift_name', 80)->default('Morning (07:00 - 15:00)');
                $table->date('joining_date')->nullable();
                $table->decimal('basic_salary', 12, 2)->default(15000);
                $table->decimal('hra_amount', 12, 2)->default(6000);
                $table->decimal('special_allowance', 12, 2)->default(4000);
                $table->decimal('pf_deduction', 10, 2)->default(1800);
                $table->decimal('esi_deduction', 10, 2)->default(0);
                $table->decimal('professional_tax', 10, 2)->default(150);
                $table->string('pan_number', 20)->nullable();
                $table->string('uan_number', 25)->nullable();
                $table->string('bank_name', 100)->nullable();
                $table->string('bank_account_number', 40)->nullable();
                $table->string('bank_ifsc', 20)->nullable();
                $table->string('emergency_contact', 120)->nullable();
                $table->string('status', 30)->default('active');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('hr_attendances')) {
            Schema::create('hr_attendances', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('hr_employee_id')->constrained('hr_employees')->cascadeOnDelete();
                $table->date('attendance_date');
                $table->string('status', 30)->default('present');
                $table->string('clock_in_time', 16)->nullable();
                $table->string('clock_out_time', 16)->nullable();
                $table->decimal('worked_hours', 5, 2)->default(8.00);
                $table->decimal('overtime_hours', 5, 2)->default(0.00);
                $table->string('remarks', 255)->nullable();
                $table->foreignId('marked_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['hr_employee_id', 'attendance_date']);
            });
        }

        if (! Schema::hasTable('hr_leave_requests')) {
            Schema::create('hr_leave_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('hr_employee_id')->constrained('hr_employees')->cascadeOnDelete();
                $table->string('leave_code', 40)->unique();
                $table->string('leave_type', 40)->default('casual_leave');
                $table->date('start_date');
                $table->date('end_date');
                $table->decimal('days_count', 5, 1)->default(1.0);
                $table->text('reason');
                $table->string('status', 30)->default('pending');
                $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->string('admin_remarks', 255)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('hr_payrolls')) {
            Schema::create('hr_payrolls', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('hr_employee_id')->constrained('hr_employees')->cascadeOnDelete();
                $table->string('payroll_number', 45)->unique();
                $table->string('salary_month', 10)->index();
                $table->unsignedSmallInteger('working_days')->default(30);
                $table->decimal('present_days', 5, 1)->default(30.0);
                $table->decimal('paid_leave_days', 5, 1)->default(0.0);
                $table->decimal('lop_days', 5, 1)->default(0.0);
                $table->decimal('overtime_hours', 6, 2)->default(0.00);
                $table->decimal('basic_earned', 12, 2)->default(0);
                $table->decimal('hra_earned', 12, 2)->default(0);
                $table->decimal('allowances_earned', 12, 2)->default(0);
                $table->decimal('overtime_pay', 10, 2)->default(0);
                $table->decimal('bonus_amount', 10, 2)->default(0);
                $table->decimal('gross_earnings', 12, 2)->default(0);
                $table->decimal('pf_deduction', 10, 2)->default(0);
                $table->decimal('esi_deduction', 10, 2)->default(0);
                $table->decimal('pt_deduction', 10, 2)->default(0);
                $table->decimal('lop_deduction', 10, 2)->default(0);
                $table->decimal('other_deduction', 10, 2)->default(0);
                $table->decimal('total_deductions', 12, 2)->default(0);
                $table->decimal('net_payable', 12, 2)->default(0);
                $table->string('payment_status', 30)->default('generated');
                $table->string('payment_mode', 30)->default('neft_imps');
                $table->string('transaction_ref', 80)->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->foreignId('generated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['hr_employee_id', 'salary_month']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_payrolls');
        Schema::dropIfExists('hr_leave_requests');
        Schema::dropIfExists('hr_attendances');
        Schema::dropIfExists('hr_employees');
    }
};
