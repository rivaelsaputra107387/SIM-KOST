<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed get(string $key, mixed $default = null)
 * @method static \App\Models\Setting set(string $key, mixed $value, string $group = 'general', string $description = null)
 * @method static bool remove(string $key)
 * @method static \Illuminate\Support\Collection getAllGrouped()
 *
 * @see \App\Services\SettingService
 */
class Setting extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'settings';
    }
}
