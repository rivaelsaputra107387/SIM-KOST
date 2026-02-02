<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // Register the settings helper
        $this->app->singleton('settings', function ($app) {
            return new SettingService();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Sharing settings with all views
        if (!App::runningInConsole() && Schema::hasTable('settings')) {
            // Buat helper untuk mengakses settings
            $this->app['view']->composer('*', function ($view) {
                $settings = Cache::rememberForever('settings', function () {
                    return Setting::all()->keyBy('key')->map(function ($setting) {
                        return $setting->value;
                    })->toArray();
                });

                $view->with('settings', $settings);
            });
        }
    }
}
