<footer class="bg-gray-50 border-t mt-12">
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <h4 class="font-bold text-gray-800 mb-3">Sinalsal</h4>
            <p class="text-sm text-gray-600">Solusi panel surya dan perangkat listrik terpercaya untuk kebutuhan rumah
                dan bisnis Anda.</p>
        </div>
        <div>
            <h5 class="font-semibold text-gray-800 mb-2">Navigasi</h5>
            <ul class="space-y-2 text-sm">
                <li><a class="hover:text-solar-600" href="/">Beranda</a></li>
                <li><a class="hover:text-solar-600" href="{{ route('customer.products.index') }}">Produk</a></li>
                <li><a class="hover:text-solar-600" href="{{ route('customer.consultant') }}">Hubungi Konsultan</a></li>
            </ul>
        </div>
        @php
            $settings = \App\Models\AppSetting::first();
            $supportEmail = $settings?->support_email ?? 'cv.sinalsal@gmail.com';
            $supportPhone = $settings?->support_phone ?? '+62 858-5624-1903';
            $storeAddress = $settings?->store_address ?? 'Jl. Wiguna Selatan XIV/88';
        @endphp
        <div>
            <h5 class="font-semibold text-gray-800 mb-2">Kontak</h5>
            <ul class="space-y-2 text-sm text-gray-600">
                <li>Email: {{ $supportEmail }}</li>
                <li>Telepon: {{ $supportPhone }}</li>
                <li>Alamat: {{ $storeAddress }}</li>
            </ul>
        </div>
        <div>
            <h5 class="font-semibold text-gray-800 mb-2">Ikuti Kami</h5>
            <div class="flex gap-3 text-gray-600">
                <a class="hover:text-solar-600" href="#"><i class="fa-brands fa-facebook"></i></a>
                <a class="hover:text-solar-600" href="#"><i class="fa-brands fa-instagram"></i></a>
                <a class="hover:text-solar-600" href="#"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
        </div>
    </div>
    <div class="border-t">
        <div class="max-w-7xl mx-auto px-4 py-4 text-center text-xs text-gray-500">© {{ date('Y') }} Sinalsal. All
            rights reserved.</div>
    </div>
</footer>
