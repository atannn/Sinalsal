<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrdersDemoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $makeOrder = function (
            string $email,
            string $orderNumber,
            string $status,
            float $shippingCost,
            ?array $item1 = null,
            ?array $item2 = null,
            ?array $item3 = null
        ) use ($now) {
            $user = DB::table('users')->where('email', $email)->first();
            if (!$user) return;

            $addr = DB::table('user_addresses')->where('user_id', $user->id)->where('is_primary', true)->first();
            $shippingAddress = $addr ? [
                'recipient_name' => $addr->recipient_name,
                'full_address' => $addr->full_address,
                'city' => $addr->city,
                'province' => $addr->province,
                'postal_code' => $addr->postal_code,
                'phone' => $addr->phone,
            ] : [
                'recipient_name' => $user->name,
                'full_address' => 'Alamat belum diisi',
                'city' => '—',
                'province' => '—',
                'postal_code' => '—',
                'phone' => '—',
            ];

            $resolve = function (?array $spec) {
                if (!$spec) return null;
                $variant = DB::table('product_variants')->where('sku', $spec['sku'])->first();
                if (!$variant) return null;
                $product = DB::table('products')->where('id', $variant->product_id)->first();
                return [
                    'variant' => $variant,
                    'product' => $product,
                    'qty' => (int)($spec['qty'] ?? 1),
                ];
            };

            $r1 = $resolve($item1);
            $r2 = $resolve($item2);
            $r3 = $resolve($item3);

            $total = 0.0;
            if ($r1) $total += (float)$r1['variant']->price * $r1['qty'];
            if ($r2) $total += (float)$r2['variant']->price * $r2['qty'];
            if ($r3) $total += (float)$r3['variant']->price * $r3['qty'];

            $final = $total + $shippingCost;

            DB::table('orders')->updateOrInsert(
                ['order_number' => $orderNumber],
                [
                    'user_id' => $user->id,
                    'total_price' => $total,
                    'shipping_cost' => $shippingCost,
                    'final_total_amount' => $final,
                    'status' => $status,
                    'snap_token' => null,
                    'shipping_address_json' => json_encode($shippingAddress),
                    'tracking_number' => $status === 'shipped' || $status === 'completed' ? ('TRK-' . Str::upper(Str::random(8))) : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $orderId = DB::table('orders')->where('order_number', $orderNumber)->value('id');
            if (!$orderId) return;

            // Clear old items if reseeding
            DB::table('order_items')->where('order_id', $orderId)->delete();

            $addItem = function ($resolved) use ($orderId, $now) {
                if (!$resolved) return;
                $v = $resolved['variant'];
                $p = $resolved['product'];
                $q = $resolved['qty'];
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_variant_id' => $v->id,
                    'product_name' => $p?->name ?? 'Produk',
                    'variant_info' => trim(($v->voltage ?: '') . ' ' . ($v->wattage ?: '')),
                    'price' => $v->price,
                    'quantity' => $q,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            };

            $addItem($r1);
            $addItem($r2);
            $addItem($r3);
        };

        // 20 pesanan demo (mix status) - gunakan format nomor order seperti controller: ORD-YYYYMMDD-HHMMSS-RANDOM
        $makeOrder('customer@cv-sinalsal.test', 'ORD-20251220-104517-5ZKIK', 'paid', 20000, ['sku' => 'SPX-12V-100WP', 'qty' => 2], ['sku' => 'ACC-PV-4MM-10M', 'qty' => 1]);
        $makeOrder('budi.santoso@example.com', 'ORD-20251220-104141-RQNSX', 'pending', 25000, ['sku' => 'INV-GT-3KW', 'qty' => 1]);
        $makeOrder('siti.rahma@example.com', 'ORD-20251220-104201-PLMNB', 'paid', 20000, ['sku' => 'SPE-12V-150WP', 'qty' => 1], ['sku' => 'ACC-MNT-4PAN', 'qty' => 1]);
        $makeOrder('andi.wijaya@example.com', 'ORD-20251220-104221-QWERT', 'processed', 20000, ['sku' => 'CTL-MPPT-60A', 'qty' => 1]);
        $makeOrder('dewi.lestari@example.com', 'ORD-20251220-104242-ZXCVB', 'paid', 30000, ['sku' => 'BAT-LFP-100AH', 'qty' => 1]);
        $makeOrder('rudi.hartono@example.com', 'ORD-20251220-104303-ASDFG', 'pending', 20000, ['sku' => 'SPF-12V-100W', 'qty' => 1]);
        $makeOrder('ani.pratiwi@example.com', 'ORD-20251220-104324-MNOPQ', 'shipped', 25000, ['sku' => 'SPE-12V-50WP', 'qty' => 2]);
        $makeOrder('fajar.maulana@example.com', 'ORD-20251220-104345-RSTUV', 'completed', 20000, ['sku' => 'INV-HY-5KW', 'qty' => 1], ['sku' => 'ACC-PV-6MM-10M', 'qty' => 2]);
        $makeOrder('lina.kurnia@example.com', 'ORD-20251220-104406-GHIJK', 'paid', 20000, ['sku' => 'SPX-24V-200WP', 'qty' => 1]);
        $makeOrder('agus.saputra@example.com', 'ORD-20251220-104427-ABCDE', 'cancelled', 0, ['sku' => 'ACC-MNT-4PAN', 'qty' => 1]);
        $makeOrder('rina.marlina@example.com', 'ORD-20251220-104448-LMNOP', 'paid', 20000, ['sku' => 'SPE-12V-150WP', 'qty' => 1]);
        $makeOrder('yoga.prabowo@example.com', 'ORD-20251220-104509-TUVWX', 'processed', 20000, ['sku' => 'BAT-LFP-200AH', 'qty' => 1]);
        $makeOrder('nia.kartika@example.com', 'ORD-20251220-104530-YZABC', 'pending', 15000, ['sku' => 'CTL-MPPT-60A', 'qty' => 1]);
        $makeOrder('hendra.gunawan@example.com', 'ORD-20251220-104551-DEFGH', 'paid', 20000, ['sku' => 'SPF-12V-100W', 'qty' => 1], ['sku' => 'ACC-PV-4MM-10M', 'qty' => 1]);
        $makeOrder('mega.sari@example.com', 'ORD-20251220-104612-IJKLM', 'completed', 25000, ['sku' => 'INV-GT-3KW', 'qty' => 1]);
        $makeOrder('dodi.firmansyah@example.com', 'ORD-20251220-104633-NOPQR', 'paid', 20000, ['sku' => 'SPX-12V-100WP', 'qty' => 1], ['sku' => 'ACC-PV-6MM-10M', 'qty' => 1]);
        $makeOrder('putri.ananda@example.com', 'ORD-20251220-104654-STUVA', 'shipped', 20000, ['sku' => 'SPE-12V-50WP', 'qty' => 3]);
        $makeOrder('rizky.ramadhan@example.com', 'ORD-20251220-104715-BCDEF', 'pending', 20000, ['sku' => 'BAT-LFP-100AH', 'qty' => 1]);
        $makeOrder('silvia.wulandari@example.com', 'ORD-20251220-104736-GHIJA', 'paid', 25000, ['sku' => 'SPX-24V-200WP', 'qty' => 1], ['sku' => 'ACC-MNT-4PAN', 'qty' => 1]);
        $makeOrder('bayu.setiawan@example.com', 'ORD-20251220-104757-KLMNO', 'processed', 20000, ['sku' => 'SPF-12V-100W', 'qty' => 2]);
    }
}
