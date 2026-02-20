<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <div class="min-h-dvh bg-white">
    {{-- HEADER --}}
        <div class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-100">
            <div class="px-5 sm:px-6 h-14 flex items-center gap-3">
                <a href="{{ route('mobile.queue.register') }}">
                    <button type="button"
                            wire:click="back"
                            class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center
                                active:scale-[0.98] transition"
                            aria-label="Back">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                            <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </a>
                <div class="font-extrabold text-slate-900">Tambah Pasien</div>
            </div>
        </div>

        @php
            // helper class (biar konsisten)
            $label = 'text-[12px] font-extrabold text-slate-900';
            $req = '<span class="text-rose-500">*</span>';

            $inputBase = 'w-full h-12 rounded-xl border border-sky-300 bg-white px-4 text-sm text-slate-800
                        placeholder:text-slate-400 outline-none
                        focus:ring-2 focus:ring-sky-400 focus:border-sky-200';

            $inputBlue = 'bg-sky-400'; // untuk field yang read-only (RM)
        @endphp

        {{-- CONTENT --}}
        <div class="px-5 sm:px-6 py-5 pb-28 space-y-4">
            {{-- No. Rekam Medis --}}
            {{-- <div class="space-y-2">
                <label class="{{ $label }}">No. Rekam Medis</label>
                <input type="text"
                    wire:model.defer="no_rm"
                    class="{{ $inputBase }} {{ $inputBlue }}"
                    placeholder="RM21285-101223/015"
                    readonly>
            </div> --}}

            {{-- Nama Lengkap --}}
            <div class="space-y-2">
                <label class="{{ $label }}">Nama Lengkap {!! $req !!}</label>
                <input type="text"
                    wire:model.defer="name"
                    class="{{ $inputBase }}"
                    placeholder="Masukkan Nama Lengkap">
            </div>

            {{-- NIK / NIK Ibu --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label class="{{ $label }}">
                        {{ $use_mother_nik ? 'NIK Ibu' : 'NIK' }}
                    </label>

                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 select-none cursor-pointer">
                        <input type="checkbox"
                            wire:model.live="use_mother_nik"
                            class="sr-only peer">

                        <span class="relative w-11 h-6 rounded-full bg-slate-200 transition peer-checked:bg-sky-400
                                    after:content-[''] after:absolute after:top-1 after:left-1 after:w-4 after:h-4
                                    after:rounded-full after:bg-white after:shadow after:transition
                                    peer-checked:after:translate-x-5">
                        </span>

                        <span>Gunakan NIK Ibu</span>
                    </label>
                </div>

                <input type="text"
                    wire:model.defer="identity_card"
                    class="{{ $inputBase }}"
                    placeholder="{{ $use_mother_nik ? 'Masukkan NIK Ibu' : 'Masukkan No NIK' }}">
            </div>

            {{-- Email --}}
            <div class="space-y-2">
                <label class="{{ $label }}">Email </label>
                <input type="email"
                    wire:model.defer="email"
                    class="{{ $inputBase }}"
                    placeholder="Masukkan Email">
            </div>

            {{-- No. Handphone --}}
            <div class="space-y-2">
                <label class="{{ $label }}">No. Handphone {!! $req !!}</label>
                <input type="number"
                    wire:model.defer="phone"
                    class="{{ $inputBase }}"
                    placeholder="Masukkan No. Handphone">
            </div>

            {{-- Tanggal Lahir + Usia --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="{{ $label }}">Tanggal Lahir {!! $req !!}</label>
                    <input type="text"
                        wire:model.defer="form.dob"
                        class="{{ $inputBase }}"
                        placeholder="dd/mm/yyyy">
                </div>

                <div class="space-y-2">
                    <label class="{{ $label }}">Usia {!! $req !!}</label>
                    <input type="number"
                        wire:model.defer="form.age"
                        class="{{ $inputBase }} {{ $inputBlue }}"
                        placeholder="42 Tahun">
                </div>
            </div>

            {{-- Status Pasien Dalam Keluarga --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="{{ $label }}">Status Pasien Dalam Keluarga {!! $req !!}</label>
                    <input type="text"
                        wire:model.defer="family_status"
                        class="{{ $inputBase }}"
                        placeholder="cth: Suami / Istri / Anak ke-1 / Anak ke-2, dsb">
                </div>

                <div class="space-y-2">
                    <label class="{{ $label }}">Status Perkawinan {!! $req !!}</label>
                    <div class="relative">
                        <select wire:model.defer="marital_status" class="{{ $inputBase }} pr-10 appearance-none">
                            <option value="" selected style="display: none">Pilih Salah Satu</option>
                            @foreach ($maritalStatusDetails as $maritalStatusDetail)
                                <option value="{{ $maritalStatusDetail['code'] }}"> {{ $maritalStatusDetail['display_ind'] }}</option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-500">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Jenis Kelamin + Agama --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="{{ $label }}">Jenis Kelamin {!! $req !!}</label>
                    <div class="relative">
                        <select wire:model.defer="gender" class="{{ $inputBase }} pr-10 appearance-none">
                            <option value="" selected style="display: none">Pilih Salah Satu</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-500">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="{{ $label }}">Agama {!! $req !!}</label>
                    <div class="relative">
                        <select wire:model.defer="form.religion" class="{{ $inputBase }} pr-10 appearance-none">
                            <option value="" selected style="display: none">Pilih Salah Satu</option>
                            <option value="islam">Islam</option>
                            <option value="kristen">Kristen</option>
                            <option value="katolik">Katolik</option>
                            <option value="hindu">Hindu</option>
                            <option value="buddha">Buddha</option>
                            <option value="konghucu">Konghucu</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-500">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Alergi Obat --}}
            <div class="space-y-2">
                <label class="{{ $label }}">Alergi Obat {!! $req !!}</label>
                <input type="text"
                    wire:model.defer="drug_allergy"
                    class="{{ $inputBase }}"
                    placeholder="cth: Alergi Paracetamol">
            </div>

            {{-- Golongan Darah --}}
            <div class="space-y-2">
                <label class="{{ $label }}">Golongan Darah</label>
                <div class="relative">
                        <select wire:model.defer="blood_group" class="{{ $inputBase }} pr-10 appearance-none">
                            <option value="" selected style="display: none">Pilih Salah Satu</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="AB">AB</option>
                            <option value="O">O</option>
                            <option value="Tidak Tahu">Tidak Tahu</option>
                        </select>
                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-500">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
            </div>

            {{-- PROVINSI --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="{{ $label }}">Provinsi</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 {{ $inputBase }}" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('province_code', e ? e : null);
                            }
                        });"
                            wire:model.lazy="province_code" id="province_code">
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
                <div class="space-y-2">
                    <label class="{{ $label }}">Kota/Kabupaten</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 {{ $inputBase }}" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('city_code', e ? e : null);
                            }
                        });"
                            wire:model.lazy="city_code" id="city_code">
                            <option value="">-- Pilih Kota/Kabupaten --</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city['code'] }}">{{ $city['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('city_code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="{{ $label }}">Kecamatan</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 {{ $inputBase }}" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('district_code', e ? e : null);
                            }
                        });"
                            wire:model.lazy="district_code" id="district_code">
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
                <div class="space-y-2">
                    <label class="{{ $label }}">Kelurahan</label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 {{ $inputBase }}" x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                                @this.set('sub_district_code', e ? e : null);
                            }
                        });"
                            wire:model.lazy="sub_district_code" id="sub_district_code">
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach ($subDistricts as $sub_district)
                                <option value="{{ $sub_district['code'] }}">{{ $sub_district['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('sub_district_code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Alamat --}}
            <div class="space-y-2">
                <label class="{{ $label }}">Alamat {!! $req !!}</label>
                <input type="text"
                    wire:model.defer="address"
                    class="{{ $inputBase }}"
                    placeholder="Masukkan Alamat">
            </div>

            {{-- RW + RT + kode pos--}}
            <div class="grid grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label class="{{ $label }}">Kode Pos</label>
                    <input type="number"
                        wire:model.defer="postcode"
                        class="{{ $inputBase }}"
                        placeholder="Masukkan Kode Pos">
                </div>

                <div class="space-y-2">
                    <label class="{{ $label }}">RW</label>
                    <input type="text"
                        wire:model.defer="rw"
                        class="{{ $inputBase }}"
                        placeholder="Masukkan RW">
                </div>

                <div class="space-y-2">
                    <label class="{{ $label }}">RT</label>
                    <input type="text"
                        wire:model.defer="rt"
                        class="{{ $inputBase }}"
                        placeholder="Masukkan RT">
                </div>
            </div>
        </div>

        {{-- FOOTER BUTTON (sticky bottom) --}}
        <div class="fixed inset-x-0 bottom-0 z-50 bg-white/85 backdrop-blur border-t border-slate-100">
            <div class="pb-[max(env(safe-area-inset-bottom),0.75rem)]"></div>
            <div class="px-5 sm:px-6 py-3">
                <button type="button"
                        wire:click="save"
                        class="w-full h-12 rounded-2xl bg-sky-400 text-white font-extrabold
                            shadow-[0_18px_40px_rgba(14,165,233,0.25)]
                            active:scale-[0.99] transition">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    {{-- Helper Alpine component (taruh sekali di bawah view / @push('scripts')) --}}
@endpush
