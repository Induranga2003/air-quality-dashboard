<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colombo Air Quality Monitoring</title>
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
    </style>
</head>
<body class="relative flex flex-col min-h-screen text-white bg-gray-900">
    <div id="map"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 to-emerald-900/30"></div>
    
    <!-- Header -->
    <header class="fixed top-0 left-0 w-full glass-card shadow-lg z-20">
        <nav class="flex justify-between items-center max-w-7xl mx-auto p-5">
            <div class="flex items-center space-x-3">
                <!-- <div class="p-2 rounded-lg bg-emerald-500/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div> -->
                <h1 class="text-3xl font-bold bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">Colombo AirTracker</h1>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg font-medium text-gray-200 hover:text-white transition-all">Log in</a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 btn-gradient rounded-lg font-medium text-white shadow-md transition-all">Get Started</a>
            </div>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <main class="text-center glass-card p-8 rounded-2xl shadow-2xl relative z-10 max-w-2xl mx-auto mt-32 mb-8">
        <div class="mb-6">
            <span class="inline-block px-4 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-medium mb-4">REAL-TIME DATA</span>
            <h1 class="text-4xl font-bold mb-4 leading-tight bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Live Air Quality Monitoring</h1>
            <p class="text-lg text-gray-300 mb-6">Track live air quality across our monitoring network.</p>
            <a href="{{ url('/map') }}" class="inline-block px-8 py-3 btn-gradient rounded-xl font-bold text-white text-lg shadow-lg transition-all mx-auto mb-8">
                Explore Map
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 inline" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
        
        <!-- Compact Features Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
            <div class="glass-card p-4 rounded-xl flex items-start">
                <div class="feature-icon mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-1">Live Monitoring</h3>
                    <p class="text-sm text-gray-300">Real-time air quality data from our sensor network.</p>
                </div>
            </div>
            <div class="glass-card p-4 rounded-xl flex items-start">
                <div class="feature-icon mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-1">Historical Trends</h3>
                    <p class="text-sm text-gray-300">View air quality patterns over time.</p>
                </div>
            </div>
        </div>
    </main>
    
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