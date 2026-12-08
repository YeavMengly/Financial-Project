<?php

namespace App\Models\Settlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'ministry_id',
        'system_name',
        'bank_code',
        'report_name',
        'report_date',
    ];
}
