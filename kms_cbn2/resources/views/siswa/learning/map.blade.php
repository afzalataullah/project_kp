<x-app-layout>
    <div class="space-y-8">
        
        <!-- Header -->
        <div class="bg-deep-700/80 rounded-[2rem] p-8 border border-white/5 relative overflow-hidden backdrop-blur-sm">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-neon-purple/20 rounded-full blur-[80px]"></div>
            
            <div class="relative z-10">
                <span class="inline-block py-1 px-4 rounded-full bg-neon-cyan/10 border border-neon-cyan/30 text-neon-cyan text-[10px] font-bold tracking-widest uppercase mb-4 shadow-[0_0_10px_rgba(0,240,255,0.2)]">
                    Mata Pelajaran
                </span>
                <h1 class="font-display text-4xl font-black text-white mb-2">{{ $subject->name ?? 'Belum Ada Materi' }}</h1>
                <p class="text-slate-400 mt-2 max-w-2xl">{{ $subject->description ?? 'Guru belum menambahkan materi untuk mata pelajaran ini.' }}</p>
            </div>
        </div>

        @if($subject)
            <div class="relative">
                <!-- Vertical Line Connection -->
                <div class="absolute left-6 top-8 bottom-8 w-1 bg-deep-700 rounded-full"></div>

                <div class="space-y-6 relative z-10">
                    @foreach($subject->chapters as $index => $chapter)
                        <div class="bg-deep-800 rounded-2xl border border-white/5 overflow-hidden ml-16 relative">
                            <!-- Node Connector -->
                            <div class="absolute -left-16 top-6 w-12 h-1 bg-deep-700 rounded-r-full"></div>
                            <div class="absolute -left-20 top-4 w-8 h-8 rounded-full bg-deep-800 border-4 border-neon-purple flex items-center justify-center text-neon-purple shadow-[0_0_15px_rgba(176,38,255,0.4)] z-20 font-bold text-xs">
                                {{ $index + 1 }}
                            </div>

                            <div class="bg-deep-700/50 p-6 border-b border-white/5">
                                <h2 class="font-display text-xl font-bold text-white">{{ $chapter->title }}</h2>
                                <p class="text-sm text-slate-400 mt-1">{{ $chapter->description }}</p>
                            </div>

                            <div class="p-6 space-y-6">
                                @foreach($chapter->subchapters as $subchapter)
                                    <div class="pl-4 border-l-2 border-white/10">
                                        <h3 class="font-bold text-slate-300 text-lg mb-4">{{ $subchapter->title }}</h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                            @foreach($subchapter->events as $event)
                                                <a href="{{ route('siswa.learning.material', $event) }}" class="block bg-deep-700/30 rounded-xl p-4 border border-white/5 hover:border-neon-cyan/50 hover:bg-deep-700/50 transition-all group relative">
                                                    <div class="absolute inset-0 bg-gradient-to-br from-neon-cyan/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-xl"></div>
                                                    
                                                    <div class="flex items-start justify-between mb-3 relative z-10">
                                                        <span class="text-[10px] font-bold uppercase tracking-widest text-neon-cyan px-2 py-1 bg-neon-cyan/10 rounded-md">
                                                            {{ $event->date_marker ?? 'Event' }}
                                                        </span>
                                                        
                                                        @if($event->material)
                                                            <div class="w-6 h-6 rounded-full bg-neon-purple/20 flex items-center justify-center text-neon-purple text-xs">
                                                                <i class="fas fa-play"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <h4 class="font-bold text-white mb-2 relative z-10">{{ $event->title }}</h4>
                                                    <p class="text-xs text-slate-400 line-clamp-2 relative z-10">{{ $event->description }}</p>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
