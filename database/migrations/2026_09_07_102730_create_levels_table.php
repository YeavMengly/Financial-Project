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
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('pocket_money', 10, 0);
            $table->decimal('meal_money', 10, 0);
            $table->decimal('accommodation_money', 10, 0);
            $table->enum('meeting_type', [
                'international',
                'non_international'
            ])->default('non_international');
            $table->enum('mission_type', [
                'local',
                'abroad'
            ])->default('local');
            $table->timestamps();
            $table->softDeletes();
        });

        DB::table('levels')->insert([

            // Local

            // non_international

            [
                'name' => 'ក​',
                'pocket_money' => '40000',
                'meal_money' => '120000',
                'accommodation_money' => '240000',
                'meeting_type' => 'non_international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ខ១​',
                'pocket_money' => '35000',
                'meal_money' => '90000',
                'accommodation_money' => '160000',
                'meeting_type' => 'non_international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ខ២​',
                'pocket_money' => '30000',
                'meal_money' => '80000',
                'accommodation_money' => '120000',
                'meeting_type' => 'non_international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'គ​',
                'pocket_money' => '24000',
                'meal_money' => '70000',
                'accommodation_money' => '100000',
                'meeting_type' => 'non_international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ឃ​',
                'pocket_money' => '20000',
                'meal_money' => '60000',
                'accommodation_money' => '80000',
                'meeting_type' => 'non_international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ង​',
                'pocket_money' => '16000',
                'meal_money' => '60000',
                'accommodation_money' => '80000',
                'meeting_type' => 'non_international',
                'mission_type'  => 'local'
            ],

            // international

            [
                'name' => 'ក​',
                'pocket_money' => '70000',
                'meal_money' => '120000',
                'accommodation_money' => '400000',
                'meeting_type' => 'international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ខ១​',
                'pocket_money' => '60000',
                'meal_money' => '90000',
                'accommodation_money' => '350000',
                'meeting_type' => 'international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ខ២​',
                'pocket_money' => '50000',
                'meal_money' => '80000',
                'accommodation_money' => '300000',
                'meeting_type' => 'international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'គ​',
                'pocket_money' => '40000',
                'meal_money' => '70000',
                'accommodation_money' => '200000',
                'meeting_type' => 'international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ឃ​',
                'pocket_money' => '30000',
                'meal_money' => '60000',
                'accommodation_money' => '160000',
                'meeting_type' => 'international',
                'mission_type'  => 'local'
            ],
            [
                'name' => 'ង​',
                'pocket_money' => '20000',
                'meal_money' => '60000',
                'accommodation_money' => '120000',
                'meeting_type' => 'international',
                'mission_type'  => 'local'
            ],

            // Abroad
            
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};
