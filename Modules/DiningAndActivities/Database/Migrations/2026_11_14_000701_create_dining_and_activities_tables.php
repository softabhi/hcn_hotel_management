<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('restaurant_menu_categories')) {
            Schema::create('restaurant_menu_categories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name', 120);
                $table->string('slug', 120);
                $table->string('meal_period', 40)->default('all_day');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['organization_id', 'is_active', 'sort_order'], 'rmc_org_active_sort_idx');
            });
        }

        if (! Schema::hasTable('restaurant_menu_items')) {
            Schema::create('restaurant_menu_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('category_id')->constrained('restaurant_menu_categories')->cascadeOnDelete();
                $table->string('code', 40)->unique();
                $table->string('name', 150);
                $table->string('slug', 150);
                $table->text('description')->nullable();
                $table->string('dietary_type', 24)->default('veg');
                $table->string('spice_level', 24)->nullable();
                $table->decimal('price', 10, 2);
                $table->decimal('tax_rate', 5, 2)->default(5.00);
                $table->unsignedSmallInteger('prep_minutes')->default(20);
                $table->boolean('is_hostel_special')->default(false);
                $table->boolean('is_room_delivery_available')->default(true);
                $table->boolean('is_poolside_available')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_available')->default(true);
                $table->string('badge_text', 60)->nullable();
                $table->timestamps();

                $table->index(['organization_id', 'property_id', 'is_available'], 'rmi_org_prop_avail_idx');
            });
        }

        if (! Schema::hasTable('restaurant_tables')) {
            Schema::create('restaurant_tables', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->string('table_code', 32)->unique();
                $table->string('name', 100);
                $table->string('seating_zone', 40)->default('indoor_dining');
                $table->unsignedSmallInteger('capacity')->default(4);
                $table->decimal('min_spend', 10, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['property_id', 'seating_zone', 'is_active'], 'rt_prop_zone_active_idx');
            });
        }

        if (! Schema::hasTable('restaurant_table_bookings')) {
            Schema::create('restaurant_table_bookings', function (Blueprint $table) {
                $table->id();
                $table->string('booking_code', 36)->unique();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->foreignId('restaurant_table_id')->nullable()->constrained('restaurant_tables')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('stay_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->string('guest_name', 120);
                $table->string('guest_phone', 32);
                $table->string('guest_email', 160)->nullable();
                $table->date('reservation_date');
                $table->string('time_slot', 24);
                $table->unsignedSmallInteger('party_size')->default(2);
                $table->string('seating_zone', 40)->default('indoor_dining');
                $table->string('occasion', 80)->nullable();
                $table->json('preorder_json')->nullable();
                $table->text('special_requests')->nullable();
                $table->string('status', 32)->default('confirmed');
                $table->timestamps();

                $table->index(['property_id', 'reservation_date', 'status'], 'rtb_prop_date_status_idx');
            });
        }

        if (! Schema::hasTable('restaurant_orders')) {
            Schema::create('restaurant_orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number', 36)->unique();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('stay_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->unsignedBigInteger('activity_booking_id')->nullable();
                $table->string('order_type', 40)->default('dine_in');
                $table->string('delivery_zone_code', 40)->default('restaurant_table');
                $table->string('delivery_location_label', 140);
                $table->string('guest_name', 120);
                $table->string('guest_phone', 32);
                $table->string('guest_email', 160)->nullable();
                $table->string('payment_mode', 32)->default('upi');
                $table->string('payment_status', 32)->default('pending');
                $table->foreignId('folio_item_id')->nullable()->constrained('folio_items')->nullOnDelete();
                $table->decimal('subtotal_amount', 10, 2)->default(0);
                $table->decimal('tax_amount', 10, 2)->default(0);
                $table->decimal('total_amount', 10, 2)->default(0);
                $table->string('status', 32)->default('placed');
                $table->timestamp('scheduled_for')->nullable();
                $table->timestamp('delivered_at')->nullable();
                $table->text('special_instructions')->nullable();
                $table->timestamps();

                $table->index(['property_id', 'status', 'created_at'], 'ro_prop_status_created_idx');
                $table->index(['stay_booking_id', 'payment_mode'], 'ro_stay_payment_idx');
            });
        }

        if (! Schema::hasTable('restaurant_order_items')) {
            Schema::create('restaurant_order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('restaurant_order_id')->constrained('restaurant_orders')->cascadeOnDelete();
                $table->foreignId('menu_item_id')->nullable()->constrained('restaurant_menu_items')->nullOnDelete();
                $table->string('item_name', 150);
                $table->string('dietary_type', 24)->default('veg');
                $table->unsignedSmallInteger('quantity')->default(1);
                $table->decimal('unit_price', 10, 2);
                $table->decimal('tax_rate', 5, 2)->default(5.00);
                $table->decimal('tax_amount', 10, 2)->default(0);
                $table->decimal('line_total', 10, 2);
                $table->string('notes', 200)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('property_activities')) {
            Schema::create('property_activities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->string('code', 40)->unique();
                $table->string('name', 150);
                $table->string('slug', 150);
                $table->string('activity_type', 40)->default('swimming_pool');
                $table->string('zone_label', 120);
                $table->text('description')->nullable();
                $table->string('operating_hours', 100)->default('07:00 AM – 09:00 PM');
                $table->unsignedSmallInteger('duration_minutes')->default(90);
                $table->json('slot_times_json')->nullable();
                $table->unsignedSmallInteger('capacity_per_slot')->default(12);
                $table->decimal('price_per_person', 10, 2)->default(0);
                $table->decimal('checked_in_guest_price', 10, 2)->default(0);
                $table->decimal('tax_rate', 5, 2)->default(18.00);
                $table->boolean('allows_food_delivery')->default(true);
                $table->boolean('is_featured')->default(true);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['property_id', 'activity_type', 'is_active'], 'pa_prop_type_active_idx');
            });
        }

        if (! Schema::hasTable('activity_bookings')) {
            Schema::create('activity_bookings', function (Blueprint $table) {
                $table->id();
                $table->string('pass_number', 36)->unique();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_activity_id')->constrained('property_activities')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('stay_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->string('guest_name', 120);
                $table->string('guest_phone', 32);
                $table->string('guest_email', 160)->nullable();
                $table->date('activity_date');
                $table->string('time_slot', 24);
                $table->unsignedSmallInteger('participants')->default(1);
                $table->string('zone_spot_label', 120)->nullable();
                $table->string('payment_mode', 32)->default('post_to_folio');
                $table->string('payment_status', 32)->default('pending');
                $table->foreignId('folio_item_id')->nullable()->constrained('folio_items')->nullOnDelete();
                $table->decimal('subtotal_amount', 10, 2)->default(0);
                $table->decimal('tax_amount', 10, 2)->default(0);
                $table->decimal('total_amount', 10, 2)->default(0);
                $table->string('status', 32)->default('confirmed');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['property_id', 'activity_date', 'status'], 'ab_prop_date_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_bookings');
        Schema::dropIfExists('property_activities');
        Schema::dropIfExists('restaurant_order_items');
        Schema::dropIfExists('restaurant_orders');
        Schema::dropIfExists('restaurant_table_bookings');
        Schema::dropIfExists('restaurant_tables');
        Schema::dropIfExists('restaurant_menu_items');
        Schema::dropIfExists('restaurant_menu_categories');
    }
};
