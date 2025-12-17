<div>
    @php
        $status = $transaction->status;
    @endphp
    @include('livewire.admin.consultation.consultation.detail.admin-consultation-consultation-detail-modal')
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Konsultasi Detail</h1>
            </div>
            @if (!in_array($status, ['completed', 'cancelled']))
                <div>
                    <a target="_blank" href="/user/consultation/patient/detail/{{ $transaction->patient_id }}"
                        class="btn btn-success">History Pasien</a>
                    <button wire:click="openModalAlergi()" class="btn btn-warning">
                        Buka Alergi Obat
                    </button>
                    <button wire:click="confirmSave()" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            @endif
        </div>
    </div>

    <div class="p-6 bg-white shadow rounded-lg mb-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Dokter</label>
                <p class="mt-1 text-gray-900 font-semibold">
                    {{ $transaction?->doctor?->name ?? $transaction->doctor_name }}
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Spesialisasi</label>
                <p class="mt-1 text-gray-900">{{ $transaction->doctor->userDetail->specialization ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Jam Praktik</label>
                <p class="mt-1 text-gray-900">
                    {{ $transaction?->controlDoctor?->start_time_get }} -
                    {{ $transaction?->controlDoctor?->end_time_get }}
                    WIB
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nomor Antrian Saat Ini</label>
                <p class="mt-1 text-2xl font-bold text-blue-600">{{ $transaction->code_consultation }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Pasien</label>
                <p class="mt-1 text-gray-900">{{ $transaction->patient_name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Poli</label>
                <p class="mt-1 text-orange-600 font-medium">{{ $transaction->location->name ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                <p class="mt-1 text-gray-600 font-medium">{{ $transaction?->patient?->userDetail?->birth_date ? Carbon\Carbon::parse($transaction->patient->userDetail->birth_date)->format('d F Y') : '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Umur</label>
                <p class="mt-1 text-gray-900">
                    @php
                        use Carbon\Carbon;

                        $birthDate = Carbon::parse($transaction->patient->userDetail->birth_date);
                        $now = Carbon::now();

                        $years = $birthDate->diff($now)->y;
                        $months = $birthDate->diff($now)->m;
                        $days = $birthDate->diff($now)->d;
                    @endphp

                    {{ $years }} tahun {{ $months }} bulan {{ $days }} hari
                </p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                <p class="mt-1 text-gray-900">{{ $transaction->patient->userDetail->address ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                <p class="mt-1 text-gray-900">{{ $transaction->patient->phone ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Asuransi</label>
                <p class="mt-1 text-gray-900">{{ $transaction->insurance->name ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nomor Asuransi</label>
                <p class="mt-1 text-gray-900">{{ $transaction->insurance_number ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Apakah Sudah Dilakukan Klaim Asuransi?</label>
                <p class="mt-1 text-gray-900">{{ $transaction->is_insurance_claim ? 'Ya' : 'Tidak' }}</p>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="overflow-x-auto  w-full">
            <nav class="flex w-full gap-2 px-2" aria-label="Tabs">
                @foreach ($get_tabs as $get_tab)
                    <button
                        onclick="
                            // Cancel any ongoing chart generation
                            if (typeof window.cancelChartGeneration === 'function') {
                                window.cancelChartGeneration();
                            }
                            // Blur any active input to trigger pending Livewire updates
                            if(document.activeElement && document.activeElement.tagName !== 'BUTTON') {
                                document.activeElement.blur();
                            }
                            // Small delay to let Livewire process the blur event
                            setTimeout(() => {
                                @this.call('changeTab', '{{ $get_tab }}');
                            }, 50);
                        "
                        wire:loading.attr="disabled"
                        wire:target="changeTab"
                        class="text-center px-4 py-2 text-sm font-medium transition-all duration-300 cursor-pointer rounded-2xl
                               {{ $tab === $get_tab ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-black' }}">
                        {{ Str::title(Str::replace('-', ' ', $get_tab)) }}
                    </button>
                @endforeach
            </nav>
        </div>
    </div>
    @if ($tab == 'diagnosa')
        <div class="space-y-6 mb-6">
            <div class="p-6 bg-white shadow rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- SOAP Fields -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900">SOAP Assessment</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Subjective <span
                                class="text-red-600">*</span></label>
                        <textarea wire:model.lazy="subjective" placeholder="Keluhan utama dan riwayat penyakit sekarang"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control h-20 auto-resize"></textarea>
                        @error('subjective')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Objective <span
                                class="text-red-600">*</span></label>
                        <textarea wire:model.lazy="objective" placeholder="Tanda vital, pemeriksaan fisik"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control h-20 auto-resize"></textarea>
                        @error('objective')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Assessment <span
                                class="text-red-600">*</span></label>
                        <textarea wire:model.lazy="assessment" placeholder="Diagnosis kerja dan diagnosis banding"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control h-20 auto-resize"></textarea>
                        @error('assessment')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Plan <span
                                class="text-red-600">*</span></label>
                        <textarea wire:model.lazy="plan" placeholder="Rencana terapi, edukasi, dan tindak lanjut"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control h-20 auto-resize"></textarea>
                        @error('plan')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Anjuran Kembali -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Anjuran Kembali Ke Klinik</label>
                        <textarea wire:model.lazy="return_recommendation" placeholder="Anjuran Kembali ke Klinik"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control h-20 auto-resize"></textarea>
                    </div>
                    <!-- Alergi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alergi Obat</label>
                        <textarea wire:model.lazy="allergy_name" placeholder="Alergi terhadap obat tertentu (jika ada)"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control h-20 auto-resize"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label for="transaction_nurses" class="block text-sm font-medium text-gray-700">Perawat</label>
                        <div wire:key="select-{{ rand() }}">
                            <select {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                                x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('transaction_nurses', e ? e : null);
                                    }
                                });" wire:model.lazy="transaction_nurses"
                                id="transaction_nurses" multiple>
                                <option value="">-- Pilih Perawat --</option>
                                @foreach ($nurses as $nurse)
                                    <option value="{{ $nurse['id'] }}">{{ $nurse['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-6 bg-white shadow rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- SATUSEHAT Condition Fields -->
                    {{-- <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900">Keluhan Utama</h3>
                    </div> --}}

                    <!-- SNOMED CT Code untuk Keluhan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SNOMED CT Code <span
                                class="text-red-600">*</span></label>
                        <div wire:key="snomed-{{ rand() }}">
                            <select multiple {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                                x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('snomed_code', e ? e : null);
                                    }
                                });" wire:model.lazy="snomed_code"
                                id="snomed_code">
                                <option value="">-- Pilih Snomed CD --</option>
                                @foreach ($master_consultation_snomed_cts as $master_consultation_snomed_ct)
                                    <option value="{{ $master_consultation_snomed_ct['code'] }}">
                                        {{ $master_consultation_snomed_ct['display'] }}
                                        ({{ $master_consultation_snomed_ct['code'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('snomed_code')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Mulai Keluhan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Onset Date Time <span
                                class="text-red-600">*</span></label>
                        <input type="datetime-local" wire:model.lazy="onset_datetime"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                            class="mt-1 form-control" />
                        @error('onset_datetime')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ICD-10 untuk Assessment -->
                    <div class="md:col-span-2 mt-4">
                        <h4 class="text-md font-medium text-gray-800 mb-2">ICD-10 Diagnosis (Optional)</h4>
                        @if (!in_array($status, ['completed', 'cancelled']))
                            <div class="flex items-center justify-between bg-gray-100 rounded-lg mb-2">
                                <div>
                                    <button wire:click="createTransactionIcd10()"
                                        class="mb-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                                        <i class="fa-solid fa-plus"></i> Tambahkan ICD 10
                                    </button>
                                </div>
                                <div>
                                    <div wire:key="transaction_icd10_tops-{{ rand() }}">
                                        <select multiple
                                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                            class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                                            style="width: 800px;" x-data x-ref="input" x-init="$($refs.input).selectize({
                                                dropdownParent: 'body',
                                                allowClear: true,
                                                plugins: ['clear_button'],
                                                onChange: function(e) {
                                                    @this.set('transaction_icd10_tops', e ? e : null);
                                                }
                                            });"
                                            wire:model.lazy="transaction_icd10_tops" id="transaction_icd10_tops">
                                            <option value="">-- Pilih ICD 10 --</option>
                                            @foreach ($topICD10s as $topICD10)
                                                <option value="{{ $topICD10['icd10_id'] }}">
                                                    {{ $topICD10['icd10']['display'] }}
                                                    ({{ $topICD10['icd10']['code'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('transaction_icd10_tops')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @forelse ($transaction_icd10s as $key => $transaction_icd10)
                            <div class="flex items-center justify-between bg-gray-100 p-3 rounded-lg mb-2">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $transaction_icd10['icd10_code'] ?? '-' }} |
                                        {{ $transaction_icd10['icd10_display'] ?? '-' }}
                                    </p>
                                </div>
                                @if (!in_array($status, ['completed', 'cancelled']))
                                    <button
                                        wire:click="confirmDeleteTransactionIcd10('{{ $transaction_icd10['id'] }}')"
                                        class="text-red-600 hover:text-red-800">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Tidak ada ICD-10 ditambahkan</p>
                        @endforelse
                    </div>
                </div>
            </div>
            {{-- <div class="p-6 bg-white shadow rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- SATUSEHAT Condition Fields -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900">Riwayat Penyakit</h3>
                </div>

                <!-- Riwayat Penyakit  untuk SATUSEHAT -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Riwayat Penyakit <span
                            class="text-red-600">*</span></label>
                    <textarea wire:model.lazy="description_secondary"
                        placeholder="Contoh: Demam menggigil sejak 2 hari yang lalu" {{ $status=='consultation' ? null
                        : 'disabled' }} class="mt-1 form-control h-16"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Ringkasan Riwayat penyakit yang akan dikirim ke SATUSEHAT
                    </p>
                    @error('description_secondary')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <div>
                    <label class="block text-sm font-medium text-gray-700">Verification Status <span
                            class="text-red-600">*</span></label>
                    <select wire:model.lazy="supporting_verification_status" {{ $status=='consultation' ? null
                        : 'disabled' }} class="mt-1 form-control">
                        <option value="">-- Pilih Status --</option>
                        @foreach ($master_consultation_verification_statuses as $master_consultation_verification_statuse)
                        <option value="{{ $master_consultation_verification_statuse['code'] }}">
                            {{ $master_consultation_verification_statuse['display'] }}
                            ({{ $master_consultation_verification_statuse['code'] }})
                        </option>
                        @endforeach
                    </select>
                    @error('supporting_verification_status')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Klinis -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Clinical Status <span
                            class="text-red-600">*</span></label>
                    <select wire:model.lazy="supporting_clinical_status" {{ $status=='consultation' ? null : 'disabled'
                        }} class="mt-1 form-control">
                        <option value="">-- Pilih Clinical Status --</option>
                        @foreach ($master_consultation_clinic_statuses as $master_consultation_clinic_statuse)
                        <option value="{{ $master_consultation_clinic_statuse['code'] }}">
                            {{ $master_consultation_clinic_statuse['display'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- SNOMED CT Code untuk Keluhan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">SNOMED CT Code <span
                            class="text-red-600">*</span></label>
                    <div wire:key="supporting_snomed-{{ rand() }}">
                        <select {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                            class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null
                            }} mt-1 form-control"
                            x-data x-ref="input" x-init="$($refs.input).selectize({
                            dropdownParent: 'body',
                            allowClear: true,
                            plugins: ['clear_button'],
                            onChange: function(e) {
                            @this.set('supporting_snomed_code', e ? e : null);
                            }
                            });"
                            wire:model.lazy="supporting_snomed_code" id="supporting_snomed_code">
                            <option value="">-- Pilih Snomed CD --</option>
                            @foreach ($master_consultation_snomed_cts as $master_consultation_snomed_ct)
                            <option value="{{ $master_consultation_snomed_ct['code'] }}">
                                {{ $master_consultation_snomed_ct['display'] }}
                                ({{ $master_consultation_snomed_ct['code'] }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @error('supporting_snomed_code')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Mulai Keluhan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Onset Date Time <span
                            class="text-red-600">*</span></label>
                    <input type="datetime-local" wire:model.lazy="supporting_onset_datetime" {{ $status=='consultation'
                        ? null : 'disabled' }} class="mt-1 form-control" />
                    @error('supporting_onset_datetime')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ICD-10 untuk Assessment -->
                <div class="md:col-span-2 mt-4">
                    <h4 class="text-md font-medium text-gray-800 mb-2">ICD-10 Diagnosis (Optional)</h4>
                    @if (!in_array($status, ['completed', 'cancelled']))
                    <button wire:click="createSupportingTransactionIcd10()"
                        class="mb-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                        <i class="fa-solid fa-plus"></i> Tambahkan ICD 10
                    </button>
                    @endif

                    @forelse ($supporting_transaction_icd10s as $key => $supporting_transaction_icd10)
                    <div class="flex items-center justify-between bg-gray-100 p-3 rounded-lg mb-2">
                        <div>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $supporting_transaction_icd10['icd10_code'] ?? '-' }} |
                                {{ $supporting_transaction_icd10['icd10_display'] ?? '-' }}
                            </p>
                        </div>
                        @if (!in_array($status, ['completed', 'cancelled']))
                        <button wire:click="confirmDeleteTransactionIcd10('{{ $supporting_transaction_icd10['id'] }}')"
                            class="text-red-600 hover:text-red-800">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        @endif
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">Tidak ada ICD-10 ditambahkan</p>
                    @endforelse
                </div>
            </div>
        </div> --}}
        </div>
    @elseif ($tab == 'tindakan')
        @if (!in_array($status, ['completed', 'cancelled']))
            <div class="md:col-span-2 mb-4">
                <button wire:click="createActions()"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md w-full"><i
                        class="fa-solid fa-plus"></i> Tambahkan Tindakan</button>
            </div>
        @endif
        <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1 center">No</th>
                            <th>Nama Tindakan</th>
                            <th>Harga</th>
                            <th style="width: 100px">Jumlah</th>
                            <th>Total</th>
                            <th>Perawat</th>
                            <th>Dokter</th>
                            <th>Deskripsi</th>
                            @if (!in_array($status, ['completed', 'cancelled']))
                                <th class="w-1 center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaction_actions as $key_transaction_action => $transaction_action)
                            <tr>
                                <td class="center">{{ $key_transaction_action + 1 }}</td>
                                <td>{{ $transaction_action['name'] ?? '-' }}</td>
                                <td>Rp{{ $transaction_action['price'] ?? '-' }}</td>
                                <td>
                                    @if (!in_array($status, ['completed', 'cancelled']))
                                        <input type="number" class="form-control" style="width: 150px"
                                            wire:model.lazy="transaction_actions.{{ $key_transaction_action }}.quantity">
                                    @else
                                        {{ $transaction_action['quantity'] ?? '-' }}
                                    @endif
                                </td>
                                <td>Rp{{ $transaction_action['sub_total_price'] ?? '-' }}</td>
                                <td>
                                    <div wire:key="select-{{ rand() }}-{{ $transaction_action['id'] }}">
                            <select {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                                x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('transaction_actions.{{ $key_transaction_action }}.nurse_id', e ? e : null);
                                    }
                                });" wire:model.lazy="transaction_actions.{{ $key_transaction_action }}.nurse_id"
                                id="transaction_actions.{{ $key_transaction_action }}.nurse_id">
                                <option value="">-- Pilih Perawat --</option>
                                @foreach ($perawats as $perawat)
                                    <option value="{{ $perawat['id'] }}">{{ $perawat['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </td>
                                <td>
                                    <div wire:key="select-{{ rand() }}-{{ $transaction_action['id'] }}">
                            <select {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                                x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('transaction_actions.{{ $key_transaction_action }}.doctor_id', e ? e : null);
                                    }
                                });" wire:model.lazy="transaction_actions.{{ $key_transaction_action }}.doctor_id"
                                id="transaction_actions.{{ $key_transaction_action }}.doctor_id">
                                <option value="">-- Pilih Dokter --</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor['id'] }}">{{ $doctor['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </td>
                                <td>
                                    @if (!in_array($status, ['completed', 'cancelled']))
                                        <input type="text" class="form-control"
                                            wire:model.lazy="transaction_actions.{{ $key_transaction_action }}.description"
                                            placeholder="Masukan Deskripsi">
                                    @else
                                        {{ $transaction_action['description'] ?? '-' }}
                                    @endif
                                </td>
                                @if (!in_array($status, ['completed', 'cancelled']))
                                    <td class="center">
                                        <div class="flex items-center">
                                            <button
                                                class="btn btn-icon text-red-600 hover:text-red-800 transition-colors edit-btn"
                                                wire:click="confirmDeleteAction('{{ $transaction_action['id'] }}')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="no-data">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif ($tab == 'bukti-tindakan')
        @if (!in_array($status, ['completed', 'cancelled']))
            <div class="md:col-span-2 mb-4">
                <button wire:click="createProofOfAction()"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md w-full"><i
                        class="fa-solid fa-plus"></i> Tambahkan Bukti Tindakan</button>
            </div>
        @endif
        <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1 center">No</th>
                            <th>Deskripsi</th>
                            <th>Sebelum Tindakan</th>
                            <th>Setelah Tindakan</th>
                            @if (!in_array($status, ['completed', 'cancelled']))
                                <th class="w-1 center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proof_of_actions as $key_proof_of_action => $proof_of_action)
                            <tr>
                                <td class="center">{{ $key_proof_of_action + 1 }}</td>
                                <td>{{ $proof_of_action['description'] ?? '-' }}</td>
                                <td>
                                    <img src="{{ $proof_of_action['before_photo'] ? asset('storage/' . $proof_of_action['before_photo']) : asset('asset/img/No-Image-Placeholder.svg.png') }}"
                                        alt="Sebelum Tindakan" style="width: 250px; height: 250px;"
                                        class=" object-cover rounded-lg cursor-pointer" data-easyzoom="true"
                                        id="before-image-{{ $proof_of_action['id'] }}">
                                </td>
                                <td>
                                    <img src="{{ $proof_of_action['after_photo'] ? asset('storage/' . $proof_of_action['after_photo']) : asset('asset/img/No-Image-Placeholder.svg.png') }}"
                                        alt="Setelah Tindakan" style="width: 250px; height: 250px;"
                                        class=" object-cover rounded-lg cursor-pointer" data-easyzoom="true"
                                        id="after-image-{{ $proof_of_action['id'] }}">
                                </td>
                                @if (!in_array($status, ['completed', 'cancelled']))
                                    <td class="center">
                                        <div class="flex items-center">
                                            <button
                                                class="btn btn-icon text-red-600 hover:text-red-800 transition-colors edit-btn"
                                                wire:click="confirmDeleteProofOfAction('{{ $proof_of_action['id'] }}')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="no-data">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif ($tab == 'resep')
        @if (!in_array($status, ['completed', 'cancelled']))
            <div class="md:col-span-2 mb-4">
                <button wire:click="createMedicine()"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md w-full"><i
                        class="fa-solid fa-plus"></i> Tambahkan Resep</button>
            </div>
        @endif
        <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr class="border-b">
                            <th>Produk</th>
                            <th>Quantity Request</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th class="py-2 w-8"></th>
                            {{-- @if ($transaction->status == 'draft')
                        @endif --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recipes as $key_recipe => $recipe)
                            <tr class="border-t-4">
                                <td colspan="4" class="py-3 px-2">
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium text-blue-600"
                                            style="width: {{ $recipe['is_single'] ? '10%' : '15%' }};">/R-{{ $key_recipe + 1 }}</span>
                                        <select {{ !in_array($status, ['completed', 'cancelled']) ? '' : 'disabled' }}
                                            class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} text-sm border rounded px-2 py-1"
                                            wire:model.lazy='recipes.{{ $key_recipe }}.medicine_type_id'
                                            style="width: 50%;">
                                            <option value="">Jenis Resep</option>
                                            @foreach ($medicine_types as $medicine_type)
                                                <option value="{{ $medicine_type['id'] }}">
                                                    {{ $medicine_type['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="flex items-center border rounded px-2 py-1 bg-gray-100 cursor-not-allowed"
                                            style="width: 50%;">
                                            <span class="text-gray-500 mr-2 select-none">Rp</span>
                                            <input type="text" disabled
                                                wire:model='recipes.{{ $key_recipe }}.price_service_one'
                                                placeholder="Jasa 1"
                                                class="text-sm bg-gray-100 text-gray-500 focus:outline-none w-full cursor-not-allowed" />
                                        </div>
                                        <input type="text"
                                            wire:model.lazy='recipes.{{ $key_recipe }}.numero_recipe'
                                            placeholder="Numero Resep"
                                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                            class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} text-sm border rounded px-2 py-1"
                                            style="width: 50%;">
                                        @if (!$recipe['is_single'])
                                            @if (in_array($transaction->status, ['consultation']))
                                                {{-- @if (count($recipe['details']) > 0) --}}
                                                <button class="text-blue-500 hover:text-blue-700"
                                                    wire:click="addDetail('{{ $recipe['id'] }}')">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                                {{-- @endif --}}
                                            @endif
                                        @endif
                                        @if (in_array($transaction->status, ['consultation']))
                                            <button class="text-red-600 hover:text-red-800 mx-1"
                                                wire:click="confirmDeleteTransactionRecipe('{{ $recipe['id'] }}')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                    <div class="mt-2 text-sm text-gray-600">
                                        <input type="text"
                                            wire:model.lazy='recipes.{{ $key_recipe }}.description'
                                            placeholder="Informasi Tambahan Aturan Pakai"
                                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                            class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} w-full border rounded px-2 py-1">
                                    </div>
                                </td>
                            </tr>
                            @if (!empty($recipe['details']))
                                @forelse ($recipe['details'] as $index_detail => $item)
                                    <tr class="border-b">
                                        <td class="py-2" colspan="{{ !$recipe['is_single'] ? 1 : 2 }}">
                                            <p class="font-medium">{{ $item['product_name'] }}</p>
                                            <p class="text-xs text-gray-500">
                                                @Rp{{ number_format($item['price'], 0, ',', '.') }}</p>
                                        </td>
                                        @if (!$recipe['is_single'])
                                            <td class="py-2">
                                                <input
                                                    wire:model.lazy="recipes.{{ $key_recipe }}.details.{{ $index_detail }}.quantity_real"
                                                    type="text" placeholder="Dosis Obat"
                                                    {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                                    class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} text-sm border rounded px-2 py-1"
                                                    style="width: 100%;">
                                            </td>
                                        @endif
                                        <td class="py-2 text-center">
                                            {{ $item['quantity'] }}
                                        </td>
                                        <td class="py-2 text-right">
                                            Rp{{ number_format($item['sub_total_price'], 0, ',', '.') }}</td>
                                        <td class="py-2 text-center">
                                            @if (in_array($transaction->status, ['consultation']))
                                                <button
                                                    wire:click="confirmDeleteTransactionDetail('{{ $item['id'] }}')"
                                                    class="text-red-500 hover:text-red-700"><i
                                                        class="fas fa-trash"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="border-b">
                                        <td colspan="7" class="py-2 text-center text-gray-500">Tidak ada detail
                                            produk</td>
                                    </tr>
                                @endforelse
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="no-data">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif ($tab == 'jadwal-kontrol')
        <div class="space-y-6 mb-6">
            <!-- SECTION 1: Informasi Umum Produk -->
            <div class="p-6 bg-white shadow rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="mb-4">
                        <label for="date" class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <input type="date" id="date" wire:model.lazy="date"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                            class="mt-1 form-control">
                    </div>
                    <div class="mb-4">
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700">Dokter</label>
                        <div wire:key="select-{{ rand() }}">
                            <select {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                                x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('doctor_id', e ? e : null);
                                    }
                                });" wire:model.lazy="doctor_id"
                                id="doctor_id">
                                <option value="">-- Pilih Dokter --</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor['id'] }}">{{ $doctor['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="location_id" class="block text-sm font-medium text-gray-700">Poli</label>
                        <div wire:key="select-{{ rand() }}">
                            <select {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                                class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                                x-data x-ref="input" x-init="$($refs.input).selectize({
                                    dropdownParent: 'body',
                                    allowClear: true,
                                    plugins: ['clear_button'],
                                    onChange: function(e) {
                                        @this.set('location_id', e ? e : null);
                                    }
                                });" wire:model.lazy="location_id"
                                id="location_id">
                                <option value="">-- Pilih Poli --</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location['id'] }}">{{ $location['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="description_control"
                        class="block text-sm font-medium text-gray-700">Keterangan</label>
                    <textarea id="description_control" wire:model.lazy="description_control" rows="3"
                        {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control"
                        placeholder="Masukkan keterangan jadwal kontrol"></textarea>
                </div>
                <div>
                    <label for="products" class="block text-sm font-medium text-gray-700">Tindakan</label>
                    <div wire:key="select-{{ rand() }}">
                        <select {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                            class="{{ in_array($status, ['completed', 'cancelled']) ? 'bg-gray-100 cursor-not-allowed' : null }} mt-1 form-control"
                            x-data x-ref="input" x-init="$($refs.input).selectize({
                                dropdownParent: 'body',
                                allowClear: true,
                                plugins: ['clear_button'],
                                onChange: function(e) {
                                    @this.set('products', e ? e : null);
                                }
                            });" wire:model.lazy="products" id="products"
                            multiple>
                            <option value="">-- Pilih Tindakan --</option>
                            @foreach ($productGets as $productGet)
                                <option value="{{ $productGet->name }}">{{ $productGet->sku_number }} -
                                    {{ $productGet->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($tab == 'rujukan')
        <div class="space-y-6 mb-6">
            <!-- SECTION 1: Informasi Umum Produk -->
            <div class="p-6 bg-white shadow rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rujukan Ke</label>
                        <input type="text" wire:model.lazy="hospital_name" placeholder="Contoh: Rumah Sakit XYZ"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                            class="mt-1 form-control" />
                        @error('hospital_name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dokter Rujukan</label>
                        <input type="text" wire:model.lazy="doctor_name" placeholder="Contoh: Dr. John Doe"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                            class="mt-1 form-control" />
                        @error('doctor_name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Rujukan</label>
                        <input type="date" wire:model.lazy="date_refer"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }}
                            class="mt-1 form-control" />
                        @error('date_refer')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-gray-700">Keterangan Rujukan</label>
                        <textarea wire:model.lazy="description_refer" placeholder="Contoh: Pasien perlu dirujuk untuk penanganan lebih lanjut"
                            {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} class="mt-1 form-control h-24"></textarea>
                        @error('description_refer')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    @elseif($tab == 'observasi')
        <div class="px-6 py-4 text-gray-600">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="mb-4">
                    <label for="weight" class="block text-sm font-medium text-gray-700">Berat Badan</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="weight"
                            wire:model.lazy="weight"
                            onblur="setTimeout(() => { if(typeof window.refreshGrowthCharts === 'function') window.refreshGrowthCharts(); }, 100);"
                            placeholder="Masukkan Berat Badan"
                            class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            kg
                        </span>
                    </div>
                    @error('weight')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="height" class="block text-sm font-medium text-gray-700">Tinggi Badan</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="height"
                            wire:model.lazy="height"
                            onblur="setTimeout(() => { if(typeof window.refreshGrowthCharts === 'function') window.refreshGrowthCharts(); }, 100);"
                            placeholder="Masukkan Tinggi Badan"
                            class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            cm
                        </span>
                    </div>
                    @error('height')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="head_circumference" class="block text-sm font-medium text-gray-700">Lingkar
                        Kepala</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="head_circumference" wire:model.lazy="head_circumference"
                            placeholder="Masukkan Lingkar Kepala" class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            cm
                        </span>
                    </div>
                    @error('head_circumference')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="body_temperature" class="block text-sm font-medium text-gray-700">Suhu Tubuh</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="body_temperature" wire:model.lazy="body_temperature"
                            placeholder="Masukkan Suhu Tubuh" class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border bgiorder-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            °C
                        </span>
                    </div>
                    @error('body_temperature')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="heart_rate" class="block text-sm font-medium text-gray-700">Detak Jantung</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="heart_rate" wire:model.lazy="heart_rate" placeholder="Masukkan Detak Jantung"
                            class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            bpm
                        </span>
                    </div>
                    @error('heart_rate')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="breathing" class="block text-sm font-medium text-gray-700">Pernafasan</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="breathing" wire:model.lazy="breathing" placeholder="Masukkan Pernafasan"
                            class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            /menit
                        </span>
                    </div>
                    @error('breathing')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="blood_pressure_sistole" class="block text-sm font-medium text-gray-700">Tekanan Darah
                        Sistolik</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="blood_pressure_sistole" wire:model.lazy="blood_pressure_sistole"
                            placeholder="Masukkan Tekanan Darah Sistolik" class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            mmHg
                        </span>
                    </div>
                    @error('blood_pressure_sistole')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="blood_pressure_diastole" class="block text-sm font-medium text-gray-700">Tekanan Darah
                        Diastolik</label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <input {{ in_array($status, ['completed', 'cancelled']) ? 'disabled' : null }} type="text"
                            id="blood_pressure_diastole" wire:model.lazy="blood_pressure_diastole"
                            placeholder="Masukkan Tekanan Darah Diastolik" class="form-control rounded-r-none">
                        <span
                            class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                            mmHg
                        </span>
                    </div>
                    @error('blood_pressure_diastole')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- WHO Growth Chart for Children --}}
            <div class="mt-6">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-4 rounded-t-xl">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 00-2-2m0 0h2a2 2 0 012-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Grafik Pertumbuhan Anak (WHO Standard)
                    </h3>
                    <p class="text-indigo-100 text-sm mt-1">
                        Monitoring pertumbuhan berdasarkan standar WHO
                        @if($transaction?->patient?->userDetail?->birth_date)
                            - Usia: {{ \Carbon\Carbon::parse($transaction->patient->userDetail->birth_date)->age }} tahun
                        @else
                            - <span class="text-yellow-300">⚠️ Tanggal lahir tidak tersedia, menggunakan estimasi</span>
                        @endif
                    </p>
                </div>
                <div class="bg-white p-6 rounded-b-xl border-x border-b border-indigo-200">
                    @if(!$transaction?->patient?->userDetail?->birth_date)
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">
                                        <strong>Perhatian:</strong> Tanggal lahir pasien belum terisi. Chart menggunakan estimasi usia 24 bulan untuk perhitungan.
                                        Untuk hasil yang akurat, silakan lengkapi data tanggal lahir pasien.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @include('livewire.admin.consultation.consultation.detail.partials.growth-chart')
                </div>
            </div>
        </div>
    @endif

    <!-- Card Total Biaya -->
    <div class="bg-white/90 backdrop-blur-sm rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="p-6">
            <div class="text-center">
                <div
                    class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-receipt text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Biaya Konsultasi</h3>
                <p class="text-4xl font-bold text-gray-800 mb-2">
                    Rp{{ number_format($transaction->grand_total_price ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-sm text-red-500">
                    Biaya Belum Termasuk Biaya Produk Pendukung
                </p>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        let currentStream = null;
        let availableCameras = [];
        let isDetectingCameras = false;
        let activeCamera = {
            before: null,
            after: null
        };

        // Initialize camera detection when button is clicked
        function initializeCameraSelect(type) {
            setTimeout(() => {
                detectCameras(type);
            }, 100);
        }

        // Event handler when camera dropdown selection changes
        function onCameraChange(type) {
            const select = document.getElementById(`camera-${type}-select`);
            const selectedDeviceId = select.value;

            if (selectedDeviceId) {
                console.log(`Camera changed for ${type}:`, selectedDeviceId);
                activeCamera[type] = selectedDeviceId;
                openCameraWithDeviceId(type, selectedDeviceId);
            } else {
                // If no camera selected, stop current camera
                stopCamera(type);
            }
        }

        async function detectCameras(type) {
            if (isDetectingCameras) return;

            isDetectingCameras = true;
            const select = document.getElementById(`camera-${type}-select`);

            try {
                select.innerHTML = '<option value="">Mendeteksi kamera...</option>';

                // Check if browser supports getUserMedia
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    throw new Error('Browser tidak mendukung akses kamera');
                }

                console.log('Requesting camera permission...');

                // Request permission and get temporary stream to trigger permission dialog
                const tempStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: false
                });

                // Stop temporary stream immediately
                tempStream.getTracks().forEach(track => track.stop());

                console.log('Permission granted, enumerating devices...');

                // Now enumerate devices (labels will be available after permission is granted)
                const devices = await navigator.mediaDevices.enumerateDevices();
                availableCameras = devices.filter(device => device.kind === 'videoinput');

                console.log('Found cameras:', availableCameras);

                // Populate select options
                select.innerHTML = '<option value="">Pilih kamera...</option>';

                if (availableCameras.length === 0) {
                    select.innerHTML = '<option value="">Tidak ada kamera ditemukan</option>';
                } else {
                    availableCameras.forEach((camera, index) => {
                        const option = document.createElement('option');
                        option.value = camera.deviceId;

                        // Use label if available, otherwise create generic name
                        let label = camera.label;
                        if (!label || label.trim() === '') {
                            label = `Kamera ${index + 1}`;
                        }

                        // Add more descriptive names based on common patterns
                        if (label.toLowerCase().includes('integrated') || label.toLowerCase().includes(
                                'built-in')) {
                            label += ' (Built-in)';
                        } else if (label.toLowerCase().includes('usb')) {
                            label += ' (USB)';
                        } else if (label.toLowerCase().includes('virtual')) {
                            label += ' (Virtual)';
                        }

                        option.textContent = label;
                        select.appendChild(option);
                    });
                }

                // Also populate the other camera select if it exists
                const otherType = type === 'before' ? 'after' : 'before';
                const otherSelect = document.getElementById(`camera-${otherType}-select`);
                if (otherSelect && otherSelect.innerHTML.includes('Memuat kamera')) {
                    populateSelect(otherSelect);
                }

            } catch (error) {
                console.error('Error detecting cameras:', error);

                let errorMessage = 'Tidak dapat mendeteksi kamera';
                if (error.name === 'NotAllowedError') {
                    errorMessage = 'Izin kamera ditolak - refresh halaman dan izinkan akses kamera';
                } else if (error.name === 'NotFoundError') {
                    errorMessage = 'Tidak ada kamera ditemukan';
                } else if (error.name === 'NotSupportedError') {
                    errorMessage = 'Browser tidak mendukung akses kamera';
                }

                select.innerHTML = `<option value="">${errorMessage}</option>`;
            } finally {
                isDetectingCameras = false;
            }
        }

        function populateSelect(select) {
            select.innerHTML = '<option value="">Pilih kamera...</option>';

            availableCameras.forEach((camera, index) => {
                const option = document.createElement('option');
                option.value = camera.deviceId;

                let label = camera.label || `Kamera ${index + 1}`;
                if (label.toLowerCase().includes('integrated') || label.toLowerCase().includes('built-in')) {
                    label += ' (Built-in)';
                } else if (label.toLowerCase().includes('usb')) {
                    label += ' (USB)';
                }

                option.textContent = label;
                select.appendChild(option);
            });
        }

        function openCameraWithDeviceId(type, deviceId) {
            const constraints = {
                video: {
                    deviceId: {
                        exact: deviceId
                    },
                    width: {
                        ideal: 1280
                    },
                    height: {
                        ideal: 720
                    }
                }
            };

            // Stop existing stream if any
            stopCamera(type);

            navigator.mediaDevices.getUserMedia(constraints)
                .then(function(stream) {
                    currentStream = stream;
                    const video = document.getElementById(`camera-${type}-video`);
                    const preview = document.getElementById(`camera-${type}-preview`);
                    const button = document.getElementById(`camera-${type}-button`);
                    const result = document.getElementById(`camera-${type}-result`);

                    video.srcObject = stream;
                    preview.style.display = 'block';
                    button.style.display = 'none';
                    result.style.display = 'none';

                    console.log(`Camera ${type} started successfully with device:`, deviceId);
                })
                .catch(function(error) {
                    console.error('Error accessing camera:', error);
                    handleCameraError(error);

                    // Reset dropdown to no selection on error
                    const select = document.getElementById(`camera-${type}-select`);
                    select.selectedIndex = 0;
                });
        }

        // Legacy function for backward compatibility
        function openCamera(type) {
            const selectedDeviceId = document.getElementById(`camera-${type}-select`).value;

            if (!selectedDeviceId) {
                alert('Silakan pilih kamera terlebih dahulu');
                return;
            }

            openCameraWithDeviceId(type, selectedDeviceId);
        }

        function restartCamera(type) {
            const selectedDeviceId = activeCamera[type] || document.getElementById(`camera-${type}-select`).value;

            if (selectedDeviceId) {
                openCameraWithDeviceId(type, selectedDeviceId);
            } else {
                alert('Silakan pilih kamera terlebih dahulu');
            }
        }

        function capturePhoto(type) {
            const video = document.getElementById(`camera-${type}-video`);
            const canvas = document.getElementById(`camera-${type}-canvas`);
            const context = canvas.getContext('2d');
            const preview = document.getElementById(`camera-${type}-preview`);
            const result = document.getElementById(`camera-${type}-result`);
            const image = document.getElementById(`camera-${type}-image`);

            // Set canvas size to match video
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            // Draw video frame to canvas
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Convert canvas to data URL with better quality
            const dataURL = canvas.toDataURL('image/jpeg', 0.9);

            // Show captured image
            image.src = dataURL;
            preview.style.display = 'none';
            result.style.display = 'block';

            // Stop camera stream
            stopCamera(type);

            // Convert data URL to blob and send to Livewire
            fetch(dataURL)
                .then(res => res.blob())
                .then(blob => {
                    const file = new File([blob], `camera-${type}-${Date.now()}.jpg`, {
                        type: 'image/jpeg'
                    });

                    // Trigger Livewire file upload
                    const property = type === 'before' ? 'before_photo' : 'after_photo';
                    @this.upload(property, file,
                        (uploadedFilename) => {
                            console.log('Photo uploaded successfully:', uploadedFilename);
                        },
                        (error) => {
                            console.error('Upload error:', error);
                            alert('Gagal mengunggah foto. Silakan coba lagi.');
                            deletePhoto(type);
                        }
                    );
                })
                .catch(error => {
                    console.error('Error processing captured photo:', error);
                    alert('Gagal memproses foto. Silakan coba lagi.');
                    deletePhoto(type);
                });
        }

        function deletePhoto(type) {
            const result = document.getElementById(`camera-${type}-result`);
            const button = document.getElementById(`camera-${type}-button`);
            const image = document.getElementById(`camera-${type}-image`);

            // Clear the image
            image.src = '';
            result.style.display = 'none';
            button.style.display = 'block';

            // Clear Livewire property
            const property = type === 'before' ? 'before_photo' : 'after_photo';
            @this.set(property, null);
        }

        function stopCamera(type) {
            if (currentStream) {
                currentStream.getTracks().forEach(track => track.stop());
                currentStream = null;
            }

            const preview = document.getElementById(`camera-${type}-preview`);
            const button = document.getElementById(`camera-${type}-button`);

            if (preview) preview.style.display = 'none';
            if (button) button.style.display = 'block';
        }

        function handleCameraError(error) {
            let errorMessage = 'Tidak dapat mengakses kamera.';

            switch (error.name) {
                case 'NotAllowedError':
                    errorMessage = 'Izin kamera ditolak. Silakan izinkan akses kamera di browser dan refresh halaman.';
                    break;
                case 'NotFoundError':
                    errorMessage = 'Kamera tidak ditemukan pada perangkat ini.';
                    break;
                case 'NotSupportedError':
                    errorMessage = 'Browser tidak mendukung akses kamera.';
                    break;
                case 'OverconstrainedError':
                    errorMessage = 'Kamera yang dipilih tidak mendukung pengaturan yang diminta.';
                    break;
                case 'SecurityError':
                    errorMessage = 'Akses kamera diblokir karena alasan keamanan. Pastikan menggunakan HTTPS.';
                    break;
                default:
                    errorMessage = `Error kamera: ${error.message}`;
            }

            alert(errorMessage);
        }

        // Clean up camera when page/modal is closed
        window.addEventListener('beforeunload', function() {
            stopCamera('before');
            stopCamera('after');
        });

        // Listen for Livewire navigation
        document.addEventListener('livewire:navigated', function() {
            availableCameras = [];
            activeCamera = {
                before: null,
                after: null
            };
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('textarea.auto-resize').forEach(function(textarea) {
                textarea.style.overflow = 'hidden';
                textarea.style.resize = 'none';

                const resize = () => {
                    textarea.style.height = 'auto';
                    textarea.style.height = textarea.scrollHeight + 'px';
                };

                textarea.addEventListener('input', resize);
                resize(); // Initial call
            });
        });
    </script>

    {{-- WHO Growth Chart JavaScript --}}
    <script>
    console.log('🚀 === GROWTH CHART SCRIPT LOADING ===');

   if (typeof Chart === 'undefined') {
        console.log('📦 Loading Chart.js CDN...');
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
        chartScript.onload = function() {
            console.log('✅ Chart.js loaded successfully');
            initGrowthChartSystem();
        };
        chartScript.onerror = function() {
            console.error('❌ Failed to load Chart.js from CDN');
        };
        document.head.appendChild(chartScript);
    } else {
        console.log('✅ Chart.js already available');
        initGrowthChartSystem();
    }

    function initGrowthChartSystem() {
        console.log('🎯 Initializing Growth Chart System...');

        window.growthCharts = window.growthCharts || {bbU: null, pbU: null, bbPb: null};
        window.chartGenerationCancelled = false; // Flag to cancel chart generation

        window.cancelChartGeneration = function() {
            console.log('🛑 Cancelling chart generation...');
            window.chartGenerationCancelled = true;

            // Destroy existing charts to free memory
            if (window.growthCharts.bbU) {
                window.growthCharts.bbU.destroy();
                window.growthCharts.bbU = null;
            }
            if (window.growthCharts.pbU) {
                window.growthCharts.pbU.destroy();
                window.growthCharts.pbU = null;
            }
            if (window.growthCharts.bbPb) {
                window.growthCharts.bbPb.destroy();
                window.growthCharts.bbPb = null;
            }
        };

        window.refreshGrowthCharts = function() {
            // Reset cancellation flag
            window.chartGenerationCancelled = false;

            console.log('');
            console.log('🔄 ========================================');
            console.log('🔄 REFRESH GROWTH CHARTS STARTED');
            console.log('🔄 ========================================');

            const weightInput = document.getElementById('weight');
            const heightInput = document.getElementById('height');

            console.log('🔍 Searching for inputs...');
            console.log('   Weight input:', !!weightInput, weightInput);
            console.log('   Height input:', !!heightInput, heightInput);

            if (!weightInput || !heightInput) {
                console.error('❌ INPUTS NOT FOUND!');
                console.error('💡 Make sure you are in OBSERVASI tab');
                // Not in observasi tab, skip chart generation
                return;
            }

            const weight = parseFloat(weightInput.value) || 0;
            const height = parseFloat(heightInput.value) || 0;

            console.log('📊 Values:', {weight, height});

            const birthDate = '{{ $transaction?->patient?->userDetail?->birth_date ?? "" }}';
            console.log('👶 Birth Date:', birthDate || '(not set)');

            const ageMonths = calculateAgeInMonths(birthDate);
            console.log('👶 Age:', ageMonths, 'months');

            if (weight <= 0 || height <= 0 || ageMonths <= 0) {
                console.warn('⚠️ Data tidak lengkap untuk grafik pertumbuhan:', {weight, height, ageMonths});
                console.warn('Mohon lengkapi: Berat: ' + weight + ' kg, Tinggi: ' + height + ' cm, Usia: ' + ageMonths + ' bulan');
                return;
            }

            console.log('✅ All validations passed!');

            // Use requestAnimationFrame for non-blocking execution
            requestAnimationFrame(() => {
                // Check if generation was cancelled
                if (window.chartGenerationCancelled) {
                    console.log('⏭️ Chart generation was cancelled');
                    return;
                }

                try {
                    updateAllCharts(weight, height, ageMonths);
                    console.log('✅ Charts updated successfully!');
                } catch (error) {
                    console.error('❌ Error updating charts:', error);
                    console.error('Error message:', error.message);
                }

                console.log('🔄 ========================================');
                console.log('🔄 COMPLETED');
                console.log('🔄 ========================================');
            });
        };

        function calculateAgeInMonths(birthDate) {
            if (!birthDate || birthDate === '') {
                console.warn('⚠️ No birth date, using default 24 months');
                return 24;
            }
            try {
                const birth = new Date(birthDate);
                const now = new Date();
                const months = (now.getFullYear() - birth.getFullYear()) * 12 + (now.getMonth() - birth.getMonth());
                return Math.max(1, months);
            } catch (error) {
                console.error('❌ Age calculation error:', error);
                return 24;
            }
        }

        function calculateZScore(value, mean, sd) {
            return ((value - mean) / sd).toFixed(2);
        }

        function getStatusClass(zScore) {
            const z = parseFloat(zScore);
            if (z < -2) return {class: 'bg-red-100 text-red-800', status: 'Kurang', color: '#ef4444'};
            if (z > 2) return {class: 'bg-orange-100 text-orange-800', status: 'Berlebih', color: '#f59e0b'};
            return {class: 'bg-green-100 text-green-800', status: 'Normal', color: '#10b981'};
        }

        function updateAllCharts(weight, height, ageMonths) {
            console.log('📊 Calculating WHO standards...');

            // More accurate WHO reference data based on age
            // This is still simplified - for production, use complete WHO LMS tables
            const whoData = {
                bbU: {
                    mean: 3.3 + (ageMonths * 0.35) - (ageMonths > 24 ? (ageMonths - 24) * 0.02 : 0),
                    sd: 0.4 + (ageMonths * 0.04)
                },
                pbU: {
                    mean: 49.9 + (ageMonths * 1.5) - (ageMonths > 24 ? (ageMonths - 24) * 0.05 : 0),
                    sd: 1.9 + (ageMonths * 0.03)
                },
                bbPb: {
                    // Weight-for-height is more complex
                    mean: -5.5 + (height * 0.17),
                    sd: 0.8 + (height * 0.015)
                }
            };

            console.log('📐 WHO Reference Values (Age:', ageMonths, 'months):');
            console.log('   BB/U → Mean:', whoData.bbU.mean.toFixed(2), 'kg, SD:', whoData.bbU.sd.toFixed(2));
            console.log('   PB/U → Mean:', whoData.pbU.mean.toFixed(2), 'cm, SD:', whoData.pbU.sd.toFixed(2));
            console.log('   BB/PB → Mean:', whoData.bbPb.mean.toFixed(2), 'kg, SD:', whoData.bbPb.sd.toFixed(2));

            const zBbU = calculateZScore(weight, whoData.bbU.mean, whoData.bbU.sd);
            const zPbU = calculateZScore(height, whoData.pbU.mean, whoData.pbU.sd);
            const zBbPb = calculateZScore(weight, whoData.bbPb.mean, whoData.bbPb.sd);

            console.log('📊 Calculated Z-Scores:');
            console.log('   BB/U:', zBbU, '→', getInterpretation(parseFloat(zBbU)));
            console.log('   PB/U:', zPbU, '→', getInterpretation(parseFloat(zPbU)));
            console.log('   BB/PB:', zBbPb, '→', getInterpretation(parseFloat(zBbPb)));

            updateChart('bbU', zBbU, ageMonths, weight);
            updateChart('pbU', zPbU, ageMonths, height);
            updateChart('bbPb', zBbPb, height, weight);

            updateRecommendations(zBbU, zPbU, zBbPb, weight, height, ageMonths);
        }

        function getInterpretation(z) {
            if (z < -3) return 'Severely Below';
            if (z < -2) return 'Below Normal';
            if (z > 3) return 'Severely Above';
            if (z > 2) return 'Above Normal';
            return 'Normal';
        }

        function updateChart(type, zScore, xValue, yValue) {
            const status = getStatusClass(parseFloat(zScore));

            const statusEl = document.getElementById(`${type}Status`);
            const ratingEl = document.getElementById(`${type}Rating`);
            const zEl = document.getElementById(`${type}Z`);
            const summaryEl = document.getElementById(`${type}Summary`);

            if (statusEl) statusEl.textContent = status.status;
            if (ratingEl) ratingEl.className = `text-center py-2 rounded-lg font-semibold ${status.class}`;
            if (zEl) zEl.textContent = zScore;
            if (summaryEl) summaryEl.textContent = `Z-Score: ${zScore} (${status.status})`;

            createChart(type, xValue, yValue, status.color);
        }

        function createChart(type, xValue, yValue, color) {
            const ctx = document.getElementById(`${type}Chart`);
            if (!ctx) {
                console.error(`❌ Canvas ${type}Chart not found`);
                return;
            }

            if (window.growthCharts[type]) {
                window.growthCharts[type].destroy();
            }

            const maxX = Math.max(60, Math.ceil(xValue) + 10);

            // Generate WHO reference lines for different Z-scores
            // This creates the characteristic WHO growth chart appearance
            const whoLines = {
                '-3SD': {color: '#dc2626', data: [], label: '-3 SD'},
                '-2SD': {color: '#f97316', data: [], label: '-2 SD'},
                '-1SD': {color: '#fbbf24', data: [], label: '-1 SD'},
                'Median': {color: '#10b981', data: [], label: 'Median (0)'},
                '+1SD': {color: '#fbbf24', data: [], label: '+1 SD'},
                '+2SD': {color: '#f97316', data: [], label: '+2 SD'},
                '+3SD': {color: '#dc2626', data: [], label: '+3 SD'}
            };

            // Calculate reference values for each age point
            // OPTIMIZED: Use step of 2 instead of 1 to reduce data points by 50%
            const step = 2;
            for (let age = 0; age < maxX; age += step) {
                // Check if generation was cancelled
                if (window.chartGenerationCancelled) {
                    console.log('⏭️ Chart data generation cancelled mid-loop');
                    return;
                }

                let mean, sd;

                if (type === 'bbU') {
                    mean = 3.3 + (age * 0.35) - (age > 24 ? (age - 24) * 0.02 : 0);
                    sd = 0.4 + (age * 0.04);
                } else if (type === 'pbU') {
                    mean = 49.9 + (age * 1.5) - (age > 24 ? (age - 24) * 0.05 : 0);
                    sd = 1.9 + (age * 0.03);
                } else { // bbPb - use height as x-axis
                    const heightAtAge = 49.9 + (age * 1.5);
                    mean = -5.5 + (heightAtAge * 0.17);
                    sd = 0.8 + (heightAtAge * 0.015);
                }

                whoLines['-3SD'].data.push(mean - (3 * sd));
                whoLines['-2SD'].data.push(mean - (2 * sd));
                whoLines['-1SD'].data.push(mean - (sd));
                whoLines['Median'].data.push(mean);
                whoLines['+1SD'].data.push(mean + sd);
                whoLines['+2SD'].data.push(mean + (2 * sd));
                whoLines['+3SD'].data.push(mean + (3 * sd));
            }

            // Create datasets for Chart.js
            const datasets = [
                // WHO Reference Lines
                {
                    label: whoLines['-3SD'].label,
                    data: whoLines['-3SD'].data,
                    borderColor: whoLines['-3SD'].color,
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    pointRadius: 0,
                    tension: 0.4
                },
                {
                    label: whoLines['-2SD'].label,
                    data: whoLines['-2SD'].data,
                    borderColor: whoLines['-2SD'].color,
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.4
                },
                {
                    label: whoLines['-1SD'].label,
                    data: whoLines['-1SD'].data,
                    borderColor: whoLines['-1SD'].color,
                    backgroundColor: 'transparent',
                    borderWidth: 1.5,
                    borderDash: [3, 3],
                    pointRadius: 0,
                    tension: 0.4
                },
                {
                    label: whoLines['Median'].label,
                    data: whoLines['Median'].data,
                    borderColor: whoLines['Median'].color,
                    backgroundColor: 'transparent',
                    borderWidth: 3,
                    pointRadius: 0,
                    tension: 0.4
                },
                {
                    label: whoLines['+1SD'].label,
                    data: whoLines['+1SD'].data,
                    borderColor: whoLines['+1SD'].color,
                    backgroundColor: 'transparent',
                    borderWidth: 1.5,
                    borderDash: [3, 3],
                    pointRadius: 0,
                    tension: 0.4
                },
                {
                    label: whoLines['+2SD'].label,
                    data: whoLines['+2SD'].data,
                    borderColor: whoLines['+2SD'].color,
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.4
                },
                {
                    label: whoLines['+3SD'].label,
                    data: whoLines['+3SD'].data,
                    borderColor: whoLines['+3SD'].color,
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    pointRadius: 0,
                    tension: 0.4
                },
                // Patient data point
                {
                    label: 'Pasien',
                    // Calculate correct index based on xValue and step
                    data: (() => {
                        const dataLength = Math.ceil(maxX / step);
                        const index = Math.floor(xValue / step);
                        const arr = Array(dataLength).fill(null);
                        // Make sure index is within bounds
                        if (index >= 0 && index < dataLength) {
                            arr[index] = yValue;
                        }
                        return arr;
                    })(),
                    borderColor: color,
                    backgroundColor: color,
                    pointRadius: 10,
                    pointHoverRadius: 12,
                    showLine: false
                }
            ];

            window.growthCharts[type] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: Array.from({length: Math.ceil(maxX / step)}, (_, i) => i * step),
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 10,
                                font: {size: 10}
                            }
                        },
                        tooltip: {
                            enabled: true,
                            callbacks: {
                                title: function(context) {
                                    return 'Usia: ' + context[0].label + ' bulan';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Usia (bulan)'
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: type === 'bbU' || type === 'bbPb' ? 'Berat (kg)' : 'Tinggi (cm)'
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        }
                    }
                }
            });
        }

        function updateRecommendations(zBbU, zPbU, zBbPb, weight, height, ageMonths) {
            const recommendations = [];
            const zBbUNum = parseFloat(zBbU);
            const zPbUNum = parseFloat(zPbU);
            const zBbPbNum = parseFloat(zBbPb);

            // BB/U Interpretation with severity levels
            if (zBbUNum < -3) {
                recommendations.push('🚨 <strong>SEVERELY UNDERWEIGHT</strong> (Z-Score: ' + zBbU + ')');
                recommendations.push('⚠️ Kondisi <strong>gizi buruk</strong> - Rujuk ke ahli gizi <strong>SEGERA</strong>');
                recommendations.push('🥗 Kebutuhan kalori tinggi: <strong>' + Math.round(100 * weight * 1.3) + ' kkal/hari</strong>');
                recommendations.push('💊 Pertimbangkan suplementasi nutrisi');
            } else if (zBbUNum < -2) {
                recommendations.push('⚠️ <strong>UNDERWEIGHT</strong> (Z -Score: ' + zBbU + ')');
                recommendations.push('📊 BB ideal untuk usia ' + ageMonths + ' bulan: <strong>' + (3.3 + ageMonths * 0.35).toFixed(1) + ' kg</strong>');
                recommendations.push('🥗 Tingkatkan asupan: <strong>' + Math.round(100 * weight * 1.2) + ' kkal/hari</strong>');
                recommendations.push('📈 Target kenaikan: <strong>0.5-1 kg/bulan</strong>');
            } else if (zBbUNum > 3) {
                recommendations.push('🚨 <strong>SEVERELY OVERWEIGHT</strong> (Z-Score: ' + zBbU + ')');
                recommendations.push('⚠️ Risiko obesitas - Konsultasi ahli gizi SEGERA');
            } else if (zBbUNum > 2) {
                recommendations.push('⚠️ <strong>OVERWEIGHT</strong> (Z-Score: ' + zBbU + ')');
                recommendations.push('👨‍⚕️ Atur pola makan seimbang, konsultasi ahli gizi');
            } else {
                recommendations.push('✅ <strong>BERAT BADAN NORMAL</strong> (Z-Score: ' + zBbU + ')');
                recommendations.push('💚 Pertahankan pola makan sehat dan seimbang');
            }

            // PB/U Interpretation
            if (zPbUNum < -3) {
                recommendations.push('🚨 <strong>SEVERELY STUNTED</strong> - Tinggi sangat pendek');
                recommendations.push('⚠️ Gizi kronis - Intervensi komprehensif diperlukan');
            } else if (zPbUNum < -2) {
                recommendations.push('� <strong>STUNTED</strong> (Z-Score PB/U: ' + zPbU + ')');
                recommendations.push('⏱️ Tinggi ideal: <strong>' + (49.9 + ageMonths * 1.5).toFixed(1) + ' cm</strong>');
                recommendations.push('🥛 Fokus nutrisi: protein, kalsium, vitamin D');
            } else if (zPbUNum > 2) {
                recommendations.push('📏 Tinggi badan <strong>di atas rata-rata</strong> (Z-Score: ' + zPbU + ')');
            } else {
                recommendations.push('✅ <strong>TINGGI BADAN NORMAL</strong> (Z-Score PB/U: ' + zPbU + ')');
            }

            // BB/PB Interpretation
            if (zBbPbNum < -3) {
                recommendations.push('� <strong>SEVERELY WASTED</strong> - Gizi buruk akut');
                recommendations.push('⚠️ Rujuk RS untuk penanganan intensif');
            } else if (zBbPbNum < -2) {
                recommendations.push('📊 <strong>WASTED</strong> (Z-Score BB/PB: ' + zBbPb + ')');
                recommendations.push('⚡ Gizi kurang akut - Tingkatkan asupan kalori segera');
            } else if (zBbPbNum > 2) {
                recommendations.push('⚠️ BB <strong>berlebih</strong> untuk tinggi badan (Risk obesitas)');
            } else {
                recommendations.push('✅ <strong>BB PROPORSIONAL</strong> dengan tinggi (Z-Score: ' + zBbPb + ')');
            }

            // Classification summary
            recommendations.push('<hr class="my-3">');
            recommendations.push('<strong>📋 Klasifikasi WHO:</strong>');
            recommendations.push('• Normal: Z-Score -2 s/d +2');
            recommendations.push('• Moderate: Z-Score -3 s/d -2 atau +2 s/d +3');
            recommendations.push('• Severe: Z-Score < -3 atau > +3');

            const recEl = document.getElementById('recommendations');
            if (recEl) recEl.innerHTML = recommendations.map(r =>
                `<p class="flex items-start gap-2 text-sm"><span>${r.includes('•') || r.includes('<hr') ? '' : '•'}</span><span>${r}</span></p>`
            ).join('');
        }

        // Helper function to check if we're in observasi tab
        function isObservasiTabActive() {
            const weightInput = document.getElementById('weight');
            const heightInput = document.getElementById('height');
            return weightInput !== null && heightInput !== null;
        }

        // REMOVED: Auto-refresh on page load (causes infinite loop)
        // Only refresh charts when user manually triggers it

        // REMOVED: Livewire morph hook (THIS WAS CAUSING INFINITE LOOP!)
        // No longer auto-refresh on every Livewire update
        console.log('✅ === GROWTH CHART SYSTEM READY ===');
        console.log('💡 Manual trigger: window.refreshGrowthCharts()');
        console.log('💡 Chart will refresh when you update weight/height fields');
    }
    </script>
@endpush
