<x-layout.customer :title="'Sinalsal Indonesia - Solusi Panel Surya'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-7xl mx-auto">
        @if (session('status') === 'email-verified')
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                Email berhasil di verifikasi.
            </div>
        @endif
        <div
            class="bg-gradient-to-r from-solar-900 to-solar-600 rounded-2xl p-8 mb-10 text-white relative overflow-hidden shadow-xl">
            <div class="relative z-10 max-w-2xl">
                <h1 class="text-3xl md:text-5xl font-bold mb-4">Energi Masa Depan untuk Rumah Anda</h1>
                <p class="text-solar-100 mb-6 text-lg">Panel surya kualitas terbaik dengan berbagai pilihan Voltase &
                    Wattage sesuai kebutuhan.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="#product-list"
                        class="bg-energy-500 hover:bg-energy-400 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg inline-flex items-center gap-2">
                        <i class="fa-solid fa-bolt"></i> Lihat Produk
                    </a>
                    <a href="{{ route('customer.consultant') }}"
                        class="bg-white/10 hover:bg-white/20 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg inline-flex items-center gap-2 border border-white/20">
                        <i class="fa-solid fa-comments"></i> Hubungi Konsultan
                    </a>
                </div>
            </div>
            <div class="absolute right-0 top-0 h-full w-1/2 bg-white opacity-10 transform skew-x-12 translate-x-20">
            </div>
        </div>

        <div class="flex space-x-4 mb-8 overflow-x-auto pb-2">
            @php $activeCat = $categoryId ?? null; @endphp
            <a href="{{ route('storefront') }}"
                class="px-6 py-2 rounded-full text-sm font-semibold whitespace-nowrap {{ $activeCat ? 'bg-white text-gray-700 border' : 'bg-solar-600 text-white shadow-md' }}">
                Semua Produk
            </a>
            @foreach ($categories ?? collect() as $cat)
                <a href="{{ route('storefront', ['category' => $cat->id]) }}"
                    class="px-6 py-2 rounded-full text-sm font-semibold whitespace-nowrap {{ $activeCat == $cat->id ? 'bg-solar-600 text-white shadow-md' : 'bg-white text-gray-700 border' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <div id="product-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse(($products ?? []) as $p)
                <a href="{{ route('customer.product.show', $p['id']) }}"
                    class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden group border border-gray-100">
                    <div class="h-48 overflow-hidden relative">
                        <img src="{{ $p['image'] ?? 'https://placehold.co/600x400' }}" alt="{{ $p['name'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute bottom-0 left-0 bg-solar-600 text-white text-xs px-2 py-1 rounded-tr-lg">
                            {{ $p['variants_count'] }} Varian</div>
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide font-semibold">{{ $p['category'] }}
                        </p>
                        <h3
                            class="font-bold text-gray-800 text-lg mb-2 leading-tight group-hover:text-solar-600 transition">
                            {{ $p['name'] }}</h3>
                        <div class="flex items-center justify-between mt-4">
                            <div>
                                <p class="text-xs text-gray-400">Mulai dari</p>
                                <p class="font-bold text-solar-600 text-lg">Rp
                                    {{ number_format($p['min_price'], 0, ',', '.') }}</p>
                            </div>
                            <span
                                class="w-8 h-8 rounded-full bg-gray-100 text-solar-600 flex items-center justify-center"><i
                                    class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-4 text-center text-gray-500">Belum ada produk.</div>
            @endforelse
        </div>

        <div class="mt-8 flex justify-center">
            <a href="{{ route('customer.products.index') }}"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-white border hover:bg-gray-50 text-solar-600 font-semibold shadow-sm">
                Lihat semua produk
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </main>

</x-layout.customer>
