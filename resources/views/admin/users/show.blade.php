<x-layout.admin-app :title="'Admin - Detail Pengguna'" :pageTitle="'Detail Pengguna'">
    <div class="max-w-4xl mx-auto space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200 text-sm">{{ session('status') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 rounded-lg bg-gradient-to-br from-solar-500 to-solar-700 text-white flex items-center justify-center font-bold text-lg">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800">{{ $user->name }}</h2>
                    <div class="text-sm text-slate-600">{{ $user->email }}</div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="font-semibold text-slate-700 mb-1">Peran</div>
                    <form method="POST" action="{{ route('admin.users.update', $user) }}"
                        class="flex gap-2 items-center">
                        @csrf
                        @method('PUT')
                        <select name="role" class="border rounded px-3 py-2">
                            @foreach (['admin' => 'Admin', 'customer' => 'Pelanggan'] as $k => $v)
                                <option value="{{ $k }}" @selected($user->role === $k)>{{ $v }}
                                </option>
                            @endforeach
                        </select>
                        <button class="px-3 py-2 bg-solar-600 text-white rounded">Simpan</button>
                    </form>
                </div>
                <div>
                    <div class="font-semibold text-slate-700 mb-1">Bergabung</div>
                    <div class="text-slate-800">{{ $user->created_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold">Pesanan Terakhir</h3>
                <a href="{{ route('admin.orders.index', ['q' => $user->name]) }}"
                    class="text-solar-700 text-sm hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-4 py-3">No. Pesanan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($user->orders as $o)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $o->order_number }}</td>
                                <td class="px-4 py-3">{{ ucfirst($o->status) }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($o->final_total_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $o->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3 text-right"><a href="{{ route('admin.orders.show', $o) }}"
                                        class="text-solar-700 hover:underline">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada pesanan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.admin-app>
