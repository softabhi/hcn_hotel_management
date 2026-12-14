<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('room_types')) {
            Schema::table('room_types', function (Blueprint $table): void {
                if (! Schema::hasColumn('room_types', 'meal_plan_default')) {
                    $table->string('meal_plan_default', 32)->default('room_only')->after('view_type');
                }
                if (! Schema::hasColumn('room_types', 'smoking_policy')) {
                    $table->string('smoking_policy', 32)->default('non_smoking')->after('meal_plan_default');
                }
                if (! Schema::hasColumn('room_types', 'amenities_list_json')) {
                    $table->json('amenities_list_json')->nullable()->after('images_json');
                }
            });
        }

        if (Schema::hasTable('rooms')) {
            Schema::table('rooms', function (Blueprint $table): void {
                if (! Schema::hasColumn('rooms', 'floor_label')) {
                    $table->string('floor_label', 60)->nullable()->after('room_number');
                }
                if (! Schema::hasColumn('rooms', 'bed_configuration')) {
                    $table->string('bed_configuration', 120)->nullable()->after('floor_label');
                }
                if (! Schema::hasColumn('rooms', 'room_size_sqft')) {
                    $table->unsignedInteger('room_size_sqft')->nullable()->after('bed_configuration');
                }
                if (! Schema::hasColumn('rooms', 'view_type')) {
                    $table->string('view_type', 80)->nullable()->after('room_size_sqft');
                }
                if (! Schema::hasColumn('rooms', 'images_json')) {
                    $table->json('images_json')->nullable()->after('notes');
                }
                if (! Schema::hasColumn('rooms', 'amenities_json')) {
                    $table->json('amenities_json')->nullable()->after('images_json');
                }
            });
        }

        if (Schema::hasTable('beds')) {
            Schema::table('beds', function (Blueprint $table): void {
                if (! Schema::hasColumn('beds', 'gender_policy')) {
                    $table->string('gender_policy', 24)->default('any')->after('bed_type');
                }
                if (! Schema::hasColumn('beds', 'has_privacy_curtain')) {
                    $table->boolean('has_privacy_curtain')->default(true)->after('rate_modifier');
                }
                if (! Schema::hasColumn('beds', 'has_locker')) {
                    $table->boolean('has_locker')->default(true)->after('has_privacy_curtain');
                }
                if (! Schema::hasColumn('beds', 'has_reading_light')) {
                    $table->boolean('has_reading_light')->default(true)->after('has_locker');
                }
                if (! Schema::hasColumn('beds', 'images_json')) {
                    $table->json('images_json')->nullable()->after('notes');
                }
                if (! Schema::hasColumn('beds', 'features_json')) {
                    $table->json('features_json')->nullable()->after('images_json');
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table): void {
                if (! Schema::hasColumn('bookings', 'meal_plan')) {
                    $table->string('meal_plan', 32)->default('room_only')->after('children');
                }
                if (! Schema::hasColumn('bookings', 'extra_beds_count')) {
                    $table->unsignedTinyInteger('extra_beds_count')->default(0)->after('meal_plan');
                }
                if (! Schema::hasColumn('bookings', 'early_checkin_requested')) {
                    $table->boolean('early_checkin_requested')->default(false)->after('expected_arrival_time');
                }
                if (! Schema::hasColumn('bookings', 'late_checkout_requested')) {
                    $table->boolean('late_checkout_requested')->default(false)->after('early_checkin_requested');
                }
                if (! Schema::hasColumn('bookings', 'pickup_drop_details')) {
                    $table->string('pickup_drop_details', 190)->nullable()->after('late_checkout_requested');
                }
                if (! Schema::hasColumn('bookings', 'purpose_of_stay')) {
                    $table->string('purpose_of_stay', 64)->nullable()->after('pickup_drop_details');
                }
                if (! Schema::hasColumn('bookings', 'id_proof_type')) {
                    $table->string('id_proof_type', 40)->nullable()->after('purpose_of_stay');
                }
                if (! Schema::hasColumn('bookings', 'id_proof_number')) {
                    $table->string('id_proof_number', 64)->nullable()->after('id_proof_type');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table): void {
                foreach ([
                    'meal_plan',
                    'extra_beds_count',
                    'early_checkin_requested',
                    'late_checkout_requested',
                    'pickup_drop_details',
                    'purpose_of_stay',
                    'id_proof_type',
                    'id_proof_number',
                ] as $col) {
                    if (Schema::hasColumn('bookings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('beds')) {
            Schema::table('beds', function (Blueprint $table): void {
                foreach (['gender_policy', 'has_privacy_curtain', 'has_locker', 'has_reading_light', 'images_json', 'features_json'] as $col) {
                    if (Schema::hasColumn('beds', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('rooms')) {
            Schema::table('rooms', function (Blueprint $table): void {
                foreach (['floor_label', 'bed_configuration', 'room_size_sqft', 'view_type', 'images_json', 'amenities_json'] as $col) {
                    if (Schema::hasColumn('rooms', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('room_types')) {
            Schema::table('room_types', function (Blueprint $table): void {
                foreach (['meal_plan_default', 'smoking_policy', 'amenities_list_json'] as $col) {
                    if (Schema::hasColumn('room_types', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
