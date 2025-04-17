<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\AQIDataController;
use App\Http\Controllers\AQIController;
use App\Http\Controllers\AdminController;
use App\Http\Livewire\SensorManagement;
use App\Http\Livewire\UserManagement;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sensors-with-aqi', [AQIController::class, 'getSensorsWithAqi']);
Route::get('/aqi-history/{sensor}', [AQIController::class, 'getAqiHistory']);

// Map page
Route::get('/map', function () {
    return view('map');
});

// Authenticated routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin routes
    Route::middleware(['is_admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/sensors', SensorManagement::class)->name('admin.sensors');
        Route::get('/admin/users', UserManagement::class)->name('admin.users');
    });

    // Sensor Routes
    Route::get('/sensors', [SensorController::class, 'index']);
    Route::post('/sensors', [SensorController::class, 'store']);
    Route::patch('/sensors/{id}/deactivate', [SensorController::class, 'deactivate'])->name('sensors.deactivate');
});

// API Routes for fetching sensor data and historical AQI
Route::get('/aqi-history/{sensorId}', [AQIController::class, 'getAQIHistory']);
Route::get('/aqi-data', [AQIDataController::class, 'fetch']);
