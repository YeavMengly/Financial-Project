<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('revenue_source', function (Blueprint $table) {
            $table->id();
            $table->text('service_name');
            $table->decimal('service_fee', 15, 2)->default(0);
            $table->decimal('unit_qty', 15, 2)->default(0);
            $table->decimal('total_paid', 18, 2)->default(0);

            $table->decimal('rate_national_budget', 6, 4)->default(0);
            $table->decimal('rate_kcpv', 6, 4)->default(0);
            $table->decimal('rate_ksv', 6, 4)->default(0);
            $table->decimal('rate_khs', 6, 4)->default(0);

            $table->decimal('alloc_national_budget', 18, 2)->default(0);
            $table->decimal('alloc_kcpv', 18, 2)->default(0);
            $table->decimal('alloc_ksv', 18, 2)->default(0);
            $table->decimal('alloc_khs', 18, 2)->default(0);

            $table->string('source_file')->nullable()->index();
            $table->timestamps();
        });
        DB::Table('revenue_source')->insert([

            ['code' => '1', 'name' => 'FWCMS', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['code' => '2', 'name' => 'CamDX', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['code' => '3', 'name' => 'LACMS', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['code' => '4', 'name' => 'e-Payment', 'description' => '',  'created_at' => now(), 'updated_at' => now()],
            ['code' => '5', 'name' => 'ប្រមូលផ្ទាល់', 'description' => '',  'created_at' => now(), 'updated_at' => now()],

        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revenue_source');
    }
};
