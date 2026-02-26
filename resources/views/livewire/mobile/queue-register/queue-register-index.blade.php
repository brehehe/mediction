@push('styles')
    <style>
        /* Biar layout tidak geser saat modal open */
        html { scrollbar-gutter: stable; }
        body { overflow-x: hidden; }

        @media (max-width: 1024px) {
            body[style*="padding-right"] {
                padding-right: 0 !important;
            }
        }

        /* =========================
        FOKUS MODAL (lebih gelap)
        ========================= */

        /* Jika TSUI pakai native dialog */
        #modal-id::backdrop {
            background: rgba(2, 6, 23, 0.68) !important; /* slate-950/68 */
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }

        /* Fallback umum (TallStackUI / teleport overlay div) */
        #modal-id [class*="fixed"][class*="inset-0"][class*="bg-black"],
        #modal-id [class*="fixed"][class*="inset-0"][class*="bg-slate"],
        [id="modal-id"] [class*="bg-black/"],
        [id="modal-id"] [class*="bg-black"] {
            background-color: rgba(2, 6, 23, 0.68) !important;
            opacity: 1 !important;
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }

        /* Tambahan: panel modal biar lebih pop */
        #modal-id [role="dialog"],
        #modal-id .ts-modal-dialog,
        #modal-id .tallstackui-modal-dialog {
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28) !important;
        }
    </style>
@endpush
<div>
    <div
        x-data
        x-on:ui-open-modal.window="if ($event.detail.id === 'modal-id') $modalOpen('modal-id')"
        x-on:ui-close-modal.window="if ($event.detail.id === 'modal-id') $modalClose('modal-id')"
    >
        {{-- Care about people's approval and you will be their prisoner. --}}
        <div class="px-5 sm:px-6 py-6 space-y-5">
            {{-- DAFTAR PASIEN --}}
            <section class="space-y-2">
                <h1 class="text-xl font-extrabold text-slate-900">Daftar Pasien</h1>
                <h2 class="text-md text-slate-800">Pilih Pasien</h2>

                <div class="space-y-4">
                    @foreach($patients as $p)
                        @php $isActive = $selectedPatientId === $p['id']; @endphp

                        <button type="button"
                                wire:key="patient-{{ $p['id'] }}"
                                {{-- wire:click="selectPatient({{ $p['id'] }})" --}}
                                wire:click="selectPatient(@js($p['id']))"
                                class="relative w-full text-left rounded-2xl bg-white p-3 flex gap-2 items-start
                                    border-2 border-slate-100 shadow-sm transition
                                    [-webkit-tap-highlight-color:transparent]
                                    focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300 focus-visible:ring-offset-2
                                    {{ $isActive ? 'bg-sky-50' : '' }}">

                            {{-- stroke aktif: pakai pseudo layer di DALAM (anti clip + anti focus bug) --}}
                            <span class="pointer-events-none absolute inset-0 rounded-2xl
                                        {{ $isActive
                                            ? 'shadow-[inset_0_0_0_2px_rgba(14,165,233,1)]'
                                            : 'shadow-[inset_0_0_0_0_rgba(0,0,0,0)]'
                                        }}"></span>

                            {{-- avatar --}}
                            <img src="{{ $p['avatar'] }}"
                                class="w-16 h-16 rounded-xl object-cover bg-slate-100"
                                alt="{{ $p['name'] }}"/>

                            {{-- content --}}
                            <div class="flex-1 min-w-0">
                                <div class="text-sky-600 font-bold text-md leading-tight truncate">
                                    {{ $p['name'] }}
                                </div>

                                <div class="mt-1 flex items-center justify-between gap-3">
                                    <div class="text-slate-800 font-medium text-sm">No. Rekam Medis</div>
                                    <div class="font-bold text-slate-900 text-sm">{{ $p['rm'] }}</div>
                                </div>

                                <div class="mt-1">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-light {{ $p['tagClass'] }}">
                                        {{ $p['tag'] }}
                                    </span>
                                </div>
                            </div>

                            {{-- checkbox --}}
                            <div class="pt-6">
                                <div class="w-6 h-6 rounded-lg flex items-center justify-center
                                            {{ $isActive ? 'bg-sky-500 text-white' : 'bg-white border-2 border-slate-200 text-transparent' }}">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                        <path d="M20 6L9 17l-5-5"
                                            stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- tambah pasien --}}
                <a href="{{ route('mobile.queue.register.create-patient') }}" type="button" class="w-full h-10 rounded-full bg-sky-400 text-white font-extrabold text-md mt-3 flex items-center justify-center gap-2">
                    <span class="text-2xl leading-none">+</span>
                    <span>Tambah Pasien</span>
                </a>
            </section>

            {{-- JADWAL PRAKTEK --}}
            <section class="space-y-2.5">
                <h2 class="text-2xl font-bold text-slate-900">Jadwal Praktek</h2>

                {{-- tanggal (horizontal scroll) --}}
                <div class="overflow-x-auto scrollbar-hide -mx-5 sm:-mx-6 px-5 sm:px-6">
                    <div class="flex items-center gap-2.5 min-w-max py-1">
                        @php $lastMonth = null; @endphp

                        @foreach($dates as $d)
                            @php
                                $active = $selectedDateKey === $d['key'];
                                $monthChanged = $lastMonth !== $d['month'];
                            @endphp

                            @if($monthChanged)
                                {{-- separator bulan --}}
                                <div class="ml-1 mr-1 flex items-center gap-2">
                                    <span class="text-xs font-extrabold text-slate-600">{{ $d['month'] }}</span>
                                    <span class="h-6 w-px bg-slate-200"></span>
                                </div>
                                @php $lastMonth = $d['month']; @endphp
                            @endif

                            <button type="button"
                                    wire:key="date-{{ $d['key'] }}"
                                    wire:click="selectDate('{{ $d['key'] }}')"
                                    class="w-16 h-16 rounded-2xl flex flex-col items-center justify-center
                                        font-extrabold shadow-sm transition
                                        [-webkit-tap-highlight-color:transparent]
                                        {{ $active ? 'bg-sky-400 text-white shadow-[0_12px_25px_rgba(14,165,233,0.25)]' : 'bg-slate-400/60 text-white/95' }}"
                            >
                                @if($d['is_today'])
                                    <div class="text-[11px] leading-none">Hari</div>
                                    <div class="text-[11px] leading-none mt-0.5">ini</div>
                                @else
                                    <div class="text-sm">{{ $d['dow'] }}</div>
                                    <div class="text-base leading-none">{{ $d['day'] }}</div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>


                {{-- kategori dokter (horizontal scroll) --}}
                <div class="grid grid-cols-2 gap-3">
                    @foreach($polyclinics as $c)
                        @php $active = $selectedPolyclinic === $c['key']; @endphp

                        <button type="button"
                                wire:key="cat-{{ $c['key'] }}"
                                wire:click="selectPolyclinic(@js($c['key']))"
                                class="relative isolate w-full rounded-2xl p-4 text-left transition
                                    bg-white shadow-sm
                                    appearance-none focus:outline-none
                                    [-webkit-tap-highlight-color:transparent]
                                    active:scale-[0.99]
                                    {{ $active ? 'bg-sky-50' : '' }}">

                            {{-- BORDER LAYER (ini yang menggantikan border button) --}}
                            <span class="pointer-events-none absolute inset-0 rounded-2xl border-2
                                        {{ $active ? 'border-sky-500' : 'border-slate-200' }}"></span>

                            <div class="flex items-center gap-3 relative">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center">
                                    <img src="{{ $c['icon'] }}" alt="">
                                </div>
                                <div class="min-w-0">
                                    <div class="font-extrabold text-slate-900 text-sm leading-tight truncate">
                                        {{ $c['label'] }}
                                    </div>
                                    <div class="text-xs text-slate-500">Pilih layanan</div>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- list jadwal dokter --}}
                <div class="space-y-2.5 pt-2">
                    @foreach($doctorSchedules as $s)
                        @php $isSelected = $selectedScheduleId === $s['id']; @endphp

                        {{-- Outer wrapper buat drop shadow (biar inner bisa overflow-hidden tanpa ngilangin shadow luar) --}}
                        <div class="rounded-3xl shadow-[0_12px_30px_rgba(15,23,42,0.10)]">
                            <button type="button"
                                    wire:key="schedule-{{ $s['id'] }}"
                                    wire:click="selectSchedule(@js($s['id']))"
                                    class="relative w-full text-left rounded-3xl bg-white p-3 flex gap-3 items-center transition
                                        overflow-hidden
                                        [-webkit-tap-highlight-color:transparent]
                                        focus:outline-none"
                            >
                                {{-- Stroke di dalam (INI yang menggantikan border/ring) --}}
                                <span class="pointer-events-none absolute inset-0 rounded-3xl
                                            {{ $isSelected
                                                ? 'shadow-[inset_0_0_0_2px_rgba(14,165,233,1)]'
                                                : 'shadow-[inset_0_0_0_2px_rgba(226,232,240,1)]'
                                            }}"></span>

                                <img src="{{ $s['avatar'] }}"
                                    class="w-24 h-24 rounded-2xl object-cover bg-slate-100"
                                    alt="{{ $s['doctor'] }}">

                                <div class="flex-1 min-w-0 relative">
                                    <div class="text-sky-600 font-bold text-md truncate">
                                        {{ $s['doctor'] }}
                                    </div>

                                    <div class="mt-1 text-slate-700 text-sm leading-snug line-clamp-2">
                                        {{ $s['desc'] }}
                                    </div>

                                    {{-- waktu jadi chip (jangan duplicate) --}}
                                    <div class="mt-2 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-bold bg-sky-100 text-sky-700">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                                            <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M12 22a10 10 0 1 0-10-10 10 10 0 0 0 10 10Z" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <span>{{ $s['time'] }}</span>
                                    </div>
                                </div>

                                {{-- checkbox --}}
                                <div class="shrink-0 relative">
                                    <div class="w-6 h-6 rounded-2xl flex items-center justify-center transition
                                                {{ $isSelected
                                                    ? 'bg-sky-500 text-white shadow-[0_10px_25px_rgba(14,165,233,0.25)]'
                                                    : 'bg-white shadow-[inset_0_0_0_2px_rgba(226,232,240,1)] text-slate-300'
                                                }}">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                                            <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- CTA: LIHAT ANTRIAN (fixed bottom) --}}
            <div class="fixed inset-x-0 bottom-[5.25rem] sm:bottom-[5.25rem] z-[50]">
                <div class="pb-[max(env(safe-area-inset-bottom),0.5rem)]"></div>

                <div class="px-3 sm:px-4">
                    <div class="mx-auto w-full max-w-[430px] sm:max-w-[640px] md:max-w-[800px] {{ !$buttonCreate ? 'hidden' : '' }}">
                        <button
                            type="button"
                            wire:click="openQueueModal"
                            class="w-full h-10 rounded-2xl bg-sky-400 text-white font-bold
                                shadow-[0_18px_40px_rgba(14,165,233,0.28)]
                                active:scale-[0.99] transition"
                        >
                            Ambil Antrian
                        </button>
                    </div>
                </div>
            </div>

            <div class="h-6"></div>
        </div>

        <x-ts-modal id="modal-id" center wire:ignore.self>
            <form class="p-4 space-y-4">
                <div class="text-lg font-bold text-slate-900">Pemberitahuan</div>
                <p class="text-sm text-slate-600">Apakah Anda yakin !<p>

                <div class="flex gap-2 justify-between">
                    <button type="button"
                            wire:click="closeQueueModal"
                            class="w-full h-11 rounded-xl bg-slate-400 text-white font-semibold shadow-lg">
                        Tutup
                    </button>
                    <button type="button"
                            wire:click="submit"
                            class="w-full h-11 rounded-xl bg-sky-500 text-white font-semibold shadow-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </x-ts-modal>
    </div>
</div>
