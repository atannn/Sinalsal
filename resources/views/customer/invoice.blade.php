<x-layout.customer :title="'Invoice - Sinalsal'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-solar-900 p-8 text-white flex justify-between items-start">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Invoice</h2>
                    <p class="text-solar-200 text-sm">Order ID: <span class="font-mono text-white"
                            id="inv-number">INV/000</span></p>
                </div>
                <div class="text-right">
                    <span id="payment-status-badge"
                        class="bg-energy-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Pending</span>
                </div>
            </div>
            <div class="p-8">
                @php
                    $settings = \App\Models\AppSetting::first();
                    $shippingCost = (int) ($settings?->shipping_cost ?? 350000);
                @endphp
                <div class="mb-8">
                    <h3 class="text-gray-500 text-xs uppercase tracking-wider mb-2">Detail Pembeli</h3>
                    @php
                        $addr = \Illuminate\Support\Facades\DB::table('user_addresses')
                            ->where('user_id', auth()->id())
                            ->where('is_primary', true)
                            ->first();
                    @endphp
                    @if ($addr)
                        <p class="font-bold text-gray-800">{{ $addr->recipient_name }}</p>
                        <p class="text-gray-600 text-sm">{{ $addr->full_address }}</p>
                        <p class="text-gray-600 text-sm">{{ $addr->city }}, {{ $addr->province }}
                            {{ $addr->postal_code }}</p>
                    @else
                        <div class="p-3 rounded-lg border border-yellow-200 bg-yellow-50 text-yellow-700">
                            <p class="text-sm">Anda belum memiliki alamat utama. <a href="{{ route('profile.edit') }}"
                                    class="underline font-semibold">Tambahkan di Profil</a> agar checkout dapat
                                dilanjutkan.</p>
                        </div>
                    @endif
                </div>
                <div class="mb-8">
                    <h3 class="text-gray-500 text-xs uppercase tracking-wider mb-4">Item Pembelian</h3>
                    <div id="invoice-items" class="space-y-3"></div>
                    <div class="border-t border-gray-200 mt-4 pt-4 flex justify-between items-center">
                        <span class="font-bold text-gray-700">Subtotal</span>
                        <span id="inv-subtotal" class="text-xl font-bold text-solar-600">Rp 0</span>
                    </div>
                    <div class="mt-2 flex justify-between items-center text-sm text-gray-600">
                        <span>Ongkir</span>
                        <span id="inv-shipping">Rp 0</span>
                    </div>
                    <div class="mt-2 flex justify-between items-center">
                        <span class="font-bold text-gray-700">Total Pembayaran</span>
                        <span id="inv-total" class="text-2xl font-bold text-solar-600">Rp 0</span>
                    </div>
                </div>
                <div id="payment-actions" class="space-y-3">
                    <button id="pay-now"
                        class="w-full bg-solar-600 hover:bg-solar-700 text-white font-bold py-3 rounded-lg shadow-lg flex justify-center items-center gap-2 transition">
                        <i class="fa-regular fa-credit-card"></i> Bayar Sekarang (Midtrans Snap)
                    </button>
                    <a href="{{ route('storefront') }}"
                        class="w-full inline-block text-center bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold py-3 rounded-lg transition">Belanja
                        Lagi</a>
                </div>
                <div id="payment-success-msg"
                    class="hidden text-center py-4 bg-green-50 rounded-lg border border-green-200">
                    <i class="fa-solid fa-circle-check text-green-500 text-4xl mb-2"></i>
                    <h3 class="text-lg font-bold text-green-700">Pembayaran Berhasil!</h3>
                    <p class="text-green-600 text-sm">Terima kasih telah berbelanja energi masa depan.</p>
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
            const localGet = (k, d) => {
                try {
                    return JSON.parse(localStorage.getItem(k)) ?? d
                } catch {
                    return d
                }
            };
            const localSet = (k, v) => localStorage.setItem(k, JSON.stringify(v));
            const isTestMode = {{ (config('services.midtrans.test_mode') && app()->environment(['local', 'testing'])) ? 'true' : 'false' }};

            async function initInvoice() {
                const inv = document.getElementById('invoice-items');
                const num = 'INV/' + new Date().getFullYear() + '/' + Math.floor(Math.random() * 10000).toString().padStart(
                    4, '0');
                document.getElementById('inv-number').innerText = num;
                const shippingCost = {{ $shippingCost }};

                // Sync cart lokal ke server jika ada (transisi dari localStorage)
                const localCart = localGet('cart', []);
                if (localCart && localCart.length) {
                    try {
                        const items = localCart.map(c => ({
                            variant_id: c.variant?.id ?? c.variant_id,
                            quantity: c.qty ?? c.quantity
                        }));
                        await fetch('{{ route('customer.cart.sync') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                    'content')
                            },
                            body: JSON.stringify({
                                items
                            })
                        });
                        localStorage.removeItem('cart');
                    } catch (e) {
                        console.warn('Gagal sync cart lokal', e);
                    }
                }

                // Ambil item dari server (DB)
                try {
                    const resp = await fetch('{{ route('customer.cart.items') }}', {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    if (!resp.ok) throw new Error('Gagal memuat keranjang');
                    const data = await resp.json();
                    let total = 0;
                    inv.innerHTML = (data.items || []).map(item => {
                        const line = item.price * item.quantity;
                        total += line;
                        return `<div class=\"flex justify-between text-sm\"><span class=\"text-gray-600\">${item.name} (${item.variant_info}) x${item.quantity}</span><span class=\"font-semibold text-gray-800\">${formatRupiah(line)}</span></div>`;
                    }).join('');
                    document.getElementById('inv-subtotal').innerText = formatRupiah(total);
                    document.getElementById('inv-shipping').innerText = formatRupiah(shippingCost);
                    document.getElementById('inv-total').innerText = formatRupiah(total + shippingCost);
                } catch (e) {
                    inv.innerHTML = '<div class="text-gray-500 text-sm">Gagal memuat keranjang.</div>';
                }
                document.getElementById('pay-now').addEventListener('click', startMidtransPayment);
            }

            function buildTestResult(orderId) {
                return {
                    transaction_status: 'settlement',
                    transaction_id: 'TEST-' + Date.now(),
                    order_id: orderId,
                    payment_type: 'test',
                    fraud_status: 'accept',
                    transaction_time: new Date().toISOString()
                };
            }

            async function startMidtransPayment() {
                const hasAddress = {{ $addr ? 'true' : 'false' }};
                if (!hasAddress) {
                    alert('Alamat utama belum diatur. Tambahkan di halaman Profil.');
                    window.location.href = '{{ route('profile.edit') }}';
                    return;
                }
                const tokenResp = await fetch('{{ route('checkout.snap') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({})
                });
                if (!tokenResp.ok) {
                    const err = await tokenResp.json().catch(() => ({}));
                    alert('Gagal membuat transaksi: ' + (err.message || tokenResp.status));
                    return;
                }
                const data = await tokenResp.json();
                if (data.test_mode || isTestMode) {
                    if (!data.order_id) {
                        alert('Order ID tidak tersedia untuk test mode.');
                        return;
                    }
                    await finalizeOrder(data.order_id, buildTestResult(data.order_id));
                    afterPaidUI();
                    return;
                }
                await ensureSnapLoaded(data.client_key, data.is_production);

                window.snap.pay(data.token, {
                    onSuccess: async function(result) {
                        await finalizeOrder(data.order_id, result);
                        afterPaidUI();
                    },
                    onPending: function(result) {
                        console.log('pending', result);
                    },
                    onError: function(result) {
                        console.error('error', result);
                        alert('Terjadi kesalahan saat pembayaran.');
                    },
                    onClose: function() {
                        console.log('popup closed');
                    }
                });
            }

            async function ensureSnapLoaded(clientKey, isProd) {
                if (window.snap && window.snap.pay) return;
                const src = (isProd ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com') + '/snap/snap.js';
                await new Promise((resolve, reject) => {
                    const s = document.createElement('script');
                    s.src = src;
                    s.async = true;
                    s.dataset.clientKey = clientKey;
                    s.onload = resolve;
                    s.onerror = reject;
                    document.body.appendChild(s);
                });
            }

            async function finalizeOrder(orderId, result) {
                const resp = await fetch('{{ route('checkout.finalize') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        order_id: orderId,
                        result
                    })
                });
                if (!resp.ok) {
                    console.warn('Finalize gagal', await resp.text());
                }
            }

            function afterPaidUI() {
                document.getElementById('payment-actions').classList.add('hidden');
                document.getElementById('payment-success-msg').classList.remove('hidden');
                const badge = document.getElementById('payment-status-badge');
                badge.innerText = 'Paid / Settlement';
                badge.className = 'bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide';
                localStorage.removeItem('cart');
            }
            document.addEventListener('DOMContentLoaded', initInvoice);
        </script>
    @endpush
</x-layout.customer>
