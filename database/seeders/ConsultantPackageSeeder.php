<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConsultantPackageSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            'Paket On-Grid' => [
                'slug' => 'paket-on-grid',
                'description' => 'Paket PLTS on-grid untuk penghematan tagihan listrik rumah dan bisnis.',
            ],
            'Paket Off-Grid' => [
                'slug' => 'paket-off-grid',
                'description' => 'Paket PLTS off-grid untuk kebutuhan listrik mandiri dengan baterai.',
            ],
        ];

        foreach ($categories as $name => $data) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $data['slug']],
                [
                    'name' => $name,
                    'description' => $data['description'],
                    'image' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $cat = fn(string $slug) => DB::table('categories')->where('slug', $slug)->value('id');

        $packages = [
            [
                'category_slug' => 'paket-on-grid',
                'name' => 'Paket PLTS On-Grid 2,20 kWp',
                'sku' => 'POG220',
                'description' => 'Paket PLTS on-grid untuk rumah kecil dengan konsumsi listrik ringan hingga menengah. Cocok sebagai dasar rekomendasi consultant untuk target penghematan sekitar 25% sampai 40% tagihan listrik bulanan.',
                'image_url' => 'https://picsum.photos/seed/sinalsal-pog220/1200/800',
                'variant' => [
                    'voltage' => '220 VAC',
                    'wattage' => '2200 WP',
                    'installation_type' => 'on_grid',
                    'nominal_kwp' => 2.200,
                    'inverter_kw' => 2.000,
                    'battery_ah' => null,
                    'roof_area_m2' => 20.02,
                    'is_consultant_ready' => true,
                    'price' => 32500000,
                    'stock' => 8,
                    'weight' => 0,
                    'dimensions' => 'Paket instalasi atap 2,20 kWp',
                ],
            ],
            [
                'category_slug' => 'paket-on-grid',
                'name' => 'Paket PLTS On-Grid 4,55 kWp',
                'sku' => 'POG1',
                'description' => 'Paket PLTS on-grid kelas menengah untuk rumah besar, ruko, atau kantor kecil. Cocok sebagai rekomendasi consultant untuk target penghematan sekitar 45% sampai 70% dengan kebutuhan area atap yang cukup luas.',
                'image_url' => 'https://picsum.photos/seed/sinalsal-pog455/1200/800',
                'variant' => [
                    'voltage' => '220 VAC',
                    'wattage' => '4550 WP',
                    'installation_type' => 'on_grid',
                    'nominal_kwp' => 4.550,
                    'inverter_kw' => 5.000,
                    'battery_ah' => null,
                    'roof_area_m2' => 41.41,
                    'is_consultant_ready' => true,
                    'price' => 55000000,
                    'stock' => 6,
                    'weight' => 0,
                    'dimensions' => 'Paket instalasi atap 4,55 kWp',
                ],
            ],
            [
                'category_slug' => 'paket-on-grid',
                'name' => 'Paket PLTS On-Grid 6,60 kWp',
                'sku' => 'POG660',
                'description' => 'Paket PLTS on-grid kapasitas besar untuk rumah premium, ruko dua lantai, atau operasional bisnis ringan. Cocok sebagai bahan rekomendasi consultant untuk target penghematan tinggi dengan kebutuhan area atap yang lebih besar.',
                'image_url' => 'https://picsum.photos/seed/sinalsal-pog660/1200/800',
                'variant' => [
                    'voltage' => '220 VAC',
                    'wattage' => '6600 WP',
                    'installation_type' => 'on_grid',
                    'nominal_kwp' => 6.600,
                    'inverter_kw' => 6.000,
                    'battery_ah' => null,
                    'roof_area_m2' => 60.06,
                    'is_consultant_ready' => true,
                    'price' => 78000000,
                    'stock' => 5,
                    'weight' => 0,
                    'dimensions' => 'Paket instalasi atap 6,60 kWp',
                ],
            ],
            [
                'category_slug' => 'paket-off-grid',
                'name' => 'Paket PLTS Off-Grid 1,20 kWp',
                'sku' => 'POF120',
                'description' => 'Paket PLTS off-grid untuk beban dasar seperti lampu, kipas, televisi, router, dan perangkat elektronik ringan. Cocok untuk rumah kecil, pos jaga, atau area tanpa sambungan PLN stabil.',
                'image_url' => 'https://picsum.photos/seed/sinalsal-pof120/1200/800',
                'variant' => [
                    'voltage' => '220 VAC',
                    'wattage' => '1200 WP',
                    'installation_type' => 'off_grid',
                    'nominal_kwp' => 1.200,
                    'inverter_kw' => 1.500,
                    'battery_ah' => 200.00,
                    'roof_area_m2' => 10.92,
                    'is_consultant_ready' => true,
                    'price' => 26500000,
                    'stock' => 8,
                    'weight' => 0,
                    'dimensions' => 'Paket instalasi mandiri 1,20 kWp',
                ],
            ],
            [
                'category_slug' => 'paket-off-grid',
                'name' => 'Paket PLTS Off-Grid 2,40 kWp',
                'sku' => 'POF240',
                'description' => 'Paket PLTS off-grid untuk rumah tinggal dengan kebutuhan listrik harian menengah. Cocok untuk lampu, kulkas, pompa kecil, televisi, dan perangkat rumah tangga penting lainnya.',
                'image_url' => 'https://picsum.photos/seed/sinalsal-pof240/1200/800',
                'variant' => [
                    'voltage' => '220 VAC',
                    'wattage' => '2400 WP',
                    'installation_type' => 'off_grid',
                    'nominal_kwp' => 2.400,
                    'inverter_kw' => 3.000,
                    'battery_ah' => 400.00,
                    'roof_area_m2' => 21.84,
                    'is_consultant_ready' => true,
                    'price' => 43500000,
                    'stock' => 6,
                    'weight' => 0,
                    'dimensions' => 'Paket instalasi mandiri 2,40 kWp',
                ],
            ],
            [
                'category_slug' => 'paket-off-grid',
                'name' => 'Paket PLTS Off-Grid 3,60 kWp',
                'sku' => 'POF360',
                'description' => 'Paket PLTS off-grid untuk rumah besar atau usaha kecil di area minim jaringan listrik. Dirancang untuk kebutuhan beban yang lebih stabil dengan kapasitas baterai yang lebih besar.',
                'image_url' => 'https://picsum.photos/seed/sinalsal-pof360/1200/800',
                'variant' => [
                    'voltage' => '220 VAC',
                    'wattage' => '3600 WP',
                    'installation_type' => 'off_grid',
                    'nominal_kwp' => 3.600,
                    'inverter_kw' => 5.000,
                    'battery_ah' => 600.00,
                    'roof_area_m2' => 32.76,
                    'is_consultant_ready' => true,
                    'price' => 62000000,
                    'stock' => 5,
                    'weight' => 0,
                    'dimensions' => 'Paket instalasi mandiri 3,60 kWp',
                ],
            ],
            [
                'category_slug' => 'paket-off-grid',
                'name' => 'Paket PLTS Off-Grid 5,40 kWp',
                'sku' => 'POF540',
                'description' => 'Paket PLTS off-grid kapasitas besar untuk vila, tempat usaha, atau fasilitas operasional di area tanpa pasokan listrik PLN yang memadai. Cocok untuk beban harian besar dan kebutuhan backup lebih panjang.',
                'image_url' => 'https://picsum.photos/seed/sinalsal-pof540/1200/800',
                'variant' => [
                    'voltage' => '220 VAC',
                    'wattage' => '5400 WP',
                    'installation_type' => 'off_grid',
                    'nominal_kwp' => 5.400,
                    'inverter_kw' => 6.000,
                    'battery_ah' => 800.00,
                    'roof_area_m2' => 49.14,
                    'is_consultant_ready' => true,
                    'price' => 86500000,
                    'stock' => 4,
                    'weight' => 0,
                    'dimensions' => 'Paket instalasi mandiri 5,40 kWp',
                ],
            ],
        ];

        foreach ($packages as $package) {
            $slug = Str::slug($package['name']);

            DB::table('products')->updateOrInsert(
                ['slug' => $slug],
                [
                    'category_id' => $cat($package['category_slug']),
                    'name' => $package['name'],
                    'description' => $package['description'],
                    'is_active' => true,
                    'status' => 'active',
                    'product_type' => 'paket',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $productId = DB::table('products')->where('slug', $slug)->value('id');

            DB::table('product_variants')->updateOrInsert(
                ['sku' => $package['sku']],
                array_merge($package['variant'], [
                    'product_id' => $productId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            DB::table('product_images')->updateOrInsert(
                ['product_id' => $productId, 'image_url' => $package['image_url']],
                [
                    'is_primary' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
