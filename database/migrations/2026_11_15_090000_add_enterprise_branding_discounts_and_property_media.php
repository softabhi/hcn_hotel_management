<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('organizations')) {
            Schema::table('organizations', function (Blueprint $table): void {
                if (! Schema::hasColumn('organizations', 'logo_path')) {
                    $table->string('logo_path', 500)->nullable()->after('name');
                }
                if (! Schema::hasColumn('organizations', 'favicon_path')) {
                    $table->string('favicon_path', 500)->nullable()->after('logo_path');
                }
            });
        }

        if (Schema::hasTable('properties')) {
            Schema::table('properties', function (Blueprint $table): void {
                if (! Schema::hasColumn('properties', 'logo_path')) {
                    $table->string('logo_path', 500)->nullable()->after('name');
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table): void {
                if (! Schema::hasColumn('bookings', 'advance_paid_amount')) {
                    $table->decimal('advance_paid_amount', 12, 2)->default(0)->after('deposit_required_amount');
                }
                if (! Schema::hasColumn('bookings', 'bill_discount_type')) {
                    $table->string('bill_discount_type', 24)->default('none')->after('discount_amount');
                }
                if (! Schema::hasColumn('bookings', 'bill_discount_value')) {
                    $table->decimal('bill_discount_value', 12, 2)->default(0)->after('bill_discount_type');
                }
                if (! Schema::hasColumn('bookings', 'discount_comment')) {
                    $table->string('discount_comment', 255)->nullable()->after('bill_discount_value');
                }
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table): void {
                if (! Schema::hasColumn('invoices', 'discount_type')) {
                    $table->string('discount_type', 24)->default('none')->after('discount_amount');
                }
                if (! Schema::hasColumn('invoices', 'discount_value')) {
                    $table->decimal('discount_value', 12, 2)->default(0)->after('discount_type');
                }
                if (! Schema::hasColumn('invoices', 'discount_comment')) {
                    $table->string('discount_comment', 255)->nullable()->after('discount_value');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table): void {
                $cols = array_filter(
                    ['discount_type', 'discount_value', 'discount_comment'],
                    fn (string $c): bool => Schema::hasColumn('invoices', $c)
                );
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table): void {
                $cols = array_filter(
                    ['advance_paid_amount', 'bill_discount_type', 'bill_discount_value', 'discount_comment'],
                    fn (string $c): bool => Schema::hasColumn('bookings', $c)
                );
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('properties') && Schema::hasColumn('properties', 'logo_path')) {
            Schema::table('properties', function (Blueprint $table): void {
                $table->dropColumn('logo_path');
            });
        }

        if (Schema::hasTable('organizations')) {
            Schema::table('organizations', function (Blueprint $table): void {
                $cols = array_filter(
                    ['logo_path', 'favicon_path'],
                    fn (string $c): bool => Schema::hasColumn('organizations', $c)
                );
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
