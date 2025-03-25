<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\AQIDataController;
use App\Http\Controllers\AQIController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/map', function () {
    return view('map');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// API Routes for fetching sensor data and historical AQI
Route::get('/aqi-history/{sensorId}', [AQIController::class, 'getAQIHistory']);
// Sensor Routes
Route::get('/sensors', [SensorController::class, 'index']);
Route::post('/sensors', [SensorController::class, 'store']);
Route::get('/aqi-data', [AQIDataController::class, 'fetch']);