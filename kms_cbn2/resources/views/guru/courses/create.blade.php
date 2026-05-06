<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        
        <div class="flex items-center gap-4">
            <a href="{{ route('guru.courses.index') }}" class="w-10 h-10 rounded-xl bg-deep-700 flex items-center justify-center text-slate-400 hover:text-white border border-white/5 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-display text-2xl font-black text-white tracking-tight">Tambah Bab Baru</h1>
            </div>
        </div>

        <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 md:p-8">
            <form action="{{ route('guru.courses.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <x-input-label for="subject_id" value="Mata Pelajaran" />
                    <select id="subject_id" name="subject_id" class="border-white/10 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner mt-1 block w-full" required>
                        <option value="">Pilih Mata Pelajaran...</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('subject_id')" />
                </div>

                <div>
                    <x-input-label for="title" value="Judul Bab" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required placeholder="Contoh: Masa Penjajahan Belanda" />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi Singkat" />
                    <textarea id="description" name="description" rows="4" class="border-white/10 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner mt-1 block w-full placeholder-slate-500" placeholder="Jelaskan ringkasan bab ini..."></textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="pt-4 flex justify-end">
                    <x-primary-button>
                        <i class="fas fa-save mr-2"></i> Simpan Bab
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
