<x-app-layout>
    <div class="space-y-6">
        
        <!-- Welcome Header (Deep Neon Vibe) -->
        <div class="relative overflow-hidden rounded-[2rem] bg-deep-700/80 shadow-[0_0_30px_rgba(176,38,255,0.05)] border border-neon-purple/20 backdrop-blur-sm">
            <!-- Decorative background elements -->
            <div class="absolute top-0 right-0 w-full h-full overflow-hidden pointer-events-none">
                <div class="absolute -top-24 -right-10 w-64 h-64 bg-neon-purple/20 rounded-full blur-[80px]"></div>
                <div class="absolute bottom-[-20%] right-[20%] w-56 h-56 bg-neon-cyan/10 rounded-full blur-[60px]"></div>
            </div>

            <div class="relative p-8 lg:p-10 flex flex-col md:flex-row items-center justify-between z-10">
                <div class="text-center md:text-left">
                    <span class="inline-block py-1 px-4 rounded-full bg-neon-purple/10 border border-neon-purple/30 text-neon-purple text-[10px] font-bold tracking-widest uppercase mb-4 shadow-[0_0_10px_rgba(176,38,255,0.2)]">
                        Level Siswa • SDN Cibinong 2
                    </span>
                    <h1 class="font-display text-3xl lg:text-4xl font-black text-white mb-2 tracking-tight">
                        Dashboard Utama <br> <span class="text-neon-cyan drop-shadow-[0_0_8px_rgba(0,240,255,0.6)]">{{ $user->name }}</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-xl leading-relaxed">
                        Pantau progres belajarmu, kumpulkan poin XP, dan jadilah yang terbaik di papan peringkat bulan ini.
                    </p>
                </div>
                <div class="mt-8 md:mt-0 flex items-center gap-6">
                    <div class="flex flex-col items-center bg-deep-800/80 rounded-2xl p-4 shadow-[0_0_20px_rgba(0,0,0,0.5)] border border-white/5 relative group">
                        <div class="absolute inset-0 bg-gradient-to-t from-neon-purple/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="text-2xl mb-1 drop-shadow-[0_0_8px_rgba(255,100,50,0.8)]">🔥</div>
                        <div class="text-center relative z-10">
                            <p class="text-xl font-bold text-white">{{ $dailyStreak }}</p>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Hari Streak</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Grid (Matching Image Concept) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column: Metrics -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Top Metrics Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Level Dial -->
                    <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5 relative overflow-hidden flex flex-col items-center text-center group hover:bg-deep-700 hover:border-neon-purple/30 transition-all">
                        <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Level Saat Ini</h3>
                        
                        <!-- Pseudo Radial Progress -->
                        <div class="relative w-24 h-24 flex items-center justify-center rounded-full border-4 border-deep-800">
                            <!-- Glow -->
                            <div class="absolute inset-0 rounded-full border-4 border-neon-purple/20 shadow-[0_0_15px_rgba(176,38,255,0.3)]"></div>
                            <!-- Filled part (visual simulation) -->
                            <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                                @php
                                    $max = $currentLevel ? ($currentLevel->max_points ?? 1000) : 1000;
                                    $percentage = min(100, ($totalPoints / $max) * 100);
                                    $dasharray = 2 * pi() * 44; // r=44
                                    $dashoffset = $dasharray - ($percentage / 100) * $dasharray;
                                @endphp
                                <circle cx="48" cy="48" r="44" stroke="currentColor" stroke-width="4" fill="transparent" class="text-neon-purple drop-shadow-[0_0_8px_rgba(176,38,255,0.8)]" stroke-dasharray="{{ $dasharray }}" stroke-dashoffset="{{ $dashoffset }}" stroke-linecap="round"></circle>
                            </svg>
                            <div class="font-display text-2xl font-black text-white">{{ $currentLevel ? $currentLevel->name : '1' }}</div>
                        </div>
                        
                        <div class="mt-4 w-full">
                            <p class="text-xs text-neon-purple font-semibold mb-1">Pemula</p>
                            <p class="text-[10px] text-slate-500">{{ $totalPoints }} / {{ $max }} XP</p>
                        </div>
                    </div>

                    <!-- Total Poin -->
                    <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5 relative overflow-hidden flex flex-col items-center text-center group hover:bg-deep-700 hover:border-neon-cyan/30 transition-all">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-neon-cyan/5 rounded-full blur-[30px]"></div>
                        <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4 relative z-10">Total Poin</h3>
                        
                        <div class="flex-1 flex flex-col justify-center items-center relative z-10">
                            <span class="font-display text-4xl font-black text-white drop-shadow-[0_0_10px_rgba(0,240,255,0.4)] mb-2">{{ $totalPoints }}</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-neon-cyan/10 border border-neon-cyan/20 text-neon-cyan text-[10px] font-bold uppercase">
                                <i class="fas fa-arrow-up"></i> 50 Hari Ini
                            </span>
                        </div>
                    </div>

                    <!-- Misi Selesai -->
                    <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5 relative overflow-hidden flex flex-col items-center text-center group hover:bg-deep-700 hover:border-white/20 transition-all">
                        <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Misi Selesai</h3>
                        
                        <div class="flex-1 flex flex-col justify-center items-center">
                            <span class="font-display text-4xl font-black text-white mb-2">{{ $user->missions()->wherePivot('status', 'completed')->count() }}</span>
                            <span class="text-xs font-semibold text-slate-500">Dari total 12 misi</span>
                        </div>
                    </div>
                </div>

                <!-- Learning Path Chart (Visual match to image) -->
                <div class="bg-deep-700/60 rounded-2xl p-6 lg:p-8 border border-white/5 relative">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="font-display text-xl font-bold text-white">Statistik Pembelajaran</h3>
                            <p class="text-xs text-slate-400 mt-1">Perkembangan perolehan XP selama 7 hari terakhir.</p>
                        </div>
                        <div class="px-3 py-1 rounded-lg bg-deep-800 border border-white/10 text-[10px] font-bold text-slate-300 uppercase cursor-pointer hover:bg-white/5">
                            Minggu Ini <i class="fas fa-chevron-down ml-2"></i>
                        </div>
                    </div>
                    
                    <!-- Fake Chart Visual -->
                    <div class="h-48 w-full border-b border-l border-white/10 relative flex items-end justify-between pt-4 px-2">
                        <!-- Grid lines -->
                        <div class="absolute inset-0 flex flex-col justify-between border-b border-transparent pointer-events-none">
                            <div class="w-full border-t border-white/5 h-0"></div>
                            <div class="w-full border-t border-white/5 h-0"></div>
                            <div class="w-full border-t border-white/5 h-0"></div>
                            <div class="w-full border-t border-white/5 h-0"></div>
                        </div>
                        
                        <!-- SVG Line Graph Mockup -->
                        <svg class="absolute inset-0 w-full h-full" preserveAspectRatio="none">
                            <path d="M0,150 Q100,50 200,100 T400,120 T600,40 T800,80 T1000,20" fill="none" stroke="url(#gradientNeon)" stroke-width="3" filter="drop-shadow(0px 10px 10px rgba(0,240,255,0.3))"/>
                            <!-- Gradient for line -->
                            <defs>
                                <linearGradient id="gradientNeon" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#B026FF" />
                                    <stop offset="50%" stop-color="#00F0FF" />
                                </linearGradient>
                            </defs>
                        </svg>

                        <!-- Bars -->
                        @php $heights = [20, 60, 40, 30, 80, 50, 90]; $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']; @endphp
                        @foreach($heights as $index => $h)
                            <div class="relative flex flex-col items-center w-1/12 group z-10 cursor-pointer">
                                <!-- Tooltip -->
                                <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-deep-800 text-[10px] font-bold text-white px-2 py-1 rounded border border-white/10 shadow-lg">
                                    {{ $h * 2 }} XP
                                </div>
                                <!-- Bar -->
                                <div class="w-2 md:w-3 bg-white/5 group-hover:bg-neon-cyan/50 rounded-t-sm transition-all relative overflow-hidden" style="height: {{ $h }}%;">
                                    <div class="absolute bottom-0 w-full bg-gradient-to-t from-neon-purple to-neon-cyan h-full opacity-60"></div>
                                </div>
                                <span class="absolute -bottom-6 text-[9px] font-bold text-slate-500">{{ $days[$index] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar Panels -->
            <div class="space-y-6">
                
                <!-- Badges Panel -->
                <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5 relative">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6">Lencana Anda</h3>
                    
                    @if($user->badges->count() > 0)
                        <div class="grid grid-cols-3 gap-4">
                            @foreach($user->badges->take(6) as $badge)
                                <div class="flex flex-col items-center group/badge">
                                    <div class="w-12 h-12 bg-deep-800 rounded-xl flex items-center justify-center text-xl border border-white/5 shadow-[inset_0_0_10px_rgba(0,0,0,0.5)] group-hover/badge:border-neon-purple/50 group-hover/badge:shadow-[0_0_15px_rgba(176,38,255,0.3)] transition-all relative overflow-hidden" title="{{ $badge->name }}">
                                        <!-- Glow behind icon -->
                                        <div class="absolute inset-0 bg-neon-purple/20 blur-md rounded-xl opacity-0 group-hover/badge:opacity-100 transition-opacity"></div>
                                        <span class="relative z-10 drop-shadow-[0_0_5px_rgba(255,255,255,0.5)]">{{ $badge->icon ?? '🏆' }}</span>
                                    </div>
                                    <span class="text-[9px] mt-2 font-bold text-slate-500 text-center uppercase truncate w-full group-hover/badge:text-neon-purple transition-colors">{{ $badge->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center h-32 border border-white/5 border-dashed rounded-xl bg-deep-800/50">
                            <span class="text-slate-500 text-xs font-semibold">Belum ada lencana</span>
                        </div>
                    @endif
                    
                    <button class="w-full mt-6 py-2.5 bg-deep-800 hover:bg-white/5 text-xs font-bold text-slate-300 border border-white/5 rounded-xl transition-colors uppercase tracking-widest">
                        Lihat Semua
                    </button>
                </div>

                <!-- Recent Activity -->
                <div class="bg-deep-700/60 rounded-2xl p-6 border border-white/5 relative">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6">Aktivitas Terakhir</h3>
                    
                    <div class="space-y-5">
                        <!-- Dummy activities to simulate the image's dark layout -->
                        <div class="flex gap-4 items-start relative">
                            <div class="absolute left-2.5 top-6 bottom-[-20px] w-px bg-white/5"></div>
                            <div class="w-6 h-6 rounded-full bg-deep-800 border-2 border-neon-purple flex items-center justify-center z-10 shrink-0 shadow-[0_0_10px_rgba(176,38,255,0.4)]">
                                <div class="w-1.5 h-1.5 bg-neon-purple rounded-full"></div>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-200">Menyelesaikan Materi Bab 1</p>
                                <p class="text-[10px] text-neon-cyan mt-1">+100 XP diperoleh</p>
                                <p class="text-[9px] font-semibold text-slate-500 mt-1 uppercase">2 Jam yang lalu</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start relative">
                            <div class="absolute left-2.5 top-6 bottom-[-20px] w-px bg-white/5"></div>
                            <div class="w-6 h-6 rounded-full bg-deep-800 border-2 border-white/20 flex items-center justify-center z-10 shrink-0">
                                <div class="w-1.5 h-1.5 bg-white/20 rounded-full"></div>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400">Menulis Refleksi</p>
                                <p class="text-[10px] text-slate-500 mt-1">Bab 1: Masa Kerajaan</p>
                                <p class="text-[9px] font-semibold text-slate-500 mt-1 uppercase">Kemarin</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start relative">
                            <div class="w-6 h-6 rounded-full bg-deep-800 border-2 border-white/20 flex items-center justify-center z-10 shrink-0">
                                <div class="w-1.5 h-1.5 bg-white/20 rounded-full"></div>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400">Mendapatkan Lencana Baru</p>
                                <p class="text-[10px] text-amber-400 mt-1">🏆 Rajin Belajar</p>
                                <p class="text-[9px] font-semibold text-slate-500 mt-1 uppercase">2 Hari yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
