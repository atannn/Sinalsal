<x-layout.admin :title="'Daftar - Sinalsal'">
    <div class="min-h-screen bg-gradient-to-br from-solar-900 to-solar-700 flex items-center justify-center p-4">
        <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-energy-500 to-solar-500"></div>

            <div class="text-center mb-8">
                <div
                    class="bg-solar-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                    <i data-lucide="user-plus" class="text-energy-500 w-10 h-10"></i>
                </div>
                <h2 class="text-2xl font-bold text-solar-900">Buat Akun</h2>
                <p class="text-slate-500 text-sm mt-1">Daftar untuk mulai berbelanja</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2" for="name">Nama Lengkap</label>
                    <div class="relative">
                        <i data-lucide="user"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            autofocus autocomplete="name"
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-solar-500 focus:border-solar-500 outline-none transition bg-slate-50 focus:bg-white">
                    </div>
                    @error('name')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2" for="email">Email</label>
                    <div class="relative">
                        <i data-lucide="mail"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            autocomplete="username"
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-solar-500 focus:border-solar-500 outline-none transition bg-slate-50 focus:bg-white">
                    </div>
                    @error('email')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2" for="password">Password</label>
                    <div class="relative">
                        <i data-lucide="lock"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-solar-500 focus:border-solar-500 outline-none transition bg-slate-50 focus:bg-white">
                    </div>
                    @error('password')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2"
                        for="password_confirmation">Konfirmasi Password</label>
                    <div class="relative">
                        <i data-lucide="check-circle"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            autocomplete="new-password"
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-solar-500 focus:border-solar-500 outline-none transition bg-slate-50 focus:bg-white">
                    </div>
                    @error('password_confirmation')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-solar-600 hover:bg-solar-700 text-white font-bold py-3 rounded-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">Daftar</button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-400 bg-slate-50 p-2 rounded">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-solar-600 font-semibold">Masuk</a>
            </div>
        </div>
    </div>
</x-layout.admin>
