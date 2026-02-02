<?php

namespace App\Providers;

use App\Services\NotificationService;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('usernotification', function ($app) {
            return new NotificationService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Mendaftarkan view composer untuk menampilkan jumlah notifikasi yang belum dibaca
        view()->composer('*', function ($view) {
            if (auth()->check()) {
                $unreadNotificationsCount = app('usernotification')->getUnreadCount();
                $view->with('unreadNotificationsCount', $unreadNotificationsCount);
            }
        });
    }
}
