<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */

    protected $commands = [
        Commands\SendBookingReminders::class,
        Commands\UpdateExpiredBookings::class,
        Commands\CleanupExpiredPayments::class,
    ];
    protected function schedule(Schedule $schedule): void
    {
        // Send booking reminders setiap 5 menit
        $schedule->command('booking:send-reminders')->everyFiveMinutes();
        $schedule->command('bookings:update-expired')
            ->dailyAt('00:01')
            ->withoutOverlapping()
            ->runInBackground();
        $schedule->command('payments:cleanup-expired')
            ->hourly()
            ->withoutOverlapping()
            ->runInBackground();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
