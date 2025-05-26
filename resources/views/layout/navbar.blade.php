<nav class="bg-white/80 backdrop-blur-sm border-b border-gray-100 fixed w-full z-50 shadow-sm">
    <div class="max-w-full mx-auto px-2 sm:px-4 lg:px-6">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <img src="{{ asset('asset/img/logo.png') }}" alt="Mediction Logo" class="h-7 w-auto mr-2">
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
                <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                    <!-- Notifikasi Button -->
                    <button class="p-2 rounded-xl text-gray-500 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A] transition-all duration-200 relative">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1 right-1 h-4 w-4 bg-red-500 rounded-full text-[10px] text-white flex items-center justify-center">3</span>
                    </button>

                    <!-- Dropdown Notifikasi -->
                    <div x-show="open" x-transition class="absolute right-0 mt-2 notification-dropdown bg-white border border-gray-200 rounded-xl shadow-lg z-50">
                        <div class="p-4 font-semibold text-gray-700 border-b">Notifikasi</div>
                        <ul class="max-h-60 overflow-y-auto divide-y divide-gray-100">
                            <li class="p-4 hover:bg-gray-50 cursor-pointer">
                                <p class="text-sm font-medium text-gray-800">Pengguna baru mendaftar</p>
                                <span class="text-xs text-gray-500">2 menit yang lalu</span>
                            </li>
                            <li class="p-4 hover:bg-gray-50 cursor-pointer">
                                <p class="text-sm font-medium text-gray-800">Pesanan #1234 telah dikirim</p>
                                <span class="text-xs text-gray-500">10 menit yang lalu</span>
                            </li>
                            <li class="p-4 hover:bg-gray-50 cursor-pointer">
                                <p class="text-sm font-medium text-gray-800">Server sedang melakukan maintenance</p>
                                <span class="text-xs text-gray-500">1 jam yang lalu</span>
                            </li>
                        </ul>
                        <div class="text-center p-2 text-sm text-blue-600 hover:underline cursor-pointer">
                            Lihat semua notifikasi
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative cursor-pointer">
                    <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 p-2 rounded-xl hover:bg-[#C3D4EC]/20 transition-all duration-200">
                        <div class="h-8 w-8 rounded-lg overflow-hidden bg-white flex items-center justify-center">
                            <img src="{{ auth()->user()->profile ?? asset('asset/img/profile.png') }}" alt="Profile" class="h-full w-full object-cover">
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name ?? 'Admin User' }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->companyRoles()->where('company_id', Auth::user()->company_id)->first()->role->name ?? 'No Role' }}</p>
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
</nav>
