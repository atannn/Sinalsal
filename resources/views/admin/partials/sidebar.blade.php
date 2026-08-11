<aside class="w-64 bg-solar-900 text-white flex flex-col">
    <div class="h-16 flex items-center px-6 border-b border-solar-800 bg-solar-950">
        <i data-lucide="zap" class="text-energy-500 w-6 h-6 mr-2 fill-current"></i>
        <span class="text-xl font-bold tracking-tight">Sinalsal</span>
    </div>

    <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
        <p class="px-3 text-xs font-semibold text-solar-400 uppercase tracking-wider mb-2">Menu Utama</p>

        <a href="{{ route('admin.dashboard') }}"
            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('admin.dashboard') ? 'bg-solar-800 text-white shadow-lg border-l-4 border-energy-500' : 'text-solar-100 hover:bg-solar-800 hover:text-white border-l-4 border-transparent' }}">
            <i data-lucide="layout-grid" class="w-5 h-5"></i><span class="font-medium">Dashboard</span>
        </a>

        <a href="{{ route('admin.products.index') }}"
            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('admin.products.*') ? 'bg-solar-800 text-white shadow-lg border-l-4 border-energy-500' : 'text-solar-100 hover:bg-solar-800 hover:text-white border-l-4 border-transparent' }}">
            <i data-lucide="package-search" class="w-5 h-5"></i><span class="font-medium">Produk Panel</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('admin.categories.*') ? 'bg-solar-800 text-white shadow-lg border-l-4 border-energy-500' : 'text-solar-100 hover:bg-solar-800 hover:text-white border-l-4 border-transparent' }}">
            <i data-lucide="tags" class="w-5 h-5"></i><span class="font-medium">Kategori</span>
        </a>

        <a href="{{ route('admin.orders.index') }}"
            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('admin.orders.*') ? 'bg-solar-800 text-white shadow-lg border-l-4 border-energy-500' : 'text-solar-100 hover:bg-solar-800 hover:text-white border-l-4 border-transparent' }}">
            <i data-lucide="shopping-cart" class="w-5 h-5"></i><span class="font-medium">Pesanan</span>
        </a>

        <p class="px-3 text-xs font-semibold text-solar-400 uppercase tracking-wider mb-2 mt-6">Administrasi</p>

        <a href="{{ route('admin.users.index') }}"
            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('admin.users.*') ? 'bg-solar-800 text-white shadow-lg border-l-4 border-energy-500' : 'text-solar-100 hover:bg-solar-800 hover:text-white border-l-4 border-transparent' }}">
            <i data-lucide="users" class="w-5 h-5"></i><span class="font-medium">Pelanggan</span>
        </a>

        <a href="{{ route('admin.settings.index') }}"
            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('admin.settings.*') ? 'bg-solar-800 text-white shadow-lg border-l-4 border-energy-500' : 'text-solar-100 hover:bg-solar-800 hover:text-white border-l-4 border-transparent' }}">
            <i data-lucide="settings" class="w-5 h-5"></i><span class="font-medium">Pengaturan</span>
        </a>

        <a href="{{ route('admin.profile') }}"
            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('admin.profile') ? 'bg-solar-800 text-white shadow-lg border-l-4 border-energy-500' : 'text-solar-100 hover:bg-solar-800 hover:text-white border-l-4 border-transparent' }}">
            <i data-lucide="user" class="w-5 h-5"></i><span class="font-medium">Profil</span>
        </a>
    </nav>

    <div class="p-4 border-t border-solar-800 bg-solar-950">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex items-center space-x-3 text-solar-300 hover:text-white w-full px-3 py-2 rounded-lg hover:bg-red-600/20 transition group">
                <i data-lucide="log-out" class="w-5 h-5 group-hover:text-red-400"></i><span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
