<div>
    {{-- Stop trying to control. --}}
    <div class="min-h-dvh bg-slate-100">
        {{-- HERO (full bleed / breakout dari padding layout) --}}
        <div class="px-5 sm:px-6 relative z-0 overflow-hidden rounded-b-3xl
                    bg-gradient-to-b from-sky-400 to-sky-600 h-80">

            {{-- bubbles --}}
            {{-- <div class="absolute -top-24 -left-28 w-72 h-72 rounded-full bg-white/10"></div> --}}
            <div class="absolute -bottom-16 -right-20 w-[400px] h-[400px] rounded-full">
                <img
                    src="{{ asset('asset/img/mobile/logo-starkids-1.png') }}"
                    alt="Starkids Medical Center"
                    class="drop-shadow-md opacity-15"
                />
            </div>

            {{-- safe top --}}
            <div class="pt-[max(env(safe-area-inset-top),0.9rem)]"></div>

            {{-- TOP BAR + DOCTOR --}}
            <div class="relative z-10 px-5 sm:px-6 pt-2">
                <div class="flex items-center gap-3">
                    {{-- back --}}
                    <a href="{{ route('mobile.home') }}" class="w-8 h-8 rounded-full bg-white/95 text-slate-800 shadow flex items-center justify-center active:scale-[0.98] transition -ml-6" aria-label="Back">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M15 18l-6-6 6-6"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <div class="text-white font-extrabold text-xl">
                        Ambil Antrian
                    </div>
                </div>

                {{-- Doctor info --}}
                <div class="mt-6 flex flex-col items-center text-center">
                    <div class="w-32 h-32 rounded-[26px] bg-white/95 shadow-xl overflow-hidden ring-4 ring-white/50">
                        <img src="{{ $doctorAvatar }}"
                            alt="{{ $doctorName }}"
                            class="w-full h-full object-cover"
                            onerror="this.src='https://placehold.co/240x240/png?text=Doctor';" />
                    </div>

                    <div class="mt-4 text-white font-bold text-2xl">
                        {{ $doctorName }}
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTENT (JANGAN pakai -mt, pakai translate biar tidak ketutup) --}}
        <div class="px-5 sm:px-6 pb-14 -mt-3">
            <div class="relative z-10 -translate-y-10 space-y-5">
                {{-- CARD 1: Antrian sedang dilayani --}}
                <div class="rounded-[28px] bg-sky-100 p-4 shadow-[0_16px_40px_rgba(15,23,42,0.12)]">
                    <div class="rounded-[22px] bg-white p-5 border border-slate-100">
                        <div class="text-center font-extrabold text-slate-900">
                            Antrian Sedang Dilayani
                        </div>

                        <div class="mt-3 text-center text-sky-500 font-extrabold tracking-tight text-[68px] leading-none">
                            {{ $currentQueueNumber }}
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-4">
                            <div class="text-center">
                                <div class="text-[12px] text-slate-500 font-semibold">Jumlah Antrian</div>
                                <div class="mt-1 text-sky-500 font-extrabold text-xl">{{ $queueCount }}</div>
                            </div>

                            <div class="text-center">
                                <div class="text-[12px] text-slate-500 font-semibold">Tanggal Pemeriksaan</div>
                                <div class="mt-1 text-sky-500 font-extrabold text-xl">{{ $checkupDate }}</div>
                            </div>
                        </div>

                        <div class="my-5 h-px bg-slate-200"></div>

                        <div class="text-center">
                            <div class="text-[12px] text-slate-500 font-semibold">Status Kedatangan Dokter</div>
                            <div class="mt-1 text-sky-500 font-extrabold text-xl">
                                {{ $doctorStatus }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- divider line --}}
                <div class="h-px bg-sky-300/60"></div>

                {{-- CARD 2: Nomor antrian Anda --}}
                <div class="rounded-[28px] bg-sky-100 p-4 shadow-[0_16px_40px_rgba(15,23,42,0.12)]">
                    <div class="rounded-[22px] bg-white p-5 border border-slate-100">
                        <div class="text-center font-extrabold text-slate-900">
                            Nomor Antrian Anda
                        </div>

                        <div class="mt-3 text-center text-emerald-400 font-extrabold tracking-tight text-[68px] leading-none">
                            {{ $yourQueueNumber ?? '—' }}
                        </div>

                        <div class="mt-2 text-center text-sm text-slate-600 font-semibold">
                            {{ $clinicLabel }}
                        </div>

                        <button type="button"
                                wire:click="takeQueue"
                                class="mt-5 w-full h-11 rounded-2xl bg-sky-400 text-white font-extrabold
                                    shadow-[0_18px_40px_rgba(14,165,233,0.28)]
                                    active:scale-[0.99] transition">
                            Ambil Antrian
                        </button>
                    </div>
                </div>
            </div>

            {{-- kompensasi gap karena translate (supaya tinggi halaman normal) --}}
            <div class="-mt-10"></div>
        </div>

        {{-- safe bottom --}}
        {{-- <div class="pb-[max(env(safe-area-inset-bottom),0px)]"></div> --}}
    </div>

</div>
