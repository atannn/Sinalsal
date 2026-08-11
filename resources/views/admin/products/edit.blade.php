<x-layout.admin-app :title="'Admin - Edit Produk'" :pageTitle="'Edit Produk'">
    <div class="max-w-5xl mx-auto space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200 text-sm">{{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded bg-red-50 text-red-700 border border-red-200 text-sm">{{ session('error') }}
            </div>
        @endif
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold flex items-center gap-2"><i data-lucide="package"
                        class="w-5 h-5 text-solar-600"></i> Data Produk</h2>
                <span
                    class="text-xs px-2.5 py-1 rounded-full {{ $product->status === 'active' ? 'bg-green-100 text-green-700' : ($product->status === 'draft' ? 'bg-slate-100 text-slate-700' : 'bg-orange-100 text-orange-700') }}">Status:
                    {{ ucfirst($product->status) }}</span>
            </div>
            <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                            class="w-full border rounded px-3 py-2" required>
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Kategori</label>
                        <select name="category_id" class="w-full border rounded px-3 py-2" required>
                            @foreach ($categories as $id => $name)
                                <option value="{{ $id }}" @selected(old('category_id', $product->category_id) == $id)>{{ $name }}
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
                                <option value="{{ $v }}" @selected(old('product_type', $product->product_type) === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                        @error('product_type')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                    <textarea name="description" rows="6" class="w-full border rounded px-3 py-2">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2" required>
                        @foreach (['draft' => 'Draft', 'active' => 'Aktif', 'inactive' => 'Nonaktif'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('status', $product->status) == $v)>{{ $l }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-between items-center">
                    <a href="{{ route('admin.products.index') }}" class="text-slate-600">Kembali</a>
                    <div class="flex gap-2">
                        <button class="px-4 py-2 rounded bg-solar-600 text-white">Simpan</button>
                    </div>
                </div>
            </form>
            <div class="mt-3 flex justify-end">
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                    onsubmit="return confirm('Hapus produk?')">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 rounded border text-red-600">Hapus</button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold flex items-center gap-2"><i data-lucide="list-plus"
                        class="w-5 h-5 text-solar-600"></i> Varian Produk</h3>
                <span class="text-xs text-slate-500">Total: {{ $product->variants->count() }}</span>
            </div>

            @if ($product->product_type === 'paket')
                <div class="mb-4 rounded-lg border border-solar-200 bg-solar-50 px-4 py-3 text-sm text-solar-800">
                    Produk ini bertipe paket. Lengkapi data teknis varian agar bisa dipakai oleh sistem consultant.
                </div>
            @else
                <div class="mb-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                    Produk non paket hanya memakai data varian dasar. Field teknis consultant tidak digunakan.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.products.variants.store', $product) }}"
                class="space-y-3 mb-4 bg-slate-50 p-3 rounded-lg border border-slate-200">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    <input type="text" name="sku" placeholder="SKU" class="border rounded px-3 py-2" required>
                    <input type="text" name="voltage" placeholder="Voltase" class="border rounded px-3 py-2" required>
                    <input type="text" name="wattage" placeholder="Wattage" class="border rounded px-3 py-2" required>
                    <input type="number" name="price" placeholder="Harga" class="border rounded px-3 py-2"
                        min="0" required>
                    <div class="flex gap-2">
                        <input type="number" name="stock" placeholder="Stok" class="border rounded px-3 py-2 w-full"
                            min="0" required>
                        <button class="px-4 py-2 rounded bg-solar-600 text-white whitespace-nowrap">Tambah</button>
                    </div>
                </div>

                @if ($product->product_type === 'paket')
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3">
                        <select name="installation_type" class="border rounded px-3 py-2" required>
                            <option value="">Tipe Instalasi</option>
                            <option value="on_grid">On Grid</option>
                            <option value="off_grid">Off Grid</option>
                        </select>
                        <input type="number" step="0.001" min="0" name="nominal_kwp" placeholder="Nominal kWp"
                            class="border rounded px-3 py-2" required>
                        <input type="number" step="0.001" min="0" name="inverter_kw" placeholder="Inverter kW"
                            class="border rounded px-3 py-2" required>
                        <input type="number" step="0.01" min="0" name="battery_ah" placeholder="Baterai Ah"
                            class="border rounded px-3 py-2">
                        <input type="number" step="0.01" min="0" name="roof_area_m2" placeholder="Luas Atap m2"
                            class="border rounded px-3 py-2" required>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_consultant_ready" value="1" class="rounded">
                        Varian ini siap dipakai sistem consultant
                    </label>
                @endif
            </form>

            <div class="space-y-4">
                @forelse ($product->variants as $v)
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-sm font-semibold text-slate-800">{{ $v->sku }}</span>
                                    @if ($product->product_type === 'paket')
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                            {{ $v->installation_type === 'off_grid' ? 'Off Grid' : 'On Grid' }}
                                        </span>
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $v->is_consultant_ready ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $v->is_consultant_ready ? 'Siap consultant' : 'Belum consultant' }}
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-2 text-lg font-bold text-slate-900">
                                    Rp {{ number_format($v->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-sm sm:grid-cols-3 lg:min-w-[360px]">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Voltase</div>
                                    <div class="mt-1 text-slate-800">{{ $v->voltage }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Wattage</div>
                                    <div class="mt-1 text-slate-800">{{ $v->wattage }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Stok</div>
                                    <div class="mt-1 text-slate-800">{{ $v->stock }}</div>
                                </div>
                            </div>
                        </div>

                        @if ($product->product_type === 'paket')
                            <div class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-slate-50 p-3 text-sm md:grid-cols-5">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">kWp</div>
                                    <div class="mt-1 font-medium text-slate-800">{{ $v->nominal_kwp ? number_format((float) $v->nominal_kwp, 3, ',', '.') : '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Inverter</div>
                                    <div class="mt-1 font-medium text-slate-800">{{ $v->inverter_kw ? number_format((float) $v->inverter_kw, 3, ',', '.') . ' kW' : '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Baterai</div>
                                    <div class="mt-1 font-medium text-slate-800">{{ $v->battery_ah ? number_format((float) $v->battery_ah, 2, ',', '.') . ' Ah' : '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Atap</div>
                                    <div class="mt-1 font-medium text-slate-800">{{ $v->roof_area_m2 ? number_format((float) $v->roof_area_m2, 2, ',', '.') . ' m2' : '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Consultant</div>
                                    <div class="mt-1 font-medium text-slate-800">{{ $v->is_consultant_ready ? 'Siap' : 'Belum' }}</div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <details class="w-full">
                                <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-lg border border-solar-200 px-4 py-2 text-sm font-semibold text-solar-700 hover:bg-solar-50 [&::-webkit-details-marker]:hidden">
                                    <i data-lucide="pencil" class="h-4 w-4"></i>
                                    Edit Varian
                                </summary>
                                <form method="POST"
                                    action="{{ route('admin.products.variants.update', [$product, $v]) }}"
                                    class="mt-4 space-y-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
                                    @csrf @method('PUT')
                                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-5">
                                        <label class="block text-sm font-semibold text-slate-700">
                                            SKU
                                            <input type="text" name="sku" value="{{ $v->sku }}"
                                                class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" required>
                                        </label>
                                        <label class="block text-sm font-semibold text-slate-700">
                                            Voltase
                                            <input type="text" name="voltage" value="{{ $v->voltage }}"
                                                class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" required>
                                        </label>
                                        <label class="block text-sm font-semibold text-slate-700">
                                            Wattage
                                            <input type="text" name="wattage" value="{{ $v->wattage }}"
                                                class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" required>
                                        </label>
                                        <label class="block text-sm font-semibold text-slate-700">
                                            Harga
                                            <input type="number" name="price" value="{{ $v->price }}"
                                                class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" min="0" required>
                                        </label>
                                        <label class="block text-sm font-semibold text-slate-700">
                                            Stok
                                            <input type="number" name="stock" value="{{ $v->stock }}"
                                                class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" min="0" required>
                                        </label>
                                    </div>

                                    @if ($product->product_type === 'paket')
                                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-5">
                                            <label class="block text-sm font-semibold text-slate-700">
                                                Tipe Instalasi
                                                <select name="installation_type" class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" required>
                                                    <option value="on_grid" @selected($v->installation_type === 'on_grid')>On Grid</option>
                                                    <option value="off_grid" @selected($v->installation_type === 'off_grid')>Off Grid</option>
                                                </select>
                                            </label>
                                            <label class="block text-sm font-semibold text-slate-700">
                                                Nominal kWp
                                                <input type="number" step="0.001" min="0" name="nominal_kwp"
                                                    value="{{ $v->nominal_kwp }}" class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" required>
                                            </label>
                                            <label class="block text-sm font-semibold text-slate-700">
                                                Inverter kW
                                                <input type="number" step="0.001" min="0" name="inverter_kw"
                                                    value="{{ $v->inverter_kw }}" class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" required>
                                            </label>
                                            <label class="block text-sm font-semibold text-slate-700">
                                                Baterai Ah
                                                <input type="number" step="0.01" min="0" name="battery_ah"
                                                    value="{{ $v->battery_ah }}" class="mt-1 w-full rounded-lg border px-3 py-2 font-normal">
                                            </label>
                                            <label class="block text-sm font-semibold text-slate-700">
                                                Luas Atap m2
                                                <input type="number" step="0.01" min="0" name="roof_area_m2"
                                                    value="{{ $v->roof_area_m2 }}" class="mt-1 w-full rounded-lg border px-3 py-2 font-normal" required>
                                            </label>
                                        </div>
                                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                            <input type="checkbox" name="is_consultant_ready" value="1" class="rounded"
                                                @checked($v->is_consultant_ready)>
                                            Varian siap dipakai consultant
                                        </label>
                                    @endif

                                    <div class="flex justify-end">
                                        <button class="inline-flex items-center gap-2 rounded-lg bg-solar-600 px-4 py-2 text-sm font-semibold text-white hover:bg-solar-700">
                                            <i data-lucide="save" class="h-4 w-4"></i>
                                            Simpan Varian
                                        </button>
                                    </div>
                                </form>
                            </details>

                            <form method="POST"
                                action="{{ route('admin.products.variants.destroy', [$product, $v]) }}"
                                onsubmit="return confirm('Hapus varian ini?')">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center gap-2 rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm text-slate-400">
                        Belum ada varian
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold flex items-center gap-2"><i data-lucide="image"
                        class="w-5 h-5 text-solar-600"></i> Gambar Produk</h3>
            </div>
            <form method="POST" action="{{ route('admin.products.images.store', $product) }}"
                enctype="multipart/form-data"
                class="flex gap-3 mb-4 bg-slate-50 p-3 rounded-lg border border-slate-200">
                @csrf
                <input type="file" name="image" accept="image/*" class="border rounded px-3 py-2 w-full"
                    required>
                <label class="inline-flex items-center gap-2 text-sm text-slate-600"><input type="checkbox"
                        name="is_primary" value="1" class="rounded"> Jadikan Utama</label>
                <button class="px-4 py-2 rounded bg-solar-600 text-white">Tambah</button>
            </form>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse ($product->images as $img)
                    <div class="relative group border rounded-lg overflow-hidden bg-slate-100">
                        @php $src = filter_var($img->image_url, FILTER_VALIDATE_URL) ? $img->image_url : asset('storage/'.$img->image_url); @endphp
                        <img src="{{ $src }}" class="w-full h-40 object-cover">
                        @if ($img->is_primary)
                            <span
                                class="absolute top-2 left-2 bg-green-600 text-white text-xs font-bold px-2 py-0.5 rounded">Primary</span>
                        @endif
                        <div
                            class="absolute inset-x-0 bottom-0 p-2 bg-white/80 backdrop-blur flex justify-between gap-2 opacity-0 group-hover:opacity-100 transition">
                            @unless ($img->is_primary)
                                <form method="POST"
                                    action="{{ route('admin.products.images.primary', [$product, $img]) }}">
                                    @csrf
                                    <button class="text-solar-700 text-xs font-semibold">Jadikan Utama</button>
                                </form>
                            @endunless
                            <form method="POST"
                                action="{{ route('admin.products.images.destroy', [$product, $img]) }}"
                                onsubmit="return confirm('Hapus gambar ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 text-xs font-semibold">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-slate-400 border rounded-lg p-8">Belum ada gambar</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout.admin-app>
