<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Colombo Air Quality Monitoring</title>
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
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg font-medium text-emerald-400 hover:text-emerald-300 transition-all">Log in</a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 btn-gradient rounded-lg font-medium text-white shadow-md transition-all">Get Started</a>
            </div>
        </nav>
    </header>
    
    <!-- Login Form -->
    <div class="min-h-screen flex flex-col items-center justify-center">
        <div class="glass-card p-8 rounded-2xl shadow-2xl relative z-10 max-w-md w-full mx-auto">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Welcome Back</h2>
                <p class="text-gray-300 mt-2">Sign in to your account</p>
            </div>
            
            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-emerald-400 bg-emerald-400/10 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <x-validation-errors class="mb-4 text-red-400 bg-red-400/10 p-3 rounded-lg" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input" />
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="form-label">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-emerald-400 hover:text-emerald-300">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="form-input" />
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-300">
                            <svg id="show-password" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="hide-password" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <script>
                        function togglePassword() {
                            const passwordInput = document.getElementById('password');
                            const showIcon = document.getElementById('show-password');
                            const hideIcon = document.getElementById('hide-password');
                            
                            if (passwordInput.type === 'password') {
                                passwordInput.type = 'text';
                                showIcon.classList.remove('hidden');
                                hideIcon.classList.add('hidden');
                            } else {
                                passwordInput.type = 'password';
                                showIcon.classList.add('hidden');
                                hideIcon.classList.remove('hidden');
                            }
                        }
                    </script>
                </div>

                <div class="flex items-center">
                    <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 border-gray-300 rounded text-emerald-600 focus:ring-emerald-500" />
                    <label for="remember_me" class="ml-2 block text-sm text-gray-300">
                        Remember me
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full btn-gradient text-center py-3 rounded-xl text-white font-semibold shadow-lg">
                        Log in
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-sm text-gray-400">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-emerald-400 hover:underline">
                    Create an account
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
        
        // Define the pulse animation with default options (for browsers without animation support)
        if (typeof pulseMarker.animate === 'undefined') {
            pulseMarker.animate = function(properties, options) {
                // Simple fallback - no animation
                this.setRadius(properties.radius || this.getRadius());
                this.setStyle({fillOpacity: properties.fillOpacity || this.options.fillOpacity});
            }
        }
        
        function pulse() {
            pulseMarker.setRadius(2000);
            pulseMarker.setStyle({fillOpacity: 0.3});
            
            pulseMarker.animate({
                radius: 3000,
                fillOpacity: 0
            }, {
                duration: 3000,
                easeLinearity: 0.1
            });
        }
        
        // Pulse every 5 seconds
        setInterval(pulse, 5000);
        pulse(); // Initial pulse
    </script>
</body>
</html>
