<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/sensors', [SensorController::class, 'getAllSensors']);  // Get all sensors
Route::get('/aqi/{sensor_id}', [SensorController::class, 'getAQIData']);  // Get AQI data for a sensor
Route::post('/sensors', [SensorController::class, 'addSensor']);  // Add a new sensor
Route::post('/generate-aqi', [SensorController::class, 'generateAQIData']);  // Generate AQI data (simulated)