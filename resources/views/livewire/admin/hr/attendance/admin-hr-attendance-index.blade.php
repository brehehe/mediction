<div class="p-6" x-data="attendanceCamera()">
    <div class="mb-6 flex justify-between items-center">
        <flux:heading size="xl">Absensi Kehadiran</flux:heading>
        <flux:button variant="primary" color="blue" @click="openScanner()">Absen Sekarang</flux:button>
    </div>

    <div class="grid grid-cols-1 gap-6">

        <!-- History Section -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Riwayat Kehadiran (30 Hari Terakhir)</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-700 bg-gray-50 uppercase border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">In</th>
                            <th class="px-4 py-3">Lokasi Masuk</th>
                            <th class="px-4 py-3">Out</th>
                            <th class="px-4 py-3">Lokasi Keluar</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $record)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">
                                    {{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    {{ $record->clock_in_time ? \Carbon\Carbon::parse($record->clock_in_time)->format('H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $record->clock_in_location_address ?? ($record->clock_in_location_lat . ', ' . $record->clock_in_location_long ?? '-') }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $record->clock_out_time ? \Carbon\Carbon::parse($record->clock_out_time)->format('H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $record->clock_out_location_address ?? ($record->clock_out_location_lat . ', ' . $record->clock_out_location_long ?? '-') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="px-2 py-1 rounded text-xs font-medium {{ $record->status === 'present' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($record->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada riwayat
                                    absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Camera Custom Modal -->
        <div x-show="isModalOpen" style="display: none;" id="modal"
            class="fixed inset-0 bg-overlay flex items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
            <div class="bg-white rounded-2xl shadow-2xl w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in"
                style="max-width: 1000px;">
                <!-- Header -->
                <div class="flex justify-between items-center p-6 border-b border-gray-200">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-camera text-blue-500 text-xl"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Ambil Foto & Lokasi</h2>
                    </div>
                    <button @click="stopCamera()"
                        class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                        &times;
                    </button>
                </div>

                <!-- Body -->
                <div class="px-6 py-4 text-gray-600 overflow-auto" style="max-height: 70vh;">
                    <div class="space-y-6">
                        <div
                            class="relative rounded overflow-hidden bg-gray-100 aspect-video flex items-center justify-center">
                            <video x-ref="video" class="w-full h-full object-cover" autoplay playsinline></video>
                            <canvas x-ref="canvas" class="hidden"></canvas>
                            <div x-show="!streamActive"
                                class="absolute inset-0 flex items-center justify-center text-gray-400">
                                <span x-text="cameraError ? 'Kamera tidak tersedia' : 'Memuat kamera...'"></span>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="text-sm border border-gray-200 p-3 rounded bg-gray-50 flex items-start gap-2">
                                <i class="fas fa-map-marker-alt text-gray-400 mt-1"></i>
                                <div class="w-full">
                                    <div class="font-medium text-gray-900">Lokasi Anda</div>
                                    <div x-show="locationError" class="text-red-500" x-text="locationError"></div>
                                    <div x-show="!locationError && latitude && longitude" class="text-gray-700">
                                        <span x-text="latitude"></span>, <span x-text="longitude"></span>
                                    </div>
                                    <div x-show="address" class="text-gray-600 text-xs mt-1">
                                        <span x-text="address"></span>
                                    </div>
                                    <div x-show="latitude && longitude" class="mt-3 rounded overflow-hidden border">
                                        <div x-ref="map" style="height: 200px; width: 100%;"></div>
                                    </div>
                                    <div x-show="!locationError && (!latitude || !longitude)" class="text-gray-500">
                                        Mencari lokasi...</div>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <button type="button" @click="captureAndSubmit('clockIn')"
                                    :disabled="!readyToSubmit ||
                                        {{ $todayAttendance && $todayAttendance->clock_in_time ? 'true' : 'false' }}"
                                    class="flex-1 py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-medium disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                    Clock In
                                </button>

                                <button type="button" @click="captureAndSubmit('clockOut')"
                                    :disabled="!readyToSubmit || false ===
                                        {{ $todayAttendance && $todayAttendance->clock_in_time ? 'true' : 'false' }} ||
                                        {{ $todayAttendance && $todayAttendance->clock_out_time ? 'true' : 'false' }}"
                                    class="flex-1 py-3 px-4 bg-red-600 hover:bg-red-700 text-white rounded font-medium disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                    Clock Out
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex justify-end gap-2 px-6 py-4 border-t border-gray-200">
                    <button @click="stopCamera()"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition cursor-pointer">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('attendanceCamera', () => ({
                    isModalOpen: false,
                    streamActive: false,
                    cameraError: false,
                    locationError: false,
                    latitude: null,
                    longitude: null,
                    readyToSubmit: false,
                    map: null,
                    marker: null,
                    stream: null,
                    address: null,

                    init() {
                        // Do not initialize anything on load. Wait for openScanner()
                    },

                    openScanner() {
                        this.isModalOpen = true;
                        // Wait for the modal DOM to render so $refs.video is available
                        setTimeout(() => {
                            this.startCamera();
                            this.getLocation();
                        }, 300);
                    },

                    stopCamera() {
                        this.isModalOpen = false;

                        if (this.stream) {
                            this.stream.getTracks().forEach(track => track.stop());
                            this.streamActive = false;
                            this.stream = null;
                            this.$refs.video.srcObject = null;
                        }
                        if (this.map) {
                            this.map.remove();
                            this.map = null;
                        }
                        this.latitude = null;
                        this.longitude = null;
                        this.address = null;
                    },

                    async startCamera() {
                        try {
                            this.stream = await navigator.mediaDevices.getUserMedia({
                                video: {
                                    facingMode: 'user'
                                }
                            });
                            this.$refs.video.srcObject = this.stream;
                            this.streamActive = true;
                            this.checkReady();
                        } catch (err) {
                            console.error('Error accessing camera:', err);
                            this.cameraError = true;
                        }
                    },

                    getLocation() {
                        if (!navigator.geolocation) {
                            this.locationError = "Geolocation tidak didukung browser.";
                            this.checkReady();
                            return;
                        }

                        navigator.geolocation.getCurrentPosition(
                            async (position) => {
                                    this.latitude = position.coords.latitude;
                                    this.longitude = position.coords.longitude;
                                    this.locationError = null;

                                    // Reverse geocoding
                                    try {
                                        const response = await fetch(
                                            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${this.latitude}&lon=${this.longitude}`
                                        );
                                        const data = await response.json();
                                        this.address = data.display_name;
                                    } catch (e) {
                                        this.address = "Alamat tidak ditemukan";
                                    }

                                    // 🔥 INIT MAP
                                    this.$nextTick(() => {
                                        if (!this.$refs.map)
                                            return; // guard if modal isn't rendered

                                        if (!this.map) {
                                            this.map = L.map(this.$refs.map).setView(
                                                [this.latitude, this.longitude],
                                                16
                                            );

                                            L.tileLayer(
                                                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                                    attribution: '&copy; OpenStreetMap contributors'
                                                }).addTo(this.map);

                                            this.marker = L.marker([
                                                this.latitude,
                                                this.longitude
                                            ]).addTo(this.map);
                                        } else {
                                            this.map.setView([this.latitude, this.longitude],
                                                16);
                                            this.marker.setLatLng([
                                                this.latitude,
                                                this.longitude
                                            ]);
                                        }
                                    });

                                    this.checkReady();
                                },
                                (error) => {
                                    // User denied geolocation or timeout
                                    this.locationError =
                                        "Lokasi tidak tersedia (Izin ditolak atau timeout).";
                                    this.checkReady(); // Still allow submission but without location
                                }
                        );
                    },

                    checkReady() {
                        // Start if camera is ready. Location is optional/allowed to fail
                        if (this.streamActive) {
                            this.readyToSubmit = true;
                        }
                    },

                    captureAndSubmit(action) {
                        if (!this.readyToSubmit) return;

                        const video = this.$refs.video;
                        const canvas = this.$refs.canvas;
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;

                        const context = canvas.getContext('2d');
                        context.drawImage(video, 0, 0, canvas.width, canvas.height);

                        const photoBase64 = canvas.toDataURL('image/jpeg', 0.8);

                        @this.set('photo', photoBase64);
                        @this.set('latitude', this.latitude);
                        @this.set('longitude', this.longitude);
                        @this.set('address', this.address);

                        if (action === 'clockIn') {
                            @this.clockIn();
                        } else if (action === 'clockOut') {
                            @this.clockOut();
                        }

                        this.stopCamera();
                    }
                }));
            });
        </script>
    @endpush
</div>
