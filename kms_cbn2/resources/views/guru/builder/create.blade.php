<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        
        <div class="flex items-center gap-4">
            <a href="{{ route('guru.courses.index') }}" class="w-10 h-10 rounded-xl bg-deep-700 flex items-center justify-center text-slate-400 hover:text-white border border-white/5 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-display text-2xl font-black text-white tracking-tight">Tambah Konten & Video</h1>
                <p class="text-sm text-slate-400 mt-1">Satu form untuk membuat Sub-bab, Video, dan Misi sekaligus.</p>
            </div>
        </div>

        @if(session('error'))
            <div class="p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('guru.builder.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. Pilih Bab -->
            <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 md:p-8 shadow-[0_0_20px_rgba(0,0,0,0.5)]">
                <h3 class="font-bold text-white mb-4 text-lg border-b border-white/5 pb-2"><i class="fas fa-book text-neon-cyan mr-2"></i> 1. Penempatan Materi</h3>
                
                <div class="mb-4">
                    <x-input-label for="chapter_id" value="Pilih Bab Pembelajaran" />
                    <select id="chapter_id" name="chapter_id" class="border-white/10 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner mt-1 block w-full" required>
                        <option value="">-- Pilih Bab --</option>
                        @foreach($subjects as $subject)
                            <optgroup label="{{ $subject->name }}" class="bg-deep-800 text-neon-cyan">
                                @foreach($subject->chapters as $chapter)
                                    <option value="{{ $chapter->id }}" class="text-white">{{ $chapter->title }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('chapter_id')" />
                </div>
            </div>

            <!-- 2. Sub-bab & Event -->
            <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 md:p-8 shadow-[0_0_20px_rgba(0,0,0,0.5)]">
                <h3 class="font-bold text-white mb-4 text-lg border-b border-white/5 pb-2"><i class="fas fa-list text-neon-cyan mr-2"></i> 2. Info Peristiwa Sejarah</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="subchapter_title" value="Judul Sub-bab" />
                        <x-text-input id="subchapter_title" name="subchapter_title" type="text" class="mt-1 block w-full" required placeholder="Contoh: Peristiwa Rengasdengklok" />
                        <x-input-error class="mt-2" :messages="$errors->get('subchapter_title')" />
                    </div>

                    <div>
                        <x-input-label for="event_title" value="Nama Event Spesifik" />
                        <x-text-input id="event_title" name="event_title" type="text" class="mt-1 block w-full" required placeholder="Contoh: Penculikan Soekarno-Hatta" />
                        <x-input-error class="mt-2" :messages="$errors->get('event_title')" />
                    </div>

                    <div>
                        <x-input-label for="event_date" value="Tanggal Peristiwa (Opsional)" />
                        <x-text-input id="event_date" name="event_date" type="text" class="mt-1 block w-full" placeholder="Contoh: 16 Agustus 1945" />
                        <x-input-error class="mt-2" :messages="$errors->get('event_date')" />
                    </div>
                    
                    <div class="md:col-span-2">
                        <x-input-label for="event_desc" value="Deskripsi Singkat Peristiwa" />
                        <textarea id="event_desc" name="event_desc" rows="2" class="border-white/10 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner mt-1 block w-full placeholder-slate-500" required placeholder="Jelaskan secara singkat apa yang terjadi..."></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('event_desc')" />
                    </div>
                </div>
            </div>

            <!-- 3. Video Material -->
            <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 md:p-8 shadow-[0_0_20px_rgba(0,0,0,0.5)] relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-neon-purple/10 rounded-full blur-[40px] pointer-events-none"></div>
                
                <h3 class="font-bold text-white mb-4 text-lg border-b border-white/5 pb-2 relative z-10"><i class="fas fa-video text-neon-purple mr-2"></i> 3. Materi Video YouTube</h3>
                
                <div class="space-y-4 relative z-10">
                    <div>
                        <x-input-label for="video_title" value="Judul Video" />
                        <x-text-input id="video_title" name="video_title" type="text" class="mt-1 block w-full" required placeholder="Contoh: Video Animasi Detik-detik Proklamasi" />
                        <x-input-error class="mt-2" :messages="$errors->get('video_title')" />
                    </div>
                    
                    <div>
                        <x-input-label for="video_url" value="URL YouTube Embed (Penting!)" />
                        <x-text-input id="video_url" name="video_url" type="url" class="mt-1 block w-full font-mono text-sm" required placeholder="Contoh: https://www.youtube.com/embed/dQw4w9WgXcQ" />
                        <p class="text-[11px] text-slate-400 mt-1"><i class="fas fa-info-circle"></i> Pastikan menggunakan link format <code>/embed/</code> dari YouTube.</p>
                        <x-input-error class="mt-2" :messages="$errors->get('video_url')" />
                    </div>
                </div>
            </div>

            <!-- 4. Misi Gamifikasi -->
            <div class="bg-deep-800 rounded-2xl border border-neon-cyan/20 p-6 md:p-8 shadow-[0_0_20px_rgba(0,240,255,0.1)] relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-neon-cyan/10 rounded-full blur-[40px] pointer-events-none"></div>
                
                <h3 class="font-bold text-white mb-4 text-lg border-b border-white/5 pb-2 relative z-10"><i class="fas fa-gem text-neon-cyan mr-2"></i> 4. Misi & Pertanyaan Refleksi</h3>
                
                <div class="space-y-4 relative z-10">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-3">
                            <x-input-label for="mission_title" value="Judul Misi" />
                            <x-text-input id="mission_title" name="mission_title" type="text" class="mt-1 block w-full border-neon-cyan/30 focus:border-neon-cyan focus:ring-neon-cyan" required placeholder="Contoh: Tuliskan Pendapatmu!" />
                            <x-input-error class="mt-2" :messages="$errors->get('mission_title')" />
                        </div>
                        <div>
                            <x-input-label for="mission_points" value="Reward (XP)" />
                            <x-text-input id="mission_points" name="mission_points" type="number" min="10" max="1000" class="mt-1 block w-full bg-deep-900 border-neon-purple/50 text-neon-cyan font-bold" required value="100" />
                            <x-input-error class="mt-2" :messages="$errors->get('mission_points')" />
                        </div>
                    </div>
                    
                    <div>
                        <x-input-label for="mission_desc" value="Instruksi Pertanyaan Refleksi" />
                        <textarea id="mission_desc" name="mission_desc" rows="3" class="border-neon-cyan/30 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner mt-1 block w-full placeholder-slate-500" required placeholder="Contoh: Setelah menonton video di atas, menurutmu apa alasan utama para pahlawan melakukan hal tersebut?"></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('mission_desc')" />
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-neon-purple to-neon-cyan hover:from-neon-purple/80 hover:to-neon-cyan/80 text-white rounded-xl font-bold uppercase tracking-widest shadow-[0_0_15px_rgba(176,38,255,0.4)] transition-all hover:-translate-y-0.5">
                    <i class="fas fa-rocket mr-2"></i> Publikasikan Konten
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
