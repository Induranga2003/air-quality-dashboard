<?php

namespace App\Console\Commands;

use App\Models\Sensor;
use App\Models\AQIData;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateAqiData extends Command
{
    protected $signature = 'aqi:generate';
    protected $description = 'Generate simulated AQI data for all sensors';

    public function handle()
    {
        try {
            $sensors = Sensor::all();
            
            if ($sensors->isEmpty()) {
                $this->createDefaultSensors();
                $sensors = Sensor::all();
            }

            foreach ($sensors as $sensor) {
                $this->generateSensorReading($sensor);
            }

            $this->info('Generated AQI data for '.$sensors->count().' sensors');
            Log::info('Generated AQI data', ['sensor_count' => $sensors->count()]);
        } catch (\Exception $e) {
            $this->error('Error generating AQI data: ' . $e->getMessage());
            Log::error('Error generating AQI data', ['error' => $e->getMessage()]);
            return 1;
        }

        return 0;
    }

    protected function generateSensorReading($sensor)
    {
        try {
            // Base values with realistic variations
            $baseAQI = $this->calculateBaseAQI($sensor);
            $aqi = $this->calculateRealisticAQI($baseAQI);
            
            $data = AQIData::create([
                'sensor_id' => $sensor->id,
                'aqi_level' => $aqi,
                'pm25' => $this->calculatePollutantValue(5, 85, 'pm25', $sensor),
                'pm10' => $this->calculatePollutantValue(10, 120, 'pm10', $sensor),
                'o3' => $this->calculatePollutantValue(1, 80, 'o3', $sensor) / 100,
                'no2' => $this->calculatePollutantValue(5, 60, 'no2', $sensor) / 100,
                'so2' => $this->calculatePollutantValue(2, 40, 'so2', $sensor) / 100,
                'co' => $this->calculatePollutantValue(1, 50, 'co', $sensor) / 10,
                'raw_data' => [
                    'simulated' => true,
                    'aqi' => $aqi,
                    'timestamp' => now()->toIso8601String()
                ]
            ]);

            Log::info('Generated sensor reading', [
                'sensor_id' => $sensor->id,
                'aqi' => $aqi,
                'sensor_name' => $sensor->name
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating sensor reading', [
                'sensor_id' => $sensor->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    protected function calculateBaseAQI($sensor)
    {
        // Location-based variations
        $locationFactor = match(true) {
            str_contains($sensor->name, 'Industrial') => rand(15, 25),
            str_contains($sensor->name, 'Traffic') => rand(10, 20),
            default => rand(5, 15)
        };
        
        // Time-based variations (higher during daytime)
        $hour = now()->hour;
        $timeFactor = ($hour > 6 && $hour < 20) ? rand(10, 30) : rand(0, 10);
        
        return rand(30, 50) + $locationFactor + $timeFactor;
    }

    protected function calculatePollutantValue($min, $max, $pollutant, $sensor)
    {
        $base = rand($min, $max);
        
        // Apply location-specific factors
        if (str_contains($sensor->name, 'Industrial') && in_array($pollutant, ['pm25', 'pm10', 'so2'])) {
            $base *= 1.3;
        }
        if (str_contains($sensor->name, 'Traffic') && in_array($pollutant, ['pm25', 'no2', 'co'])) {
            $base *= 1.4;
        }
        
        return round($base, 2);
    }

    protected function calculateRealisticAQI($base)
    {
        return max(0, min(300, $base + rand(-5, 5)));
    }

    protected function createDefaultSensors()
    {
        $locations = [
            ['Colombo Fort', 6.9344, 79.8428, 'Traffic'],
            ['Dehiwala', 6.8400, 79.8712, 'Residential'],
            ['Bambalapitiya', 6.8958, 79.8575, 'Coastal'],
            ['Nugegoda', 6.8636, 79.8956, 'Commercial'],
            ['Rajagiriya', 6.9100, 79.8875, 'Residential'],
            ['Kolonnawa Industrial', 6.9286, 79.8918, 'Industrial']
        ];

        foreach ($locations as $loc) {
            Sensor::create([
                'name' => $loc[0],
                'latitude' => $loc[1],
                'longitude' => $loc[2],
                'location_type' => $loc[3],
                'active' => true
            ]);
        }
    }
}