<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_role_menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('tbl_roles')->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained('tbl_menus')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_role_menu');
    }
};
