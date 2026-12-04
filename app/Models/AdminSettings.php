<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AdminSettings extends Model
{
    public const CACHE_KEY = 'admin_settings_config';

    protected $guarded = [];
    public $timestamps = false;

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(function () {
            Cache::forget(self::CACHE_KEY);
        });
    }

    /**
     * Retrieve cached AdminSettings instance to avoid querying on every HTTP request.
     */
    public static function getCached(): ?self
    {
        return Cache::remember(self::CACHE_KEY, 300, function () {
            return static::first();
        });
    }

    /**
     * Check if bulk email emergency kill-switch is active.
     */
    public static function isBulkEmailKillSwitchActive(): bool
    {
        return (bool) Cache::remember('bulk_email_kill_switch_state', 60, function () {
            $settings = static::select('bulk_email_kill_switch')->first();
            return (bool) ($settings->bulk_email_kill_switch ?? false);
        });
    }

    /**
     * Set the state of the bulk email kill-switch.
     */
    public static function setBulkEmailKillSwitch(bool $active): void
    {
        static::query()->update(['bulk_email_kill_switch' => $active ? 1 : 0]);
        Cache::forget('bulk_email_kill_switch_state');
    }
}
