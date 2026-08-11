<x-layout.admin-app :title="'Admin - Kategori'" :pageTitle="'Kategori Produk'">
    <div class="max-w-5xl mx-auto space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-green-50 text-green-700 border border-green-200 text-sm">{{ session('status') }}
            </div>
        @endif

        <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2"><i data-lucide="folder-tree"
                    class="w-5 h-5 text-solar-600"></i> Kategori</h2>
            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center gap-2 bg-solar-600 hover:bg-solar-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-md"><i
                    data-lucide="plus" class="w-4 h-4"></i> Tambah</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-4 border-b">
                <form method="GET" class="max-w-sm">
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-3 text-slate-400"></i>
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cari nama kategori..." class="w-full border rounded pl-9 pr-3 py-2">
                    </div>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Slug</th>
                            <th class="px-6 py-3">Deskripsi</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($categories as $c)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 font-medium">{{ $c->name }}</td>
                                <td class="px-6 py-3 text-slate-500">{{ $c->slug }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ Str::limit($c->description, 60) }}</td>
                                <td class="px-6 py-3 text-right space-x-2">
                                    <a href="{{ route('admin.categories.edit', $c) }}"
                                        class="inline-flex items-center gap-1 text-solar-700 hover:underline"><i
                                            data-lucide=\"pencil\" class=\"w-4 h-4\"></i> Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $c) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Hapus kategori?')">
                                        @csrf @method('DELETE')
                                        <button class="inline-flex items-center gap-1 text-red-600 hover:underline"><i
                                                data-lucide=\"trash-2\" class=\"w-4 h-4\"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">{{ $categories->links() }}</div>
        </div>
    </div>
</x-layout.admin-app>
