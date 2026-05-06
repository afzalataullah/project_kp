<x-app-layout>
    <div class="space-y-6">
        
        <!-- Header -->
        <div class="bg-deep-700/80 rounded-[2rem] p-8 border border-white/5 relative overflow-hidden backdrop-blur-sm">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-neon-cyan/10 rounded-full blur-[80px]"></div>
            
            <h1 class="font-display text-3xl font-black text-white relative z-10">Admin Dashboard</h1>
            <p class="text-slate-400 mt-2 relative z-10">Pusat kendali sistem gamifikasi dan manajemen pengguna.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Total Pengguna</h3>
                <div class="font-display text-4xl font-black text-white">2,045</div>
            </div>
            <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Total Materi</h3>
                <div class="font-display text-4xl font-black text-white">142</div>
            </div>
            <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Sistem Status</h3>
                <div class="text-neon-cyan text-sm font-bold mt-2"><i class="fas fa-check-circle mr-2"></i> Online & Optimal</div>
            </div>
        </div>
    </div>
</x-app-layout>
