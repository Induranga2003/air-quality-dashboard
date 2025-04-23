<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password - Colombo Air Quality Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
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
        .form-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 8px;
            padding: 10px 12px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.25);
            outline: none;
        }
        .form-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
    </style>
</head>
<body class="relative flex flex-col min-h-screen text-white bg-gray-900">
    <div id="map"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 to-emerald-900/30"></div>
    
    <!-- Header -->
    <header class="fixed top-0 left-0 w-full glass-card shadow-lg z-20">
        <nav class="flex justify-between items-center max-w-7xl mx-auto p-5">
            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" class="text-3xl font-bold bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">Colombo AirTracker</a>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg font-medium text-gray-200 hover:text-white transition-all">Log in</a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg font-medium text-gray-200 hover:text-white transition-all">Register</a>
            </div>
        </nav>
    </header>
    
    <!-- Forgot Password Form -->
    <div class="min-h-screen flex flex-col items-center justify-center py-16">
        <div class="glass-card p-8 rounded-2xl shadow-2xl relative z-10 max-w-md w-full mx-auto">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Reset Password</h2>
                <p class="text-gray-300 mt-2">Enter your email to get a password reset link</p>
            </div>

            <div class="mb-4 text-sm text-gray-300">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>
            
            @session('status')
                <div class="mb-4 font-medium text-sm text-emerald-400 bg-emerald-400/10 p-3 rounded-lg">
                    {{ $value }}
                </div>
            @endsession
            
            <x-validation-errors class="mb-4 text-red-400 bg-red-400/10 p-3 rounded-lg" />
            
            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input" />
                </div>
                
                <div class="pt-2">
                    <button type="submit" class="w-full btn-gradient text-center py-3 rounded-xl text-white font-semibold shadow-lg">
                        {{ __('Email Password Reset Link') }}
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-sm text-gray-400">
                Remember your password? 
                <a href="{{ route('login') }}" class="text-emerald-400 hover:underline">
                    Back to login
                </a>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="w-full text-center p-4 z-10 mt-auto">
        <p class="text-sm text-gray-400/80">&copy; 2025 Colombo Air Quality Monitoring. All rights reserved.</p>
    </footer>
    
    <script>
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
    </script>
</body>
</html>
