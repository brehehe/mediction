<div wire:ignore.self id="modal" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in" style="max-width: 750px;">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Pasien</h2>
            </div>
            <button wire:click="closeModal('modal')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 text-gray-600 overflow-auto" style="max-height: 500px;">
            <div class="grid grid-cols-3 gap-4">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Pasien <span class="text-red-600">*</span></label>
                    <input id="name" type="name" wire:model.defer="name" placeholder="Contoh : Admin" class="mt-1 form-control">
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-gray-700">Username <span class="text-red-600">*</span></label>
                    <input id="username" type="text" wire:model.defer="username" placeholder="Contoh : Admin" class="mt-1 form-control">
                    @error('username')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="identity_card" class="block text-sm font-medium text-gray-700">NIK </label>
                    <input id="identity_card" type="identity_card" wire:model.defer="identity_card" placeholder="Contoh : 12345678" class="mt-1 form-control">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-600">*</span></label>
                    <input id="email" type="email" wire:model.defer="email" placeholder="Contoh : admin@gmail.com" class="mt-1 form-control">
                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon <span class="text-red-600">*</span></label>
                    <input id="phone" type="number" wire:model.defer="phone" placeholder="Contoh : 081234567890" class="mt-1 form-control">
                    @error('phone')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="province_code" class="block text-sm font-medium text-gray-700">Provinsi <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('province_code', e ? e : '');
                            }
                        });" wire:model.lazy="province_code" id="province_code">
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach ($provinces as $province)
                                <option value="{{ $province['code'] }}">{{ $province['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('province_code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="city_code" class="block text-sm font-medium text-gray-700">Kota <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('city_code', e ? e : '');
                            }
                        });" wire:model.lazy="city_code" id="city_code">
                            <option value="">-- Pilih Kota --</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city['code'] }}">{{ $city['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('city_code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="district_code" class="block text-sm font-medium text-gray-700">Kecamatan <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('district_code', e ? e : '');
                            }
                        });" wire:model.lazy="district_code" id="district_code">
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district['code'] }}">{{ $district['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('district_code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="sub_district_code" class="block text-sm font-medium text-gray-700">Kelurahan <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('sub_district_code', e ? e : '');
                            }
                        });" wire:model.lazy="sub_district_code" id="sub_district_code">
                            <option value="">-- Pilih Kelurahan --</option>
                            @foreach ($subDistricts as $subDistrict)
                                <option value="{{ $subDistrict['code'] }}">{{ $subDistrict['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('sub_district_code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2 mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700">Alamat <span class="text-red-600">*</span></label>
                    <textarea id="address" wire:model.defer="address" placeholder="Contoh : Jl. Raya No. 123" class="mt-1 form-control"></textarea>
                    @error('address')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="identity_card" class="block text-sm font-medium text-gray-700">Golongan Darah </label>
                    <select class="mt-1 form-control" wire:model='blood_group'>
                        <option value="">Pilih Golongan Darah</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                        <option value="Tidak Tahu">Tidak Tahu</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="administrative_gender" class="block text-sm font-medium text-gray-700">Gender <span class="text-red-600">*</span></label>
                    <select id="administrative_gender" wire:model.defer="administrative_gender" class="mt-1 form-control">
                        <option value="">Pilih Gender</option>
                        @foreach ($administrativeGenderDetails as $administrativeGenderDetail)
                            <option value="{{ $administrativeGenderDetail['code'] }}">{{ $administrativeGenderDetail['display'] }}</option>
                        @endforeach
                    </select>
                    @error('administrative_gender')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="marital_status" class="block text-sm font-medium text-gray-700">Status Perkawinan</label>
                    <select id="marital_status" wire:model.defer="marital_status" class="mt-1 form-control">
                        <option value="">Pilih Status Perkawinan</option>
                        @foreach ($maritalStatusDetails as $maritalStatusDetail)
                            <option value="{{ $maritalStatusDetail['code'] }}">{{ $maritalStatusDetail['display_ind'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="birth_date" class="block text-sm font-medium text-gray-700">Tanggal Lahir <span class="text-red-600">*</span></label>
                    <input id="birth_date" type="date" wire:model.defer="birth_date" placeholder="Contoh : Jakarta" class="mt-1 form-control">
                    @error('birth_date')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="doctor_id" class="block text-sm font-medium text-gray-700">Dokter <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('doctor_id', e ? e : '');
                            }
                        });" wire:model.lazy="doctor_id" id="doctor_id">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor['id'] }}">{{ $doctor['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('doctor_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="poly_id" class="block text-sm font-medium text-gray-700">Poli <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('poly_id', e ? e : '');
                            }
                        });" wire:model.lazy="poly_id" id="poly_id">
                            <option value="">-- Pilih Poli --</option>
                            @foreach ($polys as $poly)
                                <option value="{{ $poly['id'] }}">{{ $poly['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('poly_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="date" class="block text-sm font-medium text-gray-700">Tanggal Konsultasi <span class="text-red-600">*</span></label>
                    <input id="date" type="date" wire:model.lazy="date" placeholder="Contoh : Jakarta" class="mt-1 form-control">
                    @error('date')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="control_doctor_id" class="block text-sm font-medium text-gray-700">Jadwal Dokter <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 form-control" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('control_doctor_id', e ? e : '');
                            }
                        });" wire:model.lazy="control_doctor_id" id="control_doctor_id">
                            <option value="">-- Pilih Jadwal Dokter --</option>
                            @foreach ($controlDoctors as $controlDoctor)
                                <option value="{{ $controlDoctor['id'] }}">{{ $controlDoctor['day'] }}: {{ $controlDoctor['start_time'] }} - {{ $controlDoctor['end_time'] }} - Sisa Kuota: {{ $controlDoctor['remaining_quota'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('control_doctor_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end gap-2 px-6 py-4 border-t">
            <button wire:click="closeModal('modal')" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition cursor-pointer">
                Batal
            </button>
            <button wire:click='submit()' class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                Simpan
            </button>
        </div>
    </div>
</div>
