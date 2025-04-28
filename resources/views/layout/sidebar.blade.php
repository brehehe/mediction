<!-- Sidebar Container with Flex Structure -->
<aside id="sidebar"
    class="fixed inset-y-0 left-0 flex flex-col bg-white/80 backdrop-blur-sm w-64 border-r border-gray-100 shadow-lg z-40 transition-transform duration-300 ease-in-out transform translate-x-0">
    <!-- Sidebar content -->

    <!-- Logo Section -->
    <div class="flex-shrink-0 h-16 flex items-center gap-3 px-6 border-b border-gray-100">
        <div>
            <h2 class="text-lg font-bold text-[#1E3A8A]">Mediction</h2>
            <p class="text-xs text-gray-500">Healthcare System</p>
        </div>
    </div>

    <!-- Scrollable Menu Section -->
    <div class="flex-1 overflow-y-auto">
        <div class="p-2">
            <nav class="space-y-1">
                <!-- Dashboard -->
                <div>
                    <a href="/user"
                        class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('user') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-2 {{ Request::is('user') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span class="sidebar-text">Dashboard</span>
                        </div>
                    </a>
                </div>

                <!-- Divider: MENU PEMBELIAN -->
                <div>
                    <div
                        class="w-full group flex items-center justify-between custom-padding text-xs font-bold text-[#1E3A8A] uppercase tracking-wide">
                        MENU PEMBELIAN
                    </div>
                </div>

                <div>
                    <a href="/user/purchase/defecta"
                        class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('user/purchase/defecta') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-2 {{ Request::is('user/purchase/defecta') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33h.09a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82v.09a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
                            </svg>

                            <span class="sidebar-text">Defecta</span>
                        </div>
                    </a>
                </div>

                <div>
                    <a href="/user/purchase/draft-mail-order"
                        class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('user/purchase/draft-mail-order') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-2 {{ Request::is('user/purchase/draft-mail-order') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33h.09a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82v.09a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
                            </svg>

                            <span class="sidebar-text">Draft Surat Pesanan</span>
                        </div>
                    </a>
                </div>

                <div>
                    <a href="/user/purchase/mail-order"
                        class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('user/purchase/mail-order*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-2 {{ Request::is('user/purchase/mail-order*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33h.09a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82v.09a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
                            </svg>

                            <span class="sidebar-text">Surat Pesanan</span>
                        </div>
                    </a>
                </div>

                <!-- Registration -->
                <div>
                    <button type="button"
                        class="w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-lg cursor-pointer {{ request()->is('user/registration*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200"
                        onclick="togglemenu('registration-menu')">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-2 {{ request()->is('user/registration*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                            <span>Pendaftaran</span>
                        </div>
                        <svg class="w-4 h-4 menu-arrow {{ request()->is('user/registration*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}"
                            id="registration-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div class="submenu p-1 pl-2 space-y-1 {{ request()->is('user/registration*') ? 'open' : '' }}"
                        id="registration-menu">
                        <a href="/user/registration/new"
                            class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('user/registration/new') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span
                                class="w-1.5 h-1.5 mr-2 {{ request()->is('user/registration/new') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            New Patient
                        </a>

                        <!-- Appointments with nested submenu -->
                        <div>
                            <button type="button"
                                class="group flex items-center justify-between w-full px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('user/registration/appointments*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}"
                                onclick="toggleSubmenu('appointments-submenu')">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="w-1.5 h-1.5 mr-2 {{ request()->is('user/registration/appointments*') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                    Appointments
                                </div>
                                <svg id="appointments-submenu-arrow"
                                    class="w-3 h-3 transition-transform duration-200
                                {{ request()->is('user/registration/appointments*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <div class="pl-4 pt-1 space-y-1 submenu {{ request()->is('user/registration/appointments*') ? 'open' : '' }}"
                                id="appointments-submenu">
                                <!-- Upcoming Appointments -->
                                <a href="/user/registration/appointments/upcoming"
                                    class="flex items-center gap-3 p-2 text-sm rounded-lg transition
                                   {{ request()->is('user/registration/appointments/upcoming') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}">

                                    <!-- Dot -->
                                    <span
                                        class="w-1.5 h-1.5 mr-2 rounded-full
                                        {{ request()->is('user/registration/appointments/upcoming') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }}">
                                    </span>
                                    Upcoming Appointments
                                </a>

                                <!-- Appointment History -->
                                <a href="/user/registration/appointments/history"
                                    class="flex items-center gap-3 p-2 text-sm rounded-lg transition
                                   {{ request()->is('user/registration/appointments/history') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}">

                                    <!-- Dot -->
                                    <span
                                        class="w-1.5 h-1.5 mr-2 rounded-full
                                        {{ request()->is('user/registration/appointments/history') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }}">
                                    </span>
                                    Appointment History
                                </a>
                            </div>

                        </div>

                        <a href="/user/registration/queue"
                            class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('user/registration/queue') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span
                                class="w-1.5 h-1.5 mr-2 {{ request()->is('user/registration/queue') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Queue Management
                        </a>
                    </div>
                </div>

                <!-- Divider: Master -->
                <div>
                    <div
                        class="w-full group flex items-center justify-between custom-padding text-xs font-bold text-[#1E3A8A] uppercase tracking-wide">
                        Master
                    </div>
                </div>
                <!-- Registration -->
                <div>
                    <button type="button"
                        class="w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-lg cursor-pointer {{ request()->is('user/master/product*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200"
                        onclick="togglemenu('master')">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-2 {{ request()->is('user/master/product*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9.75L12 3l9 6.75M4.5 10.5V21h15V10.5M9 21V12h6v9" />
                            </svg>
                            <span>Produk</span>
                        </div>
                        <svg class="w-4 h-4 menu-arrow {{ request()->is('user/master/product*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}"
                            id="master-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div class="submenu p-1 pl-2 space-y-1 {{ request()->is('user/master/product*') ? 'open' : '' }}"
                        id="master">
                        <a href="/user/master/product/detail"
                            class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('user/master/product/detail', 'user/master/product/detail/data') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span
                                class="w-1.5 h-1.5 mr-2 {{ request()->is('user/master/product/detail', 'user/master/product/detail/data') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Detail Produk
                        </a>
                        <a href="/user/master/product/category"
                            class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('user/master/product/category') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span
                                class="w-1.5 h-1.5 mr-2 {{ request()->is('user/master/product/category') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Kategori Produk
                        </a>
                        <a href="/user/master/product/factory"
                            class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('user/master/product/factory') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span
                                class="w-1.5 h-1.5 mr-2 {{ request()->is('user/master/product/factory') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Pabrik Produk
                        </a>
                        <a href="/user/master/product/rack"
                            class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('user/master/product/rack') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span
                                class="w-1.5 h-1.5 mr-2 {{ request()->is('user/master/product/rack') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Rak Produk
                        </a>
                        <a href="/user/master/product/unit"
                            class="group flex items-center gap-3 px-4 w-full  py-2 text-sm font-medium rounded-lg {{ request()->is('user/master/product/unit') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span
                                class="w-1.5 h-1.5 mr-2 {{ request()->is('user/master/product/unit') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Satuan Produk
                        </a>
                    </div>
                </div>
                <div>
                    <a href="/user/master/supplier"
                        class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('user/master/supplier') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <!-- Users Icon -->
                            <svg class="w-5 h-5 mr-2 {{ Request::is('user/master/supplier') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9-7a4 4 0 11-8 0 4 4 0 018 0zM12 14a4 4 0 00-4 4v2h8v-2a4 4 0 00-4-4z" />
                            </svg>
                            <span class="sidebar-text">Supplier</span>
                        </div>
                    </a>
                </div>
                <div>
                    <a href="/user/master/setting"
                        class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('user/master/setting') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-2 {{ Request::is('user/master/setting') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33h.09a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82v.09a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
                            </svg>

                            <span class="sidebar-text">Pengaturan</span>
                        </div>
                    </a>
                </div>
            </nav>
        </div>
    </div>

    <!-- Logout Button (Fixed) -->
    {{-- <div class="flex-shrink-0 border-t bg-white/80 backdrop-blur-sm border-gray-100">
        <div class="p-2">
            <a href="/logout" class="group flex items-center gap-3 px-4 py-2 rounded-xl text-red-600 hover:bg-red-50 transition-all duration-200">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
                <span class="font-medium">Keluar</span>
            </a>
        </div>
    </div> --}}
</aside>
