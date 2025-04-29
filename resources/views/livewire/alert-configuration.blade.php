<div>
    <!-- Map Background Container -->
    <div class="relative min-h-screen text-white">
        <!-- Map -->
        <div id="background-map" class="fixed inset-0 z-0 opacity-60"></div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 to-emerald-900/30 z-10"></div>
        
        <!-- Content Container -->
        <div class="relative z-20">
            <div class="py-10">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- Page Title -->
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Alert Configuration</h2>
                        <p class="text-gray-300 mt-2">Configure alert thresholds and notification settings</p>
                    </div>

                    <!-- AQI Threshold Configuration Section -->
                    <div class="glass-card rounded-2xl shadow-2xl overflow-hidden mb-8">
                        <div class="px-6 py-4 border-b border-white/10">
                            <div class="flex items-center">
                                <div class="bg-blue-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">AQI Alert Thresholds</h3>
                            </div>
                        </div>
                        
                        <!-- Success Messages -->
                        @if (session()->has('threshold_message'))
                            <div class="border-l-4 border-emerald-500/50 bg-emerald-500/10 text-emerald-300 p-4 mb-4 mx-6 mt-4">
                                <p class="font-bold">{{ session('threshold_message') }}</p>
                            </div>
                        @endif
                        
                        <div class="p-8">
                            <p class="text-base text-gray-300 mb-6">
                                Define the AQI threshold values for each air quality category. 
                                These thresholds determine when alerts are triggered based on air quality readings.
                            </p>
                            
                            <form wire:submit.prevent="saveThresholds">
                                <div class="space-y-6">
                                    <!-- AQI Threshold Slider: Moderate -->
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <label for="moderate" class="flex items-center text-sm font-semibold text-gray-200">
                                                <div class="w-4 h-4 rounded-full bg-yellow-400 mr-2"></div>
                                                Moderate
                                            </label>
                                            <span class="text-sm text-gray-300 font-medium">{{ $thresholds['moderate'] }}</span>
                                        </div>
                                        <input 
                                            id="moderate" 
                                            type="range" 
                                            min="1" 
                                            max="100" 
                                            wire:model="thresholds.moderate" 
                                            class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer mt-3"
                                            style="background: linear-gradient(to right, #10b981 0%, #10b981 {{ $thresholds['moderate'] }}%, #fcd34d {{ $thresholds['moderate'] }}%, #fcd34d 100%);"
                                        >
                                        @error('thresholds.moderate') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <!-- AQI Threshold Slider: Unhealthy for Sensitive Groups -->
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <label for="unhealthy_sensitive" class="flex items-center text-sm font-semibold text-gray-200">
                                                <div class="w-4 h-4 rounded-full bg-orange-400 mr-2"></div>
                                                Unhealthy for Sensitive Groups
                                            </label>
                                            <span class="text-sm text-gray-300 font-medium">{{ $thresholds['unhealthy_sensitive'] }}</span>
                                        </div>
                                        <input 
                                            id="unhealthy_sensitive" 
                                            type="range" 
                                            min="51" 
                                            max="150" 
                                            wire:model="thresholds.unhealthy_sensitive" 
                                            class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer mt-3"
                                            style="background: linear-gradient(to right, #fcd34d 0%, #fcd34d {{ (($thresholds['unhealthy_sensitive'] - 51) / 99) * 100 }}%, #f97316 {{ (($thresholds['unhealthy_sensitive'] - 51) / 99) * 100 }}%, #f97316 100%);"
                                        >
                                        @error('thresholds.unhealthy_sensitive') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <!-- AQI Threshold Slider: Unhealthy -->
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <label for="unhealthy" class="flex items-center text-sm font-semibold text-gray-200">
                                                <div class="w-4 h-4 rounded-full bg-red-500 mr-2"></div>
                                                Unhealthy
                                            </label>
                                            <span class="text-sm text-gray-300 font-medium">{{ $thresholds['unhealthy'] }}</span>
                                        </div>
                                        <input 
                                            id="unhealthy" 
                                            type="range" 
                                            min="101" 
                                            max="200" 
                                            wire:model="thresholds.unhealthy" 
                                            class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer mt-3"
                                            style="background: linear-gradient(to right, #f97316 0%, #f97316 {{ (($thresholds['unhealthy'] - 101) / 99) * 100 }}%, #ef4444 {{ (($thresholds['unhealthy'] - 101) / 99) * 100 }}%, #ef4444 100%);"
                                        >
                                        @error('thresholds.unhealthy') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <!-- AQI Threshold Slider: Very Unhealthy -->
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <label for="very_unhealthy" class="flex items-center text-sm font-semibold text-gray-200">
                                                <div class="w-4 h-4 rounded-full bg-purple-600 mr-2"></div>
                                                Very Unhealthy
                                            </label>
                                            <span class="text-sm text-gray-300 font-medium">{{ $thresholds['very_unhealthy'] }}</span>
                                        </div>
                                        <input 
                                            id="very_unhealthy" 
                                            type="range" 
                                            min="151" 
                                            max="300" 
                                            wire:model="thresholds.very_unhealthy" 
                                            class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer mt-3"
                                            style="background: linear-gradient(to right, #ef4444 0%, #ef4444 {{ (($thresholds['very_unhealthy'] - 151) / 149) * 100 }}%, #9333ea {{ (($thresholds['very_unhealthy'] - 151) / 149) * 100 }}%, #9333ea 100%);"
                                        >
                                        @error('thresholds.very_unhealthy') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <!-- AQI Threshold Slider: Hazardous -->
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <label for="hazardous" class="flex items-center text-sm font-semibold text-gray-200">
                                                <div class="w-4 h-4 rounded-full bg-gray-800 mr-2"></div>
                                                Hazardous
                                            </label>
                                            <span class="text-sm text-gray-300 font-medium">{{ $thresholds['hazardous'] }}</span>
                                        </div>
                                        <input 
                                            id="hazardous" 
                                            type="range" 
                                            min="201" 
                                            max="500" 
                                            wire:model="thresholds.hazardous" 
                                            class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer mt-3"
                                            style="background: linear-gradient(to right, #9333ea 0%, #9333ea {{ (($thresholds['hazardous'] - 201) / 299) * 100 }}%, #1f2937 {{ (($thresholds['hazardous'] - 201) / 299) * 100 }}%, #1f2937 100%);"
                                        >
                                        @error('thresholds.hazardous') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="mt-8">
                                    <button type="submit" class="btn-gradient text-center py-3 px-6 rounded-xl text-white font-semibold shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                        Save Thresholds
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Alert Settings Section -->
                    <div class="glass-card rounded-2xl shadow-2xl overflow-hidden mb-8">
                        <div class="px-6 py-4 border-b border-white/10">
                            <div class="flex items-center">
                                <div class="bg-emerald-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">Alert Settings</h3>
                            </div>
                        </div>
                        
                        <!-- Success Messages -->
                        @if (session()->has('settings_message'))
                            <div class="border-l-4 border-emerald-500/50 bg-emerald-500/10 text-emerald-300 p-4 mb-4 mx-6 mt-4">
                                <p class="font-bold">{{ session('settings_message') }}</p>
                            </div>
                        @endif
                        
                        <div class="p-8">
                            <form wire:submit.prevent="saveAlertSettings">
                                <div class="space-y-8">
                                    <div class="space-y-5">
                                        <h4 class="text-base font-semibold text-gray-200">Alert Activation</h4>
                                        
                                        <div class="flex items-center p-3 rounded-lg bg-gray-800/40">
                                            <div class="flex items-center h-5">
                                                <input wire:model="alertEnabled" id="alertEnabled" type="checkbox" class="focus:ring-emerald-500 h-5 w-5 text-emerald-600 border-gray-600 rounded bg-gray-700">
                                            </div>
                                            <div class="ml-3">
                                                <label for="alertEnabled" class="font-semibold text-gray-200">Enable Alerts</label>
                                                <p class="text-gray-400 text-sm mt-1">Turn on/off all air quality alerts</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center p-3 rounded-lg bg-gray-800/40">
                                            <div class="flex items-center h-5">
                                                <input wire:model="notifyPublic" id="notifyPublic" type="checkbox" class="focus:ring-emerald-500 h-5 w-5 text-emerald-600 border-gray-600 rounded bg-gray-700">
                                            </div>
                                            <div class="ml-3">
                                                <label for="notifyPublic" class="font-semibold text-gray-200">Show Alerts on Public Dashboard</label>
                                                <p class="text-gray-400 text-sm mt-1">Display alert notifications on the public-facing map</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-5">
                                        <h4 class="text-base font-semibold text-gray-200">Email Notifications</h4>
                                        
                                        <div class="flex items-center p-3 rounded-lg bg-gray-800/40">
                                            <div class="flex items-center h-5">
                                                <input wire:model="emailEnabled" id="emailEnabled" type="checkbox" class="focus:ring-emerald-500 h-5 w-5 text-emerald-600 border-gray-600 rounded bg-gray-700">
                                            </div>
                                            <div class="ml-3">
                                                <label for="emailEnabled" class="font-semibold text-gray-200">Enable Email Alerts</label>
                                                <p class="text-gray-400 text-sm mt-1">Send email notifications when air quality thresholds are exceeded</p>
                                            </div>
                                        </div>
                                        
                                        @if($emailEnabled)
                                            <div>
                                                <label for="emailAddress" class="form-label">Email Address</label>
                                                <input wire:model="emailAddress" type="email" id="emailAddress" class="form-input">
                                                @error('emailAddress') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-8">
                                    <button type="submit" class="btn-gradient text-center py-3 px-6 rounded-xl text-white font-semibold shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                        Save Alert Settings
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- AQI Scale Reference Section -->
                    <div class="glass-card rounded-2xl shadow-2xl overflow-hidden mb-8">
                        <div class="px-6 py-4 border-b border-white/10">
                            <div class="flex items-center">
                                <div class="bg-purple-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">AQI Scale Reference</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-700/50">
                                    <thead class="bg-gray-800/50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">AQI Range</th>
                                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Category</th>
                                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Health Implications</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-700/50">
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 rounded-full bg-green-600 mr-2"></div>
                                                    <span class="text-sm font-medium text-gray-200">0-50</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-400">Good</td>
                                            <td class="px-6 py-4 text-sm text-gray-300">Air quality is considered satisfactory, and air pollution poses little or no risk.</td>
                                        </tr>
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 rounded-full bg-yellow-400 mr-2"></div>
                                                    <span class="text-sm font-medium text-gray-200">51-100</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-yellow-400">Moderate</td>
                                            <td class="px-6 py-4 text-sm text-gray-300">Air quality is acceptable; however, for some pollutants there may be a moderate health concern for a very small number of people.</td>
                                        </tr>
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 rounded-full bg-orange-400 mr-2"></div>
                                                    <span class="text-sm font-medium text-gray-200">101-150</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-orange-400">Unhealthy for Sensitive Groups</td>
                                            <td class="px-6 py-4 text-sm text-gray-300">Members of sensitive groups may experience health effects. The general public is not likely to be affected.</td>
                                        </tr>
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 rounded-full bg-red-500 mr-2"></div>
                                                    <span class="text-sm font-medium text-gray-200">151-200</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-400">Unhealthy</td>
                                            <td class="px-6 py-4 text-sm text-gray-300">Everyone may begin to experience health effects; members of sensitive groups may experience more serious health effects.</td>
                                        </tr>
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 rounded-full bg-purple-600 mr-2"></div>
                                                    <span class="text-sm font-medium text-gray-200">201-300</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-purple-400">Very Unhealthy</td>
                                            <td class="px-6 py-4 text-sm text-gray-300">Health warnings of emergency conditions. The entire population is more likely to be affected.</td>
                                        </tr>
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-4 h-4 rounded-full bg-gray-700 mr-2"></div>
                                                    <span class="text-sm font-medium text-gray-200">301-500</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-300">Hazardous</td>
                                            <td class="px-6 py-4 text-sm text-gray-300">Health alert: everyone may experience more serious health effects.</td>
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

    <!-- Background Map Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map centered on Colombo
            var map = L.map('background-map', {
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
        /* Glass Card Effect */
        .glass-card {
            background: rgba(17, 24, 39, 0.7);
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
</div>
