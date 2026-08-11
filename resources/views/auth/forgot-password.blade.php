<x-layout.admin :title="'Lupa Password - Sinalsal'">
    <div class="min-h-screen bg-gradient-to-br from-solar-900 to-solar-700 flex items-center justify-center p-4">
        <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-energy-500 to-solar-500"></div>

            <div class="text-center mb-8">
                <div
                    class="bg-solar-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                    <i data-lucide="sun" class="text-energy-500 w-10 h-10 fill-current"></i>
                </div>
                <h2 class="text-2xl font-bold text-solar-900">Lupa Password</h2>
                <p class="text-slate-500 text-sm mt-1">Masukkan email untuk menerima tautan reset</p>
            </div>

            @if (session('status'))
                <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2" for="email">Email</label>
                    <div class="relative">
                        <i data-lucide="mail"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-solar-500 focus:border-solar-500 outline-none transition bg-slate-50 focus:bg-white">
                    </div>
                    @error('email')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-solar-600 hover:bg-solar-700 text-white font-bold py-3 rounded-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">Kirim
                    Tautan Reset</button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-400 bg-slate-50 p-2 rounded">
                Sudah ingat password? <a href="{{ route('login') }}" class="text-solar-600 font-semibold">Masuk</a>
            </div>
        </div>
    </div>
</x-layout.admin>
