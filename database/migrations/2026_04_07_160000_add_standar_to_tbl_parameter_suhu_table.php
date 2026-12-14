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
        Schema::table('tbl_parameter_suhu', function (Blueprint $table) {
            $table->float('standar_min')->nullable()->after('satuan');
            $table->float('standar_max')->nullable()->after('standar_min');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_parameter_suhu', function (Blueprint $table) {
            $table->dropColumn(['standar_min', 'standar_max']);
        });
    }
};
