<x-layout.admin-app :title="'Admin - Detail Pesanan'" :pageTitle="'Detail Pesanan'">
    <div class="max-w-5xl mx-auto space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200 text-sm">{{ session('status') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">#{{ $order->order_number }}</h2>
                @php
                    $map = [
                        'pending' => 'bg-slate-100 text-slate-700',
                        'paid' => 'bg-emerald-100 text-emerald-700',
                        'processed' => 'bg-blue-100 text-blue-700',
                        'shipped' => 'bg-purple-100 text-purple-700',
                        'completed' => 'bg-green-100 text-green-700',
                        'cancelled' => 'bg-red-100 text-red-700',
                    ];
                @endphp
                <span
                    class="text-xs px-2.5 py-1 rounded-full {{ $map[$order->status] ?? 'bg-slate-100 text-slate-700' }}">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="font-semibold text-slate-700 mb-1">Pelanggan</div>
                    <div class="text-slate-800">{{ $order->user?->name }} ({{ $order->user?->email }})</div>
                </div>
                <div>
                    <div class="font-semibold text-slate-700 mb-1">Total</div>
                    <div class="text-slate-800">Rp {{ number_format($order->final_total_amount, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="font-semibold text-slate-700 mb-1">Alamat Pengiriman</div>
                    <pre class="text-xs bg-slate-50 p-3 rounded border">{{ json_encode($order->shipping_address_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
                <div>
                    <div class="font-semibold text-slate-700 mb-1">Pembayaran</div>
                    @if ($order->payment)
                        <div class="text-slate-800">{{ strtoupper($order->payment->payment_type) }} -
                            {{ $order->payment->transaction_status }}</div>
                        <div class="text-slate-600">Gross: Rp
                            {{ number_format($order->payment->gross_amount, 0, ',', '.') }}</div>
                        @if ($order->payment->pdf_url)
                            <a class="text-solar-700 underline" href="{{ $order->payment->pdf_url }}"
                                target="_blank">Lihat bukti</a>
                        @endif
                    @else
                        <div class="text-slate-500">Belum ada data pembayaran</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold mb-4">Item Pesanan</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Varian</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($order->items as $it)
                            <tr>
                                <td class="px-4 py-3">{{ $it->product_name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $it->variant_info }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($it->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $it->quantity }}</td>
                                <td class="px-4 py-3 font-semibold">Rp
                                    {{ number_format($it->price * $it->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold mb-4">Perbarui Status</h3>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}"
                class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @csrf
                @method('PUT')
                <select name="status" class="border rounded px-3 py-2" required>
                    @foreach (['pending', 'paid', 'processed', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <input type="text" name="tracking_number"
                    value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Nomor Resi (opsional)"
                    class="border rounded px-3 py-2">
                <button class="px-4 py-2 bg-solar-600 text-white rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-layout.admin-app>
