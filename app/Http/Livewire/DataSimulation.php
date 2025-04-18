<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Sensor;
use App\Models\AQIData;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DataSimulation extends Component
{
    public $frequency = 15;
    public $baselineAqi = 50;
    public $variationRange = 20;
    public $simulationStatus = false;
    public $pollutants = [
        'pm25' => ['min' => 10, 'max' => 90],
        'pm10' => ['min' => 15, 'max' => 100],
        'o3' => ['min' => 20, 'max' => 80],
        'no2' => ['min' => 5, 'max' => 60],
        'so2' => ['min' => 2, 'max' => 40],
        'co' => ['min' => 0.5, 'max' => 5.0]
    ];
    public $lastSimulationTime = null;
    public $recentlyGeneratedData = [];

    // Validation rules
    protected $rules = [
        'frequency' => 'required|numeric|min:1|max:60',
        'baselineAqi' => 'required|numeric|min:0|max:500',
        'variationRange' => 'required|numeric|min:1|max:100',
    ];

    public function mount()
    {
        $this->simulationStatus = Cache::get('simulation_status', false);
        $this->lastSimulationTime = Cache::get('last_simulation_time');
        
        // Load configuration from cache if available
        $this->frequency = Cache::get('simulation_frequency', 15);
        $this->baselineAqi = Cache::get('simulation_baseline_aqi', 50);
        $this->variationRange = Cache::get('simulation_variation_range', 20);
    }

    public function updateSimulationConfig()
    {
        $this->validate();
        
        // Save configuration to cache
        Cache::put('simulation_frequency', $this->frequency);
        Cache::put('simulation_baseline_aqi', $this->baselineAqi);
        Cache::put('simulation_variation_range', $this->variationRange);
        
        session()->flash('config_message', 'Simulation configuration updated successfully.');
    }

    public function startSimulation()
    {
        $this->validate();
        
        $this->simulationStatus = true;
        Cache::put('simulation_status', true);
        
        // Generate initial data
        $this->generateData();
        
        session()->flash('simulation_message', 'Data simulation started successfully.');
    }

    public function stopSimulation()
    {
        $this->simulationStatus = false;
        Cache::put('simulation_status', false);
        
        session()->flash('simulation_message', 'Data simulation stopped successfully.');
    }

    public function generateData()
    {
        $sensors = Sensor::where('active', true)->get();
        $generatedData = [];
        
        foreach ($sensors as $sensor) {
            // Calculate a unique but consistent AQI for this sensor based on its ID and location
            $baseSeed = ($sensor->id * 13) % 20;
            $locSeed = (abs($sensor->latitude * 10) + abs($sensor->longitude * 10)) % 30;
            
            // Add time variance (changes over time)
            $timeSeed = (Carbon::now()->hour * 5) % 25;
            
            // Calculate the AQI with baseline and variations
            $aqi = $this->baselineAqi + $baseSeed + $locSeed + $timeSeed;
            
            // Add some randomness within the variation range
            $aqi += rand(-$this->variationRange, $this->variationRange);
            
            // Ensure AQI is in valid range
            $aqi = max(0, min(500, $aqi));
            
            // Generate pollutant values that correlate with the AQI
            $aqiData = AQIData::create([
                'sensor_id' => $sensor->id,
                'aqi_level' => $aqi,
                'pm25' => $this->calculatePollutant('pm25', $aqi),
                'pm10' => $this->calculatePollutant('pm10', $aqi),
                'o3' => $this->calculatePollutant('o3', $aqi),
                'no2' => $this->calculatePollutant('no2', $aqi),
                'so2' => $this->calculatePollutant('so2', $aqi),
                'co' => $this->calculatePollutant('co', $aqi)
            ]);
            
            $generatedData[] = [
                'sensor_name' => $sensor->name,
                'aqi' => $aqi,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s')
            ];
        }
        
        $this->lastSimulationTime = Carbon::now();
        Cache::put('last_simulation_time', $this->lastSimulationTime);
        $this->recentlyGeneratedData = $generatedData;
        
        return $generatedData;
    }
    
    private function calculatePollutant($pollutant, $aqi)
    {
        // Map AQI level to pollutant range
        $aqiPercentage = min(100, $aqi) / 100; // Cap at 100% for extreme values
        
        $min = $this->pollutants[$pollutant]['min'];
        $max = $this->pollutants[$pollutant]['max'];
        
        // Calculate value based on AQI percentage plus some randomness
        $value = $min + ($max - $min) * $aqiPercentage;
        
        // Add some randomness (±10%)
        $randomFactor = rand(-10, 10) / 100; // -0.1 to +0.1
        $value = $value * (1 + $randomFactor);
        
        // Round to 1 decimal place for CO, to integers for others
        return $pollutant === 'co' ? round($value, 1) : round($value);
    }

    public function generateManualData()
    {
        $this->recentlyGeneratedData = $this->generateData();
        session()->flash('manual_generation', 'Data manually generated for all active sensors.');
    }

    public function render()
    {
        $activeSensorsCount = Sensor::where('active', true)->count();
        $lastDayReadingsCount = AQIData::where('created_at', '>=', Carbon::now()->subDay())->count();
        
        return view('livewire.data-simulation', [
            'activeSensorsCount' => $activeSensorsCount,
            'lastDayReadingsCount' => $lastDayReadingsCount
        ])->layout('layouts.admin', ['header' => 'Data Simulation']);
    }
} 