<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<body>
    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Admin Dashboard') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('debug'))
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">Debug: {{ session('debug') }}</span>
                    </div>
                @endif

                <!-- Display current user role -->
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">User Role: {{ Auth::user()->role }}</span>
                </div>

                @if (Auth::user()->role === 'admin')
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Admin Statistics -->
                                <div class="bg-blue-50 p-6 rounded-lg">
                                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Total Users</h3>
                                    <p class="text-3xl font-bold text-blue-600">{{ \App\Models\User::count() }}</p>
                                </div>

                                <div class="bg-green-50 p-6 rounded-lg">
                                    <h3 class="text-lg font-semibold text-green-800 mb-2">Active Sensors</h3>
                                    <p class="text-3xl font-bold text-green-600">{{ \App\Models\Sensor::where('status', 'active')->count() }}</p>
                                </div>

                                <div class="bg-purple-50 p-6 rounded-lg">
                                    <h3 class="text-lg font-semibold text-purple-800 mb-2">Total Alerts</h3>
                                    <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Alert::count() }}</p>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="mt-8">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <a href="{{ route('admin.sensors') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow">
                                        <div class="flex items-center">
                                            <svg class="w-6 h-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                                            </svg>
                                            <span class="text-gray-700">Manage Sensors</span>
                                        </div>
                                    </a>

                                    <a href="{{ route('admin.users') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow">
                                        <div class="flex items-center">
                                            <svg class="w-6 h-6 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            </svg>
                                            <span class="text-gray-700">Manage Users</span>
                                        </div>
                                    </a>

                                    <a href="{{ route('admin.alerts') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow">
                                        <div class="flex items-center">
                                            <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span class="text-gray-700">Manage Alerts</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="text-center">
                                <h3 class="text-lg font-semibold text-red-600">Access Denied</h3>
                                <p class="mt-2">You do not have permission to access the admin dashboard.</p>
                                <a href="{{ route('dashboard') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                    Return to Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </x-app-layout>
</body>
</html>
