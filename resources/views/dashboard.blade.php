<x-app-layout>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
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
        margin-bottom: 0.75rem;
    }
</style>

<!-- Map Background Container -->
<div class="relative min-h-screen text-white">
    <!-- Map -->
    <div id="map" class="fixed inset-0 z-0"></div>
    
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 to-emerald-900/30 z-10"></div>
    
    <!-- Content Container -->
    <div class="relative z-20 pt-20">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- System Status Overview -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <!-- Active Sensors Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Active Sensors
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            24
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Simulation Status Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-cyan-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Simulation Status
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            Active
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alert Thresholds Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-yellow-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016zM12 9v2m0 4h.01" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Active Alerts
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            3
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Health Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-purple-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        System Health
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            Normal
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Dashboard Content -->
                <div class="glass-card rounded-xl shadow-xl overflow-hidden p-6">
                    <div class="flex items-center mb-6">
                        <h3 class="text-lg font-medium leading-6 text-white">System Control Panel</h3>
                        <span class="ml-3 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-medium">ADMIN</span>
                    </div>
                    <p class="mt-1 text-sm text-gray-300 mb-6">
                        Manage all aspects of the air quality monitoring network.
                    </p>

                    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Sensor Management Card -->
                        <div class="glass-card rounded-xl shadow-md overflow-hidden hover:border-emerald-400/30 transition-all duration-300">
                            <div class="p-5">
                                <div class="flex items-center mb-4">
                                    <div class="bg-emerald-500/10 p-3 rounded-full">
                                        <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                        </svg>
                                    </div>
                                    <h4 class="ml-3 text-xl font-bold text-white">Sensor Network</h4>
                                </div>
                                <p class="text-gray-400 mb-4">Register and manage simulated sensors.</p>
                                <div class="space-y-2">
                                    <a href="{{ route('admin.sensors') }}" class="block w-full px-3 py-2 text-sm bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 rounded-md transition-all duration-200">
                                        Register New Sensor
                                    </a>
                                    <a href="{{ route('admin.sensors') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        View/Edit Sensors
                                    </a>
                                    <a href="{{ route('map') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        View Sensor Map
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Data Simulation Card -->
                        <div class="glass-card rounded-xl shadow-md overflow-hidden hover:border-cyan-400/30 transition-all duration-300">
                            <div class="p-5">
                                <div class="flex items-center mb-4">
                                    <div class="bg-cyan-500/10 p-3 rounded-full">
                                        <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                    </div>
                                    <h4 class="ml-3 text-xl font-bold text-white">Data Simulation</h4>
                                </div>
                                <p class="text-gray-400 mb-4">Configure and control data simulation.</p>
                                <div class="space-y-2">
                                    <a href="{{ route('admin.simulation') }}" class="block w-full px-3 py-2 text-sm bg-cyan-500/10 hover:bg-cyan-500/20 text-cyan-400 rounded-md transition-all duration-200">
                                        Configure Simulation
                                    </a>
                                    <a href="{{ route('admin.simulation') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Start/Stop Simulation
                                    </a>
                                    <a href="{{ route('admin.simulation') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Validate Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Alert Management Card -->
                        <div class="glass-card rounded-xl shadow-md overflow-hidden hover:border-yellow-400/30 transition-all duration-300">
                            <div class="p-5">
                                <div class="flex items-center mb-4">
                                    <div class="bg-yellow-500/10 p-3 rounded-full">
                                        <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <h4 class="ml-3 text-xl font-bold text-white">Alert Configuration</h4>
                                </div>
                                <p class="text-gray-400 mb-4">Set thresholds for air quality alerts.</p>
                                <div class="space-y-2">
                                    <a href="{{ route('admin.alerts') }}" class="block w-full px-3 py-2 text-sm bg-yellow-500/10 hover:bg-yellow-500/20 text-yellow-400 rounded-md transition-all duration-200">
                                        Set Alert Thresholds
                                    </a>
                                    <a href="{{ route('admin.alerts') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Manage Alerts
                                    </a>
                                    <a href="{{ route('admin.alerts') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Alert History
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- User Management Card -->
                        <div class="glass-card rounded-xl shadow-md overflow-hidden hover:border-purple-400/30 transition-all duration-300">
                            <div class="p-5">
                                <div class="flex items-center mb-4">
                                    <div class="bg-purple-500/10 p-3 rounded-full">
                                        <svg class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <h4 class="ml-3 text-xl font-bold text-white">User Management</h4>
                                </div>
                                <p class="text-gray-400 mb-4">Manage system administrator accounts.</p>
                                <div class="space-y-2">
                                    <a href="{{ route('admin.users') }}#create" class="block w-full px-3 py-2 text-sm bg-purple-500/10 hover:bg-purple-500/20 text-purple-400 rounded-md transition-all duration-200">
                                        Create New User
                                    </a>
                                    <a href="{{ route('admin.users') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Manage Users
                                    </a>
                                    <a href="{{ route('admin.users') }}#permissions" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Role Permissions
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- System Configuration Card -->
                        <div class="glass-card rounded-xl shadow-md overflow-hidden hover:border-red-400/30 transition-all duration-300">
                            <div class="p-5">
                                <div class="flex items-center mb-4">
                                    <div class="bg-red-500/10 p-3 rounded-full">
                                        <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <h4 class="ml-3 text-xl font-bold text-white">System Configuration</h4>
                                </div>
                                <p class="text-gray-400 mb-4">Configure system-wide settings.</p>
                                <div class="space-y-2">
                                    <a href="{{ route('admin.dashboard') }}" class="block w-full px-3 py-2 text-sm bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-md transition-all duration-200">
                                        System Settings
                                    </a>
                                    <a href="{{ route('admin.dashboard') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Maintenance Mode
                                    </a>
                                    <a href="{{ route('admin.dashboard') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Backup & Restore
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Data Analytics Card -->
                        <div class="glass-card rounded-xl shadow-md overflow-hidden hover:border-indigo-400/30 transition-all duration-300">
                            <div class="p-5">
                                <div class="flex items-center mb-4">
                                    <div class="bg-indigo-500/10 p-3 rounded-full">
                                        <svg class="h-6 w-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    </div>
                                    <h4 class="ml-3 text-xl font-bold text-white">Data Analytics</h4>
                                </div>
                                <p class="text-gray-400 mb-4">View reports and analytics.</p>
                                <div class="space-y-2">
                                    <a href="{{ route('map') }}" class="block w-full px-3 py-2 text-sm bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-400 rounded-md transition-all duration-200">
                                        View Analytics
                                    </a>
                                    <a href="{{ route('admin.dashboard') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Generate Reports
                                    </a>
                                    <a href="{{ route('admin.dashboard') }}" class="block w-full px-3 py-2 text-sm bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-md transition-all duration-200">
                                        Export Data
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Overview Section from Admin Dashboard -->
<div class="glass-card rounded-xl shadow-xl overflow-hidden p-8 border border-white/10 max-w-7xl mx-auto sm:px-6 lg:px-8 mb-10">
    <div class="flex items-center mb-8">
        <h3 class="text-xl font-bold leading-6 text-white">System Overview</h3>
        <span class="ml-3 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold">ADMIN</span>
    </div>
    <p class="mt-2 text-base text-gray-200 mb-8">
        Monitor and manage all aspects of the air quality dashboard.
    </p>

    <!-- Chart and Recent Readings -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- AQI Trend Chart -->
        <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-blue-500/20 h-full">
            <div class="p-6">
                <h3 class="text-lg font-bold leading-6 text-white mb-4">Average AQI Trend (Last 7 Days)</h3>
                <div style="height: 300px;" class="mt-6">
                    <canvas id="aqiTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Latest AQI Readings -->
        <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-green-500/20 h-full">
            <div class="p-6">
                <h3 class="text-lg font-bold leading-6 text-white mb-4">Latest AQI Readings</h3>
                
                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full divide-y divide-gray-600">
                        <thead class="bg-gray-800/50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Sensor</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">AQI Level</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider w-48">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-600">
                            <tr class="hover:bg-gray-700/30">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                    Colombo Central
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">
                                    45
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-500/30 text-green-200">Good</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-100 w-48">
                                    Jun 15, 2023 08:30
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700/30">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                    Dehiwala
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">
                                    72
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-500/30 text-yellow-200">Moderate</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-100 w-48">
                                    Jun 15, 2023 08:25
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700/30">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                    Nugegoda
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">
                                    110
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-500/30 text-orange-200">Unhealthy for Sensitive Groups</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-100 w-48">
                                    Jun 15, 2023 08:20
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700/30">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                    Gampaha
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">
                                    95
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-500/30 text-yellow-200">Moderate</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-100 w-48">
                                    Jun 15, 2023 08:15
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Initialization Script -->
<script>
    // Initialize map centered on Colombo
    var map = L.map('map', {
        zoomControl: false,
        attributionControl: false
    }).setView([6.9271, 79.8612], 12);

    // Add dark tile layer
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://carto.com/">CARTO</a> contributors',
        subdomains: 'abcd',
        maxZoom: 18,
    }).addTo(map);
    
    // Add pulsing circle effect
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

<!-- Chart Initialization Script for AQI Trend -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize chart
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('aqiTrendChart').getContext('2d');
        
        // Sample data for chart
        const data = {
            labels: ['Jun 9', 'Jun 10', 'Jun 11', 'Jun 12', 'Jun 13', 'Jun 14', 'Jun 15'],
            values: [65, 72, 68, 85, 78, 62, 70]
        };
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Average AQI',
                    data: data.values,
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderColor: 'rgba(96, 165, 250, 1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgba(147, 197, 253, 1)',
                    pointBorderColor: 'rgba(255, 255, 255, 1)',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(15, 23, 42, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(147, 197, 253, 0.3)',
                        borderWidth: 1,
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        }
                    },
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#fff',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            padding: 20
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#e5e7eb',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            lineWidth: 1
                        }
                    },
                    x: {
                        ticks: {
                            color: '#e5e7eb',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            lineWidth: 1
                        }
                    }
                }
            }
        });
    });
</script>
</x-app-layout>