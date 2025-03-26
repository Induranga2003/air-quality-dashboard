<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\AQIData;
use Illuminate\Http\Request;

class AQIController extends Controller
{
    public function getSensorsWithAqi(Request $request)
    {
        $range = $request->query('range', '24h');
        
        $sensors = Sensor::with(['latestAqiData'])->get()->map(function($sensor) {
            $latest = $sensor->latestAqiData;
            return [
                'id' => $sensor->id,
                'name' => $sensor->name,
                'latitude' => $sensor->latitude,
                'longitude' => $sensor->longitude,
                'aqi_level' => $latest->aqi_level ?? 0,
                'pm25' => $latest->pm25 ?? 0,
                'pm10' => $latest->pm10 ?? 0,
                'o3' => $latest->o3 ?? 0,
                'no2' => $latest->no2 ?? 0,
                'so2' => $latest->so2 ?? 0,
                'co' => $latest->co ?? 0,
                'updated_at' => $latest->created_at ?? now()
            ];
        });

        return response()->json(['sensors' => $sensors]);
    }

    public function getAqiHistory(Sensor $sensor, Request $request)
    {
        $range = $request->query('range', '24h');
        
        $query = AQIData::where('sensor_id', $sensor->id);
        
        switch ($range) {
            case '7d':
                $query->where('created_at', '>=', now()->subDays(7));
                break;
            case '1m':
                $query->where('created_at', '>=', now()->subMonth());
                break;
            default: // 24h
                $query->where('created_at', '>=', now()->subDay());
        }
        
        $history = $query->orderBy('created_at')->get([
            'aqi_level',
            'pm25',
            'pm10',
            'o3',
            'no2',
            'so2',
            'co',
            'created_at'
        ]);
        
        return response()->json([
            'sensor' => [
                'id' => $sensor->id,
                'name' => $sensor->name,
                'latitude' => $sensor->latitude,
                'longitude' => $sensor->longitude
            ],
            'history' => $history
        ]);
    }
}