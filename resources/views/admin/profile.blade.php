<x-layout.admin-app :title="'Profil Admin'" :page-title="'Profil Admin'">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-bold mb-4">Informasi Profil</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                        class="w-full border rounded-lg px-3 py-2">
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                        class="w-full border rounded-lg px-3 py-2">
                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button
                        class="bg-solar-600 hover:bg-solar-700 text-white font-semibold px-4 py-2 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-bold mb-4">Ubah Password</h2>
            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" class="w-full border rounded-lg px-3 py-2" required>
                    @error('current_password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                    <input type="password" name="password" class="w-full border rounded-lg px-3 py-2" required>
                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded-lg px-3 py-2"
                        required>
                </div>
                <div class="flex justify-end">
                    <button class="bg-solar-600 hover:bg-solar-700 text-white font-semibold px-4 py-2 rounded-lg">Update
                        Password</button>
                </div>
            </form>
            @if (session('status') === 'password-updated')
                <p class="text-sm text-green-600 mt-3">Password berhasil diubah.</p>
            @endif
        </div>
    </div>
</x-layout.admin-app>
