<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice 80mm</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-weight: bold;
            }

            body {
                font-family: monospace, "Courier New", Consolas;
                font-size: 11px;
                line-height: 1.3;
                color: #000;
                background: #fff;
                width: 80mm;
                margin: 0 auto;
                -webkit-print-color-adjust: exact;
            }

            .invoice-container {
                width: 100%;
                max-width: 70mm;
                margin: 0 auto;
                padding: 1mm;
            }

            /* Logo Section */
            .logo-section {
                text-align: center;
                margin-bottom: 10px;
                border-bottom: 1px dashed #000;
                padding-bottom: 10px;
            }

            .logo {
                max-width: 60mm;
                height: auto;
                display: block;
                margin: 0 auto 5px auto;
            }

            .store-name {
                font-size: 14px;
                font-weight: bold;
                margin-bottom: 2px;
            }

            .store-info {
                font-size: 11px;
                line-height: 1.3;
            }

            /* Info Section */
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

            /* Transaction Table */
            .transaction-section {
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px dashed #000;
            }

            .section-title {
                font-weight: bold;
                text-align: center;
                margin-bottom: 5px;
                font-size: 11px;
            }

            .transaction-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 11px;
            }

            .transaction-table th {
                font-weight: bold;
                border-bottom: 1px solid #000;
                padding: 2px;
            }

            .transaction-table td {
                padding: 2px;
                vertical-align: top;
            }

            .transaction-table .item-name {
                font-weight: bold;
            }

            .text-left {
                text-align: left;
                font-weight: bold;
            }

            .text-center {
                text-align: center;
                font-weight: bold;
            }

            .text-right {
                text-align: right;
                font-weight: bold;
            }

            /* Summary */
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
                font-size: 11px;
                border-top: 1px solid #000;
                padding-top: 3px;
                margin-top: 3px;
            }

            /* Footer */
            .footer {
                text-align: center;
                font-size: 11px;
                margin-top: 10px;
            }

            /* Print Setup */
            @media print {
                @page {
                    size: 80mm auto;
                    margin: 0;
                }

                html,
                body {
                    width: 80mm;
                    margin: 0;
                    padding: 0;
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
                <img class="logo"
                    src="{{ Auth::user()->company->logo ? asset('storage/' . Auth::user()->company->logo) : asset('asset/img/logo.png') }}">
                <div class="store-name">Starkids</div>
                <div class="store-info">
                    {{ Auth::user()->company->companyDetail->address }}<br>
                    {{ Auth::user()->company->companyDetail->city }},
                    {{ Auth::user()->company->companyDetail->province }}<br>
                    Telp: {{ Auth::user()->company->phone }}
                </div>
            </div>


            @yield('content')

            <!-- Footer -->
            <div class="footer">
                Terima kasih atas kunjungan Anda!<br>
                Obat yang sudah dibeli tidak dapat dikembalikan<br>
                <div style="margin-top: 3px; font-size: 8px;">Konsultasikan penggunaan obat dengan Apoteker</div>
                <div style="margin-top: 3px; font-size: 8px;">Simpan obat di tempat sejuk dan kering</div>
                <div style="margin-top: 5px;">{{ config('app.url') }}</div>
                <div style="margin-top: 5px; font-size: 8px; margin-bottom:20px;">Dicetak:
                    {{ now()->format('d/m/Y H:i:s') }}</div>
            </div>
        </div>
        <div class="print">
            <button onclick="window.print()"
                style="margin-top:10px;padding:5px 10px;background:#000;color:#fff;border:none;">Print</button>
        </div>
    </body>

</html>
