<x-layout.customer :title="'Detail Produk - Sinalsal'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-7xl mx-auto">
        <button onclick="history.back()" class="mb-4 text-gray-500 hover:text-solar-600 flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </button>
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="p-8 bg-gray-100 flex items-center justify-center">
                    <img id="detail-image" src="{{ $primaryImage ?? 'https://placehold.co/600x600/png' }}" alt="Product"
                        class="max-w-full h-auto rounded-lg shadow-sm mix-blend-multiply">
                </div>
                <div class="p-8">
                    <h2 id="detail-name" class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h2>
                    <p id="detail-desc" class="text-gray-600 mb-6 leading-relaxed">{{ $product->description }}</p>
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Tipe (Voltase &
                            Watt):</label>
                        <div id="variant-options" class="grid grid-cols-2 gap-3"></div>
                    </div>
                    <div class="border-t border-gray-100 pt-6">
                        <div class="flex items-end justify-between mb-6">
                            <div>
                                <span class="text-gray-500 text-sm block">Harga Satuan</span>
                                <span id="detail-price" class="text-3xl font-bold text-solar-600">Rp 0</span>
                            </div>
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button onclick="updateQty(-1)"
                                    class="px-3 py-1 hover:bg-gray-100 text-gray-600">-</button>
                                <input type="text" id="qty-input" value="1" readonly
                                    class="w-10 text-center border-none focus:ring-0 text-gray-700 font-semibold">
                                <button onclick="updateQty(1)"
                                    class="px-3 py-1 hover:bg-gray-100 text-gray-600">+</button>
                            </div>
                        </div>
                        <button onclick="addToCart()"
                            class="w-full bg-solar-600 hover:bg-solar-700 text-white font-bold py-4 rounded-xl shadow-lg transition flex justify-center items-center gap-2">
                            <i class="fa-solid fa-cart-plus"></i> Masukkan Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            const formatRupiah = (n) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(n);
            const product = @json($product);
            const localGet = (k, d) => {
                try {
                    return JSON.parse(localStorage.getItem(k)) ?? d
                } catch {
                    return d
                }
            };
            const localSet = (k, v) => localStorage.setItem(k, JSON.stringify(v));
            let currentProduct = product;
            let selectedVariant = (product.variants && product.variants.length) ? product.variants[0] : null;

            function init() {
                if (!selectedVariant) return;
                renderVariants();
                updateDetailPrice();
            }

            function renderVariants() {
                const c = document.getElementById('variant-options');
                c.innerHTML = (currentProduct.variants || []).map(v => {
                    const sel = selectedVariant && selectedVariant.id === v.id;
                    const base = "cursor-pointer border rounded-lg p-3 text-center transition select-none";
                    const active = sel ? "border-solar-500 bg-solar-50 text-solar-700 ring-1 ring-solar-500" :
                        "border-gray-200 hover:border-solar-300 text-gray-600";
                    return `<div onclick="selectVariant(${v.id})" class="${base} ${active}"><div class="font-bold text-sm">${v.voltage ?? ''} - ${v.wattage ?? ''}</div><div class="text-xs mt-1 ${sel?'text-solar-600 font-semibold':'text-gray-400'}">Stok: ${v.stock ?? '-'} </div></div>`;
                }).join('');
            }

            function selectVariant(vid) {
                selectedVariant = (currentProduct.variants || []).find(v => v.id === vid);
                renderVariants();
                updateDetailPrice();
            }

            function updateDetailPrice() {
                document.getElementById('detail-price').innerText = formatRupiah(selectedVariant.price);
            }

            function updateQty(d) {
                const input = document.getElementById('qty-input');
                let val = parseInt(input.value) + d;
                if (val < 1) val = 1;
                if (val > selectedVariant.stock) val = selectedVariant.stock;
                input.value = val;
            }

            async function addToCart() {
                const qty = parseInt(document.getElementById('qty-input').value);
                if (!selectedVariant) return;
                try {
                    const resp = await fetch('{{ route('customer.cart.add') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        },
                        body: JSON.stringify({
                            variant_id: selectedVariant.id,
                            quantity: qty
                        })
                    });
                    if (resp.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    if (!resp.ok) throw new Error(await resp.text());
                    alert('Berhasil ditambahkan ke keranjang!');
                } catch (e) {
                    alert('Gagal menambah ke keranjang');
                }
            }
            document.addEventListener('DOMContentLoaded', init);
        </script>
    @endpush
</x-layout.customer>
