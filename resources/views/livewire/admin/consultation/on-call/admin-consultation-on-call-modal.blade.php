<div wire:ignore.self id="modalOnCall" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm overflow-y-auto transition-opacity duration-300 ease-in-out">
    <div class="relative w-full max-w-4xl bg-white rounded-2xl shadow-xl transform transition-all scale-95 duration-300 ease-out animate-fade-in mx-4">
        <!-- Modal header -->
        <div class="flex items-center justify-between p-5 border-b border-gray-100 rounded-t-2xl">
            <h3 class="text-xl font-bold text-gray-900">
                {{ $data_id ? 'Edit' : 'Tambah' }} Jadwal On-Call
            </h3>
            <button type="button" wire:click="closeModal"
                class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-xl text-sm w-8 h-8 ml-auto inline-flex justify-center items-center transition-colors">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
                <span class="sr-only">Tutup modal</span>
            </button>
        </div>

        <!-- Modal body -->
        <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Dokter -->
                <div class="col-span-1 md:col-span-2">
                    <label for="doctor_id" class="block text-sm font-medium text-gray-700">Pilih Dokter</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('doctor_id', e ? e : 0);
                            }
                        });"
                            wire:model.lazy="doctor_id" id="doctor_id">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor['id'] }}">{{ $doctor['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('doctor_id')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Dokter -->
                <div class="col-span-1 md:col-span-1">
                    <label for="patient_id" class="block text-sm font-medium text-gray-700">Pilih Pasien</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('patient_id', e ? e : 0);
                            }
                        });"
                            wire:model.lazy="patient_id" id="patient_id">
                            <option value="">-- Pilih Pasien --</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient['id'] }}">{{ $patient['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('patient_id')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-1 md:col-span-1">
                    <label for="location_id" class="block text-sm font-medium text-gray-700">Pilih Pasien</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('location_id', e ? e : 0);
                            }
                        });"
                            wire:model.lazy="location_id" id="location_id">
                            <option value="">-- Pilih Poli --</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location['id'] }}">{{ $location['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('location_id')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tanggal -->
                <div class="col-span-1" x-data="{
                    date: @entangle('date').live,
                    init() {
                        flatpickr(this.$refs.dateInput, {
                            dateFormat: 'Y-m-d',
                            defaultDate: this.date,
                            onChange: ([selectedDate], dateStr) => {
                                this.date = dateStr;
                            }
                        });
                    }
                }">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Jadwal</label>
                    <input type="text" x-ref="dateInput" x-model="date" class="form-control w-full bg-gray-50 border-gray-200 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5" placeholder="Pilih Tanggal">
                    @error('date')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Waktu -->
                <div class="col-span-1" x-data="{
                    time: @entangle('schedule_time').live,
                    init() {
                        flatpickr(this.$refs.timeInput, {
                            enableTime: true,
                            noCalendar: true,
                            dateFormat: 'H:i',
                            time_24hr: true,
                            defaultDate: this.time,
                            onChange: ([selectedTime], timeStr) => {
                                this.time = timeStr;
                            }
                        });
                    }
                }">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu Jadwal</label>
                    <input type="text" x-ref="timeInput" x-model="time" class="form-control w-full bg-gray-50 border-gray-200 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5" placeholder="Pilih Waktu (Jam:Menit)">
                    @error('schedule_time')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Deskripsi / Notes -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi (Opsional)</label>
                    <textarea wire:model="note" rows="3" class="form-control w-full bg-gray-50 border-gray-200 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    @error('note')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        <!-- Modal footer -->
        <div class="flex items-center justify-end p-5 border-t border-gray-100 rounded-b-2xl gap-3">
            <button type="button" wire:click="closeModal"
                class="text-gray-600 bg-white hover:bg-gray-50 border border-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-100 font-medium rounded-xl text-sm px-5 py-2.5 transition-colors">
                Batal
            </button>
            <button type="button" wire:click="submit"
                class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-xl text-sm px-5 py-2.5 text-center transition-colors flex items-center gap-2">
                <div wire:loading wire:target="submit">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>
                Simpan
            </button>
        </div>
    </div>
</div>
