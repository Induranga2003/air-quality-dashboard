<?php

// app/Console/Commands/SimulateAqiData.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Sensor;
use App\Models\AqiReading;
use App\Models\SimulationSetting;

class SimulateAqiData extends Command
{
    protected $signature = 'simulate:aqi-data';
    protected $description = 'Simulate AQI data for sensors';

    public function handle()
    {
        $settings = SimulationSetting::first();

        if (!$settings || !$settings->is_running) {
            $this->info('Simulation is not running.');
            return;
        }

        $sensors = Sensor::where('active', true)->get();

        foreach ($sensors as $sensor) {
            $aqi = $settings->baseline_aqi + rand(-$settings->variation, $settings->variation);

            AqiReading::create([
                'sensor_id' => $sensor->id,
                'aqi' => max(0, $aqi),
                'recorded_at' => now(),
            ]);
        }

        $this->info('AQI data simulated successfully.');
    }
}
