<div>
    <!-- Map Background Container -->
    <div class="relative min-h-screen text-white">
        <!-- Map -->
        <div id="simulation-map" class="fixed inset-0 z-0 opacity-60"></div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900/90 to-blue-900/50 z-10"></div>
        
        <!-- Content Container -->
        <div class="relative z-20 pl-0 md:pl-64">
            <!-- Navigation Bar -->
            <div class="glass-card mx-6 mt-6 rounded-xl shadow-xl">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-300 to-cyan-300 bg-clip-text text-transparent">Data Simulation</h1>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800/30 transition-all duration-200">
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
                        <a href="{{ route('admin.simulation') }}" class="px-4 py-2 rounded-lg bg-gray-800/30 text-white font-medium border-b-2 border-cyan-400">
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
                    <!-- Configuration Section -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-blue-500/20">
                        <div class="px-6 py-4 border-b border-gray-700/50">
                            <div class="flex items-center">
                                <div class="bg-blue-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">Simulation Configuration</h3>
                            </div>
                        </div>
                        
                        <!-- Success Messages -->
                        @if (session()->has('config_message'))
                            <div class="border-l-4 border-emerald-500/50 bg-emerald-500/10 text-emerald-300 p-4 mb-4 mx-6 mt-4">
                                <p class="font-bold">{{ session('config_message') }}</p>
                            </div>
                        @endif
                        
                        <div class="p-6">
                            <form wire:submit.prevent="updateSimulationConfig">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="frequency" class="form-label">Update Frequency (minutes)</label>
                                        <input wire:model="frequency" type="number" id="frequency" class="form-input">
                                        @error('frequency') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                        <p class="mt-1 text-xs text-gray-300">How often new AQI data should be generated (1-60 min)</p>
                                    </div>
                                    
                                    <div>
                                        <label for="baselineAqi" class="form-label">Baseline AQI Level</label>
                                        <input wire:model="baselineAqi" type="number" id="baselineAqi" class="form-input">
                                        @error('baselineAqi') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                        <p class="mt-1 text-xs text-gray-300">Base AQI level for all sensors (0-500)</p>
                                    </div>
                                    
                                    <div>
                                        <label for="variationRange" class="form-label">Variation Range</label>
                                        <input wire:model="variationRange" type="number" id="variationRange" class="form-input">
                                        @error('variationRange') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                        <p class="mt-1 text-xs text-gray-300">Random variation range to add/subtract from baseline (1-100)</p>
                                    </div>
                                </div>
                                
                                <div class="mt-8">
                                    <button type="submit" class="px-5 py-2.5 btn-gradient rounded-lg font-medium text-white shadow-md transition-all">
                                        Save Configuration
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Simulation Control Section -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-cyan-500/20">
                        <div class="px-6 py-4 border-b border-gray-700/50">
                            <div class="flex items-center">
                                <div class="bg-cyan-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">Simulation Control</h3>
                            </div>
                        </div>
                        
                        <!-- Success Messages -->
                        @if (session()->has('simulation_message'))
                            <div class="border-l-4 border-emerald-500/50 bg-emerald-500/10 text-emerald-300 p-4 mb-4 mx-6 mt-4">
                                <p class="font-bold">{{ session('simulation_message') }}</p>
                            </div>
                        @endif
                        @if (session()->has('manual_generation'))
                            <div class="border-l-4 border-blue-500/50 bg-blue-500/10 text-blue-300 p-4 mb-4 mx-6 mt-4">
                                <p class="font-bold">{{ session('manual_generation') }}</p>
                            </div>
                        @endif
                        
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                                <!-- Stats Card: Active Sensors -->
                                <div class="glass-card rounded-lg p-4 border border-emerald-500/20">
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
                                            <dd class="text-3xl font-bold text-white">
                                                {{ $activeSensorsCount }}
                                            </dd>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Stats Card: Data Points (Last 24h) -->
                                <div class="glass-card rounded-lg p-4 border border-blue-500/20">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-blue-500/20 rounded-md p-3">
                                            <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dt class="text-sm font-semibold text-gray-200 truncate">
                                                Data Points (Last 24h)
                                            </dt>
                                            <dd class="text-3xl font-bold text-white">
                                                {{ $lastDayReadingsCount }}
                                            </dd>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status and Controls -->
                            <div class="mb-8 border-b border-gray-700/50 pb-8">
                                <h4 class="text-sm font-bold text-gray-200 mb-3">Current Status:</h4>
                                <div class="flex items-center mb-4">
                                    <div class="w-4 h-4 rounded-full {{ $simulationStatus ? 'bg-green-500' : 'bg-red-500' }} mr-3"></div>
                                    <span class="text-xl font-bold {{ $simulationStatus ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $simulationStatus ? 'Simulation Active' : 'Simulation Inactive' }}
                                    </span>
                                </div>
                                
                                @if($lastSimulationTime)
                                <p class="text-base text-gray-300 mb-6">
                                    Last data generation: {{ Carbon\Carbon::parse($lastSimulationTime)->diffForHumans() }}
                                </p>
                                @endif
                                
                                <div class="flex flex-wrap gap-4">
                                    @if(!$simulationStatus)
                                        <button wire:click="startSimulation" class="px-5 py-2.5 btn-gradient rounded-lg font-medium text-white shadow-md transition-all">
                                            <svg class="inline-block mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Start Simulation
                                        </button>
                                    @else
                                        <button wire:click="stopSimulation" class="px-5 py-2.5 rounded-lg font-medium text-white bg-red-500/70 hover:bg-red-500/90 shadow-md transition-all">
                                            <svg class="inline-block mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                                            </svg>
                                            Stop Simulation
                                        </button>
                                    @endif
                                    
                                    <button wire:click="generateManualData" class="px-5 py-2.5 rounded-lg font-medium text-white bg-cyan-500/70 hover:bg-cyan-500/90 shadow-md transition-all">
                                        <svg class="inline-block mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        Generate Data Once
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Recently Generated Data -->
                            @if(count($recentlyGeneratedData) > 0)
                                <div>
                                    <h4 class="text-sm font-bold text-gray-200 mb-4">Recently Generated Data:</h4>
                                    <div class="overflow-x-auto rounded-lg">
                                        <table class="min-w-full divide-y divide-gray-700/50">
                                            <thead class="bg-gray-800/50">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Sensor</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">AQI Level</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Timestamp</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-700/50">
                                                @foreach($recentlyGeneratedData as $data)
                                                    <tr class="hover:bg-gray-700/30">
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">{{ $data['sensor_name'] }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">{{ $data['aqi'] }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">{{ $data['timestamp'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Informational Section -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-purple-500/20">
                        <div class="px-6 py-4 border-b border-gray-700/50">
                            <div class="flex items-center">
                                <div class="bg-purple-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">Data Simulation Information</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="text-base text-gray-200 space-y-4">
                                <p>The simulation system generates realistic air quality data based on the configured parameters:</p>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li><span class="font-bold text-white">Baseline AQI:</span> The starting AQI level for all sensors.</li>
                                    <li><span class="font-bold text-white">Variation Range:</span> How much the AQI can randomly vary from the baseline.</li>
                                    <li><span class="font-bold text-white">Frequency:</span> How often new data is generated for all active sensors.</li>
                                </ul>
                                <p>The simulated data also includes realistic values for specific pollutants (PM2.5, PM10, O3, NO2, SO2, CO) that correlate with the overall AQI level.</p>
                                <p>For production systems, this simulated data would be replaced with readings from actual hardware sensors deployed across Colombo.</p>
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
            var map = L.map('simulation-map', {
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

    <style>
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
        .btn-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }
    </style>
</div>
