<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    /**
     * Get setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        $setting = Cache::rememberForever('setting_' . $key, function () use ($key) {
            return Setting::where('key', $key)->first();
        });

        return $setting ? $setting->value : $default;
    }

    /**
     * Set setting value
     *
     * @param string $key
     * @param mixed $value
     * @param string $group
     * @param string|null $description
     * @return \App\Models\Setting
     */
    public function set($key, $value, $group = 'general', $description = null)
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'description' => $description,
            ]
        );

        // Clear cache for this setting
        Cache::forget('setting_' . $key);
        Cache::forget('settings');
        Cache::forget('settings_grouped');
        Cache::forget('settings_group_' . $group);

        return $setting;
    }

    /**
     * Get all settings
     *
     * @return array
     */
    public function all()
    {
        return Cache::rememberForever('settings', function () {
            return Setting::all()->keyBy('key')->map(function ($setting) {
                return $setting->value;
            })->toArray();
        });
    }

    /**
     * Get all settings grouped by their group
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllGrouped()
    {
        return Cache::remember('settings_grouped', 60 * 60, function () {
            $settings = Setting::all();
            $grouped = $settings->groupBy('group');

            // Transform each group to include full setting objects
            $result = [];
            foreach ($grouped as $groupName => $groupSettings) {
                $result[$groupName] = [];
                foreach ($groupSettings as $setting) {
                    $result[$groupName][$setting->key] = [
                        'id' => $setting->id,
                        'key' => $setting->key,
                        'value' => $setting->value,
                        'description' => $setting->description
                    ];
                }
            }

            return $result;
        });
    }

    /**
     * Get settings by group
     *
     * @param string $group
     * @return array
     */
    public function group($group)
    {
        return Cache::remember('settings_group_' . $group, 60 * 60, function () use ($group) {
            return Setting::where('group', $group)->get()->keyBy('key')->map(function ($setting) {
                return $setting->value;
            })->toArray();
        });
    }

    /**
     * Remove setting by key
     *
     * @param string $key
     * @return bool
     */
    public function remove($key)
    {
        $setting = Setting::where('key', $key)->first();

        if ($setting) {
            $group = $setting->group;
            $deleted = $setting->delete();

            if ($deleted) {
                // Clear cache for this setting
                Cache::forget('setting_' . $key);
                Cache::forget('settings');
                Cache::forget('settings_grouped');
                Cache::forget('settings_group_' . $group);

                // Find all group caches that might contain this setting
                $groups = Setting::select('group')->distinct()->get();
                foreach ($groups as $groupObj) {
                    Cache::forget('settings_group_' . $groupObj->group);
                }

                return true;
            }
        }

        return false;
    }

    /**
     * Flush all settings cache
     *
     * @return void
     */
    public function flushCache()
    {
        Cache::forget('settings');
        Cache::forget('settings_grouped');

        // Flush individual setting caches
        $settings = Setting::all();
        foreach ($settings as $setting) {
            Cache::forget('setting_' . $setting->key);
        }

        // Flush group caches
        $groups = Setting::select('group')->distinct()->get();
        foreach ($groups as $group) {
            Cache::forget('settings_group_' . $group->group);
        }
    }
}
