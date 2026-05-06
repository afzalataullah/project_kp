<!-- Sidebar Navigation -->
<nav :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-deep-800 border-r border-white/5 transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-auto flex flex-col">
    
    <!-- Logo Area -->
    <div class="h-20 flex items-center px-6 border-b border-white/5 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 bg-deep-700 border border-neon-purple/30 rounded-xl flex items-center justify-center text-neon-cyan shadow-[0_0_15px_rgba(0,240,255,0.2)] group-hover:shadow-[0_0_20px_rgba(176,38,255,0.4)] transition-all">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <span class="font-display font-bold text-white text-lg tracking-wide group-hover:text-neon-cyan transition-colors">Cibinong2</span>
        </a>
        <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-slate-400 hover:text-white">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Menu Links -->
    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2 scrollbar-thin scrollbar-thumb-deep-700">
        
        <div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-4 mb-2">Main Menu</div>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('dashboard', '*.dashboard') ? 'bg-gradient-to-r from-neon-purple/20 to-transparent text-white border-l-2 border-neon-purple' : 'text-slate-400 hover:text-white hover:bg-deep-700/50 border-l-2 border-transparent' }} transition-all">
            <i class="fas fa-chart-pie w-5 text-center {{ request()->routeIs('dashboard', '*.dashboard') ? 'text-neon-cyan drop-shadow-[0_0_8px_rgba(0,240,255,0.8)]' : '' }}"></i>
            <span class="font-semibold text-sm">Dashboard</span>
        </a>

        @if(Auth::user()->role === 'siswa')
            <a href="{{ route('siswa.learning.map') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('siswa.learning.map') ? 'bg-gradient-to-r from-neon-purple/20 to-transparent text-white border-l-2 border-neon-purple' : 'text-slate-400 hover:text-white hover:bg-deep-700/50 border-l-2 border-transparent' }} transition-all">
                <i class="fas fa-play-circle w-5 text-center {{ request()->routeIs('siswa.learning.map') ? 'text-neon-cyan drop-shadow-[0_0_8px_rgba(0,240,255,0.8)]' : '' }}"></i>
                <span class="font-semibold text-sm">Peta Belajar & Video</span>
            </a>
            <a href="{{ route('siswa.leaderboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('siswa.leaderboard') ? 'bg-gradient-to-r from-neon-purple/20 to-transparent text-white border-l-2 border-neon-purple' : 'text-slate-400 hover:text-white hover:bg-deep-700/50 border-l-2 border-transparent' }} transition-all">
                <i class="fas fa-medal w-5 text-center {{ request()->routeIs('siswa.leaderboard') ? 'text-neon-cyan drop-shadow-[0_0_8px_rgba(0,240,255,0.8)]' : '' }}"></i>
                <span class="font-semibold text-sm">Lencana & Peringkat</span>
            </a>
        @endif

        @if(Auth::user()->role === 'guru')
            <a href="{{ route('guru.courses.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('guru.courses.*') ? 'bg-gradient-to-r from-neon-purple/20 to-transparent text-white border-l-2 border-neon-purple' : 'text-slate-400 hover:text-white hover:bg-deep-700/50 border-l-2 border-transparent' }} transition-all">
                <i class="fas fa-book w-5 text-center {{ request()->routeIs('guru.courses.*') ? 'text-neon-cyan drop-shadow-[0_0_8px_rgba(0,240,255,0.8)]' : '' }}"></i>
                <span class="font-semibold text-sm">Kelola Bab & Materi</span>
            </a>
        @endif

        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-neon-purple/20 to-transparent text-white border-l-2 border-neon-purple' : 'text-slate-400 hover:text-white hover:bg-deep-700/50 border-l-2 border-transparent' }} transition-all">
                <i class="fas fa-users-cog w-5 text-center {{ request()->routeIs('admin.users.*') ? 'text-neon-cyan drop-shadow-[0_0_8px_rgba(0,240,255,0.8)]' : '' }}"></i>
                <span class="font-semibold text-sm">Manajemen User</span>
            </a>
            <a href="{{ route('admin.subjects.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.subjects.*') ? 'bg-gradient-to-r from-neon-purple/20 to-transparent text-white border-l-2 border-neon-purple' : 'text-slate-400 hover:text-white hover:bg-deep-700/50 border-l-2 border-transparent' }} transition-all">
                <i class="fas fa-book-open w-5 text-center {{ request()->routeIs('admin.subjects.*') ? 'text-neon-cyan drop-shadow-[0_0_8px_rgba(0,240,255,0.8)]' : '' }}"></i>
                <span class="font-semibold text-sm">Mata Pelajaran</span>
            </a>
        @endif
        
        <div class="mt-8 mb-2">
            <div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-4 mb-2">Others</div>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-deep-700/50 border-l-2 border-transparent transition-all">
                <i class="fas fa-user-circle w-5 text-center"></i>
                <span class="font-semibold text-sm">Profile Settings</span>
            </a>
        </div>
    </div>

    <!-- Bottom Action -->
    <div class="p-4 border-t border-white/5 shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-deep-700 hover:bg-deep-600 text-slate-300 hover:text-white rounded-xl transition-colors font-semibold text-sm border border-white/5">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
        </form>
    </div>
</nav>
