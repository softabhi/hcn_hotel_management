<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('parking_slots')) {
            Schema::create('parking_slots', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->string('slot_code', 40);
                $table->string('zone_name', 100)->default('Main Porch Bay');
                $table->string('vehicle_type', 40)->default('four_wheeler');
                $table->decimal('hourly_rate', 10, 2)->default(0);
                $table->decimal('daily_rate', 10, 2)->default(0);
                $table->boolean('is_ev_charger')->default(false);
                $table->boolean('is_covered')->default(true);
                $table->string('status', 30)->default('available');
                $table->string('notes', 255)->nullable();
                $table->timestamps();

                $table->unique(['property_id', 'slot_code']);
            });
        }

        if (! Schema::hasTable('parking_entries')) {
            Schema::create('parking_entries', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->foreignId('parking_slot_id')->nullable()->constrained('parking_slots')->nullOnDelete();
                $table->foreignId('stay_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->string('token_number', 40)->unique();
                $table->string('vehicle_number', 32)->index();
                $table->string('vehicle_type', 40)->default('four_wheeler');
                $table->string('vehicle_make_model', 120)->nullable();
                $table->string('owner_or_driver_name', 120);
                $table->string('driver_phone', 32)->nullable();
                $table->string('entry_purpose', 40)->default('resident_guest');
                $table->boolean('is_valet')->default(false);
                $table->string('key_tag_code', 40)->nullable();
                $table->timestamp('checked_in_at');
                $table->timestamp('checked_out_at')->nullable();
                $table->decimal('fee_amount', 10, 2)->default(0);
                $table->string('payment_mode', 40)->default('complimentary_guest');
                $table->unsignedBigInteger('folio_item_id')->nullable();
                $table->string('status', 30)->default('parked');
                $table->text('remarks')->nullable();
                $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('gatepasses')) {
            Schema::create('gatepasses', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->foreignId('stay_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->string('gatepass_number', 40)->unique();
                $table->string('pass_type', 50)->default('guest_luggage');
                $table->string('person_name', 120);
                $table->string('person_phone', 32)->nullable();
                $table->string('company_or_vendor', 140)->nullable();
                $table->string('vehicle_number', 32)->nullable();
                $table->text('items_summary');
                $table->unsignedInteger('quantity_count')->default(1);
                $table->string('purpose', 180)->nullable();
                $table->boolean('is_returnable')->default(false);
                $table->timestamp('expected_return_at')->nullable();
                $table->timestamp('returned_at')->nullable();
                $table->timestamp('issued_at');
                $table->timestamp('security_checked_out_at')->nullable();
                $table->string('authorized_by_name', 120)->nullable();
                $table->string('security_guard_name', 120)->nullable();
                $table->string('status', 30)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('issued_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gatepasses');
        Schema::dropIfExists('parking_entries');
        Schema::dropIfExists('parking_slots');
    }
};
