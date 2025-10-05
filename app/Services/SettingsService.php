<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingsService
{
    private const CACHE_PREFIX = 'settings';

    private const CACHE_TTL = 86400; // 24 hours

    /**
     * Get a setting value by group and key
     */
    public function get(string $group, string $key, $default = null)
    {
        $cacheKey = $this->getCacheKey($group, $key);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($group, $key, $default) {
            $setting = DB::table('system_settings')
                ->where('group', $group)
                ->where('key', $key)
                ->first();

            if (! $setting) {
                return $default;
            }

            return json_decode($setting->value, true);
        });
    }

    /**
     * Set a setting value
     */
    public function set(string $group, string $key, mixed $value, bool $editable = true): void
    {
        $jsonValue = json_encode($value);

        DB::table('system_settings')->updateOrInsert(
            ['group' => $group, 'key' => $key],
            [
                'value' => $jsonValue,
                'editable' => $editable,
                'updated_at' => now(),
            ]
        );

        // Invalidate cache
        $this->invalidateCache($group, $key);
    }

    /**
     * Get all settings for a group
     */
    public function all(string $group): array
    {
        $cacheKey = $this->getCacheKey($group, 'all');

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($group) {
            $settings = DB::table('system_settings')
                ->where('group', $group)
                ->get();

            $result = [];
            foreach ($settings as $setting) {
                $result[$setting->key] = json_decode($setting->value, true);
            }

            return $result;
        });
    }

    /**
     * Invalidate cache for a specific setting or group
     */
    public function invalidateCache(string $group, ?string $key = null): void
    {
        if ($key) {
            $cacheKey = $this->getCacheKey($group, $key);
            Cache::forget($cacheKey);
        }

        // Also invalidate the group cache
        $groupCacheKey = $this->getCacheKey($group, 'all');
        Cache::forget($groupCacheKey);
    }

    /**
     * Clear all settings cache
     */
    public function clearCache(): void
    {
        $groups = DB::table('system_settings')
            ->distinct()
            ->pluck('group');

        foreach ($groups as $group) {
            $this->invalidateCache($group);
        }
    }

    /**
     * Generate cache key
     */
    private function getCacheKey(string $group, string $key): string
    {
        return self::CACHE_PREFIX.":{$group}:{$key}";
    }

    // Typed getters for common settings

    public function heartbeatInterval(): int
    {
        return $this->get('general', 'heartbeat_interval_seconds', 60);
    }

    public function sessionGraceWindow(): int
    {
        return $this->get('general', 'session_grace_window_seconds', 120);
    }

    public function defaultPhoneMaxConcurrent(): int
    {
        return $this->get('general', 'default_phone_max_concurrent', 5);
    }

    public function showOperatorReviewsPublic(): bool
    {
        return $this->get('toggles', 'show_operator_reviews_public', true);
    }

    public function sendDeviceAlerts(): bool
    {
        return $this->get('toggles', 'send_device_alerts', false);
    }

    public function maxUploadMb(): int
    {
        return $this->get('files', 'max_upload_mb', 10);
    }

    public function allowedMimes(): array
    {
        return $this->get('files', 'allowed_mimes', ['image/jpeg', 'image/png', 'application/pdf']);
    }

    /**
     * Get message from settings
     */
    public function getMessage(string $group, string $key, string $default): string
    {
        return $this->get($group, $key, $default);
    }
}
