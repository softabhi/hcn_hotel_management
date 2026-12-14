<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('restaurant_menu_categories')) {
            Schema::table('restaurant_menu_categories', function (Blueprint $table): void {
                if (! Schema::hasColumn('restaurant_menu_categories', 'description')) {
                    $table->string('description', 255)->nullable()->after('meal_period');
                }
                if (! Schema::hasColumn('restaurant_menu_categories', 'timing_label')) {
                    $table->string('timing_label', 80)->nullable()->after('description');
                }
                if (! Schema::hasColumn('restaurant_menu_categories', 'image_url')) {
                    $table->string('image_url', 255)->nullable()->after('timing_label');
                }
            });
        }

        if (Schema::hasTable('restaurant_menu_items')) {
            Schema::table('restaurant_menu_items', function (Blueprint $table): void {
                if (! Schema::hasColumn('restaurant_menu_items', 'image_url')) {
                    $table->string('image_url', 255)->nullable()->after('description');
                }
                if (! Schema::hasColumn('restaurant_menu_items', 'gallery_json')) {
                    $table->json('gallery_json')->nullable()->after('image_url');
                }
                if (! Schema::hasColumn('restaurant_menu_items', 'variants_json')) {
                    $table->json('variants_json')->nullable()->after('price');
                }
                if (! Schema::hasColumn('restaurant_menu_items', 'addons_json')) {
                    $table->json('addons_json')->nullable()->after('variants_json');
                }
                if (! Schema::hasColumn('restaurant_menu_items', 'calories')) {
                    $table->unsignedSmallInteger('calories')->nullable()->after('prep_minutes');
                }
                if (! Schema::hasColumn('restaurant_menu_items', 'allergens')) {
                    $table->string('allergens', 160)->nullable()->after('calories');
                }
            });
        }

        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $table): void {
                if (! Schema::hasColumn('restaurant_orders', 'steward_name')) {
                    $table->string('steward_name', 80)->nullable()->after('delivery_location_label');
                }
                if (! Schema::hasColumn('restaurant_orders', 'table_number')) {
                    $table->string('table_number', 32)->nullable()->after('steward_name');
                }
                if (! Schema::hasColumn('restaurant_orders', 'discount_amount')) {
                    $table->decimal('discount_amount', 10, 2)->default(0)->after('subtotal_amount');
                }
            });
        }

        if (Schema::hasTable('restaurant_order_items')) {
            Schema::table('restaurant_order_items', function (Blueprint $table): void {
                if (! Schema::hasColumn('restaurant_order_items', 'variant_name')) {
                    $table->string('variant_name', 80)->nullable()->after('item_name');
                }
                if (! Schema::hasColumn('restaurant_order_items', 'addons_json')) {
                    $table->json('addons_json')->nullable()->after('variant_name');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('restaurant_order_items')) {
            Schema::table('restaurant_order_items', function (Blueprint $table): void {
                foreach (['variant_name', 'addons_json'] as $col) {
                    if (Schema::hasColumn('restaurant_order_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $table): void {
                foreach (['steward_name', 'table_number', 'discount_amount'] as $col) {
                    if (Schema::hasColumn('restaurant_orders', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('restaurant_menu_items')) {
            Schema::table('restaurant_menu_items', function (Blueprint $table): void {
                foreach (['image_url', 'gallery_json', 'variants_json', 'addons_json', 'calories', 'allergens'] as $col) {
                    if (Schema::hasColumn('restaurant_menu_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('restaurant_menu_categories')) {
            Schema::table('restaurant_menu_categories', function (Blueprint $table): void {
                foreach (['description', 'timing_label', 'image_url'] as $col) {
                    if (Schema::hasColumn('restaurant_menu_categories', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
