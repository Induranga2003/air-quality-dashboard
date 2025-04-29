<div>
    <!-- Map Background Container -->
    <div class="relative min-h-screen text-white">
        <!-- Map -->
        <div id="background-map" class="fixed inset-0 z-0 opacity-60"></div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900/90 to-emerald-900/50 z-10"></div>
        
        <!-- Content Container -->
        <div class="relative z-20 pl-0">
            <!-- Navigation Bar -->
            <div class="glass-card mx-6 mt-6 rounded-xl shadow-xl">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">User Management</h1>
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
                        <a href="{{ route('admin.users') }}" class="px-4 py-2 rounded-lg bg-gray-800/30 text-white font-medium border-b-2 border-cyan-400">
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

                    <!-- Error Message -->
                    @if (session()->has('error'))
                        <div class="mb-6 glass-card border border-red-500/30 text-red-300 px-4 py-3 rounded-lg shadow-xl relative" role="alert">
                            <span class="block sm:inline font-bold">{{ session('error') }}</span>
                            <button wire:click="$set('error', null)" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                                <svg class="fill-current h-6 w-6 text-red-400" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                            </button>
                        </div>
                    @endif

                    <!-- User Form -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-blue-500/20">
                        <div class="px-6 py-4 border-b border-gray-700/50">
                            <div class="flex items-center">
                                <div class="bg-blue-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">{{ $editMode ? 'Edit User' : 'Add New User' }}</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="form-label">Name</label>
                                        <input wire:model.defer="name" type="text" id="name" class="form-input">
                                        @error('name') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="email" class="form-label">Email</label>
                                        <input wire:model.defer="email" type="email" id="email" class="form-input">
                                        @error('email') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-5">
                                    <div>
                                        <label for="password" class="form-label">Password</label>
                                        <input wire:model.defer="password" type="password" id="password" class="form-input">
                                        @error('password') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                        @if($editMode)
                                            <p class="mt-1 text-xs text-gray-400">Leave blank to keep the current password.</p>
                                        @endif
                                    </div>
                                    
                                    <div>
                                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                                        <input wire:model.defer="password_confirmation" type="password" id="password_confirmation" class="form-input">
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <label for="role" class="form-label">Role</label>
                                    <select wire:model.defer="role" id="role" class="form-input">
                                        @foreach(App\Models\User::getAvailableRoles() as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('role') <span class="text-red-400 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                                </div>

                                <div class="mt-8 flex justify-end">
                                    @if ($editMode)
                                        <button type="button" wire:click="create" class="mr-2 px-5 py-2.5 rounded-lg font-medium text-gray-200 hover:text-white border border-gray-600 hover:border-gray-500 transition-all">
                                            Cancel
                                        </button>
                                    @endif
                                    <button type="submit" class="px-5 py-2.5 btn-gradient rounded-lg font-medium text-white shadow-md transition-all">
                                        {{ $editMode ? 'Update User' : 'Create User' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- User Table -->
                    <div class="glass-card rounded-xl shadow-xl overflow-hidden mb-8 border border-white/10">
                        <div class="px-6 py-4 border-b border-gray-700/50 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-emerald-500/20 p-3 rounded-full mr-3">
                                    <svg class="h-7 w-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">System Users</h3>
                            </div>
                            
                            <!-- Search box -->
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input wire:model="searchQuery" type="text" class="form-input pl-10" placeholder="Search users...">
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-700/50">
                                <thead class="bg-gray-800/50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Name</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Email</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Role</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-200 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-700/50">
                                    @forelse($users as $user)
                                        <tr class="hover:bg-gray-700/30">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                                {{ $user->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">
                                                {{ $user->email }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $user->isAdmin() ? 'bg-purple-500/30 text-purple-200' : 'bg-blue-500/30 text-blue-200' }}">
                                                    {{ $user->isAdmin() ? 'Admin' : 'User' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                                <button wire:click="edit({{ $user->id }})" class="inline-flex items-center px-3 py-1 border border-blue-400/30 rounded text-xs font-bold text-white bg-blue-500/40 hover:bg-blue-500/60 transition-all duration-200">
                                                    Edit
                                                </button>
                                                @if($user->id !== auth()->id())
                                                    <button wire:click="confirmUserDeletion({{ $user->id }})" class="inline-flex items-center px-3 py-1 border border-red-400/30 rounded text-xs font-bold text-white bg-red-500/40 hover:bg-red-500/60 transition-all duration-200">
                                                        Delete
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-300 font-medium">
                                                No users found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="px-6 py-4 border-t border-gray-700/50">
                            <div class="text-gray-200">
                                {{ $users->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if($confirmingUserDeletion)
        <div class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-900/80 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom glass-card rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-red-500/20">
                    <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-500/20 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-bold text-white" id="modal-title">Delete User</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-300">Are you sure you want to delete this user? This action cannot be undone.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-700/50">
                        <button wire:click="deleteUser" type="button" class="px-5 py-2.5 rounded-lg font-medium text-white bg-red-500/70 hover:bg-red-500/90 shadow-md transition-all">
                            Delete
                        </button>
                        <button wire:click="$set('confirmingUserDeletion', false)" type="button" class="mr-2 px-5 py-2.5 rounded-lg font-medium text-gray-200 hover:text-white border border-gray-600 hover:border-gray-500 transition-all">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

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
