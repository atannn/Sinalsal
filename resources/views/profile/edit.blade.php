<x-layout.customer :title="'Profil Saya'">
    @include('customer.partials.navbar')

    <main class="pt-24 pb-12 min-h-screen px-4">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="bg-white rounded-xl shadow p-6 border border-gray-100">
                <h2 class="text-lg font-bold mb-4">Informasi Profil</h2>
                <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                    @csrf
                </form>
                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500">
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500">
                        @error('email')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                        @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&
                                !auth()->user()->hasVerifiedEmail())
                            <div class="mt-3">
                                <button form="send-verification"
                                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-solar-600 hover:bg-solar-700 text-white text-sm font-semibold">
                                    Kirim Verifikasi Email
                                </button>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="text-sm text-green-600 mt-2">Tautan verifikasi telah dikirim ke email Anda.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="flex justify-end">
                        <button
                            class="bg-solar-600 hover:bg-solar-700 text-white font-semibold px-4 py-2 rounded-lg">Simpan</button>
                    </div>
                </form>
                @if (session('status') === 'profile-updated')
                    <p class="text-sm text-green-600 mt-3">Profil berhasil diperbarui.</p>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-gray-100">
                <h2 class="text-lg font-bold mb-4">Ubah Password</h2>
                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500"
                            required>
                        @error('current_password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                        <input type="password" name="password"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500"
                            required>
                        @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500"
                            required>
                    </div>
                    <div class="flex justify-end">
                        <button
                            class="bg-solar-600 hover:bg-solar-700 text-white font-semibold px-4 py-2 rounded-lg">Update
                            Password</button>
                    </div>
                </form>
                @if (session('status') === 'password-updated')
                    <p class="text-sm text-green-600 mt-3">Password berhasil diubah.</p>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-gray-100">
                <h2 class="text-lg font-bold mb-4">Alamat Pengiriman</h2>
                <p class="text-sm text-gray-600 mb-4">Alamat utama akan digunakan saat checkout.</p>

                <div class="space-y-4">
                    @php
                        $addresses = \Illuminate\Support\Facades\DB::table('user_addresses')
                            ->where('user_id', auth()->id())
                            ->orderByDesc('is_primary')
                            ->get();
                    @endphp

                    @if ($addresses->isEmpty())
                        <p class="text-gray-500">Belum ada alamat. Tambahkan alamat di bawah ini.</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($addresses as $addr)
                                <div class="border rounded-lg p-3 flex items-start justify-between">
                                    <div>
                                        <p class="font-semibold">{{ $addr->recipient_name }}</p>
                                        <p class="text-sm text-gray-600">{{ $addr->full_address }}</p>
                                        <p class="text-sm text-gray-600">{{ $addr->city }}, {{ $addr->province }}
                                            {{ $addr->postal_code }}</p>
                                        @if ($addr->phone)
                                            <p class="text-sm text-gray-600">Telp: {{ $addr->phone }}</p>
                                        @endif
                                        @if ($addr->is_primary)
                                            <span
                                                class="inline-block mt-2 text-xs px-2 py-1 rounded bg-green-100 text-green-700">Utama</span>
                                        @endif
                                    </div>
                                    <div class="flex gap-2">
                                        @if (!$addr->is_primary)
                                            <form method="POST"
                                                action="{{ route('customer.addresses.primary', $addr->id) }}">
                                                @csrf
                                                <button class="text-solar-600 hover:underline">Jadikan Utama</button>
                                            </form>
                                        @endif
                                        <form method="POST"
                                            action="{{ route('customer.addresses.destroy', $addr->id) }}"
                                            onsubmit="return confirm('Hapus alamat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <hr class="my-4">

                    <form method="POST" action="{{ route('customer.addresses.store') }}"
                        class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penerima</label>
                            <input type="text" name="recipient_name"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500"
                                required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                            <textarea name="full_address" rows="3"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500" required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kota</label>
                            <input type="text" name="city"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Provinsi</label>
                            <input type="text" name="province"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Pos</label>
                            <input type="text" name="postal_code"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Telepon (opsional)</label>
                            <input type="text" name="phone"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-solar-500 focus:border-solar-500">
                        </div>
                        <div class="md:col-span-2 flex justify-end">
                            <button
                                class="bg-solar-600 hover:bg-solar-700 text-white font-semibold px-4 py-2 rounded-lg">Simpan
                                Alamat</button>
                        </div>
                    </form>
                    @if (session('status') === 'address-created')
                        <p class="text-sm text-green-600 mt-3">Alamat berhasil ditambahkan.</p>
                    @elseif (session('status') === 'address-primary-updated')
                        <p class="text-sm text-green-600 mt-3">Alamat utama diperbarui.</p>
                    @elseif (session('status') === 'address-deleted')
                        <p class="text-sm text-green-600 mt-3">Alamat dihapus.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>
</x-layout.customer>
