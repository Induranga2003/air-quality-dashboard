<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RunAqiSimulation extends Command
{
    protected $signature = 'aqi:simulate';
    protected $description = 'Run AQI simulation continuously every 5 minutes';

    public function handle()
    {
        $this->info('Starting AQI simulation (running every 5 minutes)...');
        
        while (true) {
            try {
                $this->call('aqi:generate');
                $this->info('Waiting for next 5 minutes...');
                sleep(300); // Wait for 5 minutes (300 seconds)
            } catch (\Exception $e) {
                Log::error('Error in AQI simulation: ' . $e->getMessage());
                $this->error('Error in simulation: ' . $e->getMessage());
                sleep(5); // Wait a bit before retrying on error
            }
        }
    }
} 