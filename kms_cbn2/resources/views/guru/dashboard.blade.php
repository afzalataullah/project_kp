<x-app-layout>
    <div class="space-y-6">
        
        <!-- Header -->
        <div class="bg-deep-700/80 rounded-[2rem] p-8 border border-white/5 relative overflow-hidden backdrop-blur-sm">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-neon-purple/20 rounded-full blur-[80px]"></div>
            
            <h1 class="font-display text-3xl font-black text-white relative z-10">Guru Dashboard</h1>
            <p class="text-slate-400 mt-2 relative z-10">Kelola materi pembelajaran, misi, dan pantau progres siswa kelas Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5 hover:border-neon-purple/30 transition-colors">
                <div class="w-12 h-12 bg-deep-800 rounded-xl flex items-center justify-center text-neon-purple text-xl mb-4 shadow-[0_0_15px_rgba(176,38,255,0.2)]">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="font-bold text-white mb-1">Manajemen Materi</h3>
                <p class="text-xs text-slate-400">Tambahkan video sejarah, cerita interaktif, dan materi pembelajaran baru.</p>
            </div>
            
            <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5 hover:border-neon-cyan/30 transition-colors">
                <div class="w-12 h-12 bg-deep-800 rounded-xl flex items-center justify-center text-neon-cyan text-xl mb-4 shadow-[0_0_15px_rgba(0,240,255,0.2)]">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3 class="font-bold text-white mb-1">Evaluasi Misi & Refleksi</h3>
                <p class="text-xs text-slate-400">Berikan feedback pada refleksi siswa dan setujui poin XP mereka.</p>
            </div>
        </div>
    </div>
</x-app-layout>
