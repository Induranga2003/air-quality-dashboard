<div>
    <!-- Map Background Container -->
    <div class="relative min-h-screen text-white">
        <!-- Map -->
        <div id="dashboard-map" class="fixed inset-0 z-0 opacity-60"></div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900/90 to-blue-900/50 z-10"></div>
        
        <!-- Content Container -->
        <div class="relative z-20 pl-0 md:pl-64">
            <!-- Navigation Bar -->
            <div class="glass-card mx-6 mt-6 rounded-xl shadow-xl">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-300 to-cyan-300 bg-clip-text text-transparent">System Dashboard</h1>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-gray-800/30 text-white font-medium border-b-2 border-cyan-400">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                Dashboard
                            </span>
                        </a>
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800/30 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Admin
                            </span>
                        </a>
                        <a href="{{ route('admin.sensors') }}" class="px-4 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800/30 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Sensors
                            </span>
                        </a>
                        <a href="{{ route('admin.simulation') }}" class="px-4 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800/30 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Simulation
                            </span>
                        </a>
                        <a href="{{ route('admin.alerts') }}" class="px-4 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800/30 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                Alerts
                            </span>
                        </a>
                        <a href="{{ route('admin.users') }}" class="px-4 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800/30 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                Users
                            </span>
                        </a>
                        
                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" class="ml-2">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg btn-gradient font-medium text-white shadow-md transition-all hover:shadow-lg hover:-translate-y-0.5">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Logout
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="py-6">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- System Status Overview -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-blue-500/20">
                        <div class="px-6 py-4 border-b border-gray-700/50">
                            <div class="flex items-center">
                                <div class="bg-blue-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">System Status Dashboard</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                <!-- System Status Card -->
                                <div class="glass-card rounded-lg p-4 border border-emerald-500/20">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-emerald-500/20 rounded-md p-3">
                                            <svg class="h-7 w-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dt class="text-sm font-semibold text-gray-200 truncate">
                                                System Status
                                            </dt>
                                            <dd class="text-3xl font-bold text-white">
                                                {{ $systemStatus }}
                                            </dd>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Active Sensors Card -->
                                <div class="glass-card rounded-lg p-4 border border-blue-500/20">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-blue-500/20 rounded-md p-3">
                                            <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dt class="text-sm font-semibold text-gray-200 truncate">
                                                Active Sensors
                                            </dt>
                                            <dd class="text-3xl font-bold text-white">
                                                {{ $activeSensors }}
                                            </dd>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Data Points Card -->
                                <div class="glass-card rounded-lg p-4 border border-purple-500/20">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-purple-500/20 rounded-md p-3">
                                            <svg class="h-7 w-7 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dt class="text-sm font-semibold text-gray-200 truncate">
                                                Total Data Points
                                            </dt>
                                            <dd class="text-3xl font-bold text-white">
                                                {{ $dataPoints ?? '12,458' }}
                                            </dd>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- System Health Metrics -->
                            <div class="mb-8">
                                <h4 class="text-lg font-bold text-white mb-4">System Health</h4>
                                <div class="glass-card rounded-lg p-6 border border-gray-700/30">
                                    <div class="space-y-4">
                                        <!-- CPU Usage -->
                                        <div>
                                            <div class="flex justify-between mb-1">
                                                <span class="text-sm font-medium text-gray-300">CPU Usage</span>
                                                <span class="text-sm font-medium text-gray-300">65%</span>
                                            </div>
                                            <div class="w-full bg-gray-700/50 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-emerald-400 to-cyan-400 h-2 rounded-full" style="width: 65%"></div>
                                            </div>
                                        </div>
                                        
                                        <!-- Memory Usage -->
                                        <div>
                                            <div class="flex justify-between mb-1">
                                                <span class="text-sm font-medium text-gray-300">Memory Usage</span>
                                                <span class="text-sm font-medium text-gray-300">42%</span>
                                            </div>
                                            <div class="w-full bg-gray-700/50 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-emerald-400 to-cyan-400 h-2 rounded-full" style="width: 42%"></div>
                                            </div>
                                        </div>
                                        
                                        <!-- Storage Usage -->
                                        <div>
                                            <div class="flex justify-between mb-1">
                                                <span class="text-sm font-medium text-gray-300">Storage Usage</span>
                                                <span class="text-sm font-medium text-gray-300">28%</span>
                                            </div>
                                            <div class="w-full bg-gray-700/50 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-emerald-400 to-cyan-400 h-2 rounded-full" style="width: 28%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent System Events -->
                            <div>
                                <h4 class="text-lg font-bold text-white mb-4">Recent System Events</h4>
                                <div class="glass-card rounded-lg border border-gray-700/30 overflow-hidden">
                                    <table class="min-w-full divide-y divide-gray-700/50">
                                        <thead class="bg-gray-800/50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Event</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Status</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Time</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-700/50">
                                            <tr class="hover:bg-gray-700/30">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">System Backup</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-500/30 text-green-200">Completed</span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">10 minutes ago</td>
                                            </tr>
                                            <tr class="hover:bg-gray-700/30">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">Sensor #12 Reconnected</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-500/30 text-green-200">Success</span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">1 hour ago</td>
                                            </tr>
                                            <tr class="hover:bg-gray-700/30">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">Database Optimization</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-500/30 text-green-200">Completed</span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">3 hours ago</td>
                                            </tr>
                                            <tr class="hover:bg-gray-700/30">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">Sensor #08 Disconnected</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-500/30 text-red-200">Error</span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">5 hours ago</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Map Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map centered on Colombo
            var map = L.map('dashboard-map', {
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
                
                // Set a timeout to create animation effect
                setTimeout(function() {
                    pulseMarker.setRadius(3000);
                    pulseMarker.setStyle({fillOpacity: 0});
                }, 1000);
            }
            
            // Pulse every 5 seconds
            setInterval(pulse, 5000);
            pulse(); // Initial pulse
        });
    </script>
</div>
