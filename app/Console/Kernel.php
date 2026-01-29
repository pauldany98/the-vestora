<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run active products processing every 4 minutes
        // $schedule->command('active-products:process')
        //          ->everyFourMinutes()
        //          ->name('process-active-products')
        //          ->onOneServer();
        
        // Also process daily returns every 4 minutes
        $schedule->command('returns:process-daily')
                 ->everyFourMinutes()
                 ->name('process-daily-returns')
                 ->onOneServer();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
