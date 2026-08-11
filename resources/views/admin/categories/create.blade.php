<x-layout.admin-app :title="'Admin - Tambah Kategori'" :pageTitle="'Tambah Kategori'">
    <div class="max-w-xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold flex items-center gap-2"><i data-lucide="folder-plus"
                        class="w-5 h-5 text-solar-600"></i> Tambah Kategori</h2>
            </div>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full border rounded px-3 py-2" required>
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded border">Batal</a>
                    <button class="inline-flex items-center gap-2 px-4 py-2 rounded bg-solar-600 text-white"><i
                            data-lucide="save" class="w-4 h-4"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-layout.admin-app>
