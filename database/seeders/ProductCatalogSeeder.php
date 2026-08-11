<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Helper
        $cat = fn(string $name) => DB::table('categories')->where('slug', Str::slug($name))->value('id');

        // 1) Panel Surya Monocrystalline Series X
        $productSlug = Str::slug('Panel Surya Monocrystalline Series X');
        DB::table('products')->updateOrInsert([
            'slug' => $productSlug,
        ], [
            'category_id' => $cat('Panel Surya'),
            'name' => 'Panel Surya Monocrystalline Series X',
            'description' => 'Panel surya monocrystalline efisiensi tinggi untuk sistem off-grid dan on-grid.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p1 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'SPX-12V-100WP'], [
            'product_id' => $p1,
            'voltage' => '12V',
            'wattage' => '100WP',
            'price' => 500000,
            'stock' => 50,
            'weight' => 8000,
            'dimensions' => '1000x500x35mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_variants')->updateOrInsert(['sku' => 'SPX-24V-200WP'], [
            'product_id' => $p1,
            'voltage' => '24V',
            'wattage' => '200WP',
            'price' => 900000,
            'stock' => 30,
            'weight' => 15000,
            'dimensions' => '1500x700x40mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p1, 'image_url' => 'https://picsum.photos/seed/solar-x/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 2) Panel Surya Polycrystalline Eco
        $productSlug = Str::slug('Panel Surya Polycrystalline Eco');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Panel Surya'),
            'name' => 'Panel Surya Polycrystalline Eco',
            'description' => 'Panel poly yang ekonomis dengan performa stabil untuk iklim tropis.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p2 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'SPE-12V-50WP'], [
            'product_id' => $p2,
            'voltage' => '12V',
            'wattage' => '50WP',
            'price' => 300000,
            'stock' => 60,
            'weight' => 5000,
            'dimensions' => '700x450x30mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_variants')->updateOrInsert(['sku' => 'SPE-12V-150WP'], [
            'product_id' => $p2,
            'voltage' => '12V',
            'wattage' => '150WP',
            'price' => 650000,
            'stock' => 40,
            'weight' => 11000,
            'dimensions' => '1200x600x35mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p2, 'image_url' => 'https://picsum.photos/seed/solar-eco/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 3) Inverter Grid-Tie Smart 3kW
        $productSlug = Str::slug('Inverter Grid-Tie Smart 3kW');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Inverter'),
            'name' => 'Inverter Grid-Tie Smart 3kW',
            'description' => 'Inverter on-grid dengan efisiensi 97% dan monitoring aplikasi.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p3 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'INV-GT-3KW'], [
            'product_id' => $p3,
            'voltage' => '220V',
            'wattage' => '3000W',
            'price' => 4500000,
            'stock' => 15,
            'weight' => 9000,
            'dimensions' => '450x300x120mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p3, 'image_url' => 'https://picsum.photos/seed/inverter-gt/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 4) Inverter Hybrid Pro 5kW
        $productSlug = Str::slug('Inverter Hybrid Pro 5kW');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Inverter'),
            'name' => 'Inverter Hybrid Pro 5kW',
            'description' => 'Inverter hybrid dengan dukungan baterai dan solar charge controller terintegrasi.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p4 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'INV-HY-5KW'], [
            'product_id' => $p4,
            'voltage' => '220V',
            'wattage' => '5000W',
            'price' => 8200000,
            'stock' => 10,
            'weight' => 12000,
            'dimensions' => '520x350x150mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p4, 'image_url' => 'https://picsum.photos/seed/inverter-hybrid/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 5) Baterai LiFePO4 100Ah
        $productSlug = Str::slug('Baterai LiFePO4 100Ah');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Baterai'),
            'name' => 'Baterai LiFePO4 100Ah',
            'description' => 'Baterai lithium iron phosphate umur panjang, aman dan stabil.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p5 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'BAT-LFP-100AH'], [
            'product_id' => $p5,
            'voltage' => '12V',
            'wattage' => '—',
            'price' => 6900000,
            'stock' => 20,
            'weight' => 11000,
            'dimensions' => '330x173x220mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p5, 'image_url' => 'https://picsum.photos/seed/battery-100/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 6) Baterai LiFePO4 200Ah
        $productSlug = Str::slug('Baterai LiFePO4 200Ah');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Baterai'),
            'name' => 'Baterai LiFePO4 200Ah',
            'description' => 'Kapasitas besar untuk sistem hybrid dan backup daya rumah.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p6 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'BAT-LFP-200AH'], [
            'product_id' => $p6,
            'voltage' => '12V',
            'wattage' => '—',
            'price' => 11900000,
            'stock' => 12,
            'weight' => 20000,
            'dimensions' => '520x239x218mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p6, 'image_url' => 'https://picsum.photos/seed/battery-200/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 7) MPPT Charge Controller 60A
        $productSlug = Str::slug('MPPT Charge Controller 60A');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Controller / Charger'),
            'name' => 'MPPT Charge Controller 60A',
            'description' => 'Controller MPPT efisiensi tinggi hingga 98% dengan layar LCD.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p7 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'CTL-MPPT-60A'], [
            'product_id' => $p7,
            'voltage' => '12/24/48V',
            'wattage' => '60A',
            'price' => 2500000,
            'stock' => 35,
            'weight' => 3500,
            'dimensions' => '280x180x90mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p7, 'image_url' => 'https://picsum.photos/seed/mppt-60a/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 8) Kabel PV 4mm & 6mm
        $productSlug = Str::slug('Kabel PV 4mm & 6mm');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Aksesori Solar'),
            'name' => 'Kabel PV 4mm & 6mm',
            'description' => 'Kabel standar PV tahan UV, cocok untuk instalasi atap.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p8 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'ACC-PV-4MM-10M'], [
            'product_id' => $p8,
            'voltage' => '-',
            'wattage' => '4mm 10m',
            'price' => 180000,
            'stock' => 100,
            'weight' => 1200,
            'dimensions' => '10m roll',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_variants')->updateOrInsert(['sku' => 'ACC-PV-6MM-10M'], [
            'product_id' => $p8,
            'voltage' => '-',
            'wattage' => '6mm 10m',
            'price' => 220000,
            'stock' => 80,
            'weight' => 1500,
            'dimensions' => '10m roll',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p8, 'image_url' => 'https://picsum.photos/seed/pv-cable/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 9) Bracket Mounting Kit Atap
        $productSlug = Str::slug('Bracket Mounting Kit Atap');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Aksesori Solar'),
            'name' => 'Bracket Mounting Kit Atap',
            'description' => 'Paket mounting stainless untuk 2-4 panel, tahan korosi.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p9 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'ACC-MNT-4PAN'], [
            'product_id' => $p9,
            'voltage' => '-',
            'wattage' => 'Set 4 panel',
            'price' => 750000,
            'stock' => 25,
            'weight' => 7000,
            'dimensions' => '—',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p9, 'image_url' => 'https://picsum.photos/seed/mount-kit/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);

        // 10) Panel Surya Flexible 100W
        $productSlug = Str::slug('Panel Surya Flexible 100W');
        DB::table('products')->updateOrInsert(['slug' => $productSlug], [
            'category_id' => $cat('Panel Surya'),
            'name' => 'Panel Surya Flexible 100W',
            'description' => 'Panel fleksibel ringan cocok untuk caravan dan kapal.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $p10 = DB::table('products')->where('slug', $productSlug)->value('id');
        DB::table('product_variants')->updateOrInsert(['sku' => 'SPF-12V-100W'], [
            'product_id' => $p10,
            'voltage' => '12V',
            'wattage' => '100W',
            'price' => 980000,
            'stock' => 18,
            'weight' => 2500,
            'dimensions' => '1060x540x3mm',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('product_images')->updateOrInsert(['product_id' => $p10, 'image_url' => 'https://picsum.photos/seed/flex-100/1200/800'], ['is_primary' => true, 'created_at' => $now, 'updated_at' => $now]);
    }
}
