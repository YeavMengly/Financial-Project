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
            $table->string('agency_code');k
            $table->string('department_name')->nullable();
            $table->string('agency_name');
            $table->integer('service_is_minstry_id');
            $table->string('parent_id'); //  ជាអ
            $table->timestamps();
        });

        DB::table('agency_allocations')->insert([
            // M = 32, Depart = 000, Province = 01
            // For Province Depart
            [
                'agency_code' => '3200001',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប រាជធានីភ្នំពេញ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            [
                'agency_code' => '3200002',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប បន្ទាយមានជ័យ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            [
                'agency_code' => '3200003',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប បាត់ដំបង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            [
                'agency_code' => '3200004',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់​ចាម',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200005',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់ឆ្នាំង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200006',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់ស្ពឺ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200007',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កំពង់ធំ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200008',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កំពត',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200009',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កណ្តាល',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200010',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កោះកុង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200011',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ក្រចេះ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200012',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប មណ្ឌលគិរី',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200013',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ព្រះវិហារ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200014',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ព្រៃវែង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200015',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មមន្ទីរ.ក.ប ពោធិ៍សាត់',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200016',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប រតនគិរី',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200017',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប សៀមរាប',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200018',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ព្រះសីហនុ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            [
                'agency_code' => '3200019',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ស្ទឹងត្រែង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200020',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ស្វាយរៀង',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200021',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប តាកែវ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200022',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ឧត្តរមានជ័យ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200023',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប កែប',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200024',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ប៉ៃលិន',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],
            [
                'agency_code' => '3200025',
                'department_name' => 'ថ្នាក់ខេត្ត',
                'agency_name' => 'មន្ទីរ.ក.ប ត្បូងឃ្មុំ',
                'service_is_minstry_id' => '0',
                'parent_id' => '0',

            ],

            // M = 32, Depart = 001, Province = 00
            // For Goverment Depart
            [
                'agency_code' => '3200100',
                'department_name' => 'ថ្នាក់កណ្ដាល',
                'agency_name' => 'ន. មុខរបរនិងហត្ថពលកម្ម',
                'service_is_minstry_id' => '1',
                'parent_id' => '0',
            ],
            [
                'agency_code' => '3200200',
                'department_name' => 'ថ្នាក់កណ្ដាល',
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
