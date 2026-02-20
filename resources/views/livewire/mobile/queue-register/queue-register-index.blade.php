<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <div class="px-5 sm:px-6 py-6 space-y-8">
        {{-- DAFTAR PASIEN --}}
        <section class="space-y-2.5">
            <h1 class="text-xl font-extrabold text-slate-900">Daftar Pasien</h1>
            <h2 class="text-md text-slate-800">Pilih Pasien</h2>

            <div class="space-y-4">
                @foreach($patients as $p)
                    @php $isActive = $selectedPatientId === $p['id']; @endphp

                    <button type="button"
                            wire:key="patient-{{ $p['id'] }}"
                            wire:click="selectPatient({{ $p['id'] }})"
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
                <div class="flex gap-2.5 min-w-max py-1">
                    @foreach($dates as $d)
                        @php $active = $selectedDateKey === $d['key']; @endphp

                        <button type="button"
                                wire:click="selectDate('{{ $d['key'] }}')"
                                class="w-16 h-16 p-2 rounded-2xl flex flex-col items-center justify-center
                                    font-bold shadow-sm
                                    {{ $active ? 'bg-sky-400 text-white' : 'bg-slate-400/60 text-white/95' }}">
                            <div class="text-md">{{ $d['title'] }}</div>
                            @if($d['subtitle'])
                                <div class="text-md leading-none">{{ $d['subtitle'] }}</div>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- kategori dokter (horizontal scroll) --}}
            <div class="overflow-x-auto scrollbar-hide -mx-5 sm:-mx-6 px-5 sm:px-6">
                <div class="flex gap-2.5 min-w-max py-0.2">
                    @foreach($categories as $c)
                        @php $active = $selectedCategory === $c['key']; @endphp

                        <button type="button"
                                wire:click="selectCategory('{{ $c['key'] }}')"
                                class="h-8 px-3 rounded-full text-sm whitespace-nowrap
                                    {{ $active ? 'bg-sky-400 text-white shadow-[0_10px_25px_rgba(14,165,233,0.25)]' : 'bg-white text-sky-400 border-1 border-sky-400' }}">
                            {{ $c['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- list jadwal dokter --}}
            <div class="space-y-2.5 pt-2">
                @foreach($schedules as $s)
                    @php $isSelected = $selectedScheduleId === $s['id']; @endphp

                    {{-- Outer wrapper buat drop shadow (biar inner bisa overflow-hidden tanpa ngilangin shadow luar) --}}
                    <div class="rounded-3xl shadow-[0_12px_30px_rgba(15,23,42,0.10)]">
                        <button type="button"
                                wire:key="schedule-{{ $s['id'] }}"
                                wire:click="selectSchedule({{ $s['id'] }})"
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
                                <div class="mt-1 inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-bold bg-sky-100 text-sky-700">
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
        <div class="fixed inset-x-0 bottom-20 z-100">
            {{-- safe area bottom --}}
            <div class="pb-[max(env(safe-area-inset-bottom),0.75rem)]"></div>

            <div class="px-3 sm:px-4">
                <div class="mx-auto w-full max-w-[430px] sm:max-w-[640px] md:max-w-[800px]">
                    <a href="{{ route('mobile.queue.register.detail') }}">
                        <button type="button"
                                class="w-full h-10 rounded-2xl bg-sky-400 text-white font-bold
                                    shadow-[0_18px_40px_rgba(14,165,233,0.28)]
                                    active:scale-[0.99] transition">
                            Lihat Antrian
                        </button>
                    </a>
                </div>
            </div>
        </div>

        <div class="h-6"></div>
    </div>
</div>
