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
        Schema::create('settlement_items', function (Blueprint $table) {
            $table->id();
            // Bank and store information
            // $table->string('bank_code', 50);

            $table->unsignedBigInteger('ministry_id');
            $table->unsignedBigInteger('store_id');
            // $table->date('report_date');

            // Service information
            $table->integer('seq_no');
            $table->string('service_department')->nullable();
            $table->string('service_code')->nullable();
            $table->string('service_name');
            $table->decimal('service_fee', 15, 2)->default(0);
            $table->decimal('unit_qty', 15, 2)->default(0);
            $table->decimal('total_paid', 15, 2)->default(0);

            // Revenue allocation rates (%)
            // $table->unsignedBigInteger('public_service_id');
            $table->decimal('percentage_national', 8, 4)->default(0);
            $table->decimal('percentage_mlvt', 8, 4)->default(0);
            $table->decimal('percentage_pfm', 8, 4)->default(0);
            $table->decimal('percentage_interior', 8, 4)->default(0);
            $table->decimal('percentage_mef', 8, 4)->default(0);

            // Allocated revenue amounts
            $table->decimal('alloc_national', 15, 2)->default(0);
            $table->decimal('alloc_mlvt', 15, 2)->default(0);
            $table->decimal('alloc_pfm', 15, 2)->default(0);
            $table->decimal('alloc_interior', 15, 2)->default(0);
            $table->decimal('alloc_mef', 15, 2)->default(0);

            // Import source
            // $table->string('source_file')->nullable();

            // $table->timestamps();

            // Indexes
            // $table->index(['bank_code', 'store_id', 'report_date'], 'settlement_items_report_idx');
            // $table->index('seq_no');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settlement_items');
    }
};
