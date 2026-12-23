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
            $table->string('bank_name_kh');
            $table->string('bank_name_en');
            $table->string('description');
            $table->timestamps();
            $table->softDeletes();
        });

        // DB::table('bank_categories')->insert([
        //     // Service Category Data for ministry
        //     [
        //         'bank_code' => '1',
        //         'bank_name' => 'ABA',
        //     ],
        //     [
        //         'bank_code' => '2',
        //         'bank_name' => 'ACLEDA',
        //     ],
        //     [
        //         'bank_code' => '3',
        //         'bank_name' => 'CMB',
        //     ],
        //     [
        //         'bank_code' => '4',
        //         'bank_name' => 'CNB',
        //     ],
        //     [
        //         'bank_code' => '5',
        //         'bank_name' => 'HTB',
        //     ],
        //     [
        //         'bank_code' => '6',
        //         'bank_name' => 'VTB',
        //     ],
        //     [
        //         'bank_code' => '7',
        //         'bank_name' => 'WING',
        //     ],
        // ]);
        DB::Table('bank_categories')->insert([

            ['bank_code' => '0001', 'bank_name_kh' => 'ធនាគារ អេស៊ីលីដា', 'bank_name_en' => 'Acleda', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0002', 'bank_name_kh' => 'ធនាគារ វឌ្ឍនៈ អាស៊ី ចំកាត់​', 'bank_name_en' => 'ABA', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0003', 'bank_name_kh' => 'ធនាគារ​ ស្ថាបនា (អេប៊ីអេ)', 'bank_name_en' => 'Sathapana (ABA)', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0004', 'bank_name_kh' => 'ធនាគារ វឌ្ឍនៈ', 'bank_name_en' => 'Vattanac', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0005', 'bank_name_kh' => 'ធនាគារ វីង', 'bank_name_en' => 'Wing', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0006', 'bank_name_kh' => 'ធនាគារ ហត្ថា', 'bank_name_en' => 'Hatha', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0007', 'bank_name_kh' => 'ធនាគារ ជីប ម៉ុង', 'bank_name_en' => 'Chipmong', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0008', 'bank_name_kh' => 'ធនាគារ កាណាឌីយ៉ា', 'bank_name_en' => 'Canadia', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['bank_code' => '0009', 'bank_name_kh' => 'ធនាគារ ភ្នំពេញ ពាណិជ្ជ', 'bank_name_en' => 'PPCBank (ABA)', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            // ['bank_code' => '0010', 'bank_name_kh' => 'ប្រមូលផ្ទាល់', 'bank_name_en' => 'ប្រមូលផ្ទាល់', 'description' => '',  'created_at' => now(), 'updated_at' => now()],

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
