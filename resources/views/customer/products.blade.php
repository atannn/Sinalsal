<x-layout.customer :title="'Produk - Sinalsal'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 flex items-center gap-2"><i class="fa-solid fa-box text-solar-600"></i> Semua
            Produk</h1>

        <form method="GET" action="{{ route('customer.products.index') }}"
            class="bg-white rounded-xl shadow p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
            <div class="md:col-span-2">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari produk..."
                    class="w-full border rounded-lg px-3 py-2" />
            </div>
            <div>
                <select name="category" class="w-full border rounded-lg px-3 py-2">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(($categoryId ?? null) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <input type="number" name="min_price" value="{{ $min ?? '' }}" placeholder="Min"
                    class="border rounded-lg px-3 py-2" />
                <input type="number" name="max_price" value="{{ $max ?? '' }}" placeholder="Max"
                    class="border rounded-lg px-3 py-2" />
            </div>
            <div class="md:col-span-4 flex gap-2">
                <button
                    class="bg-solar-600 hover:bg-solar-700 text-white font-semibold px-4 py-2 rounded-lg">Filter</button>
                <a href="{{ route('customer.products.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">Reset</a>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $p)
                @php
                    $primary = $p->images->firstWhere('is_primary', true) ?? $p->images->first();
                    $img = $primary?->image_url;
                    if ($img && !str_starts_with($img, 'http')) {
                        $img = asset('storage/' . $img);
                    }
                    $minPrice = optional($p->variants)->min('price') ?? 0;
                @endphp
                <a href="{{ route('customer.product.show', $p->id) }}"
                    class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden group border border-gray-100">
                    <div class="h-48 overflow-hidden relative">
                        <img src="{{ $img ?? 'https://placehold.co/600x400' }}" alt="{{ $p->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute bottom-0 left-0 bg-solar-600 text-white text-xs px-2 py-1 rounded-tr-lg">
                            {{ $p->variants->count() }} Varian</div>
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide font-semibold">
                            {{ $p->category->name ?? '-' }}</p>
                        <h3
                            class="font-bold text-gray-800 text-lg mb-2 leading-tight group-hover:text-solar-600 transition">
                            {{ $p->name }}</h3>
                        <div class="flex items-center justify-between mt-4">
                            <div>
                                <p class="text-xs text-gray-400">Mulai dari</p>
                                <p class="font-bold text-solar-600 text-lg">Rp
                                    {{ number_format((int) $minPrice, 0, ',', '.') }}</p>
                            </div>
                            <span
                                class="w-8 h-8 rounded-full bg-gray-100 text-solar-600 flex items-center justify-center"><i
                                    class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-4 text-center text-gray-500">Produk tidak ditemukan.</div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </main>
</x-layout.customer>
