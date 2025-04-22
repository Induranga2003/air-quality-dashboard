<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\AQIDataController;
use App\Http\Controllers\AQIController;
use App\Http\Controllers\AdminController;
use App\Http\Livewire\SensorManagement;
use App\Http\Livewire\UserManagement;

use App\Http\Livewire\DataSimulation;
use App\Http\Livewire\AlertConfiguration;
use App\Http\Livewire\AdminDashboard;
use Illuminate\Support\Facades\Auth;

use App\Models\User;


// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Public routes
Route::get('/sensors-with-aqi', [AQIController::class, 'getSensorsWithAqi']);
Route::get('/aqi-history/{sensor}', [AQIController::class, 'getAqiHistory']);
Route::get('/map', function () {
    return view('map');
})->name('map');

// Debug route to check user role
Route::get('/check-admin-role', function () {
    if (!Auth::check()) {
        return "Not logged in";
    }
    
    return "User role: " . Auth::user()->role;
});

// Route to create an admin user
Route::get('/create-admin', function () {
    $admin = new \App\Models\User();
    $admin->name = "Admin User";
    $admin->email = "admin@example.com";
    $admin->password = bcrypt("admin123");
    $admin->role = "admin";
    $admin->save();
    
    return "Admin user created with email: admin@example.com and password: admin123";
});

// Authenticated routes (for all logged-in users)
Route::middleware(['auth'])->group(function () {
    // Dashboard redirect
    Route::get('/dashboard', function () {
        // Debug info
        if (!Auth::check()) {
            return "Not logged in at dashboard";
        }
        
        $userRole = Auth::user()->role;
        
        // Regular users always go to map
        if ($userRole !== 'admin') {
            return redirect()->route('map')->with('debug', "User role: {$userRole} - Not admin");
        }
        // Admins go to admin dashboard
        return redirect()->route('admin.dashboard')->with('debug', "User role: {$userRole} - Is admin");
    })->name('dashboard');

    // User profile and settings (if you have these)
    Route::get('/profile', function () {
        return view('profile.show');
    })->name('profile');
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

// Admin routes (protected, only accessible by admins)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard')->with('debug', 'Made it to admin dashboard'); 
    })->name('dashboard');

    Route::get('/sensors', function () {
        return view('admin.sensors');
    })->name('sensors');

    Route::get('/users', function () {
        return view('admin.users');
    })->name('users');

    Route::get('/alerts', function () {
        return view('admin.alerts');
    })->name('alerts');
});

// Sensor Routes (admin only)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/sensors', [SensorController::class, 'index']);
    Route::post('/sensors', [SensorController::class, 'store']);
    Route::patch('/sensors/{id}/deactivate', [SensorController::class, 'deactivate'])->name('sensors.deactivate');

});

// API Routes for fetching sensor data and historical AQI
Route::get('/aqi-history/{sensorId}', [AQIController::class, 'getAQIHistory']);

Route::get('/aqi-data', [AQIDataController::class, 'fetch']);

// Sensor API Routes
Route::get('/sensors', [SensorController::class, 'index']);
Route::post('/sensors', [SensorController::class, 'store']);
Route::patch('/sensors/{id}/deactivate', [SensorController::class, 'deactivate'])->name('sensors.deactivate');

Route::get('/aqi-data', [AQIDataController::class, 'fetch']);

