<?php

namespace App\Models\Settlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_code',
        'bank_name_kh',
        'bank_name_en',
        'description'
    ];
}
