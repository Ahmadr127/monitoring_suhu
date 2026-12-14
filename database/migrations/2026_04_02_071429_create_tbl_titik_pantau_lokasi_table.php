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
        Schema::dropIfExists('tbl_titik_pantau_lokasi');
        Schema::create('tbl_titik_pantau_lokasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('titik_pantau_id');
            $table->unsignedBigInteger('lokasi_id');
            $table->timestamps();

            // Foreign keys
            $table->foreign('titik_pantau_id')->references('id')->on('tbl_titik_pantau')->onDelete('cascade');
            $table->foreign('lokasi_id')->references('id')->on('tbl_master_lokasi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_titik_pantau_lokasi');
    }
};
