<div>
    <div class="max-w-full mx-auto p-4 pt-16">
        <div class="bg-white rounded-xl shadow-md p-4 min-h-[calc(100vh-7rem)] flex flex-col">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-semibold text-lg flex items-center gap-2">
                    <i class="fas fa-clock text-blue-500"></i>
                    Transaksi Pending Payment
                </h2>
            </div>

            <!-- Tabs & Search -->
            <div class="flex flex-col md:flex-row gap-4 justify-between items-center mb-6">
                <!-- Status Tabs -->
                <div class="flex p-1 bg-gray-100 rounded-lg">
                    <button
                        wire:click="setStatus('draft')"
                        class="px-4 py-2 text-sm font-medium rounded-md transition-all {{ $status_payment === 'draft' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                        Draft
                    </button>
                    <button
                        wire:click="setStatus('paid')"
                        class="px-4 py-2 text-sm font-medium rounded-md transition-all {{ $status_payment === 'paid' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                        Paid
                    </button>
                </div>

                <!-- Search -->
                <div class="relative w-full md:w-64">
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari No Transaksi / Pasien..."
                        class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                    >
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            <!-- Loading State -->
            <div wire:loading class="w-full">
                <div class="flex justify-center items-center p-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-blue-500"></i>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto rounded-lg border border-gray-200" wire:loading.remove>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 font-medium border-b">
                        <tr>
                            <th class="py-3 px-4">No. Transaksi</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Pasien</th>
                            <th class="py-3 px-4">Dokter</th>
                            <th class="py-3 px-4 text-right">Total</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transactions as $transaction)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-3 px-4 font-medium text-gray-900">{{ $transaction->code }}</td>
                                <td class="py-3 px-4 text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-medium text-gray-900">{{ $transaction->patient_name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->patient?->member_id ?? '' }}</div>
                                </td>
                                <td class="py-3 px-4 text-gray-500">{{ $transaction->doctor_name ?? '-' }}</td>
                                <td class="py-3 px-4 text-right font-medium text-gray-900">
                                    Rp {{ number_format($transaction->grand_total_price, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($transaction->status_payment == 'paid')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Paid
                                        </span>
                                    @elseif($transaction->status_payment == 'draft')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Draft
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            {{ ucfirst($transaction->status_payment) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($transaction->status_payment != 'paid')
                                        <button wire:click="openModalPayment('{{ $transaction->id }}')"
                                            class="text-green-600 hover:text-green-800 font-medium text-xs border border-green-200 rounded px-2 py-1 hover:bg-green-50 transition-colors mr-1">
                                            Bayar
                                        </button>
                                    @endif

                                    @if ($transaction->transactionRecipes->count() > 0)
                                        <a target="_blank"
                                            href="{{ route('user.receipt.recipe', $transaction->id) }}"
                                            class="text-yellow-600 hover:text-yellow-800 mx-1" title="Cetak">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    @endif
                                    <button onclick="printInvoiceFromPage('{{ $transaction->id }}','satuan')"
                                        class="text-green-600 hover:text-green-800 mx-1" title="Cetak">
                                        <i class="fas fa-print"></i>
                                    </button>
                                    <button onclick="printInvoiceFromPage('{{ $transaction->id }}','total')"
                                        class="text-red-600 hover:text-red-800 mx-1" title="Cetak">
                                        <i class="fas fa-print"></i>
                                    </button>
                                    <a target="_blank" href="{{ route('user.receipt.receipt', $transaction->id) }}"
                                        class="text-blue-600 hover:text-blue-800 mx-1" title="Cetak">
                                        <i class="fas fa-print"></i>
                                    </a>

                                    <a target="_blank" href="{{ route('user.sale.pos.detail', ['id' => $transaction->id]) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium text-xs border border-blue-200 rounded px-2 py-1 hover:bg-blue-50 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-gray-500 bg-gray-50">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                                        <p>Tidak ada data transaksi</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4" wire:loading.remove>
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div wire:ignore.self id="modalPayment"
        class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in">
            <!-- Header -->
            <div class="flex justify-between items-center p-6 border-b">
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-800">Modal Metode Bayar</h2>
                </div>
                <button wire:click="closeModalPayment()" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                    &times;
                </button>
            </div>
            <div class="px-6 py-4 text-gray-600">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pilih Metode Bayar <span class="text-red-600">*</span></label>
                    <div wire:key="select-{{ rand() }}">
                        <select class="mt-1 block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            x-data x-ref="input" x-init="$($refs.input).selectize({
                                dropdownParent: 'body',
                                allowClear: true,
                                plugins: ['clear_button'],
                                onChange: function(e) {
                                    @this.set('payment_method_id', e ? e : null);
                                }
                            });" wire:model.live="payment_method_id" id="payment_method_id">
                            <option value="">-- Pilih Metode Bayar --</option>
                            @foreach ($paymentMethods as $paymentMethod)
                                <option value="{{ $paymentMethod->id }}">{{ $paymentMethod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('payment_method_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">
                        Total Pembayaran <span class="text-red-600">*</span>
                    </label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                            Rp
                        </span>
                        <input type="text" onkeyup="convertToRupiah(this)" wire:model.lazy="payment_amount"
                            placeholder="XXXXXXXXXXXX" {{ $is_single_payment ? 'disabled' : null }}
                            class="{{ $is_single_payment ? 'block w-full rounded-r-md border border-gray-300 bg-gray-100 text-gray-500 px-4 py-2 cursor-not-allowed focus:outline-none' : 'block w-full rounded-r-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-blue-500' }}" />
                    </div>
                    @error('payment_amount')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Notes -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Catatan</label>
                    <textarea wire:model.lazy='description' rows="3" placeholder="Tambahkan catatan jika diperlukan"
                        class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>
            </div>
            <div class="flex justify-between items-center px-6 py-4 border-t bg-white">
                <div class="text-sm text-gray-500"></div>
                <div class="flex gap-2">
                    <button wire:click="closeModalPayment()" wire:loading.attr="disabled" wire:target="submitPayment"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition cursor-pointer">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button wire:click='submitPayment()' wire:loading.attr="disabled" wire:target="submitPayment"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                        <span wire:loading.remove wire:target="submitPayment">
                            <i class="fas fa-save mr-2"></i>Simpan
                        </span>
                        <span wire:loading wire:target="submitPayment">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // 58mm printer biasanya 32 karakter
    const PAPER_WIDTH = {{ $paperWidth ?? 48 }}; // atur sesuai printer kamu

    // 🔑 flag dari backend (true / false)
    const CASH_DRAWER_ENABLED = @json($cashDrawer ?? false);

    // 🔹 Format kiri-kanan
    function formatLine(left, right, width = PAPER_WIDTH) {
        left = left.toString();
        right = right.toString();
        let space = width - left.length - right.length;
        if (space < 1) space = 1;
        return left + " ".repeat(space) + right;
    }

    // 🔹 Rata tengah
    function centerText(text, width = PAPER_WIDTH) {
        let lines = wrapText(text, width);
        return lines.map(line => {
            let space = Math.floor((width - line.length) / 2);
            if (space < 0) space = 0;
            return " ".repeat(space) + line;
        }).join("\n");
    }

    // 🔹 Rata kiri
    function leftText(text, width = PAPER_WIDTH) {
        return wrapText(text, width).join("\n");
    }

    // 🔹 Wrap text sesuai width
    function wrapText(text, width = PAPER_WIDTH) {
        let result = [];
        let remaining = text.trim();
        while (remaining.length > width) {
            result.push(remaining.substring(0, width));
            remaining = remaining.substring(width);
        }
        if (remaining.length > 0) result.push(remaining);
        return result;
    }

    async function printInvoiceFromPage(transactionId, type = 'satuan') {
        try {
            // 1. Ambil halaman invoice
            let url = '';

            if (type === 'total') {
                url = `/print/invoice-total/${transactionId}`;
            } else if (type === 'satuan') {
                url = `/print/invoice/${transactionId}`;
            } else {
                url = `/print/invoice/${transactionId}`; // fallback default
            }

            let res = await fetch(url);

            let html = await res.text();
            let parser = new DOMParser();
            let doc = parser.parseFromString(html, "text/html");

            // --- Logo Section ---
            let storeName = doc.querySelector(".store-name")?.innerText.trim() ?? "Starkids Medical Center";
            let storeInfoLines = doc.querySelectorAll(".store-info-line");

            let logoText = centerText(storeName) + "\n";
            storeInfoLines.forEach(line => {
                logoText += centerText(line.innerText.trim()) + "\n";
            });
            logoText += "=".repeat(PAPER_WIDTH) + "\n";

            // --- Info Section ---
            let infoRows = doc.querySelectorAll(".info-section .info-row");
            let infoText = "";
            infoRows.forEach(row => {
                let label = row.querySelector(".label, .info-label")?.innerText.trim() ?? "";
                let value = row.querySelector(".value, .info-value")?.innerText.trim() ?? "";
                if (label && value) {
                    infoText += formatLine(label, value) + "\n";
                }
            });
            infoText += "-".repeat(PAPER_WIDTH) + "\n";

            // --- Detail Transaksi ---
            let itemsText = "";
            let items = doc.querySelectorAll(".transaction-item");
            items.forEach(div => {
                let name = div.querySelector(".item-name")?.innerText.trim() || "";
                let total = div.querySelector(".item-total")?.innerText.trim() || "";

                if (name) {
                    let maxNameLength = PAPER_WIDTH - total.length - 2;
                    if (name.length > maxNameLength) {
                        // Baris pertama
                        let firstLine = name.substring(0, maxNameLength);
                        itemsText += formatLine(firstLine, total) + "\n";

                        // Baris sisa
                        let remaining = name.substring(maxNameLength);
                        wrapText(remaining, PAPER_WIDTH).forEach(line => {
                            itemsText += leftText(line) + "\n";
                        });
                    } else {
                        itemsText += formatLine(name, total) + "\n";
                    }
                }
            });

            // --- Summary ---
            let summaryRows = doc.querySelectorAll(".summary-section .summary-row");
            let summaryText = "\n" + "-".repeat(PAPER_WIDTH) + "\n";
            summaryRows.forEach(row => {
                let label = row.querySelector(".label")?.innerText.trim() ?? "";
                let value = row.querySelector(".value")?.innerText.trim() ?? "";

                if (label && value) {
                    if (label.toUpperCase() === "TOTAL" || label.toUpperCase() === "GRAND TOTAL") {
                        let boldOn = "\x1B\x45\x01"; // ESC E 1 → Bold ON
                        let boldOff = "\x1B\x45\x00"; // ESC E 0 → Bold OFF
                        summaryText += boldOn + formatLine(label, value) + boldOff + "\n";
                    } else {
                        summaryText += formatLine(label, value) + "\n";
                    }
                }
            });

            // --- Footer ---
            let footerLines = doc.querySelectorAll(".footer-line");
            let footerText = "\n" + "-".repeat(PAPER_WIDTH) + "\n";
            footerLines.forEach(line => {
                footerText += centerText(line.innerText.trim()) + "\n";
            });
            footerText += "\n";

            let printEnd = "\n\n\n\n\n";

            // ✅ Satukan semua
            let invoiceText = logoText + infoText + itemsText + summaryText + footerText + printEnd;

            // 2. Deteksi platform
            let ua = navigator.userAgent.toLowerCase();
            if (/android/.test(ua)) {
                printWithRawBT(invoiceText);
                return;
            } else if (/iphone|ipad|ipod/.test(ua)) {
                alert("⚠️ Print langsung via Bluetooth tidak didukung di iOS. Gunakan AirPrint / Aplikasi Native.");
                return;
            } else {
                await printWithWebBluetooth(invoiceText);
            }

        } catch (err) {
            console.error("⚠️ Gagal print:", err);
            let msg = err?.message ?? (typeof err === "string" ? err : JSON.stringify(err));
            alert("⚠️ Gagal print: " + msg);
        }
    }

    // 🟢 Android RawBT Flow
    function printWithRawBT(text) {
        let encoded = encodeURIComponent(text);
        window.location.href = "rawbt:" + encoded;
    }

    // 🟢 Desktop Web Bluetooth Flow
    async function printWithWebBluetooth(invoiceText) {
        try {
            const device = await navigator.bluetooth.requestDevice({
                acceptAllDevices: true,
                optionalServices: [
                    'device_information',
                    0x180F,
                    0xFFE0, 0xFFE1,
                    0xFFF0, 0xFFF1
                ]
            });

            const server = await device.gatt.connect();
            const services = await server.getPrimaryServices();

            let writableChar = null;
            for (const service of services) {
                const characteristics = await service.getCharacteristics();
                for (const char of characteristics) {
                    if (char.properties.write || char.properties.writeWithoutResponse) {
                        writableChar = char;
                        break;
                    }
                }
                if (writableChar) break;
            }

            if (!writableChar) throw new Error("Tidak menemukan characteristic 'write' di printer!");

            let encoder = new TextEncoder();
            let escposInit = new Uint8Array([0x1B, 0x40]); // reset
            let escposFontB = new Uint8Array([0x1B, 0x4D, 0x01]); // font B
            let escposLineSpacing = new Uint8Array([0x1B, 0x33, 0x12]);
            let escposCut = new Uint8Array([0x1D, 0x56, 0x00]); // cut
            let openDrawer = new Uint8Array([0x1B, 0x70, 0x01, 0x25, 0x32]); // ✅ open cash drawer

            // Hitung total panjang buffer sesuai flag drawer
            let fullData = new Uint8Array(
                escposInit.length +
                escposFontB.length +
                escposLineSpacing.length +
                encoder.encode(invoiceText).length +
                escposCut.length +
                (CASH_DRAWER_ENABLED ? openDrawer.length : 0)
            );

            let offset = 0;
            fullData.set(escposInit, offset);
            offset += escposInit.length;
            fullData.set(escposFontB, offset);
            offset += escposFontB.length;
            fullData.set(escposLineSpacing, offset);
            offset += escposLineSpacing.length;
            let body = encoder.encode(invoiceText);
            fullData.set(body, offset);
            offset += body.length;
            fullData.set(escposCut, offset);
            offset += escposCut.length;

            // ✅ hanya tambahkan openDrawer jika flag true
            if (CASH_DRAWER_ENABLED) {
                fullData.set(openDrawer, offset);
                offset += openDrawer.length;
            }

            const chunkSize = 512;
            for (let i = 0; i < fullData.length; i += chunkSize) {
                let chunk = fullData.slice(i, i + chunkSize);
                await writableChar.writeValue(chunk);
                await new Promise(r => setTimeout(r, 50));
            }

            alert("✅ Invoice berhasil dicetak" + (CASH_DRAWER_ENABLED ? " & cash drawer terbuka!" : "!"));

        } catch (err) {
            console.error("⚠️ Gagal print:", err);
            throw err;
        }
    }
</script>
@endpush
