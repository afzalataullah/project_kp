<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        
        <div class="flex items-center gap-4 mb-2">
            <a href="{{ url()->previous() }}" class="w-10 h-10 rounded-xl bg-deep-700 flex items-center justify-center text-slate-400 hover:text-white border border-white/5 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="text-sm font-bold text-slate-500 uppercase tracking-widest">
                Detail Misi
            </div>
        </div>

        @if(session('error'))
            <div class="p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-sm font-semibold mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-deep-800 rounded-2xl border border-white/5 overflow-hidden shadow-[0_0_40px_rgba(0,0,0,0.5)]">
            <!-- Header -->
            <div class="bg-deep-700/50 p-8 border-b border-white/5 relative">
                <div class="absolute right-0 top-0 w-32 h-32 bg-neon-purple/20 rounded-full blur-[50px]"></div>
                
                <div class="flex items-center gap-4 mb-4 relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-neon-purple/20 flex items-center justify-center text-neon-purple text-2xl border border-neon-purple/30 shadow-[0_0_20px_rgba(176,38,255,0.3)]">
                        <i class="fas fa-pen-nib"></i>
                    </div>
                    <div>
                        <h1 class="font-display text-2xl font-black text-white">{{ $mission->title }}</h1>
                        <p class="text-neon-cyan text-sm font-bold mt-1">Reward: +{{ $mission->point_reward }} XP</p>
                    </div>
                </div>
                <p class="text-slate-300 relative z-10">{{ $mission->description }}</p>
            </div>

            <!-- Form Refleksi -->
            <div class="p-8">
                @if($isCompleted)
                    <div class="text-center py-10">
                        <div class="w-20 h-20 mx-auto rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-4xl mb-4 border border-emerald-500/20 shadow-[0_0_30px_rgba(16,185,129,0.3)]">
                            <i class="fas fa-check"></i>
                        </div>
                        <h2 class="text-xl font-bold text-white mb-2">Misi Selesai!</h2>
                        <p class="text-slate-400 text-sm">Kamu sudah mengirimkan refleksi untuk misi ini dan mendapatkan {{ $mission->point_reward }} XP.</p>
                        <a href="{{ route('siswa.learning.map') }}" class="mt-6 inline-block px-6 py-2.5 bg-white/5 hover:bg-white/10 text-white rounded-xl border border-white/10 transition-all text-sm font-bold uppercase tracking-widest">
                            Kembali ke Peta Belajar
                        </a>
                    </div>
                @else
                    <form action="{{ route('siswa.mission.submit', $mission) }}" method="POST">
                        @csrf
                        <div class="mb-6">
                            <label for="content" class="block font-bold text-slate-300 mb-2">Tuliskan Refleksimu di sini</label>
                            <textarea id="content" name="content" rows="6" class="w-full bg-deep-900 border-white/10 text-white focus:border-neon-purple focus:ring-neon-purple rounded-xl shadow-inner placeholder-slate-600 p-4" placeholder="Ketik jawabanmu di sini... (minimal 10 karakter)" required></textarea>
                            @error('content')
                                <p class="text-red-400 text-xs mt-2 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-neon-purple to-neon-cyan hover:from-neon-purple/80 hover:to-neon-cyan/80 text-white rounded-xl font-bold uppercase tracking-widest shadow-[0_0_15px_rgba(176,38,255,0.4)] transition-all hover:-translate-y-0.5">
                                <i class="fas fa-paper-plane mr-2"></i> Kirim Refleksi
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
