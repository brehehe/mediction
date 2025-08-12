<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <title>Invoice 80mm</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Courier New', monospace;
                font-size: 11px;
                line-height: 1.2;
                color: #000;
                background: #fff;
                width: 80mm;
                margin: 0 auto;
                padding: 5mm;
                font-weight: bold;
            }

            .invoice-container {
                width: 100%;
                max-width: 70mm;
            }

            /* Logo Section */
            .logo-section {
                text-align: center;
                margin-bottom: 10px;
                border-bottom: 1px dashed #000;
                padding-bottom: 10px;
            }

            .logo {
                width: 40mm;
                height: auto;
                margin-bottom: 5px;
            }

            .store-name {
                font-size: 14px;
                font-weight: bold;
                margin-bottom: 2px;
            }

            .store-info {
                font-size: 9px;
                line-height: 1.3;
            }

            /* Information Section */
            .info-section {
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px dashed #000;
            }

            .info-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 2px;
            }

            .info-label {
                font-weight: bold;
            }

            /* Transaction Details Table */
            .transaction-section {
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px dashed #000;
            }

            .section-title {
                font-weight: bold;
                text-align: center;
                margin-bottom: 5px;
                font-size: 12px;
            }

            .transaction-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }

            .transaction-table th {
                font-weight: bold;
                border-bottom: 1px solid #000;
                padding: 2px;
                text-align: left;
            }

            .transaction-table th:nth-child(2) {
                text-align: center;
            }

            .transaction-table th:nth-child(3),
            .transaction-table th:nth-child(4) {
                text-align: right;
            }

            .transaction-table td {
                padding: 2px;
                vertical-align: top;
            }

            .transaction-table .item-name {
                font-weight: bold;
            }

            .transaction-table .text-center {
                text-align: center;
                font-weight: bold;
            }

            .transaction-table .text-right {
                text-align: right;
                font-weight: bold;
            }

            /* Summary Section */
            .summary-section {
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px dashed #000;
            }

            .summary-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 2px;
            }

            .summary-total {
                font-weight: bold;
                font-size: 12px;
                border-top: 1px solid #000;
                padding-top: 3px;
                margin-top: 3px;
            }

            /* Address Section */
            .address-section {
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px dashed #000;
            }

            .address-content {
                font-size: 9px;
                line-height: 1.3;
            }

            /* Footer */
            .footer {
                text-align: center;
                font-size: 9px;
                margin-top: 10px;
            }

            /* Print Styles */
            @media print {
                @page {
                    size: 80mm auto;
                    /* Lebar tetap, tinggi otomatis */
                    margin: 2mm;
                    padding-right: 10mm;
                }

                html,
                body {
                    width: 80mm;
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    page-break-inside: avoid;
                    break-inside: avoid;
                }

                .invoice-container {
                    max-width: none;
                    page-break-inside: avoid;
                    break-inside: avoid;
                }

                .transaction-table,
                .section,
                .footer {
                    page-break-inside: avoid;
                    break-inside: avoid;
                }

                .print {
                    display: none;
                }
            }
        </style>
    </head>

    <body>
        <div class="invoice-container">
            <!-- Logo Section -->
            <div class="logo-section">
                <!-- Ganti dengan logo Anda -->
                <img src="{{ Auth::user()->company->logo ? asset('storage/' . Auth::user()->company->logo) : asset('asset/img/logo.png') }}"
                    style="width: 60mm; height: 20mm;margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                <div class="store-name">Starkids</div>
                <div class="store-info">
                    Jl. Contoh Alamat No. 123<br>
                    Kota, Provinsi 12345<br>
                    Telp: (021) 1234-5678
                </div>
            </div>

            @yield('content')

            <!-- Footer -->
            <div class="footer">
                <div style="margin-bottom: 5px;">
                    =============================
                </div>
                <div>Terima kasih atas kunjungan Anda!</div>
                <div>Obat yang sudah dibeli tidak dapat dikembalikan</div>
                <div style="margin-top: 3px; font-size: 8px;">
                    Konsultasikan penggunaan obat dengan Apoteker
                </div>
                <div style="margin-top: 3px; font-size: 8px;">
                    Simpan obat di tempat sejuk dan kering
                </div>
                <div style="margin-top: 5px;">
                    {{ config('app.url') }}
                </div>
                <div style="margin-top: 5px; font-size: 8px;">
                    Dicetak: {{ now()->format('d/m/Y H:i:s') }}
                </div>

                <div class="print">
                    <button onclick="window.print()" class=" p-5 bg-blue-500 text-lg text-white"
                        style="margin-top: 10px;">Print</button>
                </div>
            </div>
        </div>
    </body>

</html>
