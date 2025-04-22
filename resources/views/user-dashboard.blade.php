<x-app-layout>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .glass-card {
        /* background: rgba(255, 255, 255, 0.08); */
        background: rgba(255, 255, 255, 0.15);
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
    .feature-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(74, 222, 128, 0.1);
        margin-bottom: 0.75rem;
    }
    .action-btn {
        background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
        transition: all 0.3s ease;
    }
    .action-btn:hover {
        background: linear-gradient(135deg, #059669 0%, #0891b2 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
    }
    .title-gradient {
        background: linear-gradient(to right, #10b981, #06b6d4);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    /* Map Preview Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1000;
        background-color: rgba(0, 0, 0, 0.7);
        overflow: auto;
    }
    
    .modal-content {
        position: relative;
        background: rgba(17, 24, 39, 0.95);
        margin: 5% auto;
        padding: 25px;
        width: 90%;
        max-width: 800px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        animation: modalFadeIn 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }
    
    .close-modal {
        position: absolute;
        top: 15px;
        right: 20px;
        color: #ffffff;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.2s ease;
        z-index: 10;
    }
    
    .close-modal:hover {
        color: #10b981;
    }
    
    .preview-map-container {
        width: 100%;
        height: 400px;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    
    .sensor-details {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
    }
    
    .sensor-detail-item {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 12px;
        display: flex;
        flex-direction: column;
    }
    
    .sensor-label {
        font-size: 0.8rem;
        color: #a1a1aa;
        margin-bottom: 4px;
    }
    
    .sensor-value {
        font-size: 1.1rem;
        color: white;
        font-weight: 600;
    }
    
    .air-quality-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 5px;
    }
    
    .air-quality-good {
        background-color: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }
    
    .air-quality-moderate {
        background-color: rgba(245, 158, 11, 0.2);
        color: #fbbf24;
    }
    
    .air-quality-poor {
        background-color: rgba(239, 68, 68, 0.2);
        color: #f87171;
    }
    
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Chart styles */
    .chart-container {
        width: 100%;
        height: 300px;
        margin-bottom: 20px;
    }
    
    .time-period-selector {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
    }
    
    .time-period-btn {
        padding: 6px 14px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.08);
        color: #d1d5db;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .time-period-btn:hover {
        background: rgba(255, 255, 255, 0.15);
    }
    
    .time-period-btn.active {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }
    
    .sensor-selector {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .sensor-button {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        padding: 8px 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        display: flex;
        align-items: center;
    }
    
    .sensor-button:hover {
        background: rgba(255, 255, 255, 0.15);
    }
    
    .sensor-button.active {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.1);
    }
    
    .sensor-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 8px;
    }
    
    .sensor-info {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    
    .chart-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        font-size: 0.875rem;
    }
    
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        margin-right: 6px;
    }
</style>

<!-- Map Background Container -->
<div class="relative min-h-screen text-white bg-gray-900">
    <!-- Map -->
    <div id="map" class="fixed inset-0 z-0"></div>
    
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 to-emerald-900/30 z-10"></div>
    
    <!-- Content Container -->
    <div class="relative z-20">
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Welcome Message and User Info -->
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent">Welcome, {{ Auth::user()->name }}</h1>
                    <p class="text-gray-300 mt-2">Your personal air quality dashboard</p>
                </div>

                <!-- User Stats/Info Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <!-- Current Air Quality Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-gray-700/50">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Current Air Quality
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            Good
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nearby Sensors Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-gray-700/50">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Nearby Sensors
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            5
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Air Quality Trend Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-gray-700/50">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        24h Trend
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            Improving
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alerts Card -->
                    <div class="glass-card rounded-lg overflow-hidden shadow-lg border border-gray-700/50">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-emerald-500/10 rounded-md p-3">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dt class="text-sm font-medium text-gray-300 truncate">
                                        Active Alerts
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-white">
                                            0
                                        </div>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Air Quality Map Card -->
                    <div class="glass-card rounded-xl shadow-md overflow-hidden border border-gray-700/50">
                        <div class="p-5">
                            <div class="flex items-center mb-4">
                                <div class="bg-emerald-500/10 p-3 rounded-full">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                    </svg>
                                </div>
                                <h3 class="ml-3 text-lg font-semibold text-white">Air Quality Map</h3>
                            </div>
                            <p class="text-gray-300 mb-4">View real-time air quality across Colombo.</p>
                            <div id="mapPreviewTrigger" class="bg-gray-800/50 rounded-lg h-32 flex items-center justify-center mb-4 cursor-pointer hover:bg-gray-700/50 transition-all duration-300">
                                <span class="text-gray-400">Map Preview</span>
                            </div>
                            <a href="{{ route('map') }}" class="block w-full py-3 px-4 text-center btn-gradient rounded-xl font-bold text-white shadow-lg transition-all">
                                Explore Map
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 inline" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Personal Data Card -->
                    <div class="glass-card rounded-xl shadow-md overflow-hidden border border-gray-700/50">
                        <div class="p-5">
                            <div class="flex items-center mb-4">
                                <div class="bg-emerald-500/10 p-3 rounded-full">
                                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="ml-3 text-lg font-semibold text-white">Your Profile</h3>
                            </div>
                            <p class="text-gray-300 mb-4">Manage your personal settings and preferences.</p>
                            
                            <ul class="space-y-3 mb-4">
                                <li class="flex justify-between items-center p-3 rounded-lg bg-gray-800/50">
                                    <span class="text-gray-300">Email</span>
                                    <span class="text-gray-400">{{ Auth::user()->email }}</span>
                                </li>
                                <li class="flex justify-between items-center p-3 rounded-lg bg-gray-800/50">
                                    <span class="text-gray-300">Joined</span>
                                    <span class="text-gray-400">{{ Auth::user()->created_at->format('M d, Y') }}</span>
                                </li>
                                <li class="flex justify-between items-center p-3 rounded-lg bg-gray-800/50">
                                    <span class="text-gray-300">Notification Settings</span>
                                    <span class="text-gray-400">Enabled</span>
                                </li>
                            </ul>
                            
                            <a href="{{ route('profile.show') }}" class="block w-full py-3 px-4 text-center btn-gradient rounded-xl font-bold text-white shadow-lg transition-all">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="glass-card rounded-xl shadow-xl overflow-hidden border border-gray-700/50 mb-8">
                    <div class="p-6">
                        <span class="inline-block px-4 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-medium mb-2">FEATURES</span>
                        <h3 class="text-lg font-medium leading-6 text-white mb-4">Air Quality Features</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                            <!-- Historical Data Feature -->
                            <div class="glass-card rounded-xl shadow-md overflow-hidden border border-gray-700/50 hover:border-emerald-400/30 transition-all duration-300">
                                <div class="p-5">
                                    <div class="flex items-center mb-4">
                                        <div class="feature-icon">
                                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-3 text-lg font-semibold text-white">Historical Data</h4>
                                    </div>
                                    <p class="text-gray-300 mb-4">Access and visualize historical air quality data.</p>
                                    <a href="#" id="viewHistoryBtn" class="block w-full px-3 py-2 text-sm bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 text-center rounded-md transition-all duration-200">
                                        View History
                                    </a>
                                </div>
                            </div>

                            <!-- Custom Alerts Feature -->
                            <div class="glass-card rounded-xl shadow-md overflow-hidden border border-gray-700/50 hover:border-emerald-400/30 transition-all duration-300">
                                <div class="p-5">
                                    <div class="flex items-center mb-4">
                                        <div class="feature-icon">
                                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-3 text-lg font-semibold text-white">Custom Alerts</h4>
                                    </div>
                                    <p class="text-gray-300 mb-4">Set up personal alerts for your locations of interest.</p>
                                    <a href="#" class="block w-full px-3 py-2 text-sm bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 text-center rounded-md transition-all duration-200">
                                        Manage Alerts
                                    </a>
                                </div>
                            </div>

                            <!-- Health Recommendations Feature -->
                            <div class="glass-card rounded-xl shadow-md overflow-hidden border border-gray-700/50 hover:border-emerald-400/30 transition-all duration-300">
                                <div class="p-5">
                                    <div class="flex items-center mb-4">
                                        <div class="feature-icon">
                                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                        </div>
                                        <h4 class="ml-3 text-lg font-semibold text-white">Health Insights</h4>
                                    </div>
                                    <p class="text-gray-300 mb-4">Get personalized health recommendations based on air quality.</p>
                                    <a href="#" class="block w-full px-3 py-2 text-sm bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 text-center rounded-md transition-all duration-200">
                                        View Insights
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Card -->
                <div class="glass-card rounded-xl shadow-md overflow-hidden border border-gray-700/50 mb-8">
                    <div class="p-5">
                        <div class="flex items-center mb-4">
                            <div class="bg-emerald-500/10 p-3 rounded-full">
                                <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold text-white">Recent Activity</h3>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="glass-card p-4 rounded-lg border border-gray-700/50">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-white">Checked air quality near home</p>
                                        <p class="text-xs text-gray-400 mt-1">Today, 1:23 PM</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="glass-card p-4 rounded-lg border border-gray-700/50">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-white">Updated profile information</p>
                                        <p class="text-xs text-gray-400 mt-1">Yesterday, 4:30 PM</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="glass-card p-4 rounded-lg border border-gray-700/50">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-white">Created new alert for work location</p>
                                        <p class="text-xs text-gray-400 mt-1">3 days ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="w-full text-center p-4 z-10 mb-6">
                    <p class="text-sm text-gray-400/80">&copy; 2025 Colombo Air Quality Monitoring. All rights reserved.</p>
                </footer>
            </div>
        </div>
    </div>
</div>

<!-- Map Preview Modal -->
<div id="mapPreviewModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h2 class="text-2xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent mb-4">Air Quality Map</h2>
        
        <div id="previewMapContainer" class="preview-map-container"></div>
        
        <div class="mb-5">
            <h3 class="text-white text-lg font-semibold mb-3">Current Air Quality</h3>
            <div class="sensor-details">
                <div class="sensor-detail-item">
                    <span class="sensor-label">Location</span>
                    <span class="sensor-value">Colombo Central</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">AQI</span>
                    <span class="sensor-value">42</span>
                    <span class="air-quality-badge air-quality-good">Good</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">PM2.5</span>
                    <span class="sensor-value">12 μg/m³</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">PM10</span>
                    <span class="sensor-value">25 μg/m³</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">Ozone</span>
                    <span class="sensor-value">38 ppb</span>
                </div>
                <div class="sensor-detail-item">
                    <span class="sensor-label">NO₂</span>
                    <span class="sensor-value">15 ppb</span>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-white text-lg font-semibold mb-3">Nearby Sensors</h3>
            <div class="space-y-3">
                <div class="glass-card p-3 flex items-center justify-between">
                    <div>
                        <p class="text-white font-medium">Colombo Port</p>
                        <p class="text-gray-400 text-sm">2.5km away</p>
                    </div>
                    <div class="text-right">
                        <span class="air-quality-badge air-quality-moderate">Moderate</span>
                        <p class="text-gray-300 text-sm mt-1">AQI: 68</p>
                    </div>
                </div>
                <div class="glass-card p-3 flex items-center justify-between">
                    <div>
                        <p class="text-white font-medium">Pettah</p>
                        <p class="text-gray-400 text-sm">1.8km away</p>
                    </div>
                    <div class="text-right">
                        <span class="air-quality-badge air-quality-moderate">Moderate</span>
                        <p class="text-gray-300 text-sm mt-1">AQI: 72</p>
                    </div>
                </div>
                <div class="glass-card p-3 flex items-center justify-between">
                    <div>
                        <p class="text-white font-medium">Cinnamon Gardens</p>
                        <p class="text-gray-400 text-sm">3.2km away</p>
                    </div>
                    <div class="text-right">
                        <span class="air-quality-badge air-quality-good">Good</span>
                        <p class="text-gray-300 text-sm mt-1">AQI: 38</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Historical Data Modal -->
<div id="historyModal" class="modal">
    <div class="modal-content">
        <span class="close-modal close-history">&times;</span>
        <h2 class="text-2xl font-bold bg-gradient-to-r from-emerald-300 to-cyan-300 bg-clip-text text-transparent mb-4">Historical Air Quality Data</h2>
        
        <div class="sensor-selector" id="sensorSelector">
            <div class="text-gray-300 mb-2 w-full">Select a sensor location:</div>
            <!-- Sensor buttons will be dynamically generated -->
        </div>
        
        <div class="time-period-selector">
            <div class="time-period-btn active" data-period="day">Last 24 Hours</div>
            <div class="time-period-btn" data-period="week">Last Week</div>
            <div class="time-period-btn" data-period="month">Last Month</div>
        </div>
        
        <div class="chart-container">
            <canvas id="aqiChart"></canvas>
        </div>
        
        <div class="chart-legend">
            <div class="legend-item">
                <div class="legend-color" style="background-color: rgba(16, 185, 129, 0.7)"></div>
                <span>Air Quality Index (AQI)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background-color: rgba(6, 182, 212, 0.7)"></div>
                <span>PM2.5 (μg/m³)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background-color: rgba(124, 58, 237, 0.7)"></div>
                <span>PM10 (μg/m³)</span>
            </div>
        </div>
        
        <div class="mt-5">
            <h3 class="text-white text-lg font-semibold mb-3">Current Sensor Information</h3>
            <div class="glass-card p-4">
                <div id="sensorInfo">
                    <p class="text-gray-300 text-center">Please select a sensor to view its details</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize the map
    var map = L.map('map', {
        zoomControl: false,
        attributionControl: false
    }).setView([6.9271, 79.8612], 12); // Centered on Colombo

    // Add tile layer (dark map style)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://carto.com/">CARTO</a> contributors',
        subdomains: 'abcd',
        maxZoom: 18,
    }).addTo(map);
    
    // Add a subtle animated circle over Colombo
    var pulseMarker = L.circle([6.9271, 79.8612], {
        color: '#10b981',
        fillColor: '#10b981',
        fillOpacity: 0.3,
        radius: 2000
    }).addTo(map);
    
    // Create pulsing effect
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

    // Modal Functionality
    var modal = document.getElementById("mapPreviewModal");
    var trigger = document.getElementById("mapPreviewTrigger");
    var closeBtn = document.getElementsByClassName("close-modal")[0];
    var previewMapContainer = document.getElementById("previewMapContainer");
    var previewMap = null;

    // Open modal when clicking the map preview
    trigger.onclick = function() {
        modal.style.display = "block";
        
        // Initialize preview map if not already initialized
        if (!previewMap) {
            setTimeout(function() {
                previewMap = L.map('previewMapContainer', {
                    zoomControl: true,
                    attributionControl: false
                }).setView([6.9271, 79.8612], 13);
                
                L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                    subdomains: 'abcd',
                    maxZoom: 18,
                }).addTo(previewMap);
                
                // Add sensor markers to the preview map
                addSensorMarkers(previewMap);
            }, 100);
        }
    }

    // Close modal
    closeBtn.onclick = function() {
        modal.style.display = "none";
    }

    // Close when clicking outside the modal
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    
    // Add sensor markers to map
    function addSensorMarkers(targetMap) {
        // Sample sensor locations
        var sensors = [
            { lat: 6.9271, lng: 79.8612, name: "Colombo Central", aqi: 42, status: "good" },
            { lat: 6.9400, lng: 79.8500, name: "Colombo Port", aqi: 68, status: "moderate" },
            { lat: 6.9350, lng: 79.8580, name: "Pettah", aqi: 72, status: "moderate" },
            { lat: 6.9100, lng: 79.8630, name: "Cinnamon Gardens", aqi: 38, status: "good" },
            { lat: 6.9150, lng: 79.8750, name: "Bambalapitiya", aqi: 55, status: "moderate" }
        ];
        
        sensors.forEach(function(sensor) {
            // Determine marker color based on AQI
            var markerColor = sensor.status === "good" ? "#10b981" : 
                             (sensor.status === "moderate" ? "#f59e0b" : "#ef4444");
            
            // Create marker
            var marker = L.circleMarker([sensor.lat, sensor.lng], {
                radius: 8,
                fillColor: markerColor,
                color: "#ffffff",
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(targetMap);
            
            // Add popup with sensor information
            marker.bindPopup(
                "<div class='p-2'>" +
                "<h3 class='font-bold text-lg'>" + sensor.name + "</h3>" +
                "<p class='text-sm mt-1'>AQI: <span class='font-semibold'>" + sensor.aqi + "</span></p>" +
                "<p class='text-sm'>Status: <span class='font-semibold capitalize'>" + sensor.status + "</span></p>" +
                "</div>"
            );
        });
    }

    // Historical Data Modal Functionality
    var historyModal = document.getElementById("historyModal");
    var historyBtn = document.getElementById("viewHistoryBtn");
    var closeHistoryBtn = document.getElementsByClassName("close-history")[0];
    var sensorSelector = document.getElementById("sensorSelector");
    var chart = null;
    var selectedSensor = null;
    var selectedPeriod = 'day';
    
    // Sample sensor locations (same as in the map preview)
    var sensors = [
        { id: 1, lat: 6.9271, lng: 79.8612, name: "Colombo Central", aqi: 42, status: "good" },
        { id: 2, lat: 6.9400, lng: 79.8500, name: "Colombo Port", aqi: 68, status: "moderate" },
        { id: 3, lat: 6.9350, lng: 79.8580, name: "Pettah", aqi: 72, status: "moderate" },
        { id: 4, lat: 6.9100, lng: 79.8630, name: "Cinnamon Gardens", aqi: 38, status: "good" },
        { id: 5, lat: 6.9150, lng: 79.8750, name: "Bambalapitiya", aqi: 55, status: "moderate" }
    ];
    
    // Generate sensor buttons
    sensors.forEach(function(sensor) {
        var dotColor = sensor.status === "good" ? "#10b981" : 
                      (sensor.status === "moderate" ? "#f59e0b" : "#ef4444");
                      
        var sensorButton = document.createElement('div');
        sensorButton.className = 'sensor-button';
        sensorButton.dataset.sensorId = sensor.id;
        sensorButton.innerHTML = `
            <div class="sensor-dot" style="background-color: ${dotColor}"></div>
            <div class="sensor-info">
                <span class="text-white">${sensor.name}</span>
                <span class="text-xs text-gray-400">AQI: ${sensor.aqi}</span>
            </div>
        `;
        
        sensorButton.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.sensor-button').forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Update selected sensor
            selectedSensor = sensor;
            
            // Update chart and sensor info
            updateChartData();
            updateSensorInfo();
        });
        
        sensorSelector.appendChild(sensorButton);
    });
    
    // Open modal when clicking view history button
    historyBtn.onclick = function() {
        historyModal.style.display = "block";
        
        // Set default selected sensor if none is selected
        if (!selectedSensor) {
            selectedSensor = sensors[0];
            document.querySelector(`.sensor-button[data-sensor-id="${selectedSensor.id}"]`).classList.add('active');
            updateSensorInfo();
        }
        
        // Initialize chart if not already done
        if (!chart) {
            initChart();
        } else {
            updateChartData();
        }
    }
    
    // Close modal
    closeHistoryBtn.onclick = function() {
        historyModal.style.display = "none";
    }
    
    // Close when clicking outside the modal
    window.onclick = function(event) {
        if (event.target == historyModal) {
            historyModal.style.display = "none";
        } else if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    
    // Time period selection
    document.querySelectorAll('.time-period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all period buttons
            document.querySelectorAll('.time-period-btn').forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Update selected period
            selectedPeriod = this.dataset.period;
            
            // Update chart data
            updateChartData();
        });
    });
    
    // Initialize Chart
    function initChart() {
        var ctx = document.getElementById('aqiChart').getContext('2d');
        
        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'AQI',
                        data: [],
                        borderColor: 'rgba(16, 185, 129, 0.7)',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'PM2.5',
                        data: [],
                        borderColor: 'rgba(6, 182, 212, 0.7)',
                        backgroundColor: 'rgba(6, 182, 212, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'PM10',
                        data: [],
                        borderColor: 'rgba(124, 58, 237, 0.7)',
                        backgroundColor: 'rgba(124, 58, 237, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#d1d5db',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        padding: 10,
                        bodyFont: {
                            size: 12
                        },
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#9ca3af'
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#9ca3af'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
        
        updateChartData();
    }
    
    // Update Chart Data based on selected sensor and time period
    function updateChartData() {
        if (!chart || !selectedSensor) return;
        
        // Generate labels and data based on selected time period
        var labels = [];
        var aqiData = [];
        var pm25Data = [];
        var pm10Data = [];
        
        var now = new Date();
        var dataPoints = 0;
        var labelFormat = '';
        
        switch(selectedPeriod) {
            case 'day':
                dataPoints = 24;
                labelFormat = 'hour';
                break;
            case 'week':
                dataPoints = 7;
                labelFormat = 'day';
                break;
            case 'month':
                dataPoints = 30;
                labelFormat = 'day';
                break;
        }
        
        // Generate sample data for demonstration
        for (var i = 0; i < dataPoints; i++) {
            var date = new Date();
            var value;
            
            if (labelFormat === 'hour') {
                date.setHours(now.getHours() - (dataPoints - i - 1));
                value = date.getHours() + ':00';
            } else {
                date.setDate(now.getDate() - (dataPoints - i - 1));
                value = date.getDate() + '/' + (date.getMonth() + 1);
            }
            
            labels.push(value);
            
            // Generate random but realistic looking data
            // Base the values on the sensor's current AQI but add some variation
            var baseAqi = selectedSensor.aqi;
            
            // Time of day pattern - higher AQI during rush hours (morning and evening)
            var timePattern = 0;
            if (labelFormat === 'hour') {
                var hour = date.getHours();
                if ((hour >= 7 && hour <= 9) || (hour >= 16 && hour <= 19)) {
                    timePattern = 15;  // Rush hour
                } else if (hour >= 22 || hour <= 5) {
                    timePattern = -10;  // Night time, cleaner air
                }
            }
            
            // Add some random variation
            var aqiVariation = Math.floor(Math.random() * 20) - 10 + timePattern;
            var pm25Variation = Math.floor(Math.random() * 10) - 5 + timePattern/2;
            var pm10Variation = Math.floor(Math.random() * 15) - 7 + timePattern;
            
            aqiData.push(Math.max(10, baseAqi + aqiVariation));
            pm25Data.push(Math.max(5, Math.floor(baseAqi/3) + pm25Variation));
            pm10Data.push(Math.max(10, Math.floor(baseAqi/1.5) + pm10Variation));
        }
        
        // Update chart data
        chart.data.labels = labels;
        chart.data.datasets[0].data = aqiData;
        chart.data.datasets[1].data = pm25Data;
        chart.data.datasets[2].data = pm10Data;
        
        chart.update();
    }
    
    // Update sensor information display
    function updateSensorInfo() {
        if (!selectedSensor) return;
        
        var sensorInfo = document.getElementById("sensorInfo");
        var statusClass = selectedSensor.status === "good" ? "air-quality-good" : 
                         (selectedSensor.status === "moderate" ? "air-quality-moderate" : "air-quality-poor");
        
        sensorInfo.innerHTML = `
            <div class="flex justify-between mb-3">
                <div>
                    <h4 class="text-white font-semibold text-lg">${selectedSensor.name}</h4>
                    <p class="text-gray-400 text-sm">Location ID: SENS-${selectedSensor.id.toString().padStart(3, '0')}</p>
                </div>
                <span class="air-quality-badge ${statusClass} self-start">
                    ${selectedSensor.status.charAt(0).toUpperCase() + selectedSensor.status.slice(1)}
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                <div>
                    <p class="text-gray-400 text-sm">Current AQI</p>
                    <p class="text-white text-xl font-semibold">${selectedSensor.aqi}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">PM2.5</p>
                    <p class="text-white text-lg">${Math.floor(selectedSensor.aqi/3)} μg/m³</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">PM10</p>
                    <p class="text-white text-lg">${Math.floor(selectedSensor.aqi/1.5)} μg/m³</p>
                </div>
            </div>
            
            <div>
                <p class="text-gray-400 text-sm">Last Updated</p>
                <p class="text-white">${new Date().toLocaleString()}</p>
            </div>
        `;
    }
</script>
</x-app-layout> 