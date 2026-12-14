<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amenities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 40)->default('room');
            $table->string('icon', 60)->default('sparkles');
            $table->timestamps();
        });

        Schema::create('property_amenity', function (Blueprint $table) {
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('amenity_id')->constrained('amenities')->cascadeOnDelete();
            $table->primary(['property_id', 'amenity_id']);
        });

        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('name');
            $table->string('code', 24);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['property_id', 'code']);
        });

        Schema::create('floors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('building_id')->nullable()->constrained('buildings')->nullOnDelete();
            $table->string('name');
            $table->integer('floor_number')->default(0);
            $table->timestamps();
        });

        Schema::create('cancellation_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('free_cancellation_hours')->default(24);
            $table->string('penalty_type', 30)->default('first_night'); // first_night, percentage, fixed, non_refundable
            $table->decimal('penalty_value', 12, 2)->default(100);
            $table->text('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('cancellation_policy_id')->nullable()->constrained('cancellation_policies')->nullOnDelete();
            $table->string('code', 32);
            $table->string('slug');
            $table->string('name');
            $table->string('inventory_unit', 16)->default('room'); // room | bed
            $table->string('dorm_gender_policy', 24)->default('any'); // any | mixed | female_only | male_only
            $table->unsignedSmallInteger('base_occupancy')->default(2);
            $table->unsignedSmallInteger('max_adults')->default(2);
            $table->unsignedSmallInteger('max_children')->default(1);
            $table->unsignedSmallInteger('max_occupancy')->default(3);
            $table->string('bed_configuration')->nullable();
            $table->string('room_size_sqft')->nullable();
            $table->string('view_type')->nullable();
            $table->decimal('base_rate', 12, 2);
            $table->decimal('weekend_rate', 12, 2)->nullable();
            $table->decimal('extra_adult_charge', 12, 2)->default(0);
            $table->decimal('extra_child_charge', 12, 2)->default(0);
            $table->decimal('extra_bed_charge', 12, 2)->default(0);
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->json('images_json')->nullable();
            $table->boolean('is_accessible')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->unique(['property_id', 'code']);
            $table->unique(['property_id', 'slug']);
        });

        Schema::create('room_type_amenity', function (Blueprint $table) {
            $table->foreignId('room_type_id')->constrained('room_types')->cascadeOnDelete();
            $table->foreignId('amenity_id')->constrained('amenities')->cascadeOnDelete();
            $table->primary(['room_type_id', 'amenity_id']);
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('building_id')->nullable()->constrained('buildings')->nullOnDelete();
            $table->foreignId('floor_id')->nullable()->constrained('floors')->nullOnDelete();
            $table->foreignId('room_type_id')->constrained('room_types')->cascadeOnDelete();
            $table->string('room_number', 32);
            $table->string('name')->nullable();
            $table->string('operational_status', 24)->default('available')->index();
            $table->string('housekeeping_status', 24)->default('inspected')->index();
            $table->string('view_type')->nullable();
            $table->boolean('is_accessible')->default(false);
            $table->boolean('is_smoking_allowed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['property_id', 'room_number']);
        });

        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('bed_code', 32);
            $table->string('bed_type', 40)->default('bunk_lower');
            $table->string('gender_restriction', 24)->default('any');
            $table->string('operational_status', 24)->default('available')->index();
            $table->string('housekeeping_status', 24)->default('inspected')->index();
            $table->decimal('rate_modifier', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['room_id', 'bed_code']);
        });

        Schema::create('rate_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->cascadeOnDelete();
            $table->foreignId('room_type_id')->nullable()->constrained('room_types')->cascadeOnDelete();
            $table->foreignId('cancellation_policy_id')->nullable()->constrained('cancellation_policies')->nullOnDelete();
            $table->string('code', 40);
            $table->string('name');
            $table->string('meal_plan', 30)->default('room_only'); // room_only, cp, map, ap
            $table->string('adjustment_type', 20)->default('percentage'); // percentage | fixed
            $table->decimal('adjustment_value', 12, 2)->default(0);
            $table->unsignedSmallInteger('min_stay_nights')->default(1);
            $table->unsignedSmallInteger('max_stay_nights')->default(90);
            $table->decimal('deposit_percentage', 5, 2)->default(25);
            $table->boolean('requires_online_payment')->default(false);
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('seasonal_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('room_type_id')->nullable()->constrained('room_types')->cascadeOnDelete();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('override_type', 20)->default('percentage'); // fixed_rate | percentage | fixed_delta
            $table->decimal('override_value', 12, 2);
            $table->json('days_of_week_json')->nullable();
            $table->unsignedSmallInteger('min_stay_nights')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['property_id', 'start_date', 'end_date']);
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->cascadeOnDelete();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->string('discount_type', 20)->default('percentage'); // percentage | fixed
            $table->decimal('discount_value', 12, 2);
            $table->decimal('min_booking_amount', 12, 2)->default(0);
            $table->decimal('max_discount_amount', 12, 2)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->boolean('is_public')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('availability_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('room_type_id')->nullable()->constrained('room_types')->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('bed_id')->nullable()->constrained('beds')->cascadeOnDelete();
            $table->string('block_type', 30)->default('maintenance'); // maintenance | owner_block | out_of_order | closed_date
            $table->date('start_date');
            $table->date('end_date');
            $table->string('reason');
            $table->unsignedBigInteger('maintenance_ticket_id')->nullable()->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
            $table->index(['property_id', 'start_date', 'end_date', 'released_at'], 'avail_blocks_window_idx');
        });

        Schema::create('inventory_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('room_type_id')->nullable()->constrained('room_types')->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('bed_id')->nullable()->constrained('beds')->nullOnDelete();
            $table->unsignedBigInteger('booking_id')->nullable()->index();
            $table->string('event_type', 40); // allocated, held, released, moved, blocked, unblocked, expired
            $table->date('stay_date')->nullable();
            $table->string('notes')->nullable();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_ledgers');
        Schema::dropIfExists('availability_blocks');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('seasonal_rates');
        Schema::dropIfExists('rate_plans');
        Schema::dropIfExists('beds');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('room_type_amenity');
        Schema::dropIfExists('room_types');
        Schema::dropIfExists('cancellation_policies');
        Schema::dropIfExists('floors');
        Schema::dropIfExists('buildings');
        Schema::dropIfExists('property_amenity');
        Schema::dropIfExists('amenities');
    }
};
