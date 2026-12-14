<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->string('pricing_mode', 32)->default('standard')->after('currency');
            $table->string('gst_mode', 24)->default('auto')->after('pricing_mode');
            $table->decimal('applied_gst_rate', 6, 2)->nullable()->after('gst_mode');
            $table->decimal('custom_entered_amount', 12, 2)->nullable()->after('applied_gst_rate');
            $table->string('custom_amount_basis', 24)->nullable()->after('custom_entered_amount');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropColumn([
                'pricing_mode',
                'gst_mode',
                'applied_gst_rate',
                'custom_entered_amount',
                'custom_amount_basis',
            ]);
        });
    }
};
