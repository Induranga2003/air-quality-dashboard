<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colombo Air Quality Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        #map {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
    </style>
</head>
<body class="relative flex flex-col items-center justify-center min-h-screen text-white bg-gray-900">
    <div id="map"></div>
    <div class="absolute inset-0 bg-gray-800 bg-opacity-70"></div>
    
    <!-- Header -->
    <header class="fixed top-0 left-0 w-full bg-gray-900 text-white shadow-md z-20">
        <nav class="flex justify-between items-center max-w-6xl mx-auto p-4">
            <h1 class="text-2xl font-bold text-green-400">Colombo Air Quality Tracker</h1>
            <div class="flex gap-4">
                <a href="{{ route('login') }}" class="px-5 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg">Log in</a>
                <a href="{{ route('register') }}" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg">Register</a>
            </div>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <main class="text-center bg-gray-900 text-white p-10 rounded-xl shadow-lg relative z-10 max-w-3xl">
        <h1 class="text-5xl font-bold text-green-400 mb-4">Live Air Quality Monitoring</h1>
        <p class="text-lg text-gray-300">Check real-time air pollution levels in Colombo.</p>
        <div class="mt-6">
            <a href="{{ url('/map') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md">View Live Data</a>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-400 relative z-10">
        <p class="text-sm">&copy; 2025 Colombo Air Quality Monitoring. All rights reserved.</p>
    </footer>
    
    <script>
    var map = L.map('map', {
        zoomControl: false, // Optional: Hide zoom controls for a cleaner UI
        attributionControl: false
    }).setView([0, 0], 2); // Centered on the globe

    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://carto.com/">CARTO</a> contributors',
        subdomains: 'abcd',
        maxZoom: 5, // Adjust zoom level to prevent excessive zooming in
    }).addTo(map);
</script>

</body>
</html>
