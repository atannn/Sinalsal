<x-layout.admin-app :title="'Admin - Pengguna'" :pageTitle="'Data Pengguna'">
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
            <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2"><i data-lucide="users"
                        class="w-5 h-5 text-solar-600"></i> Pengguna</h2>
                <form method="GET" class="flex gap-2">
                    <div class="relative">
                        <i data-lucide="search"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-4 h-4"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/email"
                            class="pl-10 pr-4 py-2 border rounded w-72">
                    </div>
                    <select name="role" class="border rounded px-3 py-2">
                        <option value="">Semua Role</option>
                        @foreach (['admin' => 'Admin', 'customer' => 'Pelanggan'] as $k => $v)
                            <option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}
                            </option>
                        @endforeach
                    </select>
                    <button class="px-3 py-2 bg-solar-600 text-white rounded">Filter</button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                            <tr>
                                <th class="px-6 py-4 border-b border-slate-100">Pengguna</th>
                                <th class="px-6 py-4 border-b border-slate-100">Role</th>
                                <th class="px-6 py-4 border-b border-slate-100">Pesanan</th>
                                <th class="px-6 py-4 border-b border-slate-100">Bergabung</th>
                                <th class="px-6 py-4 border-b border-slate-100 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($users as $u)
                                <tr class="hover:bg-solar-50/50 transition">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.users.show', $u) }}" class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-full bg-gradient-to-br from-solar-100 to-solar-200 text-solar-700 flex items-center justify-center font-bold text-sm border border-solar-300">
                                                {{ strtoupper(substr($u->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 text-sm">{{ $u->name }}</div>
                                                <div class="text-xs text-slate-500">{{ $u->email }}</div>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4"><span
                                            class="text-xs font-semibold px-2 py-1 rounded bg-slate-100 text-slate-700">{{ ucfirst($u->role) }}</span>
                                    </td>
                                    <td class="px-6 py-4">{{ $u->orders_count }}</td>
                                    <td class="px-6 py-4 text-slate-500 font-mono text-xs">
                                        {{ $u->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a class="text-solar-700 hover:underline"
                                            href="{{ route('admin.users.show', $u) }}">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-400">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-layout.admin-app>
