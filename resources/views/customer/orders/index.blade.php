<x-layout.customer :title="'Pesanan Saya - Sinalsal'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Pesanan Saya</h1>

        <div class="flex gap-2 mb-6 overflow-x-auto">
            @php $st = $status ?? 'all'; @endphp
            <a href="{{ route('customer.orders.index') }}"
                class="px-4 py-2 rounded-full text-sm {{ $st === 'all' ? 'bg-solar-600 text-white' : 'bg-white border text-gray-700' }}">Semua</a>
            <a href="{{ route('customer.orders.index', ['status' => 'pending']) }}"
                class="px-4 py-2 rounded-full text-sm {{ $st === 'pending' ? 'bg-solar-600 text-white' : 'bg-white border text-gray-700' }}">Belum
                Dibayar</a>
            <a href="{{ route('customer.orders.index', ['status' => 'paid']) }}"
                class="px-4 py-2 rounded-full text-sm {{ $st === 'paid' ? 'bg-solar-600 text-white' : 'bg-white border text-gray-700' }}">Sudah
                Dibayar</a>
            <a href="{{ route('customer.orders.index', ['status' => 'cancelled']) }}"
                class="px-4 py-2 rounded-full text-sm {{ $st === 'cancelled' ? 'bg-solar-600 text-white' : 'bg-white border text-gray-700' }}">Dibatalkan</a>
            <a href="{{ route('customer.orders.history') }}"
                class="px-4 py-2 rounded-full text-sm {{ $st === 'history' ? 'bg-solar-600 text-white' : 'bg-white border text-gray-700' }}">Riwayat</a>
        </div>

        <div class="bg-white rounded-xl shadow divide-y">
            @forelse($orders as $o)
                <a href="{{ route('customer.orders.show', $o->id) }}"
                    class="flex items-center justify-between p-4 hover:bg-gray-50">
                    <div>
                        <div class="font-semibold text-gray-800">#{{ $o->order_number }}</div>
                        <div class="text-sm text-gray-500">{{ $o->created_at?->format('d M Y H:i') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-solar-600">Rp
                            {{ number_format((int) $o->final_total_amount, 0, ',', '.') }}</div>
                        <span
                            class="text-xs px-2 py-1 rounded {{ $o->status === 'paid' ? 'bg-green-100 text-green-700' : ($o->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ ucfirst($o->status) }}</span>
                    </div>
                </a>
            @empty
                <div class="p-6 text-center text-gray-500">Belum ada pesanan.</div>
            @endforelse
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </main>
</x-layout.customer>
