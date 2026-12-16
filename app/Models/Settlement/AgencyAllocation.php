<?php

namespace App\Models\Settlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_code',
        'department_name',
        'agency_name',
        'service_is_minstry_id',
        'parent_id'
    ];
}
