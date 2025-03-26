<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AQIController;

Route::get('/sensors-with-aqi', [AQIController::class, 'getSensorsWithAqi']);
Route::get('/aqi-history/{sensor}', [AQIController::class, 'getAqiHistory']);