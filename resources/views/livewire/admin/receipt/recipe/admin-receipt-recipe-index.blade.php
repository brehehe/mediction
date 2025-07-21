<div>
    <div class="prescription-container">
        <div class="watermark">RESEP OBAT</div>

        <!-- Copy Indicator (Hidden by default, shown when needed) -->
        <div class="copy-indicator" style="display: none;">
            {{-- COPY RESEP --}}
        </div>

        <div class="content">
            <!-- Header -->
            <div class="header">
                <div class="logo-section">
                    <div class="logo-placeholder">
                        KLINIK<br>SEHAT<br>MANDIRI
                    </div>
                    <div class="clinic-info">
                        Klinik Sehat Mandiri<br>
                        Kesehatan Terpadu
                    </div>
                </div>

                <div class="title-section">
                    <div class="prescription-title">RESEP OBAT</div>
                    <div class="document-type">Medical Prescription</div>
                </div>

                <div class="prescription-info">
                    <div class="prescription-number">No. RCP-2025-0001</div>
                    <div>Tanggal: {{ date('d/m/Y') }}</div>
                    <div>Waktu: {{ date('H:i:s') }}</div>
                    <div>Kode Konsultasi: POLI0001</div>
                </div>
            </div>

            <!-- Doctor Info -->
            <div class="doctor-info">
                <div class="doctor-card">
                    <div class="doctor-title">Dokter Pemeriksa</div>
                    <div class="doctor-details">
                        <div><strong>{{ $transaction->doctor?->name ?? '-' }}</strong></div>
                        <div>{{ $transaction->doctor?->userDetail?->specialization ?? '-' }}</div>
                        <div>SIP: {{ $transaction->doctor?->userDetail?->sip ?? '-' }}</div>
                        <div>STR: {{ $transaction->doctor?->userDetail?->license_number ?? '-' }}</div>
                    </div>
                </div>

                <div class="doctor-card">
                    <div class="doctor-title">Poli/Klinik</div>
                    <div class="doctor-details">
                        <div><strong>Poli {{ $transaction?->location?->name }}</strong></div>
                        <div>Starkids Medical Center</div>
                        <div>{{ Auth::user()->company->companyDetail->address }}</div>
                        <div>{{ Auth::user()->company->companyDetail->city }},
                            {{ Auth::user()->company->companyDetail->postal_code }}</div>
                        <div>Telp: {{ Auth::user()->company->companyDetail->phone }}</div>
                    </div>
                </div>
            </div>

            <!-- Patient Info -->
            <div class="patient-info">
                <div class="patient-title">Data Pasien</div>
                <div class="patient-details">
                    <div class="patient-row">
                        <div class="patient-label">Nama</div>
                        <div class="patient-colon">:</div>
                        <div class="patient-value">{{ $transaction->patient?->name ?? '-' }}</div>
                    </div>
                    <div class="patient-row">
                        <div class="patient-label">Umur</div>
                        <div class="patient-colon">:</div>
                        <div class="patient-value">{{ $transaction->patient?->userDetail->birth_date ?? '-' }}</div>
                    </div>
                    <div class="patient-row">
                        <div class="patient-label">Jenis Kelamin</div>
                        <div class="patient-colon">:</div>
                        <div class="patient-value">
                            {{ $transaction->patient?->userDetail->administrative_gender ?? '-' }}</div>
                    </div>
                    <div class="patient-row">
                        <div class="patient-label">Alamat</div>
                        <div class="patient-colon">:</div>
                        <div class="patient-value">{{ $transaction->patient?->userDetail->address ?? '-' }}</div>
                    </div>
                    <div class="patient-row">
                        <div class="patient-label">No. Telepon</div>
                        <div class="patient-colon">:</div>
                        <div class="patient-value">{{ $transaction->patient?->phone ?? '-' }}</div>
                    </div>
                    <div class="patient-row">
                        <div class="patient-label">Diagnosis</div>
                        <div class="patient-colon">:</div>
                        <div class="patient-value">{{ $transaction->patient?->diagnosis ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <!-- Prescription Table -->
            <table class="prescription-table">
                <thead>
                    <tr>
                        <th class="no-col">No</th>
                        <th>Aturan Pakai</th>
                        <th class="quantity-col">Jumlah</th>
                        <th class="medicine-col">Nama Obat & Sediaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->transactionRecipes as $recipe)
                        <tr>
                            <td class="no-col" rowspan="{{ $recipe->transactionDetail->count() + 1 }}">
                                /R{{ $loop->iteration }}</td>
                            <td rowspan="{{ $recipe->transactionDetail->count() + 1 }}">
                                {{ $recipe->description ?? '-' }}</td>
                            <td rowspan="{{ $recipe->transactionDetail->count() + 1 }}">
                                {{ $recipe->numero_recipe ?? 0 }}</td>
                        </tr>
                        @foreach ($recipe->transactionDetail as $detail)
                            <tr>
                                <td class="medicine-col">{{ $detail->product->name ?? '-' }}</td>
                                {{-- <td class="quantity-col">{{ $detail->quantity ?? '-' }}</td> --}}
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>

            <!-- Bottom Section -->
            <div class="bottom-section">
                <div class="signature-section">
                    <div class="signature-location">Surabaya, {{ Carbon\Carbon::now()->format('d F Y') }}</div>
                    <div class="signature-title">Dokter Pemeriksa</div>
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ $transaction->doctor?->name ?? ($transaction->doctor_name ?? '-') }}
                    </div>
                    <div class="signature-position">{{ $transaction->doctor?->userDetail?->specialization ?? '-' }}
                    </div>
                    <div class="signature-license">SIP: {{ $transaction->doctor?->sip ?? '-' }}</div>
                </div>

                <div class="signature-section">
                    <div class="signature-location">Apoteker Penanggung Jawab</div>
                    <div class="signature-title">Menyetujui</div>
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ Auth::user()->name }}</div>
                    <div class="signature-position">Apoteker</div>
                    <div class="signature-license">SIA: {{ Auth::user()->userDetail->license_number ?? '-' }}</div>
                </div>
            </div>
        </div>
        <!-- Action Buttons -->
        <div class="action-buttons"
            style="position: fixed; top: 20px; right: 20px; z-index: 1000; display: flex; gap: 10px;">
            <button onclick="printPrescription()" class="btn btn-print">
                <i class="fas fa-print"></i> Cetak
            </button>
            <button onclick="downloadPDF()" class="btn btn-download">
                <i class="fas fa-download"></i> Download
            </button>
        </div>
    </div>
</div>
