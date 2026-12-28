<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Jenssegers\Agent\Agent;
use Spatie\Activitylog\Traits\LogsActivity;

class PublicService extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'public_services';

    protected $fillable = [
        'categories_id',
        'chapter_id',
        'account_id',
        'account_sub_id',
        'service_code',
        'service_name',
        'service_price',
        'max_service_time',
        'expired_as_month',
        'expired',
        'percentage_national',
        'percentage_mlvt',
        'percentage_pfm',
        'percentage_interior',
        'percentage_mef',
        'system_name'
    ];
    /* -----------------------------------------------------------------
     |  Activity Log Configuration
     | -----------------------------------------------------------------
     */

    /**
     * Configure the activity log options.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(trans('menus.content.public.service'))
            ->logOnly(['service_code', 'service_name'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "{$eventName}");
    }

    /**
     * Customize the activity log fields.
     */
    public function tapActivity(Activity $activity)
    {
        $agent = new Agent();
        $activity->default_field    = "{$this->service_code} ";
        $activity->log_name         = trans('menus.content.public.service');
        $platform = $agent->platform();
        $browser = $agent->browser();
        $activity->ip_address = request()->ip();
        $activity->platform = $platform;
        $activity->device = $agent->device();
        $activity->browser_version = $agent->version($browser);
        $activity->browser = $browser;
    }
}
