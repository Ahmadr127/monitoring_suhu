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
        Schema::table('tbl_log_monitoring', function (Blueprint $table) {
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('titik_pantau_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_log_monitoring', function (Blueprint $table) {
            $table->dropColumn('lokasi_id');
        });
    }
};
