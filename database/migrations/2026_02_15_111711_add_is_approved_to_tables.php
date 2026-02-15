<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('business_name');
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('is_active');
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });
    }
};
