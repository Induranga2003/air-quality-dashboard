<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <!-- Dashboard Content -->
                <h3 class="text-lg font-medium leading-6 text-gray-900">Welcome to the Air Quality Dashboard</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Here you can monitor the air quality and manage the system.
                </p>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Card 1 - Air Quality Data -->
                    <div class="bg-blue-100 p-4 rounded-lg shadow-md">
                        <h4 class="text-xl font-bold text-gray-800">Current Air Quality</h4>
                        <p class="text-gray-700">Monitor the real-time air quality data for the Colombo Metropolitan Area.</p>
                        <!-- Link to the map page or another relevant page -->
                        <a href="{{ url('/map') }}" class="text-blue-600 hover:text-blue-800 mt-3 inline-block">View on Map</a>
                    </div>

                    <!-- Card 2 - Data Simulation -->
                    <div class="bg-yellow-100 p-4 rounded-lg shadow-md">
                        <h4 class="text-xl font-bold text-gray-800">Data Simulation</h4>
                        <p class="text-gray-700">Start or stop data simulation for testing purposes.</p>
                        <!-- Link to manage data simulation page -->
                        <a href="{{ route('admin.sensors') }}" class="text-blue-600 hover:text-blue-800 mt-3 inline-block">Manage Simulation</a>
                    </div>

                    <!-- Card 3 - User Management -->
                    <div class="bg-green-100 p-4 rounded-lg shadow-md">
                        <h4 class="text-xl font-bold text-gray-800">User Management</h4>
                        <p class="text-gray-700">Manage users and assign roles within the system.</p>
                        <!-- Link to user management page -->
                        <a href="{{ route('admin.users') }}" class="text-blue-600 hover:text-blue-800 mt-3 inline-block">Manage Users</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
