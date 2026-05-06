<x-app-layout>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="font-display text-2xl font-black text-white tracking-tight">Manajemen Mata Pelajaran</h1>
                <p class="text-sm text-slate-400 mt-1">Kelola data mata pelajaran yang tersedia di sistem.</p>
            </div>
            <a href="{{ route('admin.subjects.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-neon-purple to-neon-cyan text-white font-bold rounded-xl shadow-[0_0_15px_rgba(0,240,255,0.3)] hover:shadow-[0_0_25px_rgba(176,38,255,0.5)] transition-all flex items-center gap-2 text-sm">
                <i class="fas fa-plus"></i> Tambah Pelajaran
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-400 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($subjects as $s)
                <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 hover:border-neon-cyan/30 transition-all group relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-neon-cyan/10 rounded-full blur-[40px] group-hover:bg-neon-cyan/20 transition-all"></div>
                    
                    <div class="w-12 h-12 rounded-xl bg-deep-700 flex items-center justify-center text-neon-cyan text-xl mb-4 shadow-[0_0_15px_rgba(0,240,255,0.2)] border border-white/5">
                        <i class="fas fa-book"></i>
                    </div>
                    
                    <h3 class="font-display text-xl font-bold text-white mb-2 relative z-10">{{ $s->name }}</h3>
                    <p class="text-sm text-slate-400 mb-6 line-clamp-2 relative z-10">{{ $s->description ?? 'Tidak ada deskripsi.' }}</p>
                    
                    <div class="flex items-center justify-between border-t border-white/5 pt-4 relative z-10">
                        <span class="text-xs font-semibold text-slate-500 uppercase">{{ $s->chapters->count() ?? 0 }} Bab Pembelajaran</span>
                        <form action="{{ route('admin.subjects.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus mapel ini beserta seluruh isinya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm p-2 rounded-lg hover:bg-red-500/10 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center border border-white/5 border-dashed rounded-2xl bg-deep-800/50">
                    <div class="text-4xl mb-3 text-slate-600"><i class="fas fa-book-open"></i></div>
                    <p class="text-slate-400 font-semibold">Belum ada Mata Pelajaran.</p>
                </div>
            @endforelse
        </div>
        
        <div>
            {{ $subjects->links() }}
        </div>
    </div>
</x-app-layout>
