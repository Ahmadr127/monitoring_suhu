<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create the pivot table using integer (matching existing column types)
        Schema::create('tbl_titik_pantau_unit', function (Blueprint $table) {
            $table->id();
            $table->integer('titik_pantau_id');
            $table->integer('unit_id');
            $table->timestamps();
        });

        // 2. Migrate existing unit_id data from tbl_titik_pantau to the pivot table
        $existingPoints = DB::table('tbl_titik_pantau')->get();
        foreach ($existingPoints as $point) {
            if ($point->unit_id) {
                DB::table('tbl_titik_pantau_unit')->insert([
                    'titik_pantau_id' => $point->id,
                    'unit_id'         => $point->unit_id,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_titik_pantau_unit');
    }
};
