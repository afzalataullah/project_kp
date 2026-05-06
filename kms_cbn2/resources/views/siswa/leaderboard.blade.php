<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Header -->
        <div class="bg-deep-700/80 rounded-[2rem] p-8 border border-white/5 relative overflow-hidden backdrop-blur-sm">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-neon-cyan/20 rounded-full blur-[80px]"></div>
            <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-neon-purple/20 rounded-full blur-[80px]"></div>
            
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center text-3xl mb-4 shadow-[0_0_20px_rgba(245,158,11,0.4)]">
                    🏆
                </div>
                <h1 class="font-display text-4xl font-black text-white">Papan Peringkat</h1>
                <p class="text-slate-400 mt-2 max-w-lg">Lihat siapa yang berada di posisi puncak bulan ini berdasarkan perolehan XP terbanyak.</p>
            </div>
        </div>

        <!-- Leaderboard List -->
        <div class="bg-deep-800 rounded-2xl border border-white/5 overflow-hidden shadow-[0_0_30px_rgba(0,0,0,0.5)]">
            <div class="p-6 border-b border-white/5 flex justify-between items-center bg-deep-700/30">
                <h3 class="font-bold text-white uppercase tracking-widest text-xs">Top 20 Siswa</h3>
                <span class="text-xs font-semibold text-neon-cyan"><i class="fas fa-sync-alt mr-1"></i> Live Update</span>
            </div>
            
            <div class="divide-y divide-white/5">
                @foreach($students as $index => $student)
                    @php
                        $isCurrentUser = $student->id === auth()->id();
                        $rankClass = '';
                        $rankIcon = '';
                        if($index === 0) {
                            $rankClass = 'from-amber-400/20 to-transparent border-l-4 border-amber-400';
                            $rankIcon = 'text-amber-400 drop-shadow-[0_0_8px_rgba(251,191,36,0.8)]';
                        } elseif($index === 1) {
                            $rankClass = 'from-slate-300/20 to-transparent border-l-4 border-slate-300';
                            $rankIcon = 'text-slate-300 drop-shadow-[0_0_8px_rgba(203,213,225,0.8)]';
                        } elseif($index === 2) {
                            $rankClass = 'from-orange-400/20 to-transparent border-l-4 border-orange-400';
                            $rankIcon = 'text-orange-400 drop-shadow-[0_0_8px_rgba(251,146,60,0.8)]';
                        } else {
                            $rankClass = $isCurrentUser ? 'bg-white/5 border-l-4 border-neon-cyan' : 'hover:bg-white/5 border-l-4 border-transparent';
                            $rankIcon = 'text-slate-500';
                        }
                    @endphp

                    <div class="p-4 sm:p-6 flex items-center gap-4 transition-colors {{ $isCurrentUser ? 'bg-gradient-to-r ' . $rankClass : 'bg-gradient-to-r ' . $rankClass }}">
                        
                        <div class="w-8 text-center font-display font-black text-xl {{ $rankIcon }}">
                            #{{ $index + 1 }}
                        </div>
                        
                        <div class="w-10 h-10 rounded-full bg-deep-600 flex items-center justify-center text-white font-bold border border-white/10 shrink-0">
                            {{ substr($student->name, 0, 1) }}
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-white truncate flex items-center gap-2">
                                {{ $student->name }}
                                @if($isCurrentUser)
                                    <span class="px-2 py-0.5 rounded-full bg-neon-cyan/20 text-neon-cyan text-[9px] uppercase tracking-wider">Anda</span>
                                @endif
                            </h4>
                            <p class="text-xs text-slate-400 mt-0.5">Siswa SDN Cibinong 2</p>
                        </div>
                        
                        <div class="text-right">
                            <div class="font-display font-black text-xl text-white drop-shadow-[0_0_5px_rgba(255,255,255,0.3)]">
                                {{ number_format($student->total_points ?? 0) }}
                            </div>
                            <div class="text-[9px] font-bold uppercase tracking-widest text-neon-purple mt-0.5">XP Points</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
