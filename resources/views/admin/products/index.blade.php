<x-layout.admin-app :title="'Admin - Produk'" :pageTitle="'Manajemen Produk'">
    <div class="max-w-7xl mx-auto space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200 text-sm">{{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded bg-red-50 text-red-700 border border-red-200 text-sm">{{ session('error') }}
            </div>
        @endif

        <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <h2 class="text-xl font-bold text-slate-800">Katalog Produk</h2>
            <a href="{{ route('admin.products.create') }}"
                class="bg-solar-600 hover:bg-solar-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 text-sm font-semibold shadow-md transition">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Produk
            </a>
        </div>

        @if (isset($products) && $products->count())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($products as $p)
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden group">
                        <div class="h-48 overflow-hidden relative">
                            @php
                                $primary = $p->images->first();
                                $src = $primary ? (filter_var($primary->image_url, FILTER_VALIDATE_URL) ? $primary->image_url : asset('storage/' . $primary->image_url)) : 'https://placehold.co/600x400?text=No+Image';
                            @endphp
                            <img src="{{ $src }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span
                                class="absolute top-2 right-2 bg-white/90 backdrop-blur text-slate-800 text-xs font-bold px-2 py-1 rounded">Varian:
                                {{ $p->variants_count ?? $p->variants->count() }}</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3 mb-1">
                                <div class="text-xs text-solar-600 font-bold uppercase">
                                    {{ $p->category?->name ?? '-' }}
                                </div>
                                <span class="text-[11px] px-2 py-1 rounded-full {{ $p->product_type === 'paket' ? 'bg-solar-100 text-solar-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $p->product_type === 'paket' ? 'Paket' : 'Non Paket' }}
                                </span>
                            </div>
                            <h3 class="font-bold text-slate-800 mb-2 truncate">{{ $p->name }}</h3>
                            <div class="flex justify-between items-center mt-3">
                                @php $min = optional($p->variants->sortBy('price')->first())->price; @endphp
                                <span
                                    class="text-slate-600 text-sm">{{ $min ? 'Mulai ' . number_format($min, 0, ',', '.') : '-' }}</span>
                                <a href="{{ route('admin.products.edit', $p) }}"
                                    class="text-slate-400 hover:text-solar-600"><i data-lucide="edit-3"
                                        class="w-4 h-4"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div>
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-8 text-center text-slate-400">Belum ada
                produk.</div>
        @endif
    </div>
</x-layout.admin-app>
