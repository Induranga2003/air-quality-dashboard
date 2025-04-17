<div>
    <!-- AQI Threshold Configuration Section -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">AQI Alert Thresholds</h3>
        </div>
        
        <!-- Success Messages -->
        @if (session()->has('threshold_message'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 mx-6 mt-4">
                <p>{{ session('threshold_message') }}</p>
            </div>
        @endif
        
        <div class="p-6">
            <p class="text-sm text-gray-600 mb-6">
                Define the AQI threshold values for each air quality category. 
                These thresholds determine when alerts are triggered based on air quality readings.
            </p>
            
            <form wire:submit.prevent="saveThresholds">
                <div class="space-y-4">
                    <!-- AQI Threshold Slider: Moderate -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="moderate" class="flex items-center text-sm font-medium text-gray-700">
                                <div class="w-4 h-4 rounded-full bg-yellow-400 mr-2"></div>
                                Moderate
                            </label>
                            <span class="text-sm text-gray-500">{{ $thresholds['moderate'] }}</span>
                        </div>
                        <input 
                            id="moderate" 
                            type="range" 
                            min="1" 
                            max="100" 
                            wire:model="thresholds.moderate" 
                            class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer mt-2"
                            style="background: linear-gradient(to right, #10b981 0%, #10b981 {{ $thresholds['moderate'] }}%, #fcd34d {{ $thresholds['moderate'] }}%, #fcd34d 100%);"
                        >
                        @error('thresholds.moderate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- AQI Threshold Slider: Unhealthy for Sensitive Groups -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="unhealthy_sensitive" class="flex items-center text-sm font-medium text-gray-700">
                                <div class="w-4 h-4 rounded-full bg-orange-400 mr-2"></div>
                                Unhealthy for Sensitive Groups
                            </label>
                            <span class="text-sm text-gray-500">{{ $thresholds['unhealthy_sensitive'] }}</span>
                        </div>
                        <input 
                            id="unhealthy_sensitive" 
                            type="range" 
                            min="51" 
                            max="150" 
                            wire:model="thresholds.unhealthy_sensitive" 
                            class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer mt-2"
                            style="background: linear-gradient(to right, #fcd34d 0%, #fcd34d {{ (($thresholds['unhealthy_sensitive'] - 51) / 99) * 100 }}%, #f97316 {{ (($thresholds['unhealthy_sensitive'] - 51) / 99) * 100 }}%, #f97316 100%);"
                        >
                        @error('thresholds.unhealthy_sensitive') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- AQI Threshold Slider: Unhealthy -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="unhealthy" class="flex items-center text-sm font-medium text-gray-700">
                                <div class="w-4 h-4 rounded-full bg-red-500 mr-2"></div>
                                Unhealthy
                            </label>
                            <span class="text-sm text-gray-500">{{ $thresholds['unhealthy'] }}</span>
                        </div>
                        <input 
                            id="unhealthy" 
                            type="range" 
                            min="101" 
                            max="200" 
                            wire:model="thresholds.unhealthy" 
                            class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer mt-2"
                            style="background: linear-gradient(to right, #f97316 0%, #f97316 {{ (($thresholds['unhealthy'] - 101) / 99) * 100 }}%, #ef4444 {{ (($thresholds['unhealthy'] - 101) / 99) * 100 }}%, #ef4444 100%);"
                        >
                        @error('thresholds.unhealthy') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- AQI Threshold Slider: Very Unhealthy -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="very_unhealthy" class="flex items-center text-sm font-medium text-gray-700">
                                <div class="w-4 h-4 rounded-full bg-purple-600 mr-2"></div>
                                Very Unhealthy
                            </label>
                            <span class="text-sm text-gray-500">{{ $thresholds['very_unhealthy'] }}</span>
                        </div>
                        <input 
                            id="very_unhealthy" 
                            type="range" 
                            min="151" 
                            max="300" 
                            wire:model="thresholds.very_unhealthy" 
                            class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer mt-2"
                            style="background: linear-gradient(to right, #ef4444 0%, #ef4444 {{ (($thresholds['very_unhealthy'] - 151) / 149) * 100 }}%, #9333ea {{ (($thresholds['very_unhealthy'] - 151) / 149) * 100 }}%, #9333ea 100%);"
                        >
                        @error('thresholds.very_unhealthy') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- AQI Threshold Slider: Hazardous -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="hazardous" class="flex items-center text-sm font-medium text-gray-700">
                                <div class="w-4 h-4 rounded-full bg-gray-800 mr-2"></div>
                                Hazardous
                            </label>
                            <span class="text-sm text-gray-500">{{ $thresholds['hazardous'] }}</span>
                        </div>
                        <input 
                            id="hazardous" 
                            type="range" 
                            min="201" 
                            max="500" 
                            wire:model="thresholds.hazardous" 
                            class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer mt-2"
                            style="background: linear-gradient(to right, #9333ea 0%, #9333ea {{ (($thresholds['hazardous'] - 201) / 299) * 100 }}%, #1f2937 {{ (($thresholds['hazardous'] - 201) / 299) * 100 }}%, #1f2937 100%);"
                        >
                        @error('thresholds.hazardous') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Thresholds
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Alert Settings Section -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Alert Settings</h3>
        </div>
        
        <!-- Success Messages -->
        @if (session()->has('settings_message'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 mx-6 mt-4">
                <p>{{ session('settings_message') }}</p>
            </div>
        @endif
        
        <div class="p-6">
            <form wire:submit.prevent="saveAlertSettings">
                <div class="space-y-6">
                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700">Alert Activation</h4>
                        
                        <div class="flex items-center">
                            <div class="flex items-center h-5">
                                <input wire:model="alertEnabled" id="alertEnabled" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="alertEnabled" class="font-medium text-gray-700">Enable Alerts</label>
                                <p class="text-gray-500">Turn on/off all air quality alerts</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="flex items-center h-5">
                                <input wire:model="notifyPublic" id="notifyPublic" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="notifyPublic" class="font-medium text-gray-700">Show Alerts on Public Dashboard</label>
                                <p class="text-gray-500">Display alert notifications on the public-facing map</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700">Email Notifications</h4>
                        
                        <div class="flex items-center">
                            <div class="flex items-center h-5">
                                <input wire:model="emailEnabled" id="emailEnabled" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="emailEnabled" class="font-medium text-gray-700">Enable Email Alerts</label>
                                <p class="text-gray-500">Send email notifications when air quality thresholds are exceeded</p>
                            </div>
                        </div>
                        
                        @if($emailEnabled)
                            <div>
                                <label for="emailAddress" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input wire:model="emailAddress" type="email" id="emailAddress" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                @error('emailAddress') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Alert Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- AQI Scale Reference Section -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">AQI Scale Reference</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AQI Range</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Health Implications</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-green-600 mr-2"></div>
                                    <span class="text-sm text-gray-900">0-50</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Good</td>
                            <td class="px-6 py-4 text-sm text-gray-500">Air quality is considered satisfactory, and air pollution poses little or no risk.</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-yellow-400 mr-2"></div>
                                    <span class="text-sm text-gray-900">51-100</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Moderate</td>
                            <td class="px-6 py-4 text-sm text-gray-500">Air quality is acceptable; however, for some pollutants there may be a moderate health concern for a very small number of people.</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-orange-400 mr-2"></div>
                                    <span class="text-sm text-gray-900">101-150</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Unhealthy for Sensitive Groups</td>
                            <td class="px-6 py-4 text-sm text-gray-500">Members of sensitive groups may experience health effects. The general public is not likely to be affected.</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-red-500 mr-2"></div>
                                    <span class="text-sm text-gray-900">151-200</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Unhealthy</td>
                            <td class="px-6 py-4 text-sm text-gray-500">Everyone may begin to experience health effects; members of sensitive groups may experience more serious health effects.</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-purple-600 mr-2"></div>
                                    <span class="text-sm text-gray-900">201-300</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Very Unhealthy</td>
                            <td class="px-6 py-4 text-sm text-gray-500">Health warnings of emergency conditions. The entire population is more likely to be affected.</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-gray-800 mr-2"></div>
                                    <span class="text-sm text-gray-900">301-500</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Hazardous</td>
                            <td class="px-6 py-4 text-sm text-gray-500">Health alert: everyone may experience more serious health effects.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
