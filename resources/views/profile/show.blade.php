<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Profile') }} - Colombo Air Quality Monitoring</title>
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
        .section-card {
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }
        .section-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        .action-button {
            background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
            transition: all 0.3s ease;
        }
        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
        }
        .danger-button {
            background: linear-gradient(135deg, #ef4444 0%, #f43f5e 100%);
            transition: all 0.3s ease;
        }
        .danger-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(239, 68, 68, 0.4);
        }
    </style>
    @livewireStyles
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
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center text-gray-200 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center text-gray-200 hover:text-white">
                        <img src="{{ Auth::user()->profile_photo_url }}" class="h-8 w-8 rounded-full object-cover mr-2">
                        <span>{{ Auth::user()->name }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="userDropdown" class="absolute right-0 mt-2 w-48 glass-card shadow-lg rounded-md py-1 hidden">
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
    
    <!-- Page Title -->
    <div class="pt-32 pb-6 px-4">
        <div class="max-w-7xl mx-auto">
            <span class="inline-block px-4 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-medium mb-4">ACCOUNT SETTINGS</span>
            <h1 class="text-4xl font-bold mb-4 leading-tight bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Your Profile</h1>
            <p class="text-lg text-gray-300">Manage your account settings and preferences</p>
        </div>
    </div>
    
    <!-- Profile Content -->
    <div class="max-w-7xl mx-auto px-4 py-6 mb-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sidebar Navigation -->
            <div class="glass-card p-6 h-fit">
                <ul class="space-y-2">
                    <li>
                        <a href="#personal" class="flex items-center p-3 rounded-lg bg-white/10 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Personal Information
                        </a>
                    </li>
                    <li>
                        <a href="#security" class="flex items-center p-3 rounded-lg hover:bg-white/10 text-gray-300 hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Security Settings
                        </a>
                    </li>
                    <li>
                        <a href="#two-factor" class="flex items-center p-3 rounded-lg hover:bg-white/10 text-gray-300 hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Two-Factor Authentication
                        </a>
                    </li>
                    <li>
                        <a href="#sessions" class="flex items-center p-3 rounded-lg hover:bg-white/10 text-gray-300 hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Browser Sessions
                        </a>
                    </li>
                    <li>
                        <a href="#delete" class="flex items-center p-3 rounded-lg hover:bg-white/10 text-gray-300 hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Delete Account
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Main Content Area -->
            <div class="col-span-2 space-y-6">
                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                <div id="personal" class="glass-card p-6 section-card">
                    <div class="flex items-center mb-4">
                        <div class="bg-emerald-500/10 p-3 rounded-full">
                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">
                            Personal Information
                        </h2>
                    </div>
                    @livewire('profile.update-profile-information-form')
                </div>
                @endif

                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div id="security" class="glass-card p-6 section-card">
                    <div class="flex items-center mb-4">
                        <div class="bg-emerald-500/10 p-3 rounded-full">
                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">
                            Security Settings
                        </h2>
                    </div>
                    @livewire('profile.update-password-form')
                </div>
                @endif

                @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div id="two-factor" class="glass-card p-6 section-card">
                    <div class="flex items-center mb-4">
                        <div class="bg-emerald-500/10 p-3 rounded-full">
                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">
                            Two-Factor Authentication
                        </h2>
                    </div>
                    @livewire('profile.two-factor-authentication-form')
                </div>
                @endif

                <div id="sessions" class="glass-card p-6 section-card">
                    <div class="flex items-center mb-4">
                        <div class="bg-emerald-500/10 p-3 rounded-full">
                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">
                            Browser Sessions
                        </h2>
                    </div>
                    @livewire('profile.logout-other-browser-sessions-form')
                </div>

                @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <div id="delete" class="glass-card p-6 section-card">
                    <div class="flex items-center mb-4">
                        <div class="bg-red-500/10 p-3 rounded-full">
                            <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold text-red-400">
                            Delete Account
                        </h2>
                    </div>
                    @livewire('profile.delete-user-form')
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="w-full text-center p-4 z-10 mt-auto">
        <p class="text-sm text-gray-400/80">&copy; 2025 Colombo Air Quality Monitoring. All rights reserved.</p>
    </footer>
    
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
        
        // Map initialization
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
        
        // Smooth scroll to sections
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelectorAll('a[href^="#"]').forEach(a => {
                    a.classList.remove('bg-white/10', 'text-white');
                    a.classList.add('text-gray-300');
                });
                
                this.classList.add('bg-white/10', 'text-white');
                this.classList.remove('text-gray-300');
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
    @livewireScripts
</body>
</html>
