<?php

namespace App\Models\Settlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettlementItems extends Model
{
    use HasFactory;

    protected $table = 'settlement_items';

    protected $fillable = [
        'ministry_id',
        'store_id',
        'seq_no',
        'service_code',
        'service_name',
        'service_fee',
        'unit_qty',
        'total_paid',
        'percentage_national',
        'percentage_mlvt',
        'percentage_pfm',
        'percentage_interior',
        'percentage_mef',
        'alloc_national',
        'alloc_mlvt',
        'alloc_pfm',
        'alloc_interior',
        'alloc_mef',
    ];
}
