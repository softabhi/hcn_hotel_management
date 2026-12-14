<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('restaurant_kots')) {
            Schema::create('restaurant_kots', function (Blueprint $table): void {
                $table->id();
                $table->string('kot_number', 60)->unique();
                $table->unsignedBigInteger('organization_id')->index();
                $table->unsignedBigInteger('property_id')->index();
                $table->unsignedBigInteger('restaurant_order_id')->index();
                $table->unsignedSmallInteger('batch_no')->default(1);
                $table->string('kot_type', 24)->default('initial'); // initial | addon
                $table->string('station', 40)->default('main_kitchen');
                $table->string('location_label', 160);
                $table->string('steward_name', 120)->nullable();
                $table->string('status', 32)->default('queued')->index(); // queued | preparing | ready | served | cancelled
                $table->text('kitchen_notes')->nullable();
                $table->unsignedSmallInteger('printed_count')->default(0);
                $table->unsignedBigInteger('prepared_by_user_id')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('ready_at')->nullable();
                $table->timestamp('served_at')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('restaurant_order_items')) {
            Schema::table('restaurant_order_items', function (Blueprint $table): void {
                if (! Schema::hasColumn('restaurant_order_items', 'kot_id')) {
                    $table->unsignedBigInteger('kot_id')->nullable()->index()->after('restaurant_order_id');
                }
                if (! Schema::hasColumn('restaurant_order_items', 'batch_no')) {
                    $table->unsignedSmallInteger('batch_no')->default(1)->after('kot_id');
                }
                if (! Schema::hasColumn('restaurant_order_items', 'item_status')) {
                    $table->string('item_status', 24)->default('queued')->after('notes');
                }
            });
        }

        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $table): void {
                if (! Schema::hasColumn('restaurant_orders', 'bill_number')) {
                    $table->string('bill_number', 60)->nullable()->index()->after('order_number');
                }
                if (! Schema::hasColumn('restaurant_orders', 'discount_type')) {
                    $table->string('discount_type', 20)->default('none')->after('subtotal_amount');
                }
                if (! Schema::hasColumn('restaurant_orders', 'discount_value')) {
                    $table->decimal('discount_value', 12, 2)->default(0)->after('discount_type');
                }
                if (! Schema::hasColumn('restaurant_orders', 'discount_comment')) {
                    $table->string('discount_comment', 255)->nullable()->after('discount_amount');
                }
                if (! Schema::hasColumn('restaurant_orders', 'billed_at')) {
                    $table->timestamp('billed_at')->nullable()->after('delivered_at');
                }
                if (! Schema::hasColumn('restaurant_orders', 'completed_at')) {
                    $table->timestamp('completed_at')->nullable()->after('billed_at');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_kots');
    }
};
