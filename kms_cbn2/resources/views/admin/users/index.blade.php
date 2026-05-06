<x-app-layout>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="font-display text-2xl font-black text-white tracking-tight">Manajemen User</h1>
                <p class="text-sm text-slate-400 mt-1">Kelola akun Guru dan Siswa di dalam sistem.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-neon-purple to-neon-cyan text-white font-bold rounded-xl shadow-[0_0_15px_rgba(0,240,255,0.3)] hover:shadow-[0_0_25px_rgba(176,38,255,0.5)] transition-all flex items-center gap-2 text-sm">
                <i class="fas fa-plus"></i> Tambah User Baru
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-400 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-deep-800 rounded-2xl border border-white/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="text-xs text-slate-400 uppercase bg-deep-700/50 border-b border-white/5">
                        <tr>
                            <th class="px-6 py-4 font-bold">Nama</th>
                            <th class="px-6 py-4 font-bold">Email</th>
                            <th class="px-6 py-4 font-bold">Role</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="px-6 py-4 font-semibold text-white flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-deep-600 flex items-center justify-center text-neon-cyan font-bold text-xs">
                                        {{ substr($u->name, 0, 1) }}
                                    </div>
                                    {{ $u->name }}
                                </td>
                                <td class="px-6 py-4">{{ $u->email }}</td>
                                <td class="px-6 py-4">
                                    @if($u->role === 'guru')
                                        <span class="px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 text-xs font-bold uppercase">Guru</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-neon-cyan/10 text-neon-cyan border border-neon-cyan/20 text-xs font-bold uppercase">Siswa</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-400 hover:text-red-300 transition-colors p-2 bg-red-500/10 rounded-lg hover:bg-red-500/20">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500 italic">Belum ada user terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-white/5">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
