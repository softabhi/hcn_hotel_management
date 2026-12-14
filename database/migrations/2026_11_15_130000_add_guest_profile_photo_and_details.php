<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table): void {
            if (! Schema::hasColumn('guests', 'profile_photo_path')) {
                $table->string('profile_photo_path', 500)->nullable()->after('full_name');
            }
            if (! Schema::hasColumn('guests', 'gender')) {
                $table->string('gender', 24)->nullable()->after('date_of_birth');
            }
        });
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table): void {
            $drop = array_values(array_filter(
                ['profile_photo_path', 'gender'],
                fn (string $col): bool => Schema::hasColumn('guests', $col)
            ));
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
