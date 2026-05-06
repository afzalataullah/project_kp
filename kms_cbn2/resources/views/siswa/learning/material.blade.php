<x-app-layout>
    <div class="max-w-5xl mx-auto space-y-6">
        
        <div class="flex items-center gap-4 mb-2">
            <a href="{{ route('siswa.learning.map') }}" class="w-10 h-10 rounded-xl bg-deep-700 flex items-center justify-center text-slate-400 hover:text-white border border-white/5 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="text-sm font-bold text-slate-500 uppercase tracking-widest">
                {{ $event->subchapter->chapter->title }} &mdash; {{ $event->subchapter->title }}
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Video Player Area -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Video Container -->
                <div class="bg-black rounded-2xl overflow-hidden aspect-video relative shadow-[0_0_40px_rgba(0,0,0,0.8)] border border-white/10 group">
                    <iframe src="{{ $event->material->video_url }}" title="{{ $event->material->title }}" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>

                <!-- Info -->
                <div class="bg-deep-800 rounded-2xl border border-white/5 p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <span class="text-neon-cyan text-xs font-bold uppercase tracking-widest mb-1 block">{{ $event->date_marker }}</span>
                            <h1 class="font-display text-2xl font-black text-white">{{ $event->title }}</h1>
                        </div>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ $event->description }}</p>
                </div>
            </div>

            <!-- Sidebar Misi -->
            <div class="space-y-6">
                <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-neon-purple/10 rounded-full blur-[40px] pointer-events-none"></div>
                    
                    <h3 class="font-display text-xl font-bold text-white mb-2 relative z-10">Misi Aktif</h3>
                    <p class="text-xs text-slate-400 mb-6 relative z-10">Selesaikan tugas ini untuk mendapatkan XP dan lencana.</p>

                    @if($event->material->mission)
                        <div class="bg-deep-700/50 rounded-xl p-4 border border-neon-purple/30 relative z-10 group">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-8 h-8 rounded-lg bg-neon-purple/20 flex items-center justify-center text-neon-purple">
                                    <i class="fas fa-gem"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Reward</p>
                                    <p class="text-white font-bold">{{ $event->material->mission->point_reward }} XP</p>
                                </div>
                            </div>
                            
                            <h4 class="font-bold text-white text-sm mb-2">{{ $event->material->mission->title }}</h4>
                            <p class="text-xs text-slate-400 line-clamp-3 mb-4">{{ $event->material->mission->description }}</p>
                            
                            <a href="{{ route('siswa.mission.show', $event->material->mission) }}" class="block w-full py-2.5 text-center bg-gradient-to-r from-neon-purple to-neon-cyan hover:from-neon-purple/80 hover:to-neon-cyan/80 text-white rounded-xl text-xs font-bold uppercase tracking-widest shadow-[0_0_15px_rgba(176,38,255,0.4)] transition-all">
                                Kerjakan Misi
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-check-circle text-3xl text-emerald-500 mb-2"></i>
                            <p class="text-slate-400 text-sm">Tidak ada misi untuk sesi ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
