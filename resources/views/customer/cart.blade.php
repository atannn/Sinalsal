<x-layout.customer :title="'Keranjang - Sinalsal'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-7xl mx-auto">
        <h2 class="text-2xl font-bold mb-6 flex items-center gap-2"><i
                class="fa-solid fa-shopping-bag text-solar-600"></i> Keranjang Belanja</h2>
        @php
            $addr = \Illuminate\Support\Facades\DB::table('user_addresses')
                ->where('user_id', auth()->id())
                ->where('is_primary', true)
                ->first();
            $settings = \App\Models\AppSetting::first();
            $shippingCost = (int) ($settings?->shipping_cost ?? 350000);
        @endphp
        <div class="mb-6">
            @if ($addr)
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-gray-700">Alamat Utama</h3>
                            <p class="text-sm text-gray-700">{{ $addr->recipient_name }}</p>
                            <p class="text-sm text-gray-600">{{ $addr->full_address }}</p>
                            <p class="text-sm text-gray-600">{{ $addr->city }}, {{ $addr->province }}
                                {{ $addr->postal_code }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="text-solar-600 hover:underline text-sm">Ubah
                            Alamat</a>
                    </div>
                </div>
            @else
                <div class="p-4 rounded-xl border border-yellow-200 bg-yellow-50 text-yellow-700">
                    <div class="flex items-center justify-between">
                        <p class="text-sm">Anda belum mengatur alamat utama. <a href="{{ route('profile.edit') }}"
                                class="underline font-semibold">Tambahkan sekarang</a> agar checkout lancar.</p>
                        <a href="{{ route('profile.edit') }}" class="text-yellow-800 hover:underline text-sm">Ke
                            Profil</a>
                    </div>
                </div>
            @endif
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4" id="cart-items-container"></div>
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-md sticky top-24">
                    <h3 class="text-lg font-bold mb-4">Ringkasan Pesanan</h3>
                    <div class="space-y-3 text-sm text-gray-600 mb-6">
                        <div class="flex justify-between"><span>Total Harga</span><span id="cart-subtotal"
                                class="font-semibold">Rp 0</span></div>
                        <div class="flex justify-between">
                            <span>Ongkir (Estimasi)</span>
                            <span id="cart-shipping" class="font-semibold">Rp 0</span>
                        </div>
                        <div class="border-t pt-3 flex justify-between text-base text-gray-800 font-bold">
                            <span>Total Tagihan</span><span id="cart-total" class="text-solar-600">Rp 0</span>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="button" onclick="clearCart()"
                            class="w-full sm:w-auto inline-flex justify-center text-center bg-red-50 hover:bg-red-100 text-red-600 font-semibold py-3 px-4 rounded-lg border border-red-200 transition">
                            <i class="fa-solid fa-trash-can mr-2"></i> Kosongkan Keranjang
                        </button>
                        <a id="checkout-btn" href="{{ route('customer.invoice') }}"
                            class="flex-1 inline-block text-center bg-solar-900 hover:bg-solar-800 text-white font-bold py-3 rounded-lg shadow transition">Checkout
                            Sekarang</a>
                    </div>
                    <p class="text-xs text-gray-400 mt-4 text-center"><i class="fa-solid fa-lock"></i> Pembayaran aman
                        via Midtrans</p>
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

            async function fetchCart() {
                const resp = await fetch('{{ route('customer.cart.items') }}', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (resp.status === 401) {
                    window.location.href = '{{ route('login') }}';
                    return {
                        items: []
                    };
                }
                if (!resp.ok) throw new Error('Gagal mengambil keranjang');
                return await resp.json();
            }

            const shippingCost = {{ $shippingCost }};

            async function renderCart() {
                const c = document.getElementById('cart-items-container');
                try {
                    const data = await fetchCart();
                    const items = data.items || [];
                    if (!items.length) {
                        c.innerHTML =
                            `<div class=\"text-center py-10 bg-white rounded-lg shadow-sm\"><i class=\"fa-solid fa-cart-arrow-down text-4xl text-gray-300 mb-4\"></i><p class=\"text-gray-500\">Keranjang belanja Anda kosong.</p><a href=\"{{ route('storefront') }}\" class=\"text-solar-600 font-semibold mt-2 hover:underline inline-block\">Mulai Belanja</a></div>`;
                        document.getElementById('cart-subtotal').innerText = formatRupiah(0);
                        document.getElementById('cart-shipping').innerText = formatRupiah(0);
                        document.getElementById('cart-total').innerText = formatRupiah(0);
                        updateBadge(0);
                        return;
                    }
                    let subtotal = 0;
                    c.innerHTML = items.map((item) => {
                        const totalItem = item.price * item.quantity;
                        subtotal += totalItem;
                        return `<div class=\"flex flex-col sm:flex-row items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100 gap-4\">${item.image ? `<img src=\"${item.image}\" class=\"w-20 h-20 object-cover rounded-md bg-gray-100\">` : ''}
                            <div class=\"flex-1 text-center sm:text-left\">
                                <h4 class=\"font-bold text-gray-800\">${item.name}</h4>
                                <div class=\"text-sm text-gray-500 mt-1\"><span class=\"bg-gray-100 px-2 py-1 rounded text-xs font-mono text-gray-700\">${item.variant_info}</span></div>
                            </div>
                            <div class=\"flex items-center gap-3\">
                                <div class=\"flex items-center border rounded-md\">
                                    <button class=\"px-2 py-1 text-gray-600 hover:bg-gray-100\" onclick=\"changeQty(${encodeURIComponent(item.variant_id)}, -1)\">-</button>
                                    <input id=\"qty-${item.variant_id}\" value=\"${item.quantity}\" class=\"w-12 text-center outline-none\" onblur=\"setQty(${encodeURIComponent(item.variant_id)}, this.value)\" />
                                    <button class=\"px-2 py-1 text-gray-600 hover:bg-gray-100\" onclick=\"changeQty(${encodeURIComponent(item.variant_id)}, 1)\">+</button>
                                </div>
                                <div class=\"text-right min-w-[120px]\">
                                    <div class=\"text-xs text-gray-400 mb-1\">${item.quantity} x ${formatRupiah(item.price)}</div>
                                    <div class=\"font-bold text-solar-600\">${formatRupiah(totalItem)}</div>
                                </div>
                                <button onclick=\"removeItem(${encodeURIComponent(item.variant_id)})\" class=\"text-red-400 hover:text-red-600 p-2\"><i class=\"fa-solid fa-trash\"></i></button>
                            </div>
                        </div>`;
                    }).join('');
                    const appliedShipping = subtotal > 0 ? shippingCost : 0;
                    document.getElementById('cart-subtotal').innerText = formatRupiah(subtotal);
                    document.getElementById('cart-shipping').innerText = formatRupiah(appliedShipping);
                    document.getElementById('cart-total').innerText = formatRupiah(subtotal + appliedShipping);
                    updateBadge(items.reduce((s, it) => s + (it.quantity || 0), 0));
                } catch (e) {
                    c.innerHTML = `<div class=\"text-center text-gray-500\">Gagal memuat keranjang.</div>`;
                }
            }

            async function removeItem(variantId) {
                try {
                    const resp = await fetch(`{{ url('/cart/item') }}/${variantId}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        }
                    });
                    if (resp.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    await renderCart();
                } catch (e) {
                    alert('Gagal menghapus item');
                }
            }

            async function clearCart() {
                if (!confirm('Kosongkan semua item di keranjang?')) return;
                try {
                    const resp = await fetch(`{{ route('customer.cart.clear') }}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        }
                    });
                    if (resp.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    await renderCart();
                } catch (e) {
                    alert('Gagal mengosongkan keranjang');
                }
            }

            async function changeQty(variantId, delta) {
                const input = document.getElementById(`qty-${variantId}`);
                let val = parseInt(input.value || '1');
                if (isNaN(val)) val = 1;
                val += delta;
                if (val < 1) val = 1;
                await setQty(variantId, val);
            }

            async function setQty(variantId, qty) {
                qty = parseInt(qty || '1');
                if (isNaN(qty) || qty < 1) qty = 1;
                try {
                    const resp = await fetch(`{{ url('/cart/item') }}/${variantId}`, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        },
                        body: JSON.stringify({
                            quantity: qty
                        })
                    });
                    if (resp.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    await renderCart();
                } catch (e) {
                    alert('Gagal mengubah jumlah');
                }
            }

            function updateBadge(totalQty) {
                const b = document.getElementById('cart-count');
                if (!b) return;
                b.innerText = totalQty;
                b.classList.toggle('hidden', totalQty === 0);
            }

            document.addEventListener('DOMContentLoaded', () => {
                renderCart();
            });
        </script>
    @endpush
</x-layout.customer>
