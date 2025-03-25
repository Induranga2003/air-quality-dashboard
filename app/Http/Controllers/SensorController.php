<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\AQIData;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SensorController extends Controller
{
    public function getAllSensors()
    {
        return response()->json(Sensor::where('active', true)->get());
    }

    public function getSensorsWithAqi()
    {
        $sensors = Sensor::with(['latestAqiData' => function($query) {
            $query->select('id', 'sensor_id', 'aqi_level', 'created_at');
        }])->where('active', true)->get();

        return response()->json($sensors->map(function($sensor) {
            $aqi = optional($sensor->latestAqiData)->aqi_level ?? rand(30, 150);
            
            return [
                'id' => $sensor->id,
                'name' => $sensor->name,
                'latitude' => $sensor->latitude,
                'longitude' => $sensor->longitude,
                'aqi' => $aqi,
                'aqi_color' => $this->getAqiColor($aqi),
                'aqi_description' => $this->getAqiDescription($aqi),
                'updated_at' => optional($sensor->latestAqiData)->created_at
            ];
        }));
    }

    public function getAQIData($sensor_id)
    {
        $aqiData = AQIData::where('sensor_id', $sensor_id)
                          ->latest()
                          ->first();
        
        return response()->json($aqiData ?? $this->generateSimulatedAqi($sensor_id));
    }

    public function getAqiHistory($sensorId)
    {
        $history = AQIData::where('sensor_id', $sensorId)
                         ->where('created_at', '>=', Carbon::now()->subHours(24))
                         ->orderBy('created_at')
                         ->get();

        if ($history->isEmpty()) {
            return response()->json($this->generateSimulatedHistory($sensorId));
        }

        return response()->json($history->map(function($item) {
            return [
                'recorded_at' => $item->created_at->toDateTimeString(),
                'aqi' => $item->aqi_level,
                'pm25' => $item->pm25 ?? rand(10, 90),
                'pm10' => $item->pm10 ?? rand(15, 100),
                'o3' => $item->o3 ?? rand(20, 80),
                'no2' => $item->no2 ?? rand(5, 60),
                'so2' => $item->so2 ?? rand(2, 40),
                'co' => $item->co ?? number_format(rand(5, 50) / 10, 1)
            ];
        }));
    }

    public function addSensor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $sensor = Sensor::create($validated);
        return response()->json($sensor, 201);
    }

    public function generateAQIData()
    {
        Sensor::all()->each(function($sensor) {
            AQIData::create([
                'sensor_id' => $sensor->id,
                'aqi_level' => rand(10, 300),
                'pm25' => rand(10, 90),
                'pm10' => rand(15, 100),
                'o3' => rand(20, 80),
                'no2' => rand(5, 60),
                'so2' => rand(2, 40),
                'co' => number_format(rand(5, 50) / 10, 1)
            ]);
        });

        return response()->json(['message' => 'Simulated AQI data generated for all sensors']);
    }

    // Helper Methods
    private function getAqiColor($aqi)
    {
        return match(true) {
            $aqi <= 50 => '#009966',
            $aqi <= 100 => '#ffde33',
            $aqi <= 150 => '#ff9933',
            $aqi <= 200 => '#cc0033',
            $aqi <= 300 => '#660099',
            default => '#7e0023'
        };
    }

    private function getAqiDescription($aqi)
    {
        return match(true) {
            $aqi <= 50 => 'Good',
            $aqi <= 100 => 'Moderate',
            $aqi <= 150 => 'Unhealthy for Sensitive Groups',
            $aqi <= 200 => 'Unhealthy',
            $aqi <= 300 => 'Very Unhealthy',
            default => 'Hazardous'
        };
    }

    private function generateSimulatedAqi($sensor_id)
    {
        return [
            'sensor_id' => $sensor_id,
            'aqi_level' => rand(30, 150),
            'pm25' => rand(10, 90),
            'pm10' => rand(15, 100),
            'o3' => rand(20, 80),
            'no2' => rand(5, 60),
            'so2' => rand(2, 40),
            'co' => number_format(rand(5, 50) / 10, 1),
            'created_at' => now()
        ];
    }

    private function generateSimulatedHistory($sensorId)
    {
        return collect(range(0, 23))->map(function($hour) use ($sensorId) {
            return [
                'recorded_at' => now()->subHours($hour)->toDateTimeString(),
                'aqi' => rand(30, 150),
                'pm25' => rand(10, 90),
                'pm10' => rand(15, 100),
                'o3' => rand(20, 80),
                'no2' => rand(5, 60),
                'so2' => rand(2, 40),
                'co' => number_format(rand(5, 50) / 10, 1)
            ];
        })->reverse()->values()->toArray();
    }
}