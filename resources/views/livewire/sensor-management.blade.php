<div>
    <!-- Map Background Container -->
    <div class="relative min-h-screen text-white">
        <!-- Map -->
        <div id="sensor-map" class="fixed inset-0 z-0 opacity-60"></div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900/90 to-blue-900/50 z-10"></div>
        
        <!-- Content Container -->
        <div class="relative z-20 pl-0 md:pl-64">
            <!-- Navigation Bar -->
            <div class="glass-card mx-6 mt-6 rounded-xl shadow-xl">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-300 to-cyan-300 bg-clip-text text-transparent">Sensor Management</h1>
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
                        <a href="{{ route('admin.sensors') }}" class="px-4 py-2 rounded-lg bg-gray-800/30 text-white font-medium border-b-2 border-cyan-400">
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
                    <!-- Success Message -->
                    @if (session()->has('message'))
                        <div class="mb-6 glass-card border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded-lg shadow-xl relative" role="alert">
                            <span class="block sm:inline font-bold">{{ session('message') }}</span>
                            <button wire:click="$set('message', null)" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                                <svg class="fill-current h-6 w-6 text-emerald-400" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                            </button>
                        </div>
                    @endif

                    <!-- Add/Edit Sensor Form -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-blue-500/20">
                        <div class="px-6 py-4 border-b border-gray-700/50">
                            <div class="flex items-center">
                                <div class="bg-blue-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">{{ $editMode ? 'Edit Sensor' : 'Add New Sensor' }}</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="name" class="form-label">Sensor Name</label>
                                        <input wire:model="name" type="text" id="name" class="form-input">
                                        @error('name') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="latitude" class="form-label">Latitude</label>
                                        <input wire:model="latitude" type="text" id="latitude" class="form-input">
                                        @error('latitude') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="longitude" class="form-label">Longitude</label>
                                        <input wire:model="longitude" type="text" id="longitude" class="form-input">
                                        @error('longitude') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <label for="active" class="flex items-center">
                                        <input wire:model="active" type="checkbox" id="active" class="rounded border-gray-700 bg-gray-800/50 text-blue-500 shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-400 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm font-semibold text-gray-200">Active Sensor</span>
                                    </label>
                                </div>

                                <div class="flex justify-between mt-8">
                                    <button type="button" wire:click="toggleMap" class="px-5 py-2.5 rounded-lg font-medium text-white bg-cyan-500/70 hover:bg-cyan-500/90 shadow-md transition-all">
                                        <svg class="inline-block mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Pick Location on Map
                                    </button>

                                    <div>
                                        @if ($editMode)
                                            <button type="button" wire:click="create" class="mr-2 px-5 py-2.5 rounded-lg font-medium text-gray-200 hover:text-white border border-gray-600 hover:border-gray-500 transition-all">
                                                Cancel
                                            </button>
                                        @endif
                                        <button type="submit" class="px-5 py-2.5 btn-gradient rounded-lg font-medium text-white shadow-md transition-all">
                                            {{ $editMode ? 'Update Sensor' : 'Create Sensor' }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Sensor Table -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-white/10">
                        <div class="px-6 py-4 border-b border-gray-700/50 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-emerald-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">Registered Sensors</h3>
                            </div>
                            
                            <!-- Search box -->
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input wire:model="searchQuery" type="text" class="form-input pl-10" placeholder="Search sensors...">
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-700/50">
                                <thead class="bg-gray-800/50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Name</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Location</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Last Updated</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-200 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-700/50">
                                    @forelse($sensors as $sensor)
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                                {{ $sensor->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">
                                                {{ $sensor->latitude }}, {{ $sensor->longitude }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($sensor->active)
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-500/30 text-green-200">Active</span>
                                                @else
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-500/30 text-red-200">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">
                                                {{ $sensor->updated_at->format('M d, Y H:i') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                                <button wire:click="edit({{ $sensor->id }})" class="inline-flex items-center px-3 py-1 border border-blue-400/30 rounded text-xs font-bold text-white bg-blue-500/40 hover:bg-blue-500/60 transition-all duration-200">
                                                    Edit
                                                </button>
                                                <button wire:click="toggleActive({{ $sensor->id }})" class="inline-flex items-center px-3 py-1 border rounded text-xs font-bold transition-all duration-200 {{ $sensor->active ? 'border-red-400/30 text-white bg-red-500/40 hover:bg-red-500/60' : 'border-emerald-400/30 text-white bg-emerald-500/40 hover:bg-emerald-500/60' }}">
                                                    {{ $sensor->active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-300 font-medium">
                                                No sensors found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="px-6 py-4 border-t border-gray-700/50">
                            <div class="text-gray-200">
                                {{ $sensors->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map for location selection -->
    @if ($showMap)
        <div class="fixed inset-0 bg-gray-900/80 flex items-center justify-center z-50">
            <div class="glass-card rounded-xl shadow-2xl max-w-4xl w-full mx-4 border border-blue-500/20">
                <div class="flex justify-between items-center p-4 border-b border-gray-700/50">
                    <h3 class="text-xl font-bold text-white">Select Sensor Location</h3>
                    <button wire:click="toggleMap" class="text-gray-300 hover:text-gray-100">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-4">
                    <div id="location-map" style="height: 450px;" class="rounded-lg overflow-hidden border border-gray-700/50"></div>
                    <div class="flex justify-end mt-6">
                        <button wire:click="toggleMap" class="mr-2 px-5 py-2.5 rounded-lg font-medium text-gray-200 hover:text-white border border-gray-600 hover:border-gray-500 transition-all">
                            Cancel
                        </button>
                        <button id="confirm-location" class="px-5 py-2.5 btn-gradient rounded-lg font-medium text-white shadow-md transition-all">
                            Confirm Location
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('livewire:load', function() {
                setTimeout(() => {
                    // Initialize map
                    const map = L.map('location-map').setView([{{ $tempLatitude ?? 6.9271 }}, {{ $tempLongitude ?? 79.8612 }}], 12);
                    
                    // Add dark tile layer
                    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                        attribution: '&copy; <a href="https://carto.com/">CARTO</a> contributors',
                        subdomains: 'abcd',
                        maxZoom: 18,
                    }).addTo(map);
                    
                    // Add marker for selected location
                    let marker = L.marker([{{ $tempLatitude ?? 6.9271 }}, {{ $tempLongitude ?? 79.8612 }}], {
                        draggable: true
                    }).addTo(map);
                    
                    // Update marker on map click
                    map.on('click', function(e) {
                        marker.setLatLng(e.latlng);
                    });
                    
                    // Confirm button handler
                    document.getElementById('confirm-location').addEventListener('click', function() {
                        const latlng = marker.getLatLng();
                        @this.mapLocationSelected(latlng.lat, latlng.lng);
                    });
                }, 100);
            });
        </script>
    @endif

    <!-- Background Map Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map centered on Colombo
            var map = L.map('sensor-map', {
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
