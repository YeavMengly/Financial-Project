<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bank_categories', function (Blueprint $table) {
            $table->id();
            $table->string('bank_code');
            $table->string('bank_name');
            $table->timestamps();
        });

        DB::table('bank_categories')->insert([
            // Service Category Data for ministry
            [
                'bank_code' => '1',
                'bank_name' => 'ABA',
            ],
            [
                'bank_code' => '2',
                'bank_name' => 'ACLEDA',
            ],
            [
                'bank_code' => '3',
                'bank_name' => 'CMB',
            ],
            [
                'bank_code' => '4',
                'bank_name' => 'CNB',
            ],
            [
                'bank_code' => '5',
                'bank_name' => 'HTB',
            ],
            [
                'bank_code' => '6',
                'bank_name' => 'VTB',
            ],
            [
                'bank_code' => '7',
                'bank_name' => 'WING',
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_categories');
    }
};
