<x-layout.admin-app :title="'Admin - Dashboard'" :pageTitle="'Overview'">
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition">
                <div class="absolute right-0 top-0 w-24 h-24 bg-solar-50 rounded-bl-full -mr-4 -mt-4"></div>
                <div class="relative z-10">
                    <div class="text-slate-500 text-sm font-medium mb-1">Total Pendapatan</div>
                    <div class="text-2xl font-bold text-slate-800">Rp {{ number_format($revenue ?? 0, 0, ',', '.') }}
                    </div>
                    <div
                        class="flex items-center mt-2 text-sm text-green-600 bg-green-50 w-fit px-2 py-0.5 rounded-full">
                        <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> +12%
                    </div>
                </div>
                <div class="absolute bottom-4 right-4 text-solar-200"><i data-lucide="dollar-sign" class="w-8 h-8"></i>
                </div>
            </div>
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition">
                <div class="absolute right-0 top-0 w-24 h-24 bg-energy-50 rounded-bl-full -mr-4 -mt-4"></div>
                <div class="relative z-10">
                    <div class="text-slate-500 text-sm font-medium mb-1">Pesanan Aktif</div>
                    <div class="text-2xl font-bold text-slate-800">{{ $activeOrders ?? 0 }}</div>
                    <div
                        class="flex items-center mt-2 text-sm text-energy-600 bg-energy-50 w-fit px-2 py-0.5 rounded-full">
                        <i data-lucide="clock" class="w-3 h-3 mr-1"></i> 5 Pending
                    </div>
                </div>
                <div class="absolute bottom-4 right-4 text-energy-200"><i data-lucide="shopping-bag"
                        class="w-8 h-8"></i></div>
            </div>
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition">
                <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4"></div>
                <div class="relative z-10">
                    <div class="text-slate-500 text-sm font-medium mb-1">Total Produk</div>
                    <div class="text-2xl font-bold text-slate-800">{{ $totalProducts ?? 0 }}</div>
                    <div
                        class="flex items-center mt-2 text-sm text-solar-600 bg-solar-50 w-fit px-2 py-0.5 rounded-full">
                        <i data-lucide="box" class="w-3 h-3 mr-1"></i> Stok Aman
                    </div>
                </div>
                <div class="absolute bottom-4 right-4 text-blue-200"><i data-lucide="package" class="w-8 h-8"></i></div>
            </div>
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition">
                <div class="absolute right-0 top-0 w-24 h-24 bg-purple-50 rounded-bl-full -mr-4 -mt-4"></div>
                <div class="relative z-10">
                    <div class="text-slate-500 text-sm font-medium mb-1">Pelanggan Baru</div>
                    <div class="text-2xl font-bold text-slate-800">{{ $newCustomers ?? 0 }}</div>
                    <div
                        class="flex items-center mt-2 text-sm text-purple-600 bg-purple-50 w-fit px-2 py-0.5 rounded-full">
                        <i data-lucide="user-plus" class="w-3 h-3 mr-1"></i> +8% Bulan ini
                    </div>
                </div>
                <div class="absolute bottom-4 right-4 text-purple-200"><i data-lucide="users" class="w-8 h-8"></i></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-lg text-slate-800">Pesanan Terbaru</h3>
                <a href="{{ route('admin.orders.index') }}"
                    class="text-solar-600 text-sm font-semibold hover:text-solar-800">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-4">No. Pesanan</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Item</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($recentOrders ?? [] as $o)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-mono text-slate-600">{{ data_get($o, 'order_number', '-') }}
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-800">{{ data_get($o, 'user.name', '-') }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ data_get($o, 'items_count', 0) }} item</td>
                                <td class="px-6 py-4 font-bold text-slate-700">Rp
                                    {{ number_format(data_get($o, 'final_total_amount', 0), 0, ',', '.') }}</td>
                                <td class="px-6 py-4"><span
                                        class="px-3 py-1 bg-slate-100 text-slate-700 rounded-full text-xs font-bold">{{ ucfirst(data_get($o, 'status', '-')) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-slate-400">Belum ada pesanan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.admin-app>
