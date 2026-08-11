<nav class="bg-white shadow-md fixed w-full z-50 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <a href="{{ route('storefront') }}" class="flex items-center cursor-pointer">
                <i class="fa-solid fa-solar-panel text-solar-600 text-2xl mr-2"></i>
                <span class="font-bold text-xl tracking-tight text-solar-900">Sinalsal</span>
            </a>
            <div class="flex items-center space-x-6">
                @auth
                    <a href="{{ route('customer.orders.index') }}"
                        class="hidden md:inline-flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-solar-700 relative">
                        <i class="fa-solid fa-receipt"></i>
                        Pesanan Saya
                        @if (($pendingOrdersCount ?? 0) > 0)
                            <span
                                class="absolute -top-2 -right-3 bg-yellow-500 text-white text-[10px] leading-none font-bold px-1.5 py-0.5 rounded-full">
                                {{ $pendingOrdersCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('customer.cart') }}" class="relative cursor-pointer">
                        <i class="fa-solid fa-cart-shopping text-gray-600 text-xl hover:text-solar-600 transition"></i>
                        <span id="cart-count"
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full hidden">0</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="hidden md:inline-flex items-center justify-center w-8 h-8 rounded-full bg-solar-100 text-solar-600 font-bold hover:ring-2 hover:ring-solar-200">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="hidden md:flex items-center space-x-3">
                        @csrf
                        <span
                            class="text-sm font-medium text-gray-700 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                        <button type="submit"
                            class="text-sm text-gray-600 hover:text-red-600 font-semibold">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="hidden md:inline-flex items-center text-sm font-semibold text-solar-700 hover:text-solar-900">Login</a>
                    <a href="{{ route('register') }}"
                        class="hidden md:inline-flex items-center text-sm font-semibold text-solar-700 hover:text-solar-900">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
