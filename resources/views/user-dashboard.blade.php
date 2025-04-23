<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Colombo Air Quality Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        #map {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }
        .feature-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(74, 222, 128, 0.1);
            margin-bottom: 0.75rem;
        }
        .action-btn {
            background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
            transition: all 0.3s ease;
        }
        .action-btn:hover {
            background: linear-gradient(135deg, #059669 0%, #0891b2 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
        }
        .title-gradient {
            background: linear-gradient(to right, #10b981, #06b6d4);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
    
        /* Map Preview Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1000;
            background-color: rgba(0, 0, 0, 0.7);
            overflow: auto;
        }
    
        .modal-content {
            position: relative;
            background: rgba(17, 24, 39, 0.95);
            margin: 5% auto;
            padding: 25px;
            width: 90%;
            max-width: 800px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            animation: modalFadeIn 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    
        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            color: #ffffff;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.2s ease;
            z-index: 10;
        }
    
        .close-modal:hover {
            color: #10b981;
        }
    
        .preview-map-container {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
        }
    
        .sensor-details {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
        }
    
        .sensor-detail-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 12px;
            display: flex;
            flex-direction: column;
        }
    
        .sensor-label {
            font-size: 0.8rem;
            color: #a1a1aa;
            margin-bottom: 4px;
        }
    
        .sensor-value {
            font-size: 1.1rem;
            color: white;
            font-weight: 600;
        }
    
        .air-quality-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 5px;
        }
    
        .air-quality-good {
            background-color: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }
    
        .air-quality-moderate {
            background-color: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
    
        .air-quality-poor {
            background-color: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
    
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    
        /* Chart styles */
        .chart-container {
            width: 100%;
            height: 300px;
            margin-bottom: 20px;
        }
    
        .time-period-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
    
        .time-period-btn {
            padding: 6px 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            color: #d1d5db;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
    
        .time-period-btn:hover {
            background: rgba(255, 255, 255, 0.15);
        }
    
        .time-period-btn.active {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }
    
        .sensor-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
    
        .sensor-button {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
        }
    
        .sensor-button:hover {
            background: rgba(255, 255, 255, 0.15);
        }
    
        .sensor-button.active {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.1);
        }
    
        .sensor-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }
    
        .sensor-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
    
        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 10px;
        }
    
        .legend-item {
            display: flex;
            align-items: center;
            font-size: 0.875rem;
        }
    
        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
            margin-right: 6px;
        }
    
        /* Alert Configuration Styles */
        .alerts-container {
            margin-bottom: 20px;
        }
    
        .alert-threshold-slider {
            width: 100%;
            -webkit-appearance: none;
            height: 8px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.1);
            outline: none;
            margin: 10px 0;
        }
    
        .alert-threshold-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #10b981;
            cursor: pointer;
            border: 2px solid white;
        }
    
        .alert-threshold-slider::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #10b981;
            cursor: pointer;
            border: 2px solid white;
        }
    
        .slider-green::-webkit-slider-thumb {
            background: #10b981;
        }
    
        .slider-yellow::-webkit-slider-thumb {
            background: #f59e0b;
        }
    
        .slider-orange::-webkit-slider-thumb {
            background: #f97316;
        }
    
        .slider-red::-webkit-slider-thumb {
            background: #ef4444;
        }
    
        .slider-purple::-webkit-slider-thumb {
            background: #8b5cf6;
        }
    
        .slider-purple::-moz-range-thumb {
            background: #8b5cf6;
        }
    
        .slider-red::-moz-range-thumb {
            background: #ef4444;
        }
    
        .slider-orange::-moz-range-thumb {
            background: #f97316;
        }
    
        .slider-yellow::-moz-range-thumb {
            background: #f59e0b;
        }
    
        .slider-green::-moz-range-thumb {
            background: #10b981;
        }
    
        .aqi-gradient {
            height: 8px;
            border-radius: 4px;
            margin: 5px 0 20px;
            background: linear-gradient(to right, 
                #10b981 0%, 
                #f59e0b 25%, 
                #f97316 50%, 
                #ef4444 75%, 
                #8b5cf6 100%
            );
        }
    
        .aqi-level-marker {
            position: relative;
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
    
        .aqi-marker {
            position: relative;
            width: 2px;
            height: 8px;
            background-color: rgba(255, 255, 255, 0.5);
        }
    
        .aqi-marker::after {
            content: attr(data-value);
            position: absolute;
            bottom: -18px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            color: rgba(255, 255, 255, 0.7);
        }
    
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 48px;
            height: 24px;
        }
    
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
    
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.2);
            transition: .4s;
            border-radius: 24px;
        }
    
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
    
        input:checked + .toggle-slider {
            background-color: #10b981;
        }
    
        input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }
    
        .location-list {
            max-height: 250px;
            overflow-y: auto;
            margin-top: 15px;
        }
    
        .location-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 6px 12px;
            margin-right: 8px;
            margin-bottom: 8px;
            font-size: 0.875rem;
        }
    
        .location-badge .remove-btn {
            margin-left: 8px;
            opacity: 0.6;
            transition: opacity 0.2s;
            cursor: pointer;
        }
    
        .location-badge .remove-btn:hover {
            opacity: 1;
        }
    
        .notification-item {
            opacity: 0;
            transform: translateX(20px);
            animation: slideIn 0.3s forwards;
            position: relative;
        }
    
        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    
        .notification-dismiss {
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
    
        .notification-dismiss:hover {
            opacity: 1;
        }
    
        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    
        .notification-dot {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #ef4444;
        }
    
        /* Health Insights Styles */
        .health-card {
            margin-bottom: 15px;
            border-left: 4px solid;
            transition: all 0.3s ease;
        }
    
        .health-card:hover {
            transform: translateY(-2px);
        }
    
        .health-card-good {
            border-color: #10b981;
        }
    
        .health-card-moderate {
            border-color: #f59e0b;
        }
    
        .health-card-unhealthy {
            border-color: #ef4444;
        }
    
        .health-icon {
            width: 24px;
            height: 24px;
        }
    
        .health-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
    
        .health-tab {
            padding: 10px 16px;
            cursor: pointer;
            position: relative;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.6);
            transition: all 0.2s;
        }
    
        .health-tab:hover {
            color: rgba(255, 255, 255, 0.9);
        }
    
        .health-tab.active {
            color: #10b981;
        }
    
        .health-tab.active:after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #10b981;
        }
    
        .health-content {
            display: none;
        }
    
        .health-content.active {
            display: block;
        }
    
        .activity-indicator {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 8px;
        }
    
        .activity-safe {
            background-color: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }
    
        .activity-caution {
            background-color: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
    
        .activity-avoid {
            background-color: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
    
        .health-profile-form {
            margin-top: 20px;
        }
    
        .form-group {
            margin-bottom: 15px;
        }
    
        .profile-checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
    
        .profile-checkbox-item {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }
    
        .profile-checkbox-item input {
            margin-right: 8px;
        }
    </style>
</head>
<body class="relative flex flex-col min-h-screen text-white bg-gray-900">
    <div id="map"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 to-emerald-900/30 z-10"></div>
    
    <!-- Header -->
    <header class="fixed top-0 left-0 w-full glass-card shadow-lg z-20">
        <nav class="flex justify-between items-center max-w-7xl mx-auto p-5">
            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" class="text-3xl font-bold bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">Colombo AirTracker</a>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center text-gray-200 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('map') }}" class="flex items-center text-gray-200 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    Map
                </a>
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center text-gray-200 hover:text-white">
                        <img src="{{ Auth::user()->profile_photo_url }}" class="h-8 w-8 rounded-full object-cover mr-2">
                        <span>{{ Auth::user()->name }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="userDropdown" class="absolute right-0 mt-2 w-48 glass-card shadow-lg rounded-md py-1 hidden z-50">
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-200 hover:bg-white/10">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-200 hover:bg-white/10">Log Out</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </header>

<!-- Container for dashboard content with proper margin from fixed header -->
<div class="relative min-h-screen text-white bg-gray-900 pt-24">
    <!-- Content Container -->
    <div class="relative z-20">
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Welcome Message and User Info -->
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Welcome, {{ Auth::user()->name }}</h1>
                    <p class="text-gray-300 mt-2">Your personal air quality dashboard</p>
                </div>

                <!-- User Stats/Info Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <!-- Current Air Quality Card -->
                    <div class="glass-card rounded-xl overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Current Air Quality
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            Good
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nearby Sensors Card -->
                    <div class="glass-card rounded-xl overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Nearby Sensors
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            5
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Air Quality Trend Card -->
                    <div class="glass-card rounded-xl overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        24h Trend
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            Improving
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alerts Card -->
                    <div class="glass-card rounded-xl overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Active Alerts
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            0
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Air Quality Map Card -->
                    <div class="glass-card rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:transform hover:scale-[1.01] hover:shadow-lg">
                        <div class="p-5">
                            <div class="flex items-center mb-4">
                                <div class="bg-emerald-500/10 p-3 rounded-full">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                    </svg>
                                </div>
                                <h3 class="ml-3 text-lg font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Air Quality Map</h3>
                            </div>
                            <p class="text-gray-300 mb-4">View real-time air quality across Colombo.</p>
                            <div id="mapPreviewTrigger" class="bg-gray-800/50 rounded-lg h-32 flex items-center justify-center mb-4 cursor-pointer hover:bg-gray-700/50 transition-all duration-300">
                                <span class="text-gray-400">Map Preview</span>
                            </div>
                            <a href="{{ route('map') }}" class="block w-full py-3 px-4 text-center btn-gradient rounded-xl font-bold text-white shadow-lg transition-all">
                                Explore Map
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 inline" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Personal Data Card -->
                    <div class="glass-card rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:transform hover:scale-[1.01] hover:shadow-lg">
                        <div class="p-5">
                            <div class="flex items-center mb-4">
                                <div class="bg-emerald-500/10 p-3 rounded-full">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="ml-3 text-lg font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Your Profile</h3>
                            </div>
                            <p class="text-gray-300 mb-4">Manage your personal settings and preferences.</p>
                            
                            <ul class="space-y-3 mb-4">
                                <li class="flex justify-between items-center p-3 rounded-lg bg-gray-800/50">
                                    <span class="text-gray-300">Email</span>
                                    <span class="text-gray-400">{{ Auth::user()->email }}</span>
                                </li>
                                <li class="flex justify-between items-center p-3 rounded-lg bg-gray-800/50">
                                    <span class="text-gray-300">Joined</span>
                                    <span class="text-gray-400">{{ Auth::user()->created_at->format('M d, Y') }}</span>
                                </li>
                                <li class="flex justify-between items-center p-3 rounded-lg bg-gray-800/50">
                                    <span class="text-gray-300">Notification Settings</span>
                                    <span class="text-gray-400">Enabled</span>
                                </li>
                            </ul>
                            
                            <a href="{{ route('profile.show') }}" class="block w-full py-3 px-4 text-center action-btn rounded-xl font-bold text-white shadow-lg transition-all">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8">
                    <div class="p-6">
                        <span class="inline-block px-4 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-medium mb-2">FEATURES</span>
                        <h3 class="text-xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent mb-4">Air Quality Features</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                            <!-- Historical Data Feature -->
                            <div class="glass-card rounded-xl shadow-md overflow-hidden hover:transform hover:scale-[1.02] transition-all duration-300">
                                <div class="p-5">
                                    <div class="flex items-center mb-4">
                                        <div class="feature-icon">
                                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-3 text-lg font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Historical Data</h4>
                                    </div>
                                    <p class="text-gray-300 mb-4">Access and visualize historical air quality data.</p>
                                    <a href="#" id="viewHistoryBtn" class="block w-full px-3 py-2 text-sm action-btn text-white text-center rounded-md transition-all duration-200">
                                        View History
                                    </a>
                                </div>
                            </div>

                            <!-- Custom Alerts Feature -->
                            <div class="glass-card rounded-xl shadow-md overflow-hidden hover:transform hover:scale-[1.02] transition-all duration-300">
                                <div class="p-5">
                                    <div class="flex items-center mb-4">
                                        <div class="feature-icon">
                                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-3 text-lg font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Custom Alerts</h4>
                                    </div>
                                    <p class="text-gray-300 mb-4">Set up personal alerts for your locations of interest.</p>
                                    <a href="#" id="manageAlertsBtn" class="block w-full px-3 py-2 text-sm action-btn text-white text-center rounded-md transition-all duration-200">
                                        Manage Alerts
                                    </a>
                                </div>
                            </div>

                            <!-- Health Recommendations Feature -->
                            <div class="glass-card rounded-xl shadow-md overflow-hidden hover:transform hover:scale-[1.02] transition-all duration-300">
                                <div class="p-5">
                                    <div class="flex items-center mb-4">
                                        <div class="feature-icon">
                                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-3 text-lg font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Health Insights</h4>
                                    </div>
                                    <p class="text-gray-300 mb-4">Get personalized health recommendations based on air quality.</p>
                                    <a href="#" id="viewInsightsBtn" class="block w-full px-3 py-2 text-sm action-btn text-white text-center rounded-md transition-all duration-200">
                                        View Insights
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Card -->
                <div class="glass-card rounded-xl shadow-md overflow-hidden mb-8">
                    <div class="p-5">
                        <div class="flex items-center mb-4">
                            <div class="bg-emerald-500/10 p-3 rounded-full">
                                <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Recent Activity</h3>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="glass-card p-4 rounded-lg hover:bg-white/5 transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-white">Checked air quality near home</p>
                                        <p class="text-xs text-gray-400 mt-1">Today, 1:23 PM</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="glass-card p-4 rounded-lg hover:bg-white/5 transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-white">Updated profile information</p>
                                        <p class="text-xs text-gray-400 mt-1">Yesterday, 4:30 PM</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="glass-card p-4 rounded-lg hover:bg-white/5 transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-white">Created new alert for work location</p>
                                        <p class="text-xs text-gray-400 mt-1">3 days ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="w-full text-center p-4 z-10 mb-6">
                    <p class="text-sm text-gray-400/80">&copy; 2025 Colombo Air Quality Monitoring. All rights reserved.</p>
                </footer>
            </div>
        </div>
    </div>
</div>

<!-- Map Preview Modal -->
<div id="mapPreviewModal" class="modal">
    <div class="modal-content bg-gray-900/95 backdrop-blur-md">
        <span class="close-modal">&times;</span>
        <h2 class="text-2xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent mb-4">Air Quality Map</h2>
        
        <div id="previewMapContainer" class="preview-map-container"></div>
        
        <div class="mb-5">
            <h3 class="text-white text-lg font-semibold mb-3">Current Air Quality</h3>
            <div class="sensor-details">
                <div class="sensor-detail-item">
                    <span class="sensor-label">Location</span>
                    <span class="sensor-value">Colombo Central</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">AQI</span>
                    <span class="sensor-value">42</span>
                    <span class="air-quality-badge air-quality-good">Good</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">PM2.5</span>
                    <span class="sensor-value">12 μg/m³</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">PM10</span>
                    <span class="sensor-value">25 μg/m³</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">Ozone</span>
                    <span class="sensor-value">38 ppb</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">NO₂</span>
                    <span class="sensor-value">15 ppb</span>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-white text-lg font-semibold mb-3">Nearby Sensors</h3>
            <div class="space-y-3">
                <div class="glass-card p-3 flex items-center justify-between hover:bg-white/5 transition-all duration-300">
                    <div>
                        <p class="text-white font-medium">Colombo Port</p>
                        <p class="text-gray-400 text-sm">2.5km away</p>
                    </div>
                    <div class="text-right">
                        <span class="air-quality-badge air-quality-moderate">Moderate</span>
                        <p class="text-gray-300 text-sm mt-1">AQI: 68</p>
                    </div>
                </div>
                <div class="glass-card p-3 flex items-center justify-between hover:bg-white/5 transition-all duration-300">
                    <div>
                        <p class="text-white font-medium">Pettah</p>
                        <p class="text-gray-400 text-sm">1.8km away</p>
                    </div>
                    <div class="text-right">
                        <span class="air-quality-badge air-quality-moderate">Moderate</span>
                        <p class="text-gray-300 text-sm mt-1">AQI: 72</p>
                    </div>
                </div>
                <div class="glass-card p-3 flex items-center justify-between hover:bg-white/5 transition-all duration-300">
                    <div>
                        <p class="text-white font-medium">Cinnamon Gardens</p>
                        <p class="text-gray-400 text-sm">3.2km away</p>
                    </div>
                    <div class="text-right">
                        <span class="air-quality-badge air-quality-good">Good</span>
                        <p class="text-gray-300 text-sm mt-1">AQI: 38</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Historical Data Modal -->
<div id="historyModal" class="modal">
    <div class="modal-content bg-gray-900/95 backdrop-blur-md">
        <span class="close-modal close-history">&times;</span>
        <h2 class="text-2xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent mb-4">Historical Air Quality Data</h2>
        
        <div class="sensor-selector" id="sensorSelector">
            <div class="text-gray-300 mb-2 w-full">Select a sensor location:</div>
            <!-- Sensor buttons will be dynamically generated -->
        </div>
        
        <div class="time-period-selector">
            <div class="time-period-btn active" data-period="day">Last 24 Hours</div>
            <div class="time-period-btn" data-period="week">Last Week</div>
            <div class="time-period-btn" data-period="month">Last Month</div>
        </div>
        
        <div class="chart-container">
            <canvas id="aqiChart"></canvas>
        </div>
        
        <div class="chart-legend">
            <div class="legend-item">
                <div class="legend-color" style="background-color: rgba(16, 185, 129, 0.7)"></div>
                <span>Air Quality Index (AQI)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background-color: rgba(6, 182, 212, 0.7)"></div>
                <span>PM2.5 (μg/m³)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background-color: rgba(124, 58, 237, 0.7)"></div>
                <span>PM10 (μg/m³)</span>
            </div>
        </div>
        
        <div class="mt-5">
            <h3 class="text-white text-lg font-semibold mb-3">Current Sensor Information</h3>
            <div class="glass-card p-4">
                <div id="sensorInfo">
                    <p class="text-gray-300 text-center">Please select a sensor to view its details</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Alerts Modal -->
<div id="alertsModal" class="modal">
    <div class="modal-content bg-gray-900/95 backdrop-blur-md">
        <span class="close-modal close-alerts">&times;</span>
        <h2 class="text-2xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent mb-4">Custom Alerts Configuration</h2>
        
        <div class="glass-card p-5 mb-6">
            <div class="notification-header mb-4">
                <h3 class="text-white text-lg font-semibold">Alert Notifications</h3>
                <label class="toggle-switch">
                    <input type="checkbox" id="alertsToggle" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            
            <p class="text-gray-300 mb-4">Choose how and when you receive air quality alerts for your selected locations.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="glass-card p-3">
                    <label class="flex items-center justify-between mb-2">
                        <span class="text-white">Dashboard Notifications</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="dashboardToggle" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </label>
                    <p class="text-sm text-gray-400">Show alerts on your dashboard</p>
                </div>
                <div class="glass-card p-3">
                    <label class="flex items-center justify-between mb-2">
                        <span class="text-white">Email Notifications</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="emailToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </label>
                    <p class="text-sm text-gray-400">Receive alerts via email</p>
                </div>
            </div>
        </div>
        
        <div class="glass-card p-5 mb-6">
            <h3 class="text-white text-lg font-semibold mb-4">AQI Alert Thresholds</h3>
            <p class="text-gray-300 mb-5">Adjust the sliders to set when you'll receive alerts for different air quality levels.</p>
            
            <div class="aqi-level-marker">
                <div class="aqi-marker" data-value="0"></div>
                <div class="aqi-marker" data-value="50"></div>
                <div class="aqi-marker" data-value="100"></div>
                <div class="aqi-marker" data-value="150"></div>
                <div class="aqi-marker" data-value="200"></div>
                <div class="aqi-marker" data-value="300"></div>
                <div class="aqi-marker" data-value="500"></div>
            </div>
            <div class="aqi-gradient"></div>
            
            <div class="alerts-container">
                <div class="flex justify-between items-center mb-1">
                    <label class="text-white">Good (0-50)</label>
                    <span class="text-xs font-semibold px-2 py-1 rounded bg-emerald-500/20 text-emerald-400">No Alert</span>
                </div>
                
                <div class="flex justify-between items-center mb-2">
                    <label class="text-white">Moderate (51-100)</label>
                    <div class="flex items-center">
                        <span id="moderateValue" class="text-yellow-400 mr-3">75</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="moderateToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
                <input type="range" id="moderateSlider" class="alert-threshold-slider slider-yellow" min="51" max="100" value="75">
                
                <div class="flex justify-between items-center mb-2 mt-4">
                    <label class="text-white">Unhealthy for Sensitive Groups (101-150)</label>
                    <div class="flex items-center">
                        <span id="sensitiveValue" class="text-orange-400 mr-3">125</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="sensitiveToggle" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
                <input type="range" id="sensitiveSlider" class="alert-threshold-slider slider-orange" min="101" max="150" value="125">
                
                <div class="flex justify-between items-center mb-2 mt-4">
                    <label class="text-white">Unhealthy (151-200)</label>
                    <div class="flex items-center">
                        <span id="unhealthyValue" class="text-red-400 mr-3">151</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="unhealthyToggle" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
                <input type="range" id="unhealthySlider" class="alert-threshold-slider slider-red" min="151" max="200" value="151">
                
                <div class="flex justify-between items-center mb-2 mt-4">
                    <label class="text-white">Very Unhealthy & Hazardous (201+)</label>
                    <div class="flex items-center">
                        <span id="hazardousValue" class="text-purple-400 mr-3">201</span>
                        <label class="toggle-switch">
                            <input type="checkbox" id="hazardousToggle" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
                <input type="range" id="hazardousSlider" class="alert-threshold-slider slider-purple" min="201" max="350" value="201">
            </div>
        </div>
        
        <div class="glass-card p-5 mb-6">
            <h3 class="text-white text-lg font-semibold mb-4">Alert Locations</h3>
            <p class="text-gray-300 mb-4">Select locations you want to receive alerts for.</p>
            
            <div class="flex items-center mb-2">
                <input type="text" id="locationInput" placeholder="Add a location..." class="bg-gray-800/80 text-white border border-gray-700 rounded-lg px-3 py-2 w-full focus:outline-none focus:border-emerald-500">
                <button id="addLocationBtn" class="ml-2 px-4 py-2 bg-emerald-500/20 text-emerald-400 rounded-lg hover:bg-emerald-500/30">Add</button>
            </div>
            
            <div id="locationsList" class="location-list">
                <div class="location-badge">
                    <span>Colombo Central</span>
                    <span class="remove-btn">×</span>
                </div>
                <div class="location-badge">
                    <span>Home</span>
                    <span class="remove-btn">×</span>
                </div>
                <div class="location-badge">
                    <span>Office</span>
                    <span class="remove-btn">×</span>
                </div>
                <div class="location-badge">
                    <span>Cinnamon Gardens</span>
                    <span class="remove-btn">×</span>
                </div>
            </div>
        </div>
        
        <div class="flex justify-between">
            <button class="px-6 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg" id="resetAlertsBtn">Reset to Default</button>
            <button class="px-6 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg" id="saveAlertsBtn">Save Changes</button>
        </div>
    </div>
</div>

<!-- Health Insights Modal -->
<div id="healthModal" class="modal">
    <div class="modal-content bg-gray-900/95 backdrop-blur-md">
        <span class="close-modal close-health">&times;</span>
        <h2 class="text-2xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent mb-4">Health Insights</h2>
        
        <div class="health-tabs">
            <div class="health-tab active" data-tab="recommendations">Daily Recommendations</div>
            <div class="health-tab" data-tab="activities">Activities</div>
            <div class="health-tab" data-tab="profile">Health Profile</div>
        </div>
        
        <div id="recommendationsTab" class="health-content active">
            <div class="glass-card p-4 mb-4">
                <h3 class="text-white text-lg font-semibold mb-3">Current Air Quality Recommendations</h3>
                <p class="text-gray-300 mb-4">Based on the current air quality levels in your area and your health profile, we recommend the following precautions:</p>
                
                <div class="health-card health-card-good glass-card p-4">
                    <div class="flex items-start">
                        <svg class="health-icon mr-3 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <h4 class="text-white font-medium">Good Air Quality Today</h4>
                            <p class="text-gray-300 text-sm mt-1">Air quality is good. Ideal conditions for outdoor activities for most people.</p>
                        </div>
                    </div>
                </div>
                
                <div class="health-card health-card-moderate glass-card p-4 mt-3">
                    <div class="flex items-start">
                        <svg class="health-icon mr-3 text-yellow-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <h4 class="text-white font-medium">Morning Rush Hour Alert</h4>
                            <p class="text-gray-300 text-sm mt-1">Expected moderate pollution levels between 7-9 AM. Consider rescheduling intense outdoor exercise if you have respiratory conditions.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="glass-card p-4">
                <h3 class="text-white text-lg font-semibold mb-3">Personalized Health Tips</h3>
                
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <svg class="health-icon mr-3 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="text-gray-300">Keep windows open today to improve indoor air quality</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="health-icon mr-3 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="text-gray-300">Great day for outdoor exercise - no restrictions needed</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="health-icon mr-3 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="text-gray-300">Drink plenty of water to stay hydrated, especially during outdoor activities</span>
                    </li>
                </ul>
                
                <div class="mt-4 pt-4 border-t border-gray-700">
                    <h4 class="text-white font-medium mb-2">Weekly Health Summary</h4>
                    <p class="text-gray-300 text-sm">Your air quality exposure this week has been in the good range. No health concerns detected based on your profile.</p>
                </div>
            </div>
        </div>
        
        <div id="activitiesTab" class="health-content">
            <div class="glass-card p-4 mb-4">
                <h3 class="text-white text-lg font-semibold mb-3">Outdoor Activities Guidance</h3>
                <p class="text-gray-300 mb-4">Recommended adjustments for different outdoor activities based on current air quality:</p>
                
                <div class="space-y-3">
                    <div class="glass-card p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="health-icon mr-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                                <span class="text-white">Running/Jogging</span>
                            </div>
                            <span class="activity-indicator activity-safe">Safe</span>
                        </div>
                        <p class="text-gray-300 text-sm mt-2">Current air quality is suitable for running or jogging outdoors.</p>
                    </div>
                    
                    <div class="glass-card p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="health-icon mr-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                                </svg>
                                <span class="text-white">Cycling</span>
                            </div>
                            <span class="activity-indicator activity-safe">Safe</span>
                        </div>
                        <p class="text-gray-300 text-sm mt-2">Excellent air quality for cycling. Stay hydrated and enjoy your ride.</p>
                    </div>
                    
                    <div class="glass-card p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="health-icon mr-3 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                                <span class="text-white">High-Intensity Training</span>
                            </div>
                            <span class="activity-indicator activity-caution">Caution</span>
                        </div>
                        <p class="text-gray-300 text-sm mt-2">Consider reducing high-intensity outdoor workouts during morning rush hour (7-9 AM).</p>
                    </div>
                    
                    <div class="glass-card p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="health-icon mr-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-white">Walking</span>
                            </div>
                            <span class="activity-indicator activity-safe">Safe</span>
                        </div>
                        <p class="text-gray-300 text-sm mt-2">Walking is safe for all groups throughout the day.</p>
                    </div>
                </div>
            </div>
            
            <div class="glass-card p-4">
                <h3 class="text-white text-lg font-semibold mb-3">Long-Term Health Impact</h3>
                
                <div class="glass-card p-4 mb-3">
                    <h4 class="text-white font-medium">Air Quality Exposure Analysis</h4>
                    <div class="flex items-center mt-3">
                        <div class="w-full bg-gray-700 rounded-full h-2.5">
                            <div class="bg-emerald-500 h-2.5 rounded-full" style="width: 85%"></div>
                        </div>
                        <span class="text-gray-300 ml-3 text-sm">85%</span>
                    </div>
                    <p class="text-gray-400 text-xs mt-2">Percentage of time spent in good air quality conditions</p>
                </div>
                
                <p class="text-gray-300 text-sm">Based on your location data, you've spent 85% of your time in areas with good air quality. Continue with your current habits to maintain this positive trend.</p>
            </div>
        </div>
        
        <div id="profileTab" class="health-content">
            <div class="glass-card p-4">
                <h3 class="text-white text-lg font-semibold mb-3">Your Health Profile</h3>
                <p class="text-gray-300 mb-4">Customize your profile to receive more accurate health recommendations:</p>
                
                <form class="health-profile-form">
                    <div class="form-group">
                        <label class="block text-white mb-2">Age Group</label>
                        <select class="bg-gray-800/80 text-white border border-gray-700 rounded-lg px-3 py-2 w-full focus:outline-none focus:border-emerald-500">
                            <option value="18-30">18-30</option>
                            <option value="31-45" selected>31-45</option>
                            <option value="46-60">46-60</option>
                            <option value="60+">60+</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="block text-white mb-2">Activity Level</label>
                        <select class="bg-gray-800/80 text-white border border-gray-700 rounded-lg px-3 py-2 w-full focus:outline-none focus:border-emerald-500">
                            <option value="sedentary">Mostly Sedentary</option>
                            <option value="light">Light Activity</option>
                            <option value="moderate" selected>Moderate Activity</option>
                            <option value="active">Very Active</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="block text-white mb-2">Health Conditions</label>
                        <p class="text-gray-400 text-sm mb-2">Select any conditions that apply to you:</p>
                        
                        <div class="profile-checkbox-group">
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="conditions[]" value="asthma">
                                <span class="text-gray-300">Asthma</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="conditions[]" value="copd">
                                <span class="text-gray-300">COPD</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="conditions[]" value="allergies" checked>
                                <span class="text-gray-300">Allergies</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="conditions[]" value="heart">
                                <span class="text-gray-300">Heart Disease</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="conditions[]" value="pregnant">
                                <span class="text-gray-300">Pregnancy</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="conditions[]" value="none">
                                <span class="text-gray-300">None</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="block text-white mb-2">Outdoor Activities</label>
                        <p class="text-gray-400 text-sm mb-2">Select your regular activities:</p>
                        
                        <div class="profile-checkbox-group">
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="activities[]" value="running" checked>
                                <span class="text-gray-300">Running</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="activities[]" value="cycling" checked>
                                <span class="text-gray-300">Cycling</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="activities[]" value="walking" checked>
                                <span class="text-gray-300">Walking</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="activities[]" value="sports">
                                <span class="text-gray-300">Team Sports</span>
                            </label>
                            <label class="profile-checkbox-item">
                                <input type="checkbox" name="activities[]" value="gardening">
                                <span class="text-gray-300">Gardening</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button type="button" class="px-6 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg" id="saveProfileBtn">Save Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Alert Notification Area -->
<div id="notificationArea" class="fixed bottom-5 right-5 z-50 w-80 space-y-3">
    <!-- Notifications will be dynamically added here -->
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('hidden');
    }
    
    // Close dropdown when clicking outside
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('userDropdown');
        if (!dropdown.classList.contains('hidden') && !e.target.closest('button')) {
            dropdown.classList.add('hidden');
        }
    });

    // Initialize Map
    var map = L.map('map', {
        zoomControl: false,
        attributionControl: false
    }).setView([6.9271, 79.8612], 12); // Centered on Colombo

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://carto.com/">CARTO</a> contributors',
        subdomains: 'abcd',
        maxZoom: 18,
    }).addTo(map);
    
    // Add a subtle animated circle over Colombo
    var pulseMarker = L.circle([6.9271, 79.8612], {
        color: '#10b981',
        fillColor: '#10b981',
        fillOpacity: 0.3,
        radius: 2000
    }).addTo(map);
    
    function pulse() {
        pulseMarker.setRadius(2000);
        pulseMarker.setStyle({fillOpacity: 0.3});
        
        // Set a timeout to create animation effect
        setTimeout(function() {
            pulseMarker.setRadius(3000);
            pulseMarker.setStyle({fillOpacity: 0});
        }, 1000);
    }
    
    // Pulse every 5 seconds
    setInterval(pulse, 5000);
    pulse(); // Initial pulse

    // Map Preview Modal
    var modal = document.getElementById("mapPreviewModal");
    var mapBtn = document.getElementById("mapPreviewTrigger");
    var closeBtn = document.getElementsByClassName("close-modal")[0];
    var previewMap = null;

    // ... rest of existing JavaScript code

    // Modal Functionality
    var modal = document.getElementById("mapPreviewModal");
    var trigger = document.getElementById("mapPreviewTrigger");
    var closeBtn = document.getElementsByClassName("close-modal")[0];
    var previewMapContainer = document.getElementById("previewMapContainer");
    var previewMap = null;

    // Open modal when clicking the map preview
    trigger.onclick = function() {
        modal.style.display = "block";
        
        // Initialize preview map if not already initialized
        if (!previewMap) {
            setTimeout(function() {
                previewMap = L.map('previewMapContainer', {
                    zoomControl: true,
                    attributionControl: false
                }).setView([6.9271, 79.8612], 13);
                
                L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                    subdomains: 'abcd',
                    maxZoom: 18,
                }).addTo(previewMap);
                
                // Add sensor markers to the preview map
                addSensorMarkers(previewMap);
            }, 100);
        }
    }

    // Close modal
    closeBtn.onclick = function() {
        modal.style.display = "none";
    }

    // Close when clicking outside the modal
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    
    // Add sensor markers to map
    function addSensorMarkers(targetMap) {
        // Sample sensor locations
        var sensors = [
            { lat: 6.9271, lng: 79.8612, name: "Colombo Central", aqi: 42, status: "good" },
            { lat: 6.9400, lng: 79.8500, name: "Colombo Port", aqi: 68, status: "moderate" },
            { lat: 6.9350, lng: 79.8580, name: "Pettah", aqi: 72, status: "moderate" },
            { lat: 6.9100, lng: 79.8630, name: "Cinnamon Gardens", aqi: 38, status: "good" },
            { lat: 6.9150, lng: 79.8750, name: "Bambalapitiya", aqi: 55, status: "moderate" }
        ];
        
        sensors.forEach(function(sensor) {
            // Determine marker color based on AQI
            var markerColor = sensor.status === "good" ? "#10b981" : 
                             (sensor.status === "moderate" ? "#f59e0b" : "#ef4444");
            
            // Create marker
            var marker = L.circleMarker([sensor.lat, sensor.lng], {
                radius: 8,
                fillColor: markerColor,
                color: "#ffffff",
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(targetMap);
            
            // Add popup with sensor information
            marker.bindPopup(
                "<div class='p-2'>" +
                "<h3 class='font-bold text-lg'>" + sensor.name + "</h3>" +
                "<p class='text-sm mt-1'>AQI: <span class='font-semibold'>" + sensor.aqi + "</span></p>" +
                "<p class='text-sm'>Status: <span class='font-semibold capitalize'>" + sensor.status + "</span></p>" +
                "</div>"
            );
        });
    }

    // Historical Data Modal Functionality
    var historyModal = document.getElementById("historyModal");
    var historyBtn = document.getElementById("viewHistoryBtn");
    var closeHistoryBtn = document.getElementsByClassName("close-history")[0];
    var sensorSelector = document.getElementById("sensorSelector");
    var chart = null;
    var selectedSensor = null;
    var selectedPeriod = 'day';
    
    // Sample sensor locations (same as in the map preview)
    var sensors = [
        { id: 1, lat: 6.9271, lng: 79.8612, name: "Colombo Central", aqi: 42, status: "good" },
        { id: 2, lat: 6.9400, lng: 79.8500, name: "Colombo Port", aqi: 68, status: "moderate" },
        { id: 3, lat: 6.9350, lng: 79.8580, name: "Pettah", aqi: 72, status: "moderate" },
        { id: 4, lat: 6.9100, lng: 79.8630, name: "Cinnamon Gardens", aqi: 38, status: "good" },
        { id: 5, lat: 6.9150, lng: 79.8750, name: "Bambalapitiya", aqi: 55, status: "moderate" }
    ];
    
    // Generate sensor buttons
    sensors.forEach(function(sensor) {
        var dotColor = sensor.status === "good" ? "#10b981" : 
                      (sensor.status === "moderate" ? "#f59e0b" : "#ef4444");
                      
        var sensorButton = document.createElement('div');
        sensorButton.className = 'sensor-button';
        sensorButton.dataset.sensorId = sensor.id;
        sensorButton.innerHTML = `
            <div class="sensor-dot" style="background-color: ${dotColor}"></div>
            <div class="sensor-info">
                <span class="text-white">${sensor.name}</span>
                <span class="text-xs text-gray-400">AQI: ${sensor.aqi}</span>
            </div>
        `;
        
        sensorButton.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.sensor-button').forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Update selected sensor
            selectedSensor = sensor;
            
            // Update chart and sensor info
            updateChartData();
            updateSensorInfo();
        });
        
        sensorSelector.appendChild(sensorButton);
    });
    
    // Open modal when clicking view history button
    historyBtn.onclick = function() {
        historyModal.style.display = "block";
        
        // Set default selected sensor if none is selected
        if (!selectedSensor) {
            selectedSensor = sensors[0];
            document.querySelector(`.sensor-button[data-sensor-id="${selectedSensor.id}"]`).classList.add('active');
            updateSensorInfo();
        }
        
        // Initialize chart if not already done
        if (!chart) {
            initChart();
        } else {
            updateChartData();
        }
    }
    
    // Close modal
    closeHistoryBtn.onclick = function() {
        historyModal.style.display = "none";
    }
    
    // Close when clicking outside the modal
    window.onclick = function(event) {
        if (event.target == historyModal) {
            historyModal.style.display = "none";
        } else if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    
    // Time period selection
    document.querySelectorAll('.time-period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all period buttons
            document.querySelectorAll('.time-period-btn').forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Update selected period
            selectedPeriod = this.dataset.period;
            
            // Update chart data
            updateChartData();
        });
    });
    
    // Initialize Chart
    function initChart() {
        var ctx = document.getElementById('aqiChart').getContext('2d');
        
        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'AQI',
                        data: [],
                        borderColor: 'rgba(16, 185, 129, 0.7)',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'PM2.5',
                        data: [],
                        borderColor: 'rgba(6, 182, 212, 0.7)',
                        backgroundColor: 'rgba(6, 182, 212, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'PM10',
                        data: [],
                        borderColor: 'rgba(124, 58, 237, 0.7)',
                        backgroundColor: 'rgba(124, 58, 237, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#d1d5db',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        padding: 10,
                        bodyFont: {
                            size: 12
                        },
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#9ca3af'
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#9ca3af'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
        
        updateChartData();
    }
    
    // Update Chart Data based on selected sensor and time period
    function updateChartData() {
        if (!chart || !selectedSensor) return;
        
        // Generate labels and data based on selected time period
        var labels = [];
        var aqiData = [];
        var pm25Data = [];
        var pm10Data = [];
        
        var now = new Date();
        var dataPoints = 0;
        var labelFormat = '';
        
        switch(selectedPeriod) {
            case 'day':
                dataPoints = 24;
                labelFormat = 'hour';
                break;
            case 'week':
                dataPoints = 7;
                labelFormat = 'day';
                break;
            case 'month':
                dataPoints = 30;
                labelFormat = 'day';
                break;
        }
        
        // Generate sample data for demonstration
        for (var i = 0; i < dataPoints; i++) {
            var date = new Date();
            var value;
            
            if (labelFormat === 'hour') {
                date.setHours(now.getHours() - (dataPoints - i - 1));
                value = date.getHours() + ':00';
            } else {
                date.setDate(now.getDate() - (dataPoints - i - 1));
                value = date.getDate() + '/' + (date.getMonth() + 1);
            }
            
            labels.push(value);
            
            // Generate random but realistic looking data
            // Base the values on the sensor's current AQI but add some variation
            var baseAqi = selectedSensor.aqi;
            
            // Time of day pattern - higher AQI during rush hours (morning and evening)
            var timePattern = 0;
            if (labelFormat === 'hour') {
                var hour = date.getHours();
                if ((hour >= 7 && hour <= 9) || (hour >= 16 && hour <= 19)) {
                    timePattern = 15;  // Rush hour
                } else if (hour >= 22 || hour <= 5) {
                    timePattern = -10;  // Night time, cleaner air
                }
            }
            
            // Add some random variation
            var aqiVariation = Math.floor(Math.random() * 20) - 10 + timePattern;
            var pm25Variation = Math.floor(Math.random() * 10) - 5 + timePattern/2;
            var pm10Variation = Math.floor(Math.random() * 15) - 7 + timePattern;
            
            aqiData.push(Math.max(10, baseAqi + aqiVariation));
            pm25Data.push(Math.max(5, Math.floor(baseAqi/3) + pm25Variation));
            pm10Data.push(Math.max(10, Math.floor(baseAqi/1.5) + pm10Variation));
        }
        
        // Update chart data
        chart.data.labels = labels;
        chart.data.datasets[0].data = aqiData;
        chart.data.datasets[1].data = pm25Data;
        chart.data.datasets[2].data = pm10Data;
        
        chart.update();
    }
    
    // Update sensor information display
    function updateSensorInfo() {
        if (!selectedSensor) return;
        
        var sensorInfo = document.getElementById("sensorInfo");
        var statusClass = selectedSensor.status === "good" ? "air-quality-good" : 
                         (selectedSensor.status === "moderate" ? "air-quality-moderate" : "air-quality-poor");
        
        sensorInfo.innerHTML = `
            <div class="flex justify-between mb-3">
                <div>
                    <h4 class="text-white font-semibold text-lg">${selectedSensor.name}</h4>
                    <p class="text-gray-400 text-sm">Location ID: SENS-${selectedSensor.id.toString().padStart(3, '0')}</p>
                </div>
                <span class="air-quality-badge ${statusClass} self-start">
                    ${selectedSensor.status.charAt(0).toUpperCase() + selectedSensor.status.slice(1)}
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                <div>
                    <p class="text-gray-400 text-sm">Current AQI</p>
                    <p class="text-white text-xl font-semibold">${selectedSensor.aqi}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">PM2.5</p>
                    <p class="text-white text-lg">${Math.floor(selectedSensor.aqi/3)} μg/m³</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">PM10</p>
                    <p class="text-white text-lg">${Math.floor(selectedSensor.aqi/1.5)} μg/m³</p>
                </div>
            </div>
            
            <div>
                <p class="text-gray-400 text-sm">Last Updated</p>
                <p class="text-white">${new Date().toLocaleString()}</p>
            </div>
        `;
    }

    // Custom Alerts Modal Functionality
    var alertsModal = document.getElementById("alertsModal");
    var alertsBtn = document.getElementById("manageAlertsBtn");
    var closeAlertsBtn = document.getElementsByClassName("close-alerts")[0];
    var saveAlertsBtn = document.getElementById("saveAlertsBtn");
    var resetAlertsBtn = document.getElementById("resetAlertsBtn");
    var addLocationBtn = document.getElementById("addLocationBtn");
    var locationInput = document.getElementById("locationInput");
    
    // Alert thresholds sliders and toggles
    var moderateSlider = document.getElementById("moderateSlider");
    var sensitiveSlider = document.getElementById("sensitiveSlider");
    var unhealthySlider = document.getElementById("unhealthySlider");
    var hazardousSlider = document.getElementById("hazardousSlider");
    
    var moderateValue = document.getElementById("moderateValue");
    var sensitiveValue = document.getElementById("sensitiveValue");
    var unhealthyValue = document.getElementById("unhealthyValue");
    var hazardousValue = document.getElementById("hazardousValue");
    
    var alertsToggle = document.getElementById("alertsToggle");
    var dashboardToggle = document.getElementById("dashboardToggle");
    var emailToggle = document.getElementById("emailToggle");
    
    var moderateToggle = document.getElementById("moderateToggle");
    var sensitiveToggle = document.getElementById("sensitiveToggle");
    var unhealthyToggle = document.getElementById("unhealthyToggle");
    var hazardousToggle = document.getElementById("hazardousToggle");
    
    // User alert settings - would normally be stored in a database
    var alertSettings = {
        enabled: true,
        dashboardNotifications: true,
        emailNotifications: false,
        thresholds: {
            moderate: {
                enabled: false,
                value: 75
            },
            sensitive: {
                enabled: true,
                value: 125
            },
            unhealthy: {
                enabled: true,
                value: 151
            },
            hazardous: {
                enabled: true,
                value: 201
            }
        },
        locations: ["Colombo Central", "Home", "Office", "Cinnamon Gardens"]
    };
    
    // Update sliders and toggles when values change
    moderateSlider.oninput = function() {
        moderateValue.textContent = this.value;
    }
    
    sensitiveSlider.oninput = function() {
        sensitiveValue.textContent = this.value;
    }
    
    unhealthySlider.oninput = function() {
        unhealthyValue.textContent = this.value;
    }
    
    hazardousSlider.oninput = function() {
        hazardousValue.textContent = this.value;
    }
    
    // Open alerts modal
    alertsBtn.onclick = function() {
        alertsModal.style.display = "block";
        loadAlertSettings();
    }
    
    // Close alerts modal
    closeAlertsBtn.onclick = function() {
        alertsModal.style.display = "none";
    }
    
    // Save alert settings
    saveAlertsBtn.onclick = function() {
        saveAlertSettings();
        alertsModal.style.display = "none";
        
        // Show confirmation notification
        showNotification({
            title: "Alert Settings Saved",
            message: "Your alert preferences have been updated.",
            type: "success"
        });
        
        // Simulate an alert based on new settings (for demo purposes)
        setTimeout(function() {
            if (alertSettings.enabled && alertSettings.thresholds.unhealthy.enabled) {
                showNotification({
                    title: "Unhealthy Air Quality Alert",
                    message: "AQI of 155 detected in Colombo Central - Unhealthy air quality level.",
                    type: "danger"
                });
            }
        }, 3000);
    }
    
    // Reset to default settings
    resetAlertsBtn.onclick = function() {
        // Default settings
        alertSettings = {
            enabled: true,
            dashboardNotifications: true,
            emailNotifications: false,
            thresholds: {
                moderate: {
                    enabled: false,
                    value: 75
                },
                sensitive: {
                    enabled: true,
                    value: 125
                },
                unhealthy: {
                    enabled: true,
                    value: 151
                },
                hazardous: {
                    enabled: true,
                    value: 201
                }
            },
            locations: ["Colombo Central", "Home", "Office", "Cinnamon Gardens"]
        };
        
        // Load settings to UI
        loadAlertSettings();
        
        // Show confirmation
        showNotification({
            title: "Settings Reset",
            message: "Alert settings have been reset to default values.",
            type: "info"
        });
    }
    
    // Add new location
    addLocationBtn.onclick = function() {
        var location = locationInput.value.trim();
        if (location && !alertSettings.locations.includes(location)) {
            alertSettings.locations.push(location);
            updateLocationsList();
            locationInput.value = "";
        }
    }
    
    // Update locations list UI
    function updateLocationsList() {
        var locationsList = document.getElementById("locationsList");
        locationsList.innerHTML = "";
        
        alertSettings.locations.forEach(function(location) {
            var badge = document.createElement("div");
            badge.className = "location-badge";
            badge.innerHTML = `
                <span>${location}</span>
                <span class="remove-btn">×</span>
            `;
            
            badge.querySelector(".remove-btn").onclick = function() {
                alertSettings.locations = alertSettings.locations.filter(loc => loc !== location);
                updateLocationsList();
            };
            
            locationsList.appendChild(badge);
        });
    }
    
    // Load settings to UI
    function loadAlertSettings() {
        // Main toggles
        alertsToggle.checked = alertSettings.enabled;
        dashboardToggle.checked = alertSettings.dashboardNotifications;
        emailToggle.checked = alertSettings.emailNotifications;
        
        // Threshold values and toggles
        moderateSlider.value = alertSettings.thresholds.moderate.value;
        moderateValue.textContent = alertSettings.thresholds.moderate.value;
        moderateToggle.checked = alertSettings.thresholds.moderate.enabled;
        
        sensitiveSlider.value = alertSettings.thresholds.sensitive.value;
        sensitiveValue.textContent = alertSettings.thresholds.sensitive.value;
        sensitiveToggle.checked = alertSettings.thresholds.sensitive.enabled;
        
        unhealthySlider.value = alertSettings.thresholds.unhealthy.value;
        unhealthyValue.textContent = alertSettings.thresholds.unhealthy.value;
        unhealthyToggle.checked = alertSettings.thresholds.unhealthy.enabled;
        
        hazardousSlider.value = alertSettings.thresholds.hazardous.value;
        hazardousValue.textContent = alertSettings.thresholds.hazardous.value;
        hazardousToggle.checked = alertSettings.thresholds.hazardous.enabled;
        
        // Update locations list
        updateLocationsList();
    }
    
    // Save settings from UI
    function saveAlertSettings() {
        // Main toggles
        alertSettings.enabled = alertsToggle.checked;
        alertSettings.dashboardNotifications = dashboardToggle.checked;
        alertSettings.emailNotifications = emailToggle.checked;
        
        // Threshold values and toggles
        alertSettings.thresholds.moderate.value = parseInt(moderateSlider.value);
        alertSettings.thresholds.moderate.enabled = moderateToggle.checked;
        
        alertSettings.thresholds.sensitive.value = parseInt(sensitiveSlider.value);
        alertSettings.thresholds.sensitive.enabled = sensitiveToggle.checked;
        
        alertSettings.thresholds.unhealthy.value = parseInt(unhealthySlider.value);
        alertSettings.thresholds.unhealthy.enabled = unhealthyToggle.checked;
        
        alertSettings.thresholds.hazardous.value = parseInt(hazardousSlider.value);
        alertSettings.thresholds.hazardous.enabled = hazardousToggle.checked;
        
        // In a real application, you would send these settings to the server
        console.log("Alert settings saved:", alertSettings);
    }
    
    // Show notification
    function showNotification(data) {
        if (!alertSettings.enabled || !alertSettings.dashboardNotifications) {
            console.log("Notifications disabled");
            return;
        }
        
        var notificationArea = document.getElementById("notificationArea");
        var notification = document.createElement("div");
        notification.className = "notification-item glass-card p-4 mb-3";
        
        // Set background color based on notification type
        var bgColor = "bg-emerald-500/20";
        var textColor = "text-emerald-400";
        
        if (data.type === "danger") {
            bgColor = "bg-red-500/20";
            textColor = "text-red-400";
        } else if (data.type === "warning") {
            bgColor = "bg-yellow-500/20";
            textColor = "text-yellow-400";
        } else if (data.type === "info") {
            bgColor = "bg-blue-500/20";
            textColor = "text-blue-400";
        }
        
        notification.classList.add(bgColor);
        
        notification.innerHTML = `
            <div class="notification-header mb-2">
                <h4 class="font-semibold ${textColor}">${data.title}</h4>
                <span class="notification-dismiss">×</span>
            </div>
            <p class="text-sm text-gray-300">${data.message}</p>
        `;
        
        // Add notification dot for emphasis
        var dot = document.createElement("span");
        dot.className = "notification-dot";
        notification.appendChild(dot);
        
        // Add dismiss functionality
        notification.querySelector(".notification-dismiss").onclick = function() {
            notification.style.opacity = "0";
            notification.style.transform = "translateX(20px)";
            setTimeout(function() {
                notificationArea.removeChild(notification);
            }, 300);
        };
        
        notificationArea.appendChild(notification);
        
        // Auto-dismiss after 10 seconds
        setTimeout(function() {
            if (notification.parentNode === notificationArea) {
                notification.style.opacity = "0";
                notification.style.transform = "translateX(20px)";
                setTimeout(function() {
                    if (notification.parentNode === notificationArea) {
                        notificationArea.removeChild(notification);
                    }
                }, 300);
            }
        }, 10000);
    }
    
    // Initialize
    window.addEventListener('load', function() {
        // Show sample notification when page loads
        setTimeout(function() {
            if (alertSettings.enabled && alertSettings.dashboardNotifications) {
                showNotification({
                    title: "Welcome to Air Quality Dashboard",
                    message: "Your air quality alerts are active. You'll be notified of any significant changes.",
                    type: "info"
                });
            }
        }, 2000);
    });

    // Health Insights Modal Functionality
    var healthModal = document.getElementById("healthModal");
    var healthBtn = document.getElementById("viewInsightsBtn");
    var closeHealthBtn = document.getElementsByClassName("close-health")[0];
    var saveProfileBtn = document.getElementById("saveProfileBtn");
    var healthTabs = document.querySelectorAll('.health-tab');
    var healthContents = document.querySelectorAll('.health-content');
    
    // Open health modal
    healthBtn.onclick = function() {
        healthModal.style.display = "block";
    }
    
    // Close health modal
    closeHealthBtn.onclick = function() {
        healthModal.style.display = "none";
    }
    
    // Tab switching functionality
    healthTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active class from all tabs and content
            healthTabs.forEach(t => t.classList.remove('active'));
            healthContents.forEach(c => c.classList.remove('active'));
            
            // Add active class to current tab
            this.classList.add('active');
            
            // Show corresponding content
            var tabName = this.getAttribute('data-tab');
            document.getElementById(tabName + 'Tab').classList.add('active');
        });
    });
    
    // Save profile button
    saveProfileBtn.onclick = function() {
        // Simulate saving profile
        showNotification({
            title: "Health Profile Updated",
            message: "Your health profile has been saved. Recommendations will be personalized based on your information.",
            type: "success"
        });
        
        // Switch to recommendations tab
        healthTabs.forEach(t => t.classList.remove('active'));
        healthContents.forEach(c => c.classList.remove('active'));
        
        document.querySelector('[data-tab="recommendations"]').classList.add('active');
        document.getElementById('recommendationsTab').classList.add('active');
    }
</script>
</body>
</html> 