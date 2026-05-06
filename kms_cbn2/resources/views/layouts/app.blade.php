<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans antialiased text-slate-300 bg-deep-900 selection:bg-neon-purple/30 selection:text-neon-cyan overflow-hidden">
        
        <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-deep-900">
            
            <!-- Sidebar -->
            @include('layouts.navigation')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
                
                <!-- Background Ambient Glows -->
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    <div class="absolute -top-40 -right-40 w-96 h-96 bg-neon-purple/5 rounded-full blur-[120px]"></div>
                    <div class="absolute top-1/2 -left-20 w-80 h-80 bg-neon-cyan/5 rounded-full blur-[100px]"></div>
                </div>

                <!-- Top Header -->
                <header class="h-20 border-b border-white/5 flex items-center justify-between px-6 lg:px-10 bg-deep-800/40 backdrop-blur-md z-10 relative">
                    <!-- Mobile Menu Button -->
                    <button @click="sidebarOpen = true" class="lg:hidden text-slate-400 hover:text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    <!-- Search Bar (Visual) -->
                    <div class="hidden md:flex items-center bg-deep-700/50 border border-white/5 rounded-full px-4 py-2 w-96">
                        <i class="fas fa-search text-slate-500 text-sm"></i>
                        <input type="text" placeholder="Search courses, missions, users..." class="bg-transparent border-none focus:ring-0 text-sm text-slate-300 w-full placeholder-slate-600 outline-none ml-2">
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="flex items-center gap-4 ml-auto">
                        <button class="w-10 h-10 rounded-full bg-deep-700 border border-white/10 flex items-center justify-center text-slate-400 hover:text-neon-cyan transition-colors">
                            <i class="fas fa-bell"></i>
                        </button>

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-3 bg-deep-700/50 hover:bg-deep-700 border border-white/5 rounded-full p-1 pr-4 transition-all">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-neon-purple to-neon-cyan flex items-center justify-center text-white font-bold text-xs shadow-[0_0_10px_rgba(176,38,255,0.4)]">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-semibold text-slate-300 hidden sm:block">{{ Auth::user()->name }}</span>
                                    <i class="fas fa-chevron-down text-xs text-slate-500 hidden sm:block"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="bg-deep-800 border border-white/10 rounded-xl overflow-hidden shadow-[0_0_20px_rgba(0,0,0,0.5)]">
                                    <x-dropdown-link :href="route('profile.edit')" class="hover:bg-deep-700 text-slate-300 hover:text-white">
                                        {{ __('Profile') }}
                                    </x-dropdown-link>

                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                                class="hover:bg-deep-700 text-red-400 hover:text-red-300">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-6 lg:p-10 relative z-10 scrollbar-thin scrollbar-thumb-deep-700 scrollbar-track-transparent">
                    {{ $slot }}
                </main>
            </div>
            
            <!-- Mobile Overlay -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden" style="display: none;"></div>
        </div>
    </body>
</html>
