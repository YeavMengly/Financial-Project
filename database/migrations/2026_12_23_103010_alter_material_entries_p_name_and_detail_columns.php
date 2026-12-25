<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('material_entries', function (Blueprint $table) {
            // Use longText() if specifications can exceed 65,535 bytes
            $table->longText('p_name')->change();
            $table->text('detail')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('material_entries', function (Blueprint $table) {
            $table->string('p_name', 255)->change();
            $table->string('detail', 255)->nullable()->change();
        });
    }
};