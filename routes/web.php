<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\AQIDataController;
use App\Http\Controllers\AQIController;
use App\Http\Livewire\SensorManagement;
use App\Http\Livewire\UserManagement;
use App\Http\Livewire\DataSimulation;
use App\Http\Livewire\AlertConfiguration;
use App\Http\Livewire\AdminDashboard;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\CheckAdmin;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Map page for public use
Route::get('/map', function () {
    return view('map');
})->name('map');

// API Routes for map data
Route::get('/sensors-with-aqi', [AQIController::class, 'getSensorsWithAqi']);
Route::get('/aqi-history/{sensor}', [AQIController::class, 'getAqiHistory']);

// Admin routes (protected by auth and admin middleware)
Route::middleware(['auth', CheckAdmin::class])->prefix('admin')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', AdminDashboard::class)->name('admin.dashboard');
    
    // Sensor Management
    Route::get('/sensors', SensorManagement::class)->name('admin.sensors');
    
    // Data Simulation
    Route::get('/simulation', DataSimulation::class)->name('admin.simulation');
    
    // Alert Configuration
    Route::get('/alerts', AlertConfiguration::class)->name('admin.alerts');
    
    // User Management
    Route::get('/users', UserManagement::class)->name('admin.users');
});

// Authenticated routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Direct users to the appropriate dashboard based on their role
    Route::get('/dashboard', function () {
        if (Auth::user()->isAdmin()) {
            return view('dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');
    
    // User Dashboard
    Route::get('/user-dashboard', function () {
        return view('user-dashboard');
    })->name('user.dashboard');
});

// API Routes for fetching sensor data and historical AQI
Route::get('/aqi-history/{sensorId}', [AQIController::class, 'getAQIHistory']);
Route::get('/aqi-data', [AQIDataController::class, 'fetch']);

// Sensor API Routes
Route::get('/sensors', [SensorController::class, 'index']);
Route::post('/sensors', [SensorController::class, 'store']);
Route::patch('/sensors/{id}/deactivate', [SensorController::class, 'deactivate'])->name('sensors.deactivate');