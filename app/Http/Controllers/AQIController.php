<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AQIController extends Controller
{
    /**
     * Fetch historical AQI data for a specific sensor.
     *
     * @param  int  $sensorId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAQIHistory($sensorId)
    {
        // Fetch historical AQI data for the given sensor
        $aqiData = DB::table('aqi_readings')
            ->where('sensor_id', $sensorId) // Filter by sensor_id
            ->orderBy('recorded_at', 'ASC') // Order by recorded_at in ascending order
            ->get(['recorded_at', 'aqi']); // Select the relevant columns

        // If no data is found, return a message saying so
        if ($aqiData->isEmpty()) {
            return response()->json(['message' => 'No historical data available for this sensor.']);
        }

        // Return the AQI data as JSON
        return response()->json($aqiData);
    }
}
