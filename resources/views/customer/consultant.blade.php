<x-layout.customer :title="'Consultant PLTS - Sinalsal'">
    @include('customer.partials.navbar')

    @php
        $waNumber = preg_replace('/\D+/', '', $supportPhone ?? '+62 858-5624-1903');
        $defaultItems = old('items', [['device_name' => '', 'quantity' => 1, 'power_watt' => '', 'usage_hour_per_day' => '']]);
    @endphp

    <main class="pt-24 pb-12 min-h-screen px-4 max-w-7xl mx-auto space-y-8">
        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">{{ session('status') }}</div>
        @endif

        <section class="bg-gradient-to-r from-solar-900 to-solar-600 rounded-2xl p-8 text-white shadow-xl">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold tracking-widest text-solar-100">CONSULTANT PLTS</p>
                <h1 class="text-3xl md:text-5xl font-bold mt-2">Simulasi Kebutuhan PLTS Sesuai Profil Anda</h1>
                <p class="text-solar-100 mt-4 text-lg">Isi kebutuhan listrik Anda, lalu sistem akan menghitung kebutuhan teknis dan mencarikan paket PLTS yang paling mendekati. Hasil consultant tersimpan sebagai histori akun.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    @auth
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition">
                            <i class="fa-brands fa-whatsapp"></i> Chat dengan Konsultan
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg border border-white/20">
                            <i class="fa-solid fa-right-to-bracket"></i> Login untuk Mulai
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        @guest
            <section class="bg-white rounded-2xl shadow border border-slate-100 p-8 text-center">
                <h2 class="text-2xl font-bold text-slate-800">Login Diperlukan</h2>
                <p class="text-slate-600 mt-3">Fitur consultant hanya dapat digunakan oleh user yang sudah login agar histori konsultasi dapat tersimpan.</p>
                <a href="{{ route('login') }}" class="mt-6 inline-flex items-center gap-2 bg-solar-600 hover:bg-solar-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg">
                    <i class="fa-solid fa-right-to-bracket"></i> Login Sekarang
                </a>
            </section>
        @else
            <section class="grid grid-cols-1 items-start gap-8 xl:grid-cols-[minmax(0,2fr)_minmax(320px,1fr)]">
                <div class="min-w-0 self-start bg-white rounded-2xl shadow border border-slate-100 p-6">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-slate-800">Form Consultant</h2>
                        <p class="text-slate-500 mt-1">Pilih tipe instalasi dan masukkan kebutuhan listrik Anda.</p>
                    </div>

                    <form method="POST" action="{{ route('customer.consultant.store') }}" class="space-y-6" id="consultant-form">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tipe Instalasi</label>
                                <select name="installation_type" id="installation_type" class="w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" required>
                                    <option value="on_grid" @selected(old('installation_type', 'on_grid') === 'on_grid')>On-Grid</option>
                                    <option value="off_grid" @selected(old('installation_type') === 'off_grid')>Off-Grid</option>
                                </select>
                                @error('installation_type')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Penempatan</label>
                                <select name="placement_type" class="w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" required>
                                    <option value="atap" @selected(old('placement_type', 'atap') === 'atap')>Atap</option>
                                    <option value="lahan" @selected(old('placement_type') === 'lahan')>Lahan</option>
                                </select>
                                @error('placement_type')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Luas Tersedia (m²)</label>
                                <input type="number" min="0.1" step="0.01" name="available_area_m2" value="{{ old('available_area_m2') }}" class="w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Contoh: 25">
                                @error('available_area_m2')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div id="on-grid-fields" class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-4">
                            <h3 class="font-bold text-slate-800">Input On-Grid</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Daya PLN (VA)</label>
                                    <input type="number" min="1" step="1" name="pln_power_va" value="{{ old('pln_power_va') }}" class="w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Contoh: 3500">
                                    @error('pln_power_va')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tagihan Bulanan (Rp)</label>
                                    <input type="number" min="1" step="0.01" name="monthly_bill_rp" value="{{ old('monthly_bill_rp') }}" class="w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Contoh: 1500000">
                                    @error('monthly_bill_rp')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Target Penghematan (%)</label>
                                    <input type="number" min="1" max="100" step="0.01" name="target_savings_percent" value="{{ old('target_savings_percent') }}" class="w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Contoh: 50">
                                    @error('target_savings_percent')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div id="off-grid-fields" class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="font-bold text-slate-800">Daftar Alat Off-Grid</h3>
                                    <p class="text-sm text-slate-500">Masukkan beban listrik harian untuk perhitungan.</p>
                                </div>
                                <button type="button" id="add-item" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-solar-200 px-4 py-2 text-solar-700 hover:bg-solar-50 sm:w-auto">
                                    <i class="fa-solid fa-plus"></i> Tambah Alat
                                </button>
                            </div>
                            @error('items')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            <div id="item-rows" class="space-y-3">
                                @foreach ($defaultItems as $index => $item)
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(180px,1fr)_88px_120px_120px_44px] item-row">
                                        <input type="text" name="items[{{ $index }}][device_name]" value="{{ $item['device_name'] ?? '' }}" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Nama alat">
                                        <input type="number" min="1" step="1" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Qty">
                                        <input type="number" min="1" step="1" name="items[{{ $index }}][power_watt]" value="{{ $item['power_watt'] ?? '' }}" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Watt">
                                        <input type="number" min="0.1" max="24" step="0.1" name="items[{{ $index }}][usage_hour_per_day]" value="{{ $item['usage_hour_per_day'] ?? '' }}" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Jam/hari">
                                        <button type="button" class="remove-item flex h-11 w-full items-center justify-center rounded-lg border border-red-200 text-red-600 hover:bg-red-50 sm:col-span-2 lg:col-span-1 lg:w-11"><i class="fa-solid fa-trash"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button class="inline-flex items-center gap-2 bg-solar-600 hover:bg-solar-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg">
                                <i class="fa-solid fa-calculator"></i> Hitung Rekomendasi
                            </button>
                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg">
                                <i class="fa-brands fa-whatsapp"></i> Chat Konsultan
                            </a>
                        </div>
                    </form>
                </div>

                <div class="min-w-0 self-start space-y-6">
                    <div class="bg-white rounded-2xl shadow border border-slate-100 p-6">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h2 class="text-2xl font-bold text-slate-800">Ringkasan Hasil</h2>
                            @if ($consultation)
                                <form method="POST" action="{{ route('customer.consultant.destroy', $consultation) }}" onsubmit="return confirm('Hapus hasil consultant ini dari histori Anda?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                        @if ($consultation)
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div class="rounded-xl bg-slate-50 p-4"><div class="text-slate-500">Kode Konsultasi</div><div class="font-bold mt-1">{{ $consultation->consultation_code }}</div></div>
                                <div class="rounded-xl bg-slate-50 p-4"><div class="text-slate-500">Tipe Instalasi</div><div class="font-bold mt-1">{{ strtoupper(str_replace('_', '-', $consultation->installation_type)) }}</div></div>
                                <div class="rounded-xl bg-slate-50 p-4"><div class="text-slate-500">Kebutuhan PLTS</div><div class="font-bold mt-1">{{ number_format((float) $consultation->required_kwp, 3, ',', '.') }} kWp</div></div>
                                <div class="rounded-xl bg-slate-50 p-4"><div class="text-slate-500">Kebutuhan Inverter</div><div class="font-bold mt-1">{{ number_format((float) $consultation->required_inverter_kw, 3, ',', '.') }} kW</div></div>
                                <div class="rounded-xl bg-slate-50 p-4"><div class="text-slate-500">Kebutuhan Baterai</div><div class="font-bold mt-1">{{ $consultation->required_battery_ah ? number_format((float) $consultation->required_battery_ah, 2, ',', '.') . ' Ah' : '-' }}</div></div>
                                <div class="rounded-xl bg-slate-50 p-4"><div class="text-slate-500">Kebutuhan Area</div><div class="font-bold mt-1">{{ number_format((float) $consultation->required_area_m2, 2, ',', '.') }} m²</div></div>
                            </div>
                            @if ($consultation->installation_type === 'on_grid')
                                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <h3 class="font-bold text-slate-800">Input On-Grid</h3>
                                    <div class="mt-3 space-y-2 text-sm">
                                        <div class="flex items-center justify-between gap-4 rounded-lg bg-white px-3 py-2 shadow-sm">
                                            <span class="text-slate-500">Daya PLN</span>
                                            <span class="shrink-0 font-bold text-slate-800">{{ $consultation->pln_power_va ? number_format((float) $consultation->pln_power_va, 0, ',', '.') . ' VA' : '-' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between gap-4 rounded-lg bg-white px-3 py-2 shadow-sm">
                                            <span class="text-slate-500">Tagihan Bulanan</span>
                                            <span class="shrink-0 font-bold text-slate-800">{{ $consultation->monthly_bill_rp ? 'Rp ' . number_format((float) $consultation->monthly_bill_rp, 0, ',', '.') : '-' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between gap-4 rounded-lg bg-white px-3 py-2 shadow-sm">
                                            <span class="text-slate-500">Target Penghematan</span>
                                            <span class="shrink-0 font-bold text-slate-800">{{ $consultation->target_savings_percent ? rtrim(rtrim(number_format((float) $consultation->target_savings_percent, 2, ',', '.'), '0'), ',') . '%' : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($consultation->installation_type === 'off_grid' && $consultation->items->isNotEmpty())
                                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <h3 class="font-bold text-slate-800">Daftar Alat</h3>
                                        <span class="text-xs font-semibold text-slate-500">{{ $consultation->items->count() }} item</span>
                                    </div>
                                    <div class="mt-3 max-h-64 space-y-2 overflow-y-auto pr-1">
                                        @foreach ($consultation->items as $item)
                                            <div class="rounded-lg bg-white p-3 text-sm shadow-sm">
                                                <div class="font-semibold text-slate-800">{{ $item->device_name }}</div>
                                                <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-500">
                                                    <div>Qty: <span class="font-semibold text-slate-700">{{ $item->quantity }}</span></div>
                                                    <div>Daya: <span class="font-semibold text-slate-700">{{ number_format((float) $item->power_watt, 0, ',', '.') }} W</span></div>
                                                    <div>Durasi: <span class="font-semibold text-slate-700">{{ rtrim(rtrim(number_format((float) $item->usage_hour_per_day, 2, ',', '.'), '0'), ',') }} jam/hari</span></div>
                                                    <div>Energi: <span class="font-semibold text-slate-700">{{ number_format((float) $item->daily_energy_wh, 2, ',', '.') }} Wh</span></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-6 text-slate-500">Hasil konsultasi akan muncul di sini setelah form diproses.</div>
                        @endif
                    </div>

                </div>
            </section>

            @if ($consultation && $consultation->recommendations->isNotEmpty())
                <section class="bg-white rounded-2xl shadow border border-slate-100 p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Rekomendasi Paket</h3>
                    <div class="space-y-4">
                        @foreach ($consultation->recommendations as $recommendation)
                            @php
                                $variant = $recommendation->productVariant;
                                $product = $variant->product ?? null;
                                $primaryImage = $product?->images->firstWhere('is_primary', true) ?? $product?->images->first();
                                $image = $primaryImage?->image_url;
                                if ($image && !str_starts_with($image, 'http')) {
                                    $image = asset('storage/' . $image);
                                }
                                $image = $image ?? 'https://placehold.co/800x500';
                                $whatsappMessage = rawurlencode("Halo, saya tertarik dengan {$recommendation->product_name_snapshot} yang tertera di website Sinalsal. Bisa bantu saya untuk konsultasi lebih lanjut mengenai paket ini, termasuk pemasangan dan estimasi biayanya?");
                            @endphp
                            <div class="mx-auto max-w-4xl rounded-2xl border {{ $recommendation->is_selected ? 'border-solar-300 bg-solar-50/50' : 'border-slate-100' }} overflow-hidden">
                                <div class="grid grid-cols-1 md:grid-cols-[170px_minmax(0,1fr)]">
                                    <div class="relative bg-slate-100">
                                        <img src="{{ $image }}" alt="{{ $recommendation->product_name_snapshot }}" class="h-48 w-full object-cover md:h-full md:min-h-[200px]">
                                        <div class="absolute left-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-solar-600 text-base font-bold text-white shadow-lg">
                                            {{ $recommendation->rank_order }}
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <div class="text-xs font-semibold uppercase tracking-wide text-solar-600">Ranking #{{ $recommendation->rank_order }} @if ($recommendation->is_selected)<span class="ml-2 rounded-full bg-solar-600 px-2 py-1 text-white">Terbaik</span>@endif</div>
                                                <h4 class="mt-1 text-base font-bold text-slate-800 md:text-lg">{{ $recommendation->product_name_snapshot }}</h4>
                                                <p class="text-sm text-slate-500 mt-1">{{ $recommendation->variant_info_snapshot }}</p>
                                            </div>
                                            @if ($consultation->installation_type !== 'off_grid')
                                                <div class="text-right">
                                                    <div class="text-sm text-slate-500">Penghematan</div>
                                                    <div class="text-xl font-bold text-solar-700 md:text-2xl">{{ $recommendation->estimated_savings_percent !== null ? rtrim(rtrim(number_format((float) $recommendation->estimated_savings_percent, 2, ',', '.'), '0'), ',') . '%' : '-' }}</div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mt-4 grid grid-cols-2 gap-2 text-sm lg:grid-cols-4">
                                            <div class="rounded-lg bg-slate-50 p-3"><div class="text-slate-500">Nominal kWp</div><div class="mt-1 font-semibold">{{ number_format((float) $recommendation->nominal_kwp_snapshot, 3, ',', '.') }}</div></div>
                                            <div class="rounded-lg bg-slate-50 p-3"><div class="text-slate-500">Inverter</div><div class="mt-1 font-semibold">{{ number_format((float) $recommendation->inverter_kw_snapshot, 3, ',', '.') }} kW</div></div>
                                            <div class="rounded-lg bg-slate-50 p-3"><div class="text-slate-500">Baterai</div><div class="mt-1 font-semibold">{{ $recommendation->battery_ah_snapshot ? number_format((float) $recommendation->battery_ah_snapshot, 2, ',', '.') . ' Ah' : '-' }}</div></div>
                                            <div class="rounded-lg bg-slate-50 p-3"><div class="text-slate-500">Luas Atap</div><div class="mt-1 font-semibold">{{ number_format((float) $recommendation->roof_area_m2_snapshot, 2, ',', '.') }} m2</div></div>
                                        </div>
                                        <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                                            <div>
                                                <div class="text-sm text-slate-500">Harga Paket</div>
                                                <div class="text-xl font-bold text-solar-700">Rp {{ number_format((float) $recommendation->price_snapshot, 0, ',', '.') }}</div>
                                                @if ($recommendation->estimated_savings_percent !== null)
                                                    <div class="text-sm text-slate-500 mt-1">Estimasi penghematan: {{ number_format((float) $recommendation->estimated_savings_percent, 2, ',', '.') }}%</div>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap gap-3">
                                                @if ($product)
                                                    <a href="{{ route('customer.product.show', $product->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-solar-200 text-solar-700 hover:bg-solar-50">
                                                        <i class="fa-solid fa-box-open"></i> Lihat Produk
                                                    </a>
                                                @endif
                                                <a href="https://wa.me/{{ $waNumber }}?text={{ $whatsappMessage }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold">
                                                    <i class="fa-brands fa-whatsapp"></i> Konsultasikan
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="bg-white rounded-2xl shadow border border-slate-100 p-6">
                <h2 class="text-2xl font-bold text-slate-800">Histori Consultant</h2>
                <p class="text-slate-500 mt-1 mb-4">Semua hasil konsultasi Anda akan tersimpan di sini.</p>
                @if ($histories->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-6 text-slate-500">Belum ada histori consultant.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="text-left text-slate-500 uppercase tracking-wide text-xs">
                                <tr>
                                    <th class="py-3 pr-4">Kode</th>
                                    <th class="py-3 pr-4">Tipe</th>
                                    <th class="py-3 pr-4">Kebutuhan</th>
                                    <th class="py-3 pr-4">Paket Terbaik</th>
                                    <th class="py-3 pr-4">Tanggal</th>
                                    <th class="py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($histories as $history)
                                    @php $best = $history->recommendations->sortBy('rank_order')->first(); @endphp
                                    <tr>
                                        <td class="py-4 pr-4 font-semibold">{{ $history->consultation_code }}</td>
                                        <td class="py-4 pr-4">{{ strtoupper(str_replace('_', '-', $history->installation_type)) }}</td>
                                        <td class="py-4 pr-4">{{ number_format((float) $history->required_kwp, 3, ',', '.') }} kWp</td>
                                        <td class="py-4 pr-4">{{ $best?->product_name_snapshot ?? 'Belum ada rekomendasi' }}</td>
                                        <td class="py-4 pr-4 text-slate-500">{{ $history->created_at->format('d M Y H:i') }}</td>
                                        <td class="py-4">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <a href="{{ route('customer.consultant.show', $history) }}" class="inline-flex items-center gap-2 rounded-lg border border-solar-200 px-4 py-2 text-solar-700 hover:bg-solar-50">
                                                    <i class="fa-solid fa-eye"></i> Lihat
                                                </a>
                                                <form method="POST" action="{{ route('customer.consultant.destroy', $history) }}" onsubmit="return confirm('Hapus histori consultant {{ $history->consultation_code }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-200 px-4 py-2 text-red-600 hover:bg-red-50">
                                                        <i class="fa-solid fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endguest
    </main>

    @auth
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const installationType = document.getElementById('installation_type');
                    const onGridFields = document.getElementById('on-grid-fields');
                    const offGridFields = document.getElementById('off-grid-fields');
                    const itemRows = document.getElementById('item-rows');

                    function toggleFields() {
                        const onGrid = installationType.value === 'on_grid';
                        onGridFields.style.display = onGrid ? 'block' : 'none';
                        offGridFields.style.display = onGrid ? 'none' : 'block';
                    }

                    function reindexRows() {
                        [...itemRows.querySelectorAll('.item-row')].forEach((row, index) => {
                            row.querySelectorAll('input').forEach((input) => {
                                input.name = input.name.replace(/items\[\d+\]/, `items[${index}]`);
                            });
                        });
                    }

                    document.getElementById('add-item')?.addEventListener('click', () => {
                        const index = itemRows.querySelectorAll('.item-row').length;
                        const row = document.createElement('div');
                        row.className = 'grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(180px,1fr)_88px_120px_120px_44px] item-row';
                        row.innerHTML = `
                            <input type="text" name="items[${index}][device_name]" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Nama alat">
                            <input type="number" min="1" step="1" name="items[${index}][quantity]" value="1" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Qty">
                            <input type="number" min="1" step="1" name="items[${index}][power_watt]" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Watt">
                            <input type="number" min="0.1" max="24" step="0.1" name="items[${index}][usage_hour_per_day]" class="min-w-0 w-full rounded-lg border-slate-200 focus:border-solar-500 focus:ring-solar-500" placeholder="Jam/hari">
                            <button type="button" class="remove-item flex h-11 w-full items-center justify-center rounded-lg border border-red-200 text-red-600 hover:bg-red-50 sm:col-span-2 lg:col-span-1 lg:w-11"><i class="fa-solid fa-trash"></i></button>
                        `;
                        itemRows.appendChild(row);
                    });

                    itemRows?.addEventListener('click', (event) => {
                        const button = event.target.closest('.remove-item');
                        if (!button) return;
                        const rows = itemRows.querySelectorAll('.item-row');
                        if (rows.length === 1) {
                            rows[0].querySelectorAll('input').forEach((input) => input.value = '');
                            rows[0].querySelector('input[name$="[quantity]"]').value = '1';
                            return;
                        }
                        button.closest('.item-row').remove();
                        reindexRows();
                    });

                    toggleFields();
                    installationType?.addEventListener('change', toggleFields);
                });
            </script>
        @endpush
    @endauth
</x-layout.customer>
