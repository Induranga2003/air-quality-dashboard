<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\SimulationSetting;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\GenerateAqiData::class,
        \App\Console\Commands\SimulateAqiData::class, // Ensure to include this one!
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Schedule AQI data generation every 15 minutes
        $schedule->command('aqi:generate')
                 ->everyFifteenMinutes()
                 ->appendOutputTo(storage_path('logs/aqi-generation.log'));

        // ✅ Schedule simulate:aqi-data every minute
        $schedule->command('simulate:aqi-data')
                 ->everyMinute()
                 ->appendOutputTo(storage_path('logs/aqi-simulation.log'));
        
        // Other scheduled commands...
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
