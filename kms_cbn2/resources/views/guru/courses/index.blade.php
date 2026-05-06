<x-app-layout>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="font-display text-2xl font-black text-white tracking-tight">Manajemen Konten (Bab)</h1>
                <p class="text-sm text-slate-400 mt-1">Kelola hierarki bab pembelajaran untuk setiap mata pelajaran.</p>
            </div>
            <a href="{{ route('guru.courses.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-neon-purple to-neon-cyan text-white font-bold rounded-xl shadow-[0_0_15px_rgba(0,240,255,0.3)] hover:shadow-[0_0_25px_rgba(176,38,255,0.5)] transition-all flex items-center gap-2 text-sm">
                <i class="fas fa-plus"></i> Tambah Bab Baru
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-400 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-8">
            @foreach($subjects as $subject)
                <div class="bg-deep-800 rounded-2xl border border-white/5 overflow-hidden">
                    <div class="bg-deep-700/50 p-4 border-b border-white/5 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-deep-600 flex items-center justify-center text-neon-cyan shadow-[0_0_10px_rgba(0,240,255,0.2)]">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-white text-lg">{{ $subject->name }}</h2>
                            <p class="text-xs text-slate-400">{{ $subject->chapters->count() }} Bab Pembelajaran</p>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        @if($subject->chapters->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($subject->chapters as $chapter)
                                    <div class="bg-deep-700/30 rounded-xl p-4 border border-white/5 hover:border-neon-purple/30 transition-all relative group">
                                        <h3 class="font-bold text-white mb-2">{{ $chapter->title }}</h3>
                                        <p class="text-xs text-slate-400 line-clamp-2 mb-4">{{ $chapter->description }}</p>
                                        
                                        <div class="flex items-center justify-between mt-auto">
                                            <span class="text-[10px] font-bold uppercase tracking-widest text-neon-cyan">{{ $chapter->subchapters->count() }} Sub-bab</span>
                                            
                                            <form action="{{ route('guru.courses.destroy', $chapter) }}" method="POST" onsubmit="return confirm('Hapus bab ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-400 hover:text-red-300 text-xs p-1.5 rounded-lg hover:bg-red-500/10 transition-colors">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-slate-500 text-sm italic text-center py-4">Belum ada bab untuk mata pelajaran ini.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
