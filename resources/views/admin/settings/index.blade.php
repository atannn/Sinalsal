<x-layout.admin-app :title="'Admin - Pengaturan'" :pageTitle="'Pengaturan Sistem'">
    @php
        $isProd = (bool) config('services.midtrans.is_production');
        $testMode = (bool) config('services.midtrans.test_mode');
        $midtransConfigured = (bool) config('services.midtrans.server_key') && (bool) config('services.midtrans.client_key');
        $mailer = config('mail.default');
    @endphp
    <div class="max-w-6xl mx-auto space-y-6">
        @if (session('status') === 'settings-updated')
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                Pengaturan berhasil diperbarui.
            </div>
        @endif
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Ringkasan Pengaturan</h3>
                    <p class="text-sm text-slate-500">Pengaturan umum sistem dan integrasi utama.</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.products.index') }}"
                        class="px-3 py-2 rounded-lg bg-solar-600 text-white text-sm font-semibold">Kelola Produk</a>
                    <a href="{{ route('admin.orders.index') }}"
                        class="px-3 py-2 rounded-lg border border-slate-200 text-sm font-semibold text-slate-700">Kelola
                        Pesanan</a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <form method="POST" action="{{ route('admin.settings.update') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                @csrf
                @method('PATCH')
                <div class="flex items-center gap-2">
                    <i data-lucide="store" class="w-5 h-5 text-solar-600"></i>
                    <h4 class="font-bold text-slate-800">Profil Toko</h4>
                </div>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-600">Nama Toko</label>
                        <input type="text" name="store_name"
                            value="{{ old('store_name', $settings?->store_name ?? 'Sinalsal') }}"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-600">Tagline</label>
                        <input type="text" name="store_tagline"
                            value="{{ old('store_tagline', $settings?->store_tagline ?? 'Solusi panel surya untuk rumah dan bisnis') }}"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-600">Alamat</label>
                        <textarea rows="2" name="store_address"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 resize-none">{{ old('store_address', $settings?->store_address ?? 'Jl. Wiguna Selatan XIV/88') }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-solar-600 text-white text-sm font-semibold hover:bg-solar-700">Simpan</button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.settings.update') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                @csrf
                @method('PATCH')
                <div class="flex items-center gap-2">
                    <i data-lucide="contact" class="w-5 h-5 text-solar-600"></i>
                    <h4 class="font-bold text-slate-800">Kontak dan Layanan</h4>
                </div>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-600">Email Support</label>
                        <input type="email" name="support_email"
                            value="{{ old('support_email', $settings?->support_email ?? 'cv.sinalsal@gmail.com') }}"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-600">Telepon/WhatsApp</label>
                        <input type="text" name="support_phone"
                            value="{{ old('support_phone', $settings?->support_phone ?? '+62 858-5624-1903') }}"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-600">Jam Operasional</label>
                        <input type="text" name="operating_hours"
                            value="{{ old('operating_hours', $settings?->operating_hours ?? 'Senin - Sabtu, 08:00 - 17:00') }}"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-solar-600 text-white text-sm font-semibold hover:bg-solar-700">Simpan</button>
                </div>
            </form>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="credit-card" class="w-5 h-5 text-solar-600"></i>
                    <h4 class="font-bold text-slate-800">Pembayaran (Midtrans)</h4>
                </div>
                <div class="grid grid-cols-1 gap-3 text-sm text-slate-700">
                    <div class="flex items-center justify-between">
                        <span>Mode</span>
                        <span
                            class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $isProd ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $isProd ? 'Production' : 'Sandbox' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Test Mode Lokal</span>
                        <span
                            class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $testMode ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">{{ $testMode ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Status Konfigurasi</span>
                        <span
                            class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $midtransConfigured ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $midtransConfigured ? 'Tersimpan' : 'Belum diatur' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="mail" class="w-5 h-5 text-solar-600"></i>
                    <h4 class="font-bold text-slate-800">Notifikasi Email</h4>
                </div>
                <div class="grid grid-cols-1 gap-3 text-sm text-slate-700">
                    <div class="flex items-center justify-between">
                        <span>Mailer</span>
                        <span class="font-semibold uppercase">{{ $mailer ?? 'log' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Verifikasi Email</span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Reset Password</span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.settings.update') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                @csrf
                @method('PATCH')
                <div class="flex items-center gap-2">
                    <i data-lucide="truck" class="w-5 h-5 text-solar-600"></i>
                    <h4 class="font-bold text-slate-800">Pengiriman dan Ongkir</h4>
                </div>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-600">Ongkir Default (Rp)</label>
                        <input type="number" name="shipping_cost" min="0"
                            value="{{ old('shipping_cost', $settings?->shipping_cost ?? 350000) }}"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    </div>
                    <div class="text-sm text-slate-600">Nomor Resi: <span class="text-slate-500">Diinput admin pada detail pesanan</span></div>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-solar-600 text-white text-sm font-semibold hover:bg-solar-700">Simpan</button>
                </div>
            </form>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="list-checks" class="w-5 h-5 text-solar-600"></i>
                    <h4 class="font-bold text-slate-800">Status Pesanan</h4>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600">pending</span>
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700">paid</span>
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700">processed</span>
                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700">shipped</span>
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700">completed</span>
                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700">cancelled</span>
                </div>
            </div>
        </div>
    </div>
</x-layout.admin-app>
