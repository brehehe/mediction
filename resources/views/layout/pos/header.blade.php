<!-- Fixed Header -->
<header class="fixed top-0 left-0 right-0 bg-white shadow-sm z-50 px-6 py-3">
    <div class="max-w-full mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
        <!-- Left: Logo & Title -->
        <div class="flex items-center gap-4">
            <h1 class="font-bold text-xl text-[#1E3A8A]">
                <i class="fas fa-pills mr-2"></i>Mediction
            </h1>
        </div>

        <!-- Center: Date & Time -->
        <div class="text-sm text-gray-500" id="currentDateTime">
            <i class="far fa-clock mr-1"></i>
            <span>Senin, 01 Januari 1900 00:00:00 WIB</span>
        </div>

        <!-- Right: User Info -->
        <div class="flex items-center gap-4">
            <div class="text-sm text-gray-600">
                <i class="far fa-user mr-1"></i>
                <span id="currentUser">{{ Auth::user()->name }}</span>
            </div>
        </div>
    </div>
</header>
