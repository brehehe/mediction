<!-- Sidebar Container with Flex Structure -->
<aside class="fixed inset-y-0 left-0 flex flex-col bg-white/80 backdrop-blur-sm w-64 border-r border-gray-100 shadow-lg z-40" id="sidebar">
    <!-- Logo Section -->
    <div class="flex-shrink-0 h-16 flex items-center gap-3 px-6 border-b border-gray-100">
        <div>
            <h2 class="text-lg font-bold text-[#1E3A8A]">Mediction</h2>
            <p class="text-xs text-gray-500">Healthcare System</p>
        </div>
    </div>

    <!-- Scrollable Menu Section -->
    <div class="flex-1 overflow-y-auto">
        <div class="p-4">
            <nav class="space-y-1">
                <!-- Dashboard -->
                <div>
                    <a href="/" class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ Request::is('/') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-3 {{ Request::is('/') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            <svg class="w-5 h-5 mr-3 {{ request()->is('registration*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                            <span>Pendaftaran</span>
                        </div>
                        <svg class="w-4 h-4 menu-arrow {{ request()->is('registration*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" id="registration-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div class="submenu pl-2 space-y-1 {{ request()->is('registration*') ? 'open p-1' : '' }}" id="registration-menu">
                        <a href="/registration/new" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('registration/new') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('registration/new') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            New Patient
                        </a>

                        <!-- Appointments with nested submenu -->
                        <div>
                            <button type="button" class="group flex items-center justify-between w-full px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('registration/appointments*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}" onclick="toggleSubmenu('appointments-submenu')">
                                <div class="flex items-center gap-3">
                                    <span class="w-1.5 h-1.5 {{ request()->is('registration/appointments*') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                    Appointments
                                </div>
                                <svg id="appointments-submenu-arrow" class="w-3 h-3 transition-transform duration-200
                                {{ request()->is('registration/appointments*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <div class="pl-6 pt-1 space-y-1 submenu {{ request()->is('registration/appointments*') ? 'open' : 'hidden' }}" id="appointments-submenu">
                                <!-- Upcoming Appointments -->
                                <a href="/registration/appointments/upcoming" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg transition
                                   {{ request()->is('registration/appointments/upcoming') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}">

                                    <!-- Dot -->
                                    <span class="w-1.5 h-1.5 rounded-full
                                        {{ request()->is('registration/appointments/upcoming') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }}">
                                    </span>
                                    Upcoming Appointments
                                </a>

                                <!-- Appointment History -->
                                <a href="/registration/appointments/history" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg transition
                                   {{ request()->is('registration/appointments/history') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }}">

                                    <!-- Dot -->
                                    <span class="w-1.5 h-1.5 rounded-full
                                        {{ request()->is('registration/appointments/history') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }}">
                                    </span>
                                    Appointment History
                                </a>
                            </div>

                        </div>

                        <a href="/registration/queue" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('registration/queue') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('registration/queue') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Queue Management
                        </a>
                    </div>
                </div>

                <!-- Medical Records -->
                <div>
                    <button type="button" class="w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-lg {{ request()->is('medical-records*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200" onclick="togglemenu('medical-records-menu')">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-3 {{ request()->is('medical-records*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            <span>Medical Records</span>
                        </div>
                        <svg class="w-4 h-4 menu-arrow {{ request()->is('medical-records*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" id="medical-records-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                    <div class="submenu pl-8 space-y-1 {{ request()->is('medical-records*') ? 'open' : '' }}" id="medical-records-menu">
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('medical-records/emr') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('medical-records/emr') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            e-Medical Records
                        </a>
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('medical-records/prescriptions') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('medical-records/prescriptions') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Prescriptions
                        </a>
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('medical-records/lab-results') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('medical-records/lab-results') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Lab Results
                        </a>
                    </div>
                </div>

                <!-- Clinical Services -->
                <div>
                    <button type="button" class="w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-lg {{ request()->is('clinical-services*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200" onclick="togglemenu('clinical-services-menu')">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-3 {{ request()->is('clinical-services*') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                            <span>Clinical Services</span>
                        </div>
                        <svg class="w-4 h-4 menu-arrow {{ request()->is('clinical-services*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" id="clinical-services-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                    <div class="submenu pl-8 space-y-1 {{ request()->is('clinical-services*') ? 'open' : '' }}" id="clinical-services-menu">
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('clinical-services/outpatient') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('clinical-services/outpatient') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Outpatient Clinic
                        </a>
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('clinical-services/laboratory') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('clinical-services/laboratory') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Laboratory
                        </a>
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('clinical-services/pharmacy') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('clinical-services/pharmacy') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Pharmacy
                        </a>
                        <button type="button" class="w-full group flex items-center justify-between px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('clinical-services/special*') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200" onclick="togglemenu('special-services-menu')">
                            <div class="flex items-center gap-3">
                                <span class="w-1.5 h-1.5 {{ request()->is('clinical-services/special*') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                <span>Special Services</span>
                            </div>
                            <svg class="w-3 h-3 menu-arrow {{ request()->is('clinical-services/special*') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" id="special-services-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        <div class="submenu pl-6 space-y-1 {{ request()->is('clinical-services/special*') ? 'open' : '' }}" id="special-services-menu">
                            <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('clinical-services/special/radiology') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1 h-1 {{ request()->is('clinical-services/special/radiology') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Radiology
                            </a>
                            <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('clinical-services/special/physical-therapy') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                                <span class="w-1 h-1 {{ request()->is('clinical-services/special/physical-therapy') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                                Physical Therapy
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Administration -->
                <div>
                    <button type="button" class="w-full group flex items-center justify-between px-4 py-3 text-sm font-medium rounded-lg {{ request()->is('/adm') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200" onclick="togglemenu('admin-menu')">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 mr-3 {{ request()->is('admin/adm') ? 'text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Administration</span>
                        </div>
                        <svg class="w-4 h-4 menu-arrow {{ request()->is('admin/adm') ? 'rotate text-[#1E3A8A]' : 'text-gray-400 group-hover:text-[#1E3A8A]' }}" id="admin-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                    <div class="submenu pl-8 space-y-1 {{ request()->is('admin/adm') ? 'open' : '' }}" id="admin-menu">
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('admin/billing') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('admin/billing') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Billing
                        </a>
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('admin/reports') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('admin/reports') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Reports
                        </a>
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('admin/users') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('admin/users') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            User Management
                        </a>
                        <a href="#" class="group flex items-center gap-3 px-4 py-2 text-sm font-medium rounded-lg {{ request()->is('admin/settings') ? 'bg-[#C3D4EC]/50 text-[#1E3A8A]' : 'text-gray-600 hover:bg-[#C3D4EC]/20 hover:text-[#1E3A8A]' }} transition-colors duration-200">
                            <span class="w-1.5 h-1.5 {{ request()->is('admin/settings') ? 'bg-[#1E3A8A]' : 'bg-gray-400 group-hover:bg-[#1E3A8A]' }} rounded-full"></span>
                            Settings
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
</aside>
