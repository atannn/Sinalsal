<x-layout.admin-app :title="'Admin - Tambah Produk'" :pageTitle="'Tambah Produk'">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <form method="POST" action="{{ route('admin.products.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full border rounded px-3 py-2" required>
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Kategori</label>
                        <select name="category_id" class="w-full border rounded px-3 py-2" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($categories as $id => $name)
                                <option value="{{ $id }}" @selected(old('category_id') == $id)>{{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Jenis Produk</label>
                        <select name="product_type" class="w-full border rounded px-3 py-2" required>
                            @foreach (['paket' => 'Paket', 'non_paket' => 'Non Paket'] as $v => $l)
                                <option value="{{ $v }}" @selected(old('product_type', 'non_paket') === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                        @error('product_type')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                    <textarea name="description" rows="6" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2" required>
                        @foreach (['draft' => 'Draft', 'active' => 'Aktif', 'inactive' => 'Nonaktif'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('status', 'draft') == $v)>{{ $l }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded border">Batal</a>
                    <button class="px-4 py-2 rounded bg-solar-600 text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-layout.admin-app>
