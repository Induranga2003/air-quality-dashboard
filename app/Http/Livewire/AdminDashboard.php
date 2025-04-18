<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Sensor;
use App\Models\User;
use App\Models\AQIData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminDashboard extends Component
{
    public $activeSensorsCount;
    public $inactiveSensorsCount;
    public $simulationStatus;
    public $alertsCount;
    public $adminsCount;
    public $latestReadings;
    public $chartData;

    public function mount()
    {
        $this->refreshStats();
        $this->getLatestReadings();
        $this->prepareChartData();
    }

    public function refreshStats()
    {
        $this->activeSensorsCount = Sensor::where('active', true)->count();
        $this->inactiveSensorsCount = Sensor::where('active', false)->count();
        $this->simulationStatus = Cache::get('simulation_status', false);
        $this->alertsCount = 0; // This will be implemented when we add alert functionality
        $this->adminsCount = User::where('role', 'admin')->count();
    }

    public function getLatestReadings()
    {
        // Get the 5 most recent AQI readings
        $this->latestReadings = AQIData::with('sensor')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }

    public function prepareChartData()
    {
        // Get average AQI levels for the last 7 days
        $averageAqiData = AQIData::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('AVG(aqi_level) as average_aqi')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $dates = $averageAqiData->pluck('date')->toArray();
        $values = $averageAqiData->pluck('average_aqi')->toArray();

        $this->chartData = [
            'labels' => $dates,
            'values' => $values,
        ];
    }

    public function render()
    {
        return view('livewire.admin-dashboard')
            ->layout('layouts.admin', ['header' => 'System Dashboard']);
    }
} 