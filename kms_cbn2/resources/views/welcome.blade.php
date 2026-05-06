<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cibinong2 Smart Learning</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-deep-900 min-h-screen overflow-x-hidden font-sans text-slate-300 selection:bg-neon-purple/30 selection:text-neon-cyan">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-deep-900/80 backdrop-blur-md border-b border-white/10">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-deep-800 border border-neon-purple/50 rounded-xl flex items-center justify-center text-neon-cyan font-bold text-xl shadow-[0_0_15px_rgba(176,38,255,0.4)]">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="text-white font-display font-bold text-xl tracking-wide">Smart Learning</span>
            </div>
            
            <div class="hidden md:flex items-center gap-8">
                <a href="#" class="text-sm font-semibold text-slate-300 hover:text-neon-cyan transition-colors">Tentang</a>
                <a href="#" class="text-sm font-semibold text-slate-300 hover:text-neon-cyan transition-colors">Fitur</a>
                <a href="#" class="text-sm font-semibold text-slate-300 hover:text-neon-cyan transition-colors">Testimoni</a>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-white/10 hover:bg-white/20 border border-white/10 text-white rounded-xl text-sm font-bold transition-all">
                            Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-300 hover:text-white transition-colors">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-neon-purple to-neon-cyan text-white rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(0,240,255,0.3)] hover:shadow-[0_0_25px_rgba(176,38,255,0.6)] transition-all hover:-translate-y-0.5 hidden sm:block">
                                Daftar Sekarang
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-32 md:pt-48 md:pb-40 overflow-hidden bg-deep-900">
        <!-- Background Modern Tech -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-[-15%] right-[-10%] w-[700px] h-[700px] bg-neon-purple/15 rounded-full blur-[180px]"></div>
            <div class="absolute bottom-[-15%] left-[-10%] w-[700px] h-[700px] bg-neon-cyan/15 rounded-full blur-[180px]"></div>
            <div class="absolute inset-0 opacity-[0.04]"
                 style="background-image: linear-gradient(rgba(255,255,255,.15) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.15) 1px, transparent 1px); background-size: 40px 40px;">
            </div>
        </div>

        <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-16 relative z-10">
            <!-- TEXT -->
            <div class="md:w-1/2 text-center md:text-left pt-10 md:pt-0">
                <div class="inline-flex items-center gap-2 px-5 py-2 mb-6 bg-neon-purple/10 border border-neon-purple/30 rounded-full shadow-[0_0_15px_rgba(176,38,255,0.2)]">
                    <span class="w-2 h-2 bg-neon-cyan rounded-full animate-pulse shadow-[0_0_8px_rgba(0,240,255,0.8)]"></span>
                    <p class="text-neon-purple font-bold text-[10px] tracking-[0.35em] uppercase">
                        Platform Belajar Masa Depan
                    </p>
                </div>

                <h1 class="font-display text-5xl md:text-7xl font-black text-white leading-[1.1] mb-8 tracking-tight">
                    Belajar Sejarah <br>
                    Lebih <span class="text-transparent bg-clip-text bg-gradient-to-r from-neon-purple to-neon-cyan drop-shadow-[0_0_15px_rgba(176,38,255,0.4)]">Menyenangkan</span>
                </h1>

                <p class="text-slate-400 text-lg mb-10 max-w-xl leading-relaxed mx-auto md:mx-0">
                    Sistem pembelajaran E-Learning berbasis Gamifikasi untuk SDN Cibinong 2. 
                    Tonton video sejarah, selesaikan misi, dan raih lencana penghargaan terbaikmu!
                </p>

                <div class="flex flex-col sm:flex-row gap-5 justify-center md:justify-start">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="group relative px-8 py-4 bg-gradient-to-r from-neon-purple to-neon-cyan text-white rounded-2xl font-black shadow-[0_15px_35px_rgba(176,38,255,0.35)] hover:shadow-[0_20px_45px_rgba(0,240,255,0.45)] transition-all hover:-translate-y-1">
                            Lanjutkan Belajar →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="group relative px-8 py-4 bg-gradient-to-r from-neon-purple to-neon-cyan text-white rounded-2xl font-black shadow-[0_15px_35px_rgba(176,38,255,0.35)] hover:shadow-[0_20px_45px_rgba(0,240,255,0.45)] transition-all hover:-translate-y-1">
                            Mulai Petualangan
                        </a>
                        <a href="#fitur" class="px-8 py-4 bg-white/5 hover:bg-deep-800 text-white rounded-2xl font-bold border border-white/10 transition-all">
                            Pelajari Fitur
                        </a>
                    @endauth
                </div>

                <!-- Trust Badge -->
                <div class="flex flex-wrap gap-4 mt-10 text-xs text-slate-500 font-bold uppercase tracking-widest justify-center md:justify-start">
                    <span><i class="fas fa-check text-neon-cyan mr-1"></i> Tanpa Kuis Membosankan</span>
                    <span><i class="fas fa-check text-neon-cyan mr-1"></i> Video Interaktif</span>
                    <span><i class="fas fa-check text-neon-cyan mr-1"></i> Sistem Poin & Level</span>
                </div>
            </div>

            <!-- 3D / GAMIFICATION CARDS -->
            <div class="md:w-1/2 w-full relative perspective-1000">
                <div class="relative p-6 bg-deep-800/80 backdrop-blur-xl rounded-[2.5rem] border border-white/10 shadow-[0_0_50px_rgba(0,0,0,0.8)] transform rotate-y-[-10deg] rotate-x-[5deg] transition-transform duration-700 hover:rotate-y-0 hover:rotate-x-0">
                    <div class="bg-deep-900 rounded-[2rem] overflow-hidden border border-white/5 relative p-8">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-neon-purple/30 blur-3xl rounded-full"></div>
                        
                        <!-- Mockup Profile -->
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-14 h-14 bg-gradient-to-tr from-neon-purple to-neon-cyan rounded-full p-1 shadow-[0_0_15px_rgba(0,240,255,0.4)]">
                                <div class="w-full h-full bg-deep-900 rounded-full flex items-center justify-center text-white font-bold">
                                    AS
                                </div>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Andi Siswa</h3>
                                <p class="text-neon-cyan text-sm font-medium drop-shadow-[0_0_5px_rgba(0,240,255,0.5)]">Level 3 • Penjelajah Nusantara</p>
                            </div>
                        </div>

                        <!-- Progress Mockup -->
                        <div class="mb-6">
                            <div class="flex justify-between text-xs font-bold text-slate-400 mb-2 uppercase tracking-wide">
                                <span>Progress Level</span>
                                <span class="text-neon-purple">350 / 500 XP</span>
                            </div>
                            <div class="w-full bg-white/5 rounded-full h-3 border border-white/10">
                                <div class="bg-gradient-to-r from-neon-purple to-neon-cyan h-3 rounded-full w-[70%] shadow-[0_0_10px_rgba(176,38,255,0.5)]"></div>
                            </div>
                        </div>

                        <!-- Badges Mockup -->
                        <div class="flex gap-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-amber-400/20 to-orange-500/20 border border-amber-400/30 rounded-2xl flex items-center justify-center text-3xl shadow-lg">🏆</div>
                            <div class="w-16 h-16 bg-gradient-to-br from-cyan-400/20 to-blue-500/20 border border-cyan-400/30 rounded-2xl flex items-center justify-center text-3xl shadow-lg">🗺️</div>
                            <div class="w-16 h-16 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-xl text-slate-500">🔒</div>
                        </div>
                    </div>
                </div>

                <!-- Floating Elements -->
                <div class="absolute -right-6 top-10 bg-gradient-to-br from-orange-400 to-red-500 w-16 h-16 rounded-2xl shadow-2xl flex items-center justify-center text-3xl animate-bounce" style="animation-duration: 3s;">
                    🔥
                </div>
                <div class="absolute -left-6 bottom-10 bg-gradient-to-br from-emerald-400 to-teal-500 w-16 h-16 rounded-2xl shadow-2xl flex items-center justify-center text-3xl animate-bounce" style="animation-duration: 4s; animation-delay: 1s;">
                    ⭐
                </div>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="relative z-30 -mt-20 md:-mt-24 pb-16">
        <div class="container mx-auto px-6">
            <div class="bg-deep-800/80 backdrop-blur-2xl border border-white/10 rounded-[3rem] p-8 md:p-12 grid grid-cols-2 md:grid-cols-4 gap-8 shadow-[0_40px_80px_-15px_rgba(0,0,0,0.8)]">
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="w-14 h-14 bg-neon-purple/10 text-neon-purple rounded-2xl flex items-center justify-center text-xl border border-neon-purple/20 shadow-[0_0_15px_rgba(176,38,255,0.2)]">
                        <i class="fas fa-video"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Misi Seru</h3>
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Video Sejarah</p>
                    </div>
                </div>
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="w-14 h-14 bg-neon-cyan/10 text-neon-cyan rounded-2xl flex items-center justify-center text-xl border border-neon-cyan/20 shadow-[0_0_15px_rgba(0,240,255,0.2)]">
                        <i class="fas fa-arrow-up-right-dots"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Sistem Level</h3>
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Tingkatkan Pangkat</p>
                    </div>
                </div>
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="w-14 h-14 bg-amber-500/10 text-amber-400 rounded-2xl flex items-center justify-center text-xl border border-amber-500/20 shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                        <i class="fas fa-medal"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Lencana</h3>
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Raih Penghargaan</p>
                    </div>
                </div>
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="w-14 h-14 bg-emerald-500/10 text-emerald-400 rounded-2xl flex items-center justify-center text-xl border border-emerald-500/20 shadow-[0_0_15px_rgba(16,185,129,0.2)]">
                        <i class="fas fa-pen-nib"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Tanpa Kuis</h3>
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Refleksi Bermakna</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="fitur" class="py-24 bg-deep-900">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                <div class="lg:w-1/2">
                    <h2 class="text-sm font-black text-neon-cyan uppercase tracking-[0.3em] mb-4 drop-shadow-[0_0_5px_rgba(0,240,255,0.5)]">Cara Belajar Baru</h2>
                    <h3 class="font-display text-4xl lg:text-5xl font-black text-white leading-tight">
                        Tinggalkan Cara Lama, <br>Mulai Petualanganmu.
                    </h3>
                    <p class="mt-6 text-slate-400 text-lg leading-relaxed mb-8">
                        Kami menyadari bahwa belajar sejarah tidak harus membosankan dengan menghafal tahun dan mengerjakan pilihan ganda. 
                        Di Cibinong2 Smart Learning, kamu akan menjadi tokoh utama dalam menelusuri jejak sejarah Indonesia.
                    </p>
                    
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-neon-purple/10 border border-neon-purple/30 rounded-xl flex items-center justify-center text-neon-purple shrink-0 mt-1 shadow-[0_0_10px_rgba(176,38,255,0.2)]">
                                1
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-lg">Tonton Video Cerita</h4>
                                <p class="text-slate-500 text-sm mt-1">Saksikan narasi sejarah epik melalui video animasi atau storytelling yang disiapkan oleh gurumu.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-neon-cyan/10 border border-neon-cyan/30 rounded-xl flex items-center justify-center text-neon-cyan shrink-0 mt-1 shadow-[0_0_10px_rgba(0,240,255,0.2)]">
                                2
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-lg">Tulis Refleksimu</h4>
                                <p class="text-slate-500 text-sm mt-1">Bagikan apa yang kamu pelajari dan rasakan setelah menonton. Tidak ada jawaban benar atau salah!</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-amber-500/10 border border-amber-500/30 rounded-xl flex items-center justify-center text-amber-400 shrink-0 mt-1 shadow-[0_0_10px_rgba(245,158,11,0.2)]">
                                3
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-lg">Dapatkan XP & Lencana</h4>
                                <p class="text-slate-500 text-sm mt-1">Selesaikan misi untuk mendapatkan poin, naikkan levelmu, dan pamerkan lencana barumu.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="lg:w-1/2 w-full">
                    <!-- Glass Panel for Peta Perjalanan Illustration -->
                    <div class="bg-deep-800/50 border border-white/5 p-8 rounded-[2.5rem] relative overflow-hidden shadow-[0_0_30px_rgba(0,0,0,0.5)]">
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-deep-900/80 z-10"></div>
                        <h4 class="text-xl font-bold text-white mb-6 relative z-20">Peta Perjalanan Belajarmu</h4>
                        
                        <div class="relative space-y-8 z-0 opacity-80">
                            <!-- Line -->
                            <div class="absolute left-6 top-8 bottom-0 w-1 bg-deep-700 rounded-full"></div>
                            
                            <!-- Node 1 -->
                            <div class="flex items-center gap-6 relative">
                                <div class="w-12 h-12 bg-neon-purple border-4 border-deep-900 rounded-full flex items-center justify-center text-white font-bold z-10 shadow-[0_0_15px_rgba(176,38,255,0.6)]">
                                    ✓
                                </div>
                                <div class="bg-white/5 p-4 rounded-2xl flex-1 border border-neon-purple/20">
                                    <h5 class="text-white font-bold">Masa Kerajaan</h5>
                                    <p class="text-xs text-neon-purple mt-1">Selesai • 100 XP</p>
                                </div>
                            </div>
                            
                            <!-- Node 2 -->
                            <div class="flex items-center gap-6 relative">
                                <div class="w-12 h-12 bg-neon-cyan border-4 border-deep-900 rounded-full flex items-center justify-center text-deep-900 font-bold z-10 shadow-[0_0_15px_rgba(0,240,255,0.6)]">
                                    <i class="fas fa-play text-xs"></i>
                                </div>
                                <div class="bg-neon-cyan/10 p-4 rounded-2xl flex-1 border border-neon-cyan/30">
                                    <h5 class="text-white font-bold">Proklamasi</h5>
                                    <p class="text-xs text-neon-cyan mt-1">Sedang dipelajari...</p>
                                </div>
                            </div>
                            
                            <!-- Node 3 -->
                            <div class="flex items-center gap-6 relative">
                                <div class="w-12 h-12 bg-deep-700 border-4 border-deep-900 rounded-full flex items-center justify-center text-slate-500 font-bold z-10">
                                    <i class="fas fa-lock text-xs"></i>
                                </div>
                                <div class="bg-white/5 p-4 rounded-2xl flex-1 border border-white/5">
                                    <h5 class="text-slate-500 font-bold">Era Reformasi</h5>
                                    <p class="text-xs text-slate-600 mt-1">Terkunci</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-deep-900 py-10 border-t border-white/5">
        <div class="container mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 mb-4">
                <div class="w-8 h-8 bg-deep-800 border border-neon-purple/50 rounded-lg flex items-center justify-center text-neon-cyan font-bold text-sm shadow-[0_0_10px_rgba(176,38,255,0.4)]">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="text-white font-display font-bold">Smart Learning</span>
            </div>
            <p class="text-slate-500 text-sm">
                &copy; {{ date('Y') }} SDN Cibinong 2. Dibangun dengan Laravel & TailwindCSS.
            </p>
        </div>
    </footer>
</body>
</html>
