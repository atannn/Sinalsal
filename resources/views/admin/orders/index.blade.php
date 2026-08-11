<x-layout.admin-app :title="'Admin - Pesanan'" :pageTitle="'Manajemen Pesanan'">
    <div class="max-w-7xl mx-auto space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200 text-sm">{{ session('status') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
            <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
                <h2 class="text-xl font-bold flex items-center gap-2 text-slate-800"><i data-lucide="shopping-bag"
                        class="w-5 h-5 text-solar-600"></i> Pesanan</h2>
                <form method="GET" class="flex gap-2">
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-3 text-slate-400"></i>
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cari no. pesanan / nama pelanggan" class="border rounded pl-9 pr-3 py-2 w-64">
                    </div>
                    <select name="status" class="border rounded px-3 py-2">
                        <option value="">Semua Status</option>
                        @foreach (['pending', 'paid', 'processed', 'shipped', 'completed', 'cancelled'] as $st)
                            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                    <button class="px-3 py-2 bg-solar-600 text-white rounded">Filter</button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-3">No. Pesanan</th>
                            <th class="px-6 py-3">Pelanggan</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Dibuat</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($orders as $o)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 font-semibold">{{ $o->order_number }}</td>
                                <td class="px-6 py-3">{{ $o->user?->name ?? '-' }}</td>
                                <td class="px-6 py-3">Rp {{ number_format($o->final_total_amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-3">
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
                                        class="text-xs px-2.5 py-1 rounded-full {{ $map[$o->status] ?? 'bg-slate-100 text-slate-700' }}">{{ ucfirst($o->status) }}</span>
                                </td>
                                <td class="px-6 py-3">{{ $o->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $o) }}"
                                        class="text-solar-700 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada pesanan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">{{ $orders->links() }}</div>
        </div>
    </div>
</x-layout.admin-app>
