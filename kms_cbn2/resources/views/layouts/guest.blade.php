<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-300 bg-deep-900 selection:bg-neon-purple/30 selection:text-neon-cyan overflow-hidden h-screen">
    
    <!-- Background Elements -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-neon-purple/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[500px] h-[500px] bg-neon-cyan/10 rounded-full blur-[150px]"></div>
    </div>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
        <div class="mb-8">
            <a href="/" class="flex flex-col items-center gap-3 group">
                <div class="w-16 h-16 bg-deep-800 border-2 border-neon-purple/50 rounded-2xl flex items-center justify-center text-neon-cyan text-3xl shadow-[0_0_20px_rgba(0,240,255,0.3)] group-hover:shadow-[0_0_30px_rgba(176,38,255,0.6)] transition-all">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="font-display font-black text-white text-2xl tracking-wide group-hover:text-neon-cyan transition-colors">Cibinong2</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-deep-800/80 backdrop-blur-xl border border-white/10 shadow-[0_0_40px_rgba(0,0,0,0.8)] overflow-hidden sm:rounded-3xl relative">
            
            <!-- Inner Glow -->
            <div class="absolute inset-0 rounded-3xl border border-neon-purple/10 pointer-events-none"></div>

            <!-- Content -->
            <div class="relative z-10">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
