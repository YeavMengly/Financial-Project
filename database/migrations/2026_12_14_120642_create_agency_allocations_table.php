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
        Schema::create('agency_allocations', function (Blueprint $table) {
            $table->id();
            $table->string('agency_code');
            $table->string('department_name');
            $table->string('agency_name');
            $table->integer('service_is_minstry_id');
            $table->string('parent_id'); //  ជាអ
            $table->timestamps();
        });

        DB::table('agency_allocations')->insert([
            // For Province Depart
            [
                'agency_code' => '1',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប រាជធានីភ្នំពេញ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '2',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប បន្ទាយមានជ័យ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            [
                'agency_code' => '3',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប បាត់ដំបង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            [
                'agency_code' => '4',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់​ចាម',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '5',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់ឆ្នាំង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '6',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់ស្ពឺ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '7',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់ធំ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '8',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កំពត',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '9',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កណ្តាល',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '10',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កោះកុង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '11',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ក្រចេះ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '12',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប មណ្ឌលគិរី',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '13',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ព្រះវិហារ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '14',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ព្រៃវែង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '15',
                'department_name' => '',
                'agency_name' => 'មមន្ទីរ.ក.ប ពោធិ៍សាត់',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '16',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប រតនគិរី',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '17',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប សៀមរាប',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '18',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ព្រះសីហនុ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            [
                'agency_code' => '19',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ស្ទឹងត្រែង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '20',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ស្វាយរៀង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '21',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប តាកែវ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '22',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ឧត្តរមានជ័យ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '23',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប កែប',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '24',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ប៉ៃលិន',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '25',
                'department_name' => '',
                'agency_name' => 'មន្ទីរ.ក.ប ត្បូងឃ្មុំ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],


            // For Goverment Depart
            [
                'agency_code' => '26',
                'department_name' => '',
                'agency_name' => 'ន. មុខរបរនិងហត្ថពលកម្ម',
                'service_is_minstry_id' => '1',
                'parent_id' => '0',
            ],
            [
                'agency_code' => '27',
                'department_name' => '',
                'agency_name' => 'ន.ពេទ្យការងារ',
                'service_is_minstry_id' => '1',
                'parent_id' => '0',
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_allocations');
    }
};
