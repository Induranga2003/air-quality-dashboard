<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SetupAirQualitySystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aqd:setup {--fresh : Run a fresh migration}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup the Air Quality Dashboard system with defaults';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up Air Quality Dashboard System...');
        
        // Run migrations
        if ($this->option('fresh')) {
            $this->info('Running fresh migrations...');
            Artisan::call('migrate:fresh', ['--seed' => true]);
            $this->info('Database refreshed and seeded successfully!');
        } else {
            $this->info('Running migrations...');
            Artisan::call('migrate', ['--seed' => true]);
            $this->info('Database migrated and seeded successfully!');
        }
        
        $this->info('');
        $this->info('=========================================');
        $this->info('Air Quality Dashboard Setup Complete!');
        $this->info('=========================================');
        $this->info('');
        $this->info('Admin Dashboard: /admin/dashboard');
        $this->info('Admin Login: admin@example.com');
        $this->info('Admin Password: admin123');
        $this->info('');
        $this->info('User Dashboard: /dashboard');
        $this->info('Test User: test@example.com');
        $this->info('');
        $this->info('Remember to change these default credentials in production!');
        
        return 0;
    }
} 