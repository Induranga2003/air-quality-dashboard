<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\AQIData;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    // Get all active sensors
    public function getAllSensors()
    {
        return response()->json(Sensor::where('active', true)->get());
    }

    // Get latest AQI data for a specific sensor
    public function getAQIData($sensor_id)
    {
        $aqiData = AQIData::where('sensor_id', $sensor_id)->latest()->first();
        return response()->json($aqiData);
    }

    // Add a new sensor
    public function addSensor(Request $request)
    {
        $sensor = Sensor::create($request->all());
        return response()->json($sensor, 201);
    }

    // Generate simulated AQI data for all sensors
    public function generateAQIData()
    {
        $sensors = Sensor::all();
        foreach ($sensors as $sensor) {
            AQIData::create([
                'sensor_id' => $sensor->id,
                'aqi_level' => rand(10, 300),
            ]);
        }
        return response()->json(['message' => 'AQI data generated']);
    }
}
