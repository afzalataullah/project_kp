<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.subjects.index') }}" class="w-10 h-10 rounded-xl bg-deep-700 flex items-center justify-center text-slate-400 hover:text-white border border-white/5 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-display text-2xl font-black text-white tracking-tight">Tambah Mata Pelajaran</h1>
            </div>
        </div>

        <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 md:p-8">
            <form action="{{ route('admin.subjects.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <x-input-label for="name" value="Nama Mata Pelajaran" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required autofocus placeholder="Contoh: Sejarah Indonesia" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi Singkat" />
                    <textarea id="description" name="description" rows="4" class="border-white/10 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner mt-1 block w-full placeholder-slate-500" placeholder="Jelaskan secara singkat..."></textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="pt-4 flex justify-end">
                    <x-primary-button>
                        <i class="fas fa-save mr-2"></i> Simpan Pelajaran
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
