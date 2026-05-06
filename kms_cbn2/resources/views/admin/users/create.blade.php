<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="w-10 h-10 rounded-xl bg-deep-700 flex items-center justify-center text-slate-400 hover:text-white border border-white/5 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-display text-2xl font-black text-white tracking-tight">Tambah User Baru</h1>
            </div>
        </div>

        <div class="bg-deep-800 rounded-2xl border border-white/5 p-6 md:p-8">
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <x-input-label for="name" value="Nama Lengkap" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" required />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="password" value="Password" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                    <x-input-error class="mt-2" :messages="$errors->get('password')" />
                </div>

                <div>
                    <x-input-label for="role" value="Role" />
                    <select id="role" name="role" class="border-white/10 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner mt-1 block w-full" required>
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('role')" />
                </div>

                <div class="pt-4 flex justify-end">
                    <x-primary-button>
                        <i class="fas fa-save mr-2"></i> Simpan User
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
