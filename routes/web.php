<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\AQIDataController;
use App\Http\Controllers\AQIController;
use App\Http\Livewire\SensorManagement;
use App\Http\Livewire\UserManagement;

Route::get('/', function () {
    return view('welcome');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/sensors', SensorManagement::class)->name('admin.sensors');
    Route::get('/admin/users', UserManagement::class)->name('admin.users');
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