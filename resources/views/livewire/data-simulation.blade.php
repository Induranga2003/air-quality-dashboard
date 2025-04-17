<div>
    <!-- Configuration Section -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Simulation Configuration</h3>
        </div>
        
        <!-- Success Messages -->
        @if (session()->has('config_message'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 mx-6 mt-4">
                <p>{{ session('config_message') }}</p>
            </div>
        @endif
        
        <div class="p-6">
            <form wire:submit.prevent="updateSimulationConfig">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="frequency" class="block text-sm font-medium text-gray-700 mb-1">Update Frequency (minutes)</label>
                        <input wire:model="frequency" type="number" id="frequency" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        @error('frequency') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        <p class="mt-1 text-xs text-gray-500">How often new AQI data should be generated (1-60 min)</p>
                    </div>
                    
                    <div>
                        <label for="baselineAqi" class="block text-sm font-medium text-gray-700 mb-1">Baseline AQI Level</label>
                        <input wire:model="baselineAqi" type="number" id="baselineAqi" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        @error('baselineAqi') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        <p class="mt-1 text-xs text-gray-500">Base AQI level for all sensors (0-500)</p>
                    </div>
                    
                    <div>
                        <label for="variationRange" class="block text-sm font-medium text-gray-700 mb-1">Variation Range</label>
                        <input wire:model="variationRange" type="number" id="variationRange" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        @error('variationRange') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        <p class="mt-1 text-xs text-gray-500">Random variation range to add/subtract from baseline (1-100)</p>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Simulation Control Section -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Simulation Control</h3>
        </div>
        
        <!-- Success Messages -->
        @if (session()->has('simulation_message'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 mx-6 mt-4">
                <p>{{ session('simulation_message') }}</p>
            </div>
        @endif
        @if (session()->has('manual_generation'))
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 mx-6 mt-4">
                <p>{{ session('manual_generation') }}</p>
            </div>
        @endif
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Stats Card: Active Sensors -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-emerald-100 rounded-md p-3">
                            <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Active Sensors
                            </dt>
                            <dd class="text-xl font-semibold text-gray-900">
                                {{ $activeSensorsCount }}
                            </dd>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Card: Data Points (Last 24h) -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Data Points (Last 24h)
                            </dt>
                            <dd class="text-xl font-semibold text-gray-900">
                                {{ $lastDayReadingsCount }}
                            </dd>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Status and Controls -->
            <div class="mb-6 border-b border-gray-200 pb-6">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Current Status:</h4>
                <div class="flex items-center mb-4">
                    <div class="w-3 h-3 rounded-full {{ $simulationStatus ? 'bg-green-500' : 'bg-red-500' }} mr-2"></div>
                    <span class="text-lg font-medium {{ $simulationStatus ? 'text-green-600' : 'text-red-600' }}">
                        {{ $simulationStatus ? 'Simulation Active' : 'Simulation Inactive' }}
                    </span>
                </div>
                
                @if($lastSimulationTime)
                <p class="text-sm text-gray-500 mb-4">
                    Last data generation: {{ Carbon\Carbon::parse($lastSimulationTime)->diffForHumans() }}
                </p>
                @endif
                
                <div class="flex space-x-4">
                    @if(!$simulationStatus)
                        <button wire:click="startSimulation" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Start Simulation
                        </button>
                    @else
                        <button wire:click="stopSimulation" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                            </svg>
                            Stop Simulation
                        </button>
                    @endif
                    
                    <button wire:click="generateManualData" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="mr-2 h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Generate Data Once
                    </button>
                </div>
            </div>
            
            <!-- Recently Generated Data -->
            @if(count($recentlyGeneratedData) > 0)
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Recently Generated Data:</h4>
                    <div class="overflow-x-auto bg-gray-50 rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sensor</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AQI Level</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($recentlyGeneratedData as $data)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $data['sensor_name'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data['aqi'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data['timestamp'] }}</td>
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
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Data Simulation Information</h3>
        </div>
        <div class="p-6">
            <div class="text-sm text-gray-600 space-y-4">
                <p>The simulation system generates realistic air quality data based on the configured parameters:</p>
                <ul class="list-disc pl-5 space-y-2">
                    <li><span class="font-medium">Baseline AQI:</span> The starting AQI level for all sensors.</li>
                    <li><span class="font-medium">Variation Range:</span> How much the AQI can randomly vary from the baseline.</li>
                    <li><span class="font-medium">Frequency:</span> How often new data is generated for all active sensors.</li>
                </ul>
                <p>The simulated data also includes realistic values for specific pollutants (PM2.5, PM10, O3, NO2, SO2, CO) that correlate with the overall AQI level.</p>
                <p>For production systems, this simulated data would be replaced with readings from actual hardware sensors deployed across Colombo.</p>
            </div>
        </div>
    </div>
</div>
