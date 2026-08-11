<x-layout.customer :title="'Detail Pesanan - Sinalsal'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-5xl mx-auto">
        <a href="{{ url()->previous() }}"
            class="text-gray-500 hover:text-solar-600 inline-flex items-center gap-2 mb-4"><i
                class="fa-solid fa-arrow-left"></i> Kembali</a>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <div class="text-sm text-gray-500">Nomor Pesanan</div>
                    <div class="text-xl font-bold">#{{ $order->order_number }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Status</div>
                    <span
                        class="text-xs px-3 py-1 rounded {{ $order->status === 'paid' ? 'bg-green-100 text-green-700' : ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ ucfirst($order->status) }}</span>
                </div>
            </div>

            <div class="divide-y">
                @foreach ($order->items as $it)
                    <div class="py-4 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $it->product_name }}</div>
                            <div class="text-sm text-gray-500">{{ $it->variant_info }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Qty: {{ $it->quantity }}</div>
                            <div class="font-bold text-solar-600">Rp
                                {{ number_format((int) $it->price * (int) $it->quantity, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 border-t pt-4 text-right">
                <div class="text-gray-600">Subtotal: Rp {{ number_format((int) $order->total_price, 0, ',', '.') }}</div>
                <div class="text-gray-600">Ongkir: Rp {{ number_format((int) $order->shipping_cost, 0, ',', '.') }}</div>
                <div class="text-xl font-bold text-solar-700">Total: Rp
                    {{ number_format((int) $order->final_total_amount, 0, ',', '.') }}</div>
            </div>

            @if ($order->payment)
                <div class="mt-6 bg-gray-50 rounded-lg p-4">
                    <div class="font-semibold mb-2">Pembayaran</div>
                    <div class="text-sm text-gray-600">Metode: {{ $order->payment->payment_type ?? '-' }}</div>
                    <div class="text-sm text-gray-600">Status: {{ $order->payment->transaction_status ?? '-' }}</div>
                    @if ($order->payment->pdf_url)
                        <a href="{{ $order->payment->pdf_url }}" target="_blank"
                            class="text-solar-600 hover:underline text-sm">Unduh bukti pembayaran</a>
                    @endif
                </div>
            @endif

            @if ($order->status === 'pending')
                <div class="mt-6">
                    <button id="pay-now"
                        class="w-full bg-solar-600 hover:bg-solar-700 text-white font-bold py-3 rounded-lg shadow-lg flex justify-center items-center gap-2 transition">
                        <i class="fa-regular fa-credit-card"></i> Bayar Sekarang
                    </button>
                </div>
            @endif
        </div>
    </main>

    @if ($order->status === 'pending')
        @push('scripts')
            <script>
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

                async function startPayment() {
                    const resp = await fetch('{{ route('checkout.retry', $order->id) }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({})
                    });
                    if (!resp.ok) {
                        alert('Gagal membuat transaksi.');
                        return;
                    }
                    const data = await resp.json();
                    await ensureSnapLoaded(data.client_key, data.is_production);
                    window.snap.pay(data.token, {
                        onSuccess: async (result) => {
                            await fetch('{{ route('checkout.finalize') }}', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                        .getAttribute('content')
                                },
                                body: JSON.stringify({
                                    order_id: data.order_id,
                                    result
                                })
                            });
                            location.reload();
                        },
                        onError: () => alert('Pembayaran gagal'),
                        onClose: () => {}
                    });
                }

                document.addEventListener('DOMContentLoaded', () => {
                    const btn = document.getElementById('pay-now');
                    if (btn) btn.addEventListener('click', startPayment);
                });
            </script>
        @endpush
    @endif
</x-layout.customer>
