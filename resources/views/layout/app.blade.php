<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Mediction</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-orange-50">
    @include('layout.navbar')
    {{-- <nav class="bg-white/80 backdrop-blur-sm border-b border-gray-100 fixed w-full z-50 shadow-sm">
        <div class="max-w-full mx-auto px-2 sm:px-4 lg:px-6">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <img src="{{ Vite::asset('resources/img/logo_m.png') }}" alt="Mediction Logo" class="h-10 w-auto mr-2">
                    <button id="toggleSidebar" class="p-2 rounded-xl text-[#1E3A8A] hover:bg-[#C3D4EC]/20 transition-all duration-200 cursor-pointer">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex items-center gap-4">
                    <div class="hidden md:flex items-center gap-2">

                    </div>

                    <!-- Notifications -->
                    <button class="p-2 rounded-xl text-gray-500 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A] transition-all duration-200 relative">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                        <span class="absolute top-1 right-1 h-4 w-4 bg-red-500 rounded-full text-[10px] text-white flex items-center justify-center">3</span>
                    </button>

                    <!-- Profile Dropdown -->
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative cursor-pointer">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 p-2 rounded-xl hover:bg-[#C3D4EC]/20 transition-all duration-200">
                            <div class="h-8 w-8 rounded-lg overflow-hidden bg-white flex items-center justify-center">
                                <img src="{{ auth()->user()->profile ?? asset('asset/img/profile.png') }}" alt="Profile" class="h-full w-full object-cover">
                            </div>
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name ?? 'Admin User' }}</p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition class="absolute right-0 w-48 mt-2 backdrop-blur-sm rounded-xl shadow-lg border bg-white border-gray-100 z-50" style="display: none;" @click.away="open = false">
                            <div class="p-2">
                                <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A] rounded-lg transition-all duration-200">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Profile
                                </a>
                                <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A] rounded-lg transition-all duration-200">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Settings
                                </a>
                                <hr class="my-1 border-gray-100">
                                <a href="/logout" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Sign Out
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </nav> --}}

    @include('layout.sidebar')
    <!-- Sidebar Container with Flex Structure -->
    {{-- <aside id="sidebar" class="fixed inset-y-0 left-0 flex flex-col bg-white/80 backdrop-blur-sm w-64 border-r border-gray-100 shadow-lg z-40 transition-transform duration-300 ease-in-out transform translate-x-0 pt-16">
        <!-- Scrollable Menu Section -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-2">
                <nav class="space-y-1">
                    <!-- Dashboard -->
                    <div>
                        <a href="/" class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('/') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 mr-2 {{ Request::is('/') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                    </path>
                                </svg>
                                <span class="sidebar-text">Dashboard</span>
                            </div>
                        </a>
                    </div>

                    <!-- Divider: MENU PEMBELIAN -->
                    <div>
                        <div class="w-full group flex items-center justify-between custom-padding text-xs font-bold text-[#1E3A8A] uppercase tracking-wide">
                            MENU PEMBELIAN
                        </div>
                    </div>

                    <!-- Registration -->
                    <div>
                        <button type="button" class="w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-lg cursor-pointer {{ request()->is('registration*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200" onclick="togglemenu('registration-menu')">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 mr-2 {{ request()->is('registration*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                    </path>
                                </svg>
                                <span>Pendaftaran</span>
                            </div>
                            <svg class="w-4 h-4 menu-arrow {{ request()->is('registration*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" id="registration-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <div class="submenu p-1 pl-2 space-y-1 {{ request()->is('registration*') ? 'open' : '' }}" id="registration-menu">
                            <a href="/registration/new" class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('registration/new') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1.5 h-1.5 mr-2 {{ request()->is('registration/new') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                New Patient
                            </a>

                            <!-- Appointments with nested submenu -->
                            <div>
                                <button type="button" class="group flex items-center justify-between w-full px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('registration/appointments*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}" onclick="toggleSubmenu('appointments-submenu')">
                                    <div class="flex items-center gap-3">
                                        <span class="w-1.5 h-1.5 mr-2 {{ request()->is('registration/appointments*') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                        Appointments
                                    </div>
                                    <svg id="appointments-submenu-arrow" class="w-3 h-3 transition-transform duration-200
                                {{ request()->is('registration/appointments*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <div class="pl-6 pt-1 space-y-1 submenu {{ request()->is('registration/appointments*') ? 'open' : '' }}" id="appointments-submenu">
                                    <!-- Upcoming Appointments -->
                                    <a href="/registration/appointments/upcoming" class="flex items-center gap-3 p-2 text-sm rounded-lg transition
                                   {{ request()->is('registration/appointments/upcoming') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}">

                                        <!-- Dot -->
                                        <span class="w-1.5 h-1.5 mr-2 rounded-full
                                        {{ request()->is('registration/appointments/upcoming') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }}">
                                        </span>
                                        Upcoming Appointments
                                    </a>

                                    <!-- Appointment History -->
                                    <a href="/registration/appointments/history" class="flex items-center gap-3 p-2 text-sm rounded-lg transition
                                   {{ request()->is('registration/appointments/history') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}">

                                        <!-- Dot -->
                                        <span class="w-1.5 h-1.5 mr-2 rounded-full
                                        {{ request()->is('registration/appointments/history') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }}">
                                        </span>
                                        Appointment History
                                    </a>
                                </div>

                            </div>

                            <a href="/registration/queue" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('registration/queue') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1.5 h-1.5 mr-2 {{ request()->is('registration/queue') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Queue Management
                            </a>
                        </div>
                    </div>

                    <!-- Divider: Master -->
                    <div>
                        <div class="w-full group flex items-center justify-between custom-padding text-xs font-bold text-[#1E3A8A] uppercase tracking-wide">
                            Master
                        </div>
                    </div>
                    <!-- Registration -->
                    <div>
                        <button type="button" class="w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-lg cursor-pointer {{ request()->is('master*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200" onclick="togglemenu('master')">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 mr-2 {{ request()->is('master*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9.75L12 3l9 6.75M4.5 10.5V21h15V10.5M9 21V12h6v9" />
                                </svg>
                                <span>Produk</span>
                            </div>
                            <svg class="w-4 h-4 menu-arrow {{ request()->is('master*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" id="master-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <div class="submenu p-1 pl-2 space-y-1 {{ request()->is('master*') ? 'open' : '' }}" id="master">
                            <a href="/master/product/detail" class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('master/product/detail') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1.5 h-1.5 mr-2 {{ request()->is('master/product/detail') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Detail Produk
                            </a>
                            <a href="/master/product/category" class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('master/product/category') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1.5 h-1.5 mr-2 {{ request()->is('master/product/category') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Kategori Produk
                            </a>
                            <a href="/master/product/factory" class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('master/product/factory') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1.5 h-1.5 mr-2 {{ request()->is('master/product/factory') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Pabrik Produk
                            </a>
                            <a href="/master/product/rack" class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('master/product/rack') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1.5 h-1.5 mr-2 {{ request()->is('master/product/rack') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Rak Produk
                            </a>
                            <a href="/master/product/unit" class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('master/product/unit') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1.5 h-1.5 mr-2 {{ request()->is('master/product/unit') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Satuan Produk
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Logout Button (Fixed) -->
        <div class="flex-shrink-0 border-t bg-white/80 backdrop-blur-sm border-gray-100">
            <div class="p-2">
                <a href="/logout" class="group flex items-center gap-3 px-4 py-2 rounded-xl text-red-600 hover:bg-red-50 transition-all duration-200">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    <span class="font-medium">Keluar</span>
                </a>
            </div>
        </div>
    </aside> --}}

    <main id="main-content" class="fixed top-0 left-0 w-full pt-16 transition-all duration-300 ml-64">
        <div class="main-content transition-all duration-300  mr-64">
            <div class="min-h-screen p-5 bg-gradient-to-br from-[#F8FAFC] to-[#C3D4EC]/20">
                @yield('content')
            </div>
        </div>
    </main>


    {{--
    <main id="main-content" class="md:ml-64 pt-16">
        <div class="main-content">
            <div class="min-h-screen p-5 bg-gradient-to-br from-[#F8FAFC] to-[#C3D4EC]/20">
                @yield('content')
            </div>
        </div>
    </main> --}}
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
