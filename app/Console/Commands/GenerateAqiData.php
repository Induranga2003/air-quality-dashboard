<?php

namespace App\Console\Commands;

use App\Models\Sensor;
use App\Models\AQIData;
use Illuminate\Console\Command;

class GenerateAqiData extends Command
{
    protected $signature = 'aqi:generate';
    protected $description = 'Generate simulated AQI data';

    public function handle()
    {
        // Ensure sensors exist
        if (Sensor::count() === 0) {
            $this->createDefaultSensors();
        }

        // Generate realistic but varying data
        Sensor::all()->each(function($sensor) {
            $currentHour = now()->hour;
            
            // Base values with diurnal variation (higher during daytime)
            $baseAQI = rand(30, 70) + ($currentHour > 6 && $currentHour < 20 ? rand(0, 30) : 0);
            
            AQIData::create([
                'sensor_id' => $sensor->id,
                'aqi_level' => $this->calculateRealisticAQI($baseAQI),
                'pm25' => rand(5, 85) * 1.0,
                'pm10' => rand(10, 120) * 1.0,
                'o3' => rand(1, 80) / 100,
                'no2' => rand(5, 60) / 100,
                'so2' => rand(2, 40) / 100,
                'co' => rand(1, 50) / 10
            ]);
        });

        $this->info('Generated AQI data for all sensors');
    }

    protected function calculateRealisticAQI($base) {
        // Add some randomness but keep within realistic ranges
        return max(0, min(300, $base + rand(-10, 10)));
    }

    protected function createDefaultSensors() {
        $locations = [
            ['Colombo Fort', 6.9344, 79.8428],
            ['Dehiwala', 6.8400, 79.8712],
            ['Bambalapitiya', 6.8958, 79.8575],
            ['Nugegoda', 6.8636, 79.8956],
            ['Rajagiriya', 6.9100, 79.8875]
        ];

        foreach ($locations as $loc) {
            Sensor::create([
                'name' => $loc[0],
                'latitude' => $loc[1],
                'longitude' => $loc[2],
                'active' => true
            ]);
        }
    }
}