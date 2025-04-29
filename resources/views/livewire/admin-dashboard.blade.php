<div>
    <!-- Map Background Container -->
    <div class="relative min-h-screen text-white">
        <!-- Map -->
        <div id="admin-map" class="fixed inset-0 z-0 opacity-60"></div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900/90 to-blue-900/50 z-10"></div>
        
        <!-- Content Container -->
        <div class="relative z-20 pl-0 md:pl-64">
            <!-- Navigation Bar -->
            <div class="glass-card mx-6 mt-6 rounded-xl shadow-xl">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-300 to-cyan-300 bg-clip-text text-transparent">Admin Dashboard</h1>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-gray-800/30 text-white font-medium border-b-2 border-cyan-400">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                Dashboard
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
                    <!-- Main Content Area -->
                    <div class="space-y-8">
                        <!-- Stats Overview Cards -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            <!-- Active Sensors Card -->
                            <div class="glass-card rounded-xl shadow-xl overflow-hidden hover:shadow-emerald-500/20 transition-all duration-300 border border-emerald-500/20">
                    <!-- Stats Overview Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <!-- Active Sensors Card -->
                        <div class="glass-card rounded-lg overflow-hidden shadow-xl border border-emerald-500/20 hover:border-emerald-500/30 transition-all duration-300">
                            <div class="px-4 py-5 sm:p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-emerald-500/20 rounded-md p-3">
                                        <svg class="h-7 w-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-semibold text-gray-200 truncate">
                                            Active Sensors
                                        </dt>
                                        <dd class="flex items-baseline">
                                            <div class="text-3xl font-bold text-white">
                                                {{ $activeSensorsCount }}
                                            </div>
                                            <div class="ml-2 text-sm text-gray-300">
                                                Total: {{ $activeSensorsCount + $inactiveSensorsCount }}
                                            </div>
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Simulation Status Card -->
                        <div class="glass-card rounded-lg overflow-hidden shadow-xl border border-cyan-500/20 hover:border-cyan-500/30 transition-all duration-300">
                            <div class="px-4 py-5 sm:p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-cyan-500/20 rounded-md p-3">
                                        <svg class="h-7 w-7 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-semibold text-gray-200 truncate">
                                            Simulation Status
                                        </dt>
                                        <dd class="flex items-baseline">
                                            <div class="text-3xl font-bold text-white">
                                                @if($simulationStatus)
                                                    <span class="text-emerald-400">Active</span>
                                                @else
                                                    <span class="text-red-400">Inactive</span>
                                                @endif
                                            </div>
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Active Alerts Card -->
                        <div class="glass-card rounded-lg overflow-hidden shadow-xl border border-yellow-500/20 hover:border-yellow-500/30 transition-all duration-300">
                            <div class="px-4 py-5 sm:p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-yellow-500/20 rounded-md p-3">
                                        <svg class="h-7 w-7 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-semibold text-gray-200 truncate">
                                            Active Alerts
                                        </dt>
                                        <dd class="flex items-baseline">
                                            <div class="text-3xl font-bold text-white">
                                                {{ $alertsCount }}
                                            </div>
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Admin Users Card -->
                        <div class="glass-card rounded-lg overflow-hidden shadow-xl border border-purple-500/20 hover:border-purple-500/30 transition-all duration-300">
                            <div class="px-4 py-5 sm:p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-purple-500/20 rounded-md p-3">
                                        <svg class="h-7 w-7 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-semibold text-gray-200 truncate">
                                            Admin Users
                                        </dt>
                                        <dd class="flex items-baseline">
                                            <div class="text-3xl font-bold text-white">
                                                {{ $adminsCount }}
                                            </div>
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Dashboard Content -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden p-8 border border-white/10">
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
                            <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-blue-500/20">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold leading-6 text-white mb-4">Average AQI Trend (Last 7 Days)</h3>
                                    <div style="height: 300px;" class="mt-6">
                                        <canvas id="aqiTrendChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Latest AQI Readings -->
                            <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-green-500/20">
                                <div class="p-6">
                                    <h3 class="text-lg font-bold leading-6 text-white mb-4">Latest AQI Readings</h3>
                                    
                                    <div class="overflow-hidden mt-4">
                                        <table class="min-w-full divide-y divide-gray-600">
                                            <thead class="bg-gray-800/50">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Sensor</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">AQI Level</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Status</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Timestamp</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-600">
                                                @foreach($latestReadings as $reading)
                                                <tr class="hover:bg-gray-700/30">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                                        {{ $reading->sensor->name ?? 'Unknown Sensor' }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">
                                                        {{ $reading->aqi_level }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        @if($reading->aqi_level <= 50)
                                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-500/30 text-green-200">Good</span>
                                                        @elseif($reading->aqi_level <= 100)
                                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-500/30 text-yellow-200">Moderate</span>
                                                        @elseif($reading->aqi_level <= 150)
                                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-500/30 text-orange-200">Unhealthy for Sensitive Groups</span>
                                                        @elseif($reading->aqi_level <= 200)
                                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-500/30 text-red-200">Unhealthy</span>
                                                        @elseif($reading->aqi_level <= 300)
                                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-purple-500/30 text-purple-200">Very Unhealthy</span>
                                                        @else
                                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-gray-500/30 text-gray-200">Hazardous</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">
                                                        {{ $reading->created_at->format('M d, Y H:i') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions Section -->
                        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <!-- Sensor Management Card -->
                            <div class="glass-card rounded-xl shadow-xl overflow-hidden hover:border-emerald-400/30 transition-all duration-300 border border-emerald-500/20">
                                <div class="p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="bg-emerald-500/20 p-4 rounded-full">
                                            <svg class="h-8 w-8 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-4 text-xl font-bold text-white">Sensor Network</h4>
                                    </div>
                                    <p class="text-gray-200 text-base mb-5">Register and manage simulated sensors.</p>
                                    <div class="space-y-3">
                                        <a href="{{ route('admin.sensors') }}" class="block w-full px-5 py-3.5 text-sm font-bold bg-emerald-500/40 hover:bg-emerald-500/60 text-white rounded-md transition-all duration-200 shadow-md hover:shadow-emerald-500/25 border border-emerald-400/30 backdrop-blur-sm transform hover:-translate-y-0.5">
                                            Manage Sensors
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Simulation Card -->
                            <div class="glass-card rounded-xl shadow-xl overflow-hidden hover:border-cyan-400/30 transition-all duration-300 border border-cyan-500/20">
                                <div class="p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="bg-cyan-500/20 p-4 rounded-full">
                                            <svg class="h-8 w-8 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-4 text-xl font-bold text-white">Data Simulation</h4>
                                    </div>
                                    <p class="text-gray-200 text-base mb-5">Configure and control data simulation.</p>
                                    <div class="space-y-3">
                                        <a href="{{ route('admin.simulation') }}" class="block w-full px-5 py-3.5 text-sm font-bold bg-cyan-500/40 hover:bg-cyan-500/60 text-white rounded-md transition-all duration-200 shadow-md hover:shadow-cyan-500/25 border border-cyan-400/30 backdrop-blur-sm transform hover:-translate-y-0.5">
                                            Configure Simulation
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- User Management Card -->
                            <div class="glass-card rounded-xl shadow-xl overflow-hidden hover:border-purple-400/30 transition-all duration-300 border border-purple-500/20">
                                <div class="p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="bg-purple-500/20 p-4 rounded-full">
                                            <svg class="h-8 w-8 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-4 text-xl font-bold text-white">User Management</h4>
                                    </div>
                                    <p class="text-gray-200 text-base mb-5">Manage system administrator accounts.</p>
                                    <div class="space-y-3">
                                        <a href="{{ route('admin.users') }}" class="block w-full px-5 py-3.5 text-sm font-bold bg-purple-500/40 hover:bg-purple-500/60 text-white rounded-md transition-all duration-200 shadow-md hover:shadow-purple-500/25 border border-purple-400/30 backdrop-blur-sm transform hover:-translate-y-0.5">
                                            Manage Users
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

    <!-- Chart Initialization Script -->
    <script>
        // Initialize map centered on Colombo
        var map = L.map('admin-map', {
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
            fillOpacity: 0.4,
            radius: 2000
        }).addTo(map);
        
        function pulse() {
            pulseMarker.setRadius(2000);
            pulseMarker.setStyle({fillOpacity: 0.4});
            
            setTimeout(function() {
                pulseMarker.setRadius(3000);
                pulseMarker.setStyle({fillOpacity: 0});
            }, 1000);
        }
        
        // Pulse every 5 seconds
        setInterval(pulse, 5000);
        pulse(); // Initial pulse

        // Initialize chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('aqiTrendChart').getContext('2d');
            
            const data = @json($chartData);
            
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
</div>