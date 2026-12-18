<?php

namespace App\Models\Settlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Jenssegers\Agent\Agent;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Models\Activity;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'ministry_id',
        'system_name',
        'bank_categorie_id',
        'report_name',
        'report_date',
    ];

    public function settlementItems()
    {
        return $this->hasMany(SettlementItems::class, 'store_id', 'id');
    }

    protected static function booted()
    {
        static::deleting(function ($store) {

            // Delete all settlement items belonging to this store
            $store->settlementItems()->delete();
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(trans(''))
            ->logOnly(['system_name'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "{$eventName}");
    }

    public function tapActivity(Activity $activity)
    {
        $agent = new Agent();
        $activity->default_field    = "{$this->system_name} ";
        $activity->log_name         = trans('');
        $platform = $agent->platform();
        $browser = $agent->browser();
        $activity->ip_address = request()->ip();
        $activity->platform = $platform;
        $activity->device = $agent->device();
        $activity->browser_version = $agent->version($browser);
        $activity->browser = $browser;
    }
}
