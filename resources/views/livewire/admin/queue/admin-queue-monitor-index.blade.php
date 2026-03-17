<div wire:poll.5s="updateQueues" class="min-h-screen bg-slate-900 text-white p-4 md:p-8 font-sans transition-all duration-500">
    <div class="max-w-[1920px] mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 md:mb-12 border-b border-slate-700 pb-6 gap-6">
            <div class="text-center md:text-left">
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-blue-400 tracking-tight">ANTREAN POLIKLINIK</h1>
                <p class="text-lg md:text-xl text-slate-400 mt-2 font-medium">Starkids Medical Center</p>
            </div>
            <div class="text-center md:text-right">
                <div class="text-4xl md:text-6xl lg:text-7xl font-mono font-bold text-white tracking-widest">{{ $currentTime }}</div>
                <div class="text-md md:text-lg lg:text-xl text-slate-400 mt-1 font-semibold">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</div>
            </div>
        </div>

        <!-- Queue Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6 md:gap-8 lg:gap-10">
            @forelse($queues as $queue)
                <div class="bg-slate-800 rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-700/50 flex flex-col h-full transform transition hover:scale-[1.02] duration-300">
                    <div class="p-5 md:p-8 bg-gradient-to-r from-blue-700 to-blue-600 shadow-inner">
                        <h2 class="text-1xl md:text-2xl lg:text-3xl font-black text-center uppercase tracking-[0.15em] drop-shadow-md">{{ $queue['poly_name'] }}</h2>
                    </div>
                    
                    <div class="p-6 md:p-10 flex flex-col items-center justify-between flex-grow space-y-8">
                        <div class="text-center group">
                            <p class="text-slate-400 text-xs md:text-sm uppercase font-bold tracking-[0.2em] mb-3 opacity-80">Nomor Antrean</p>
                            <div class="text-[4rem] md:text-[4rem] lg:text-[6rem] font-black text-white leading-none tracking-tighter transition-all group-hover:text-blue-400">
                                {{ $queue['current_queue'] }}
                            </div>
                        </div>

                        <div class="w-full">
                            <div class="w-full h-px bg-slate-700/50 mb-8"></div>
                            
                            <div class="text-center w-full mb-8">
                                <p class="text-slate-400 text-xs md:text-sm uppercase font-bold tracking-[0.2em] mb-3 opacity-80">Pasien Sedang Diperiksa</p>
                                <p class="text-1xl md:text-2xl lg:text-3xl font-black text-blue-300 truncate px-2 tracking-tight">
                                    {{ $queue['patient_name'] }}
                                </p>
                            </div>
                            
                            <div class="w-full flex items-center justify-center space-x-3 bg-slate-900/50 py-4 px-4 rounded-[1.5rem] border border-slate-700/50 shadow-inner">
                                <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse shadow-[0_0_10px_rgba(34,197,94,0.6)]"></div>
                                <span class="text-slate-200 font-bold text-sm md:text-base lg:text-lg truncate">dr. {{ $queue['doctor_name'] }}</span>
                            </div>
                        </div>
                    </div>
                    
                    @if($queue['status'] !== 'Kosong')
                        <div class="bg-blue-500/10 py-4 text-center border-t border-slate-700/30">
                            <span class="text-blue-400 font-black uppercase tracking-[0.25em] text-xs md:text-sm animate-pulse inline-block">
                                {{ $queue['status'] === 'call_consultation' ? 'SILAHKAN MASUK' : 'SEDANG KONSULTASI' }}
                            </span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-32 md:py-48 bg-slate-800/50 rounded-[3rem] border-2 border-dashed border-slate-700 shadow-inner">
                    <div class="text-6xl md:text-8xl text-slate-700 mb-6 opacity-40">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <p class="text-xl md:text-3xl text-slate-500 font-bold tracking-wide italic">Beri tahu jadwal dokter terlebih dahulu</p>
                </div>
            @endforelse
        </div>

        <!-- Footer / Marquee -->
        <div class="mt-12 md:mt-16 bg-slate-800/80 backdrop-blur-sm p-5 md:p-6 rounded-[2rem] border border-slate-700/50 overflow-hidden shadow-2xl relative">
            <div class="flex items-center">
                <div class="bg-blue-600 px-5 py-2 rounded-xl text-xs md:text-sm font-black mr-6 shrink-0 shadow-lg tracking-widest"> INFO </div>
                <div class="whitespace-nowrap animate-marquee text-slate-300 text-lg md:text-2xl font-medium tracking-wide">
                    Silahkan menunggu di depan ruangan poliklinik masing-masing • Pastikan nomor antrean Anda sudah sesuai • Terima kasih telah mempercayakan kesehatan Anda kepada kami • Starkids Medical Center mengutamakan pelayanan terbaik untuk Anda.
                </div>
            </div>
            <!-- Gradient fades for marquee -->
            <div class="absolute inset-y-0 left-20 w-12 bg-gradient-to-r from-slate-800 to-transparent pointer-events-none"></div>
            <div class="absolute inset-y-0 right-0 w-12 bg-gradient-to-l from-slate-800 to-transparent pointer-events-none"></div>
        </div>
    </div>
</div>

<style>
    @keyframes marquee {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-150%); }
    }
    .animate-marquee {
        animation: marquee 35s linear infinite;
    }
    
    /* Better scaling for extremely large displays */
    @media (min-width: 2560px) {
        .max-w-\[1920px\] {
            max-w: 2400px;
        }
    }
</style>
