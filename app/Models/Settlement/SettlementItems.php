<?php

namespace App\Models\Settlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Jenssegers\Agent\Agent;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class SettlementItems extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'settlement_items';

    protected $fillable = [
        'ministry_id',
        'store_id',
        'seq_no',
        'service_department',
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

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(trans('menus.revenue'))
            ->logOnly([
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
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(
                fn(string $eventName) => $eventName
            );
    }

    public function tapActivity(Activity $activity): void
    {
        $agent = new Agent();

        $user = auth()->user();

        $activity->default_field = "{$this->name}";

        $activity->log_name = trans('menus.revenue');

        // Authenticated user information
        $activity->causer_id = $user?->id;
        $activity->causer_type = $user ? get_class($user) : null;

        // Store the user's name as a custom activity property
        $activity->properties = $activity->properties->put(
            'fullname',
            $user?->fullname
        );

        $browser = $agent->browser();

        $activity->ip_address = request()->ip();
        $activity->platform = $agent->platform();
        $activity->device = $agent->device();
        $activity->browser = $browser;
        $activity->browser_version = $agent->version($browser);
    }
}
