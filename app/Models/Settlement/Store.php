<?php

namespace App\Models\Settlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Jenssegers\Agent\Agent;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Models\Activity;

class Store extends Model
{
    use HasFactory, LogsActivity;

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
            ->useLogName(trans('menus.revenue'))
            ->logOnly(['system_name'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "{$eventName}");
    }

    public function tapActivity(Activity $activity)
    {
        $agent = new Agent();
        $user = auth()->user();

        $activity->default_field    = "{$this->system_name} ";
        $activity->log_name = trans('menus.revenue');

        // Authenticated user information
        $activity->causer_id = $user?->id;
        $activity->causer_type = $user ? get_class($user) : null;

        // Store the user's name as a custom activity property
        $activity->properties = $activity->properties->put(
            'fullname',
            $user?->fullname
        );

        $platform = $agent->platform();
        $browser = $agent->browser();
        $activity->ip_address = request()->ip();
        $activity->platform = $platform;
        $activity->device = $agent->device();
        $activity->browser_version = $agent->version($browser);
        $activity->browser = $browser;
    }
}
