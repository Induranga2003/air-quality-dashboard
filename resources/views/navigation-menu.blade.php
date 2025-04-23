<div>
<nav x-data="{ open: false }" class="fixed top-0 left-0 w-full glass-card shadow-lg z-20">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="transition duration-300 hover:opacity-80">
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">Colombo AirTracker</h1>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" class="text-gray-300 hover:text-white">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <x-nav-link href="{{ route('user.dashboard') }}" :active="request()->routeIs('user.dashboard')" class="text-gray-300 hover:text-white">
                        {{ __('User Dashboard') }}
                    </x-nav-link>
                    
                    <x-nav-link href="{{ route('map') }}" :active="request()->routeIs('map')" class="text-gray-300 hover:text-white">
                        {{ __('Air Quality Map') }}
                    </x-nav-link>

                    @if(Auth::check() && Auth::user()->isAdmin())
                        <x-nav-link href="{{ route('admin.sensors') }}" :active="request()->routeIs('admin.sensors')" class="text-gray-300 hover:text-white">
                            {{ __('Sensor Management') }}
                        </x-nav-link>
                        
                        <x-nav-link href="{{ route('admin.simulation') }}" :active="request()->routeIs('admin.simulation')" class="text-gray-300 hover:text-white">
                            {{ __('Data Simulation') }}
                        </x-nav-link>
                        
                        <x-nav-link href="{{ route('admin.alerts') }}" :active="request()->routeIs('admin.alerts')" class="text-gray-300 hover:text-white">
                            {{ __('Alert Settings') }}
                        </x-nav-link>
                        
                        <x-nav-link href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users')" class="text-gray-300 hover:text-white">
                            {{ __('User Management') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Teams Dropdown -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-300 hover:text-white focus:outline-none focus:bg-gray-700/50 active:bg-gray-700/50 transition ease-in-out duration-150">
                                        {{ Auth::user()->currentTeam->name }}

                                        <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>

                            <x-slot name="content">
                                <div class="w-60 glass-card text-white">
                                    <!-- Team Management -->
                                    <div class="block px-4 py-2 text-xs text-gray-300">
                                        {{ __('Manage Team') }}
                                    </div>

                                    <!-- Team Settings -->
                                    <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" class="text-gray-300 hover:bg-gray-700/50">
                                        {{ __('Team Settings') }}
                                    </x-dropdown-link>

                                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                        <x-dropdown-link href="{{ route('teams.create') }}" class="text-gray-300 hover:bg-gray-700/50">
                                            {{ __('Create New Team') }}
                                        </x-dropdown-link>
                                    @endcan

                                    <!-- Team Switcher -->
                                    @if (Auth::user()->allTeams()->count() > 1)
                                        <div class="border-t border-gray-600"></div>

                                        <div class="block px-4 py-2 text-xs text-gray-300">
                                            {{ __('Switch Teams') }}
                                        </div>

                                        @foreach (Auth::user()->allTeams() as $team)
                                            <x-switchable-team :team="$team" />
                                        @endforeach
                                    @endif
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endif

                <!-- Settings Dropdown -->
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-emerald-400 transition hover:opacity-80">
                                    <img class="size-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-300 hover:text-white focus:outline-none focus:bg-gray-700/50 active:bg-gray-700/50 transition ease-in-out duration-150">
                                        {{ Auth::user()->name }}

                                        <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="glass-card text-white">
                                <div class="block px-4 py-2 text-xs text-gray-300">
                                    {{ __('Manage Account') }}
                                </div>

                                <x-dropdown-link href="{{ route('profile.show') }}" class="text-gray-300 hover:bg-gray-700/50">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                    <x-dropdown-link href="{{ route('api-tokens.index') }}" class="text-gray-300 hover:bg-gray-700/50">
                                        {{ __('API Tokens') }}
                                    </x-dropdown-link>
                                @endif

                                <div class="border-t border-gray-600"></div>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}" x-data>
                                    @csrf

                                    <x-dropdown-link href="{{ route('logout') }}"
                                            @click.prevent="$root.submit();" class="text-gray-300 hover:bg-gray-700/50">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white hover:bg-gray-700/50 focus:outline-none focus:bg-gray-700/50 focus:text-white transition duration-150 ease-in-out">
                    <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link href="{{ route('user.dashboard') }}" :active="request()->routeIs('user.dashboard')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                {{ __('User Dashboard') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link href="{{ route('map') }}" :active="request()->routeIs('map')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                {{ __('Air Quality Map') }}
            </x-responsive-nav-link>

            @if(Auth::check() && Auth::user()->isAdmin())
                <x-responsive-nav-link href="{{ route('admin.sensors') }}" :active="request()->routeIs('admin.sensors')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                    {{ __('Sensor Management') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link href="{{ route('admin.simulation') }}" :active="request()->routeIs('admin.simulation')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                    {{ __('Data Simulation') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link href="{{ route('admin.alerts') }}" :active="request()->routeIs('admin.alerts')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                    {{ __('Alert Settings') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                    {{ __('User Management') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-600">
            <div class="flex items-center px-4">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <div class="shrink-0 me-3">
                        <img class="size-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    </div>
                @endif

                <div>
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-300">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Account Management -->
                <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <x-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                        {{ __('API Tokens') }}
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <x-responsive-nav-link href="{{ route('logout') }}"
                                   @click.prevent="$root.submit();" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>

                <!-- Team Management -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="border-t border-gray-600"></div>

                    <div class="block px-4 py-2 text-xs text-gray-300">
                        {{ __('Manage Team') }}
                    </div>

                    <!-- Team Settings -->
                    <x-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" :active="request()->routeIs('teams.show')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                        {{ __('Team Settings') }}
                    </x-responsive-nav-link>

                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                        <x-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')" class="text-gray-300 hover:text-white hover:bg-gray-700/50">
                            {{ __('Create New Team') }}
                        </x-responsive-nav-link>
                    @endcan

                    <!-- Team Switcher -->
                    @if (Auth::user()->allTeams()->count() > 1)
                        <div class="border-t border-gray-600"></div>

                        <div class="block px-4 py-2 text-xs text-gray-300">
                            {{ __('Switch Teams') }}
                        </div>

                        @foreach (Auth::user()->allTeams() as $team)
                            <x-switchable-team :team="$team" component="responsive-nav-link" />
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </div>
</nav>

<style>
    .glass-card {
        background: rgba(31, 41, 55, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    /* Change active link styles to match the theme */
    .text-gray-900 {
        color: #10b981 !important;
    }
    
    .border-indigo-400 {
        border-color: #10b981 !important;
    }
    
    /* Dropdown styling */
    .dropdown-menu {
        background: rgba(31, 41, 55, 0.9);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
    }
    
    /* Fix for mobile menu on smaller screens */
    @media (max-width: 640px) {
        .sm\:hidden {
            border-radius: 0 0 16px 16px;
        }
    }
</style>
</div>
