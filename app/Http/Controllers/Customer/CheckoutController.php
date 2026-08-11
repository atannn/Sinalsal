<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Order;
use App\Models\Payment;
use App\Models\CartItem;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use GuzzleHttp\Client;

class CheckoutController extends Controller
{
    private function isMidtransTestMode(): bool
    {
        return config('services.midtrans.test_mode') && app()->environment(['local', 'testing']);
    }

    private function defaultShippingCost(): int
    {
        $settings = AppSetting::first();
        $cost = (int) ($settings?->shipping_cost ?? 350000);
        return max(0, $cost);
    }

    public function createSnapToken(Request $request): JsonResponse
    {
        $user = Auth::user();
        $cart = CartItem::with(['variant.product'])
            ->where('user_id', $user->id)
            ->get();
        if ($cart->isEmpty()) {
            return response()->json(['message' => 'Keranjang kosong'], 422);
        }

        // Wajib ada alamat utama sebelum membuat Snap token
        $addr = \Illuminate\Support\Facades\DB::table('user_addresses')
            ->where('user_id', $user->id)
            ->where('is_primary', true)
            ->first();
        if (!$addr) {
            return response()->json(['message' => 'Alamat utama belum diatur. Silakan tambahkan di halaman Profil.'], 422);
        }

        $shippingCost = $this->defaultShippingCost();
        $gross = $cart->reduce(fn($c, $ci) => $c + ((int) $ci->variant->price * (int) $ci->qty), 0);
        $gross += $shippingCost;
        $orderId = 'ORD-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(5));

        $serverKey = config('services.midtrans.server_key');
        $isProd = config('services.midtrans.is_production');
        $baseUrl = $isProd ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';

        if ($this->isMidtransTestMode()) {
            return response()->json([
                'token' => null,
                'redirect_url' => null,
                'order_id' => $orderId,
                'client_key' => null,
                'is_production' => false,
                'test_mode' => true,
            ]);
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $gross,
            ],
            'customer_details' => [
                'first_name' => optional($user)->name ?? 'Customer',
                'email' => optional($user)->email ?? 'customer@example.com',
                // Info alamat (opsional untuk Midtrans; utama untuk konsistensi data)
                'billing_address' => [
                    'first_name' => $addr->recipient_name,
                    'address' => $addr->full_address,
                    'city' => $addr->city,
                    'postal_code' => $addr->postal_code,
                ],
            ],
            'item_details' => $cart->map(fn($ci) => [
                'id' => (string) $ci->variant->id,
                'price' => (int) $ci->variant->price,
                'quantity' => (int) $ci->qty,
                'name' => $ci->variant->product->name . ' ' . ($ci->variant->voltage ?? '') . '/' . ($ci->variant->wattage ?? ''),
            ])->all(),
        ];

        $client = new Client(['base_uri' => $baseUrl]);
        $resp = $client->post('/snap/v1/transactions', [
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
                'Content-Type' => 'application/json',
            ],
            'json' => $payload,
            'http_errors' => false,
        ]);

        $body = json_decode((string) $resp->getBody(), true) ?? [];
        if ($resp->getStatusCode() >= 300) {
            Log::error('Midtrans snap error', ['status' => $resp->getStatusCode(), 'body' => $body]);
            return response()->json(['message' => 'Gagal membuat transaksi', 'detail' => $body], 500);
        }

        return response()->json([
            'token' => $body['token'] ?? null,
            'redirect_url' => $body['redirect_url'] ?? null,
            'order_id' => $orderId,
            'client_key' => config('services.midtrans.client_key'),
            'is_production' => $isProd,
            'test_mode' => false,
        ]);
    }

    public function finalize(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => ['required', 'string'],
            'result' => ['required', 'array'],
        ]);

        $user = Auth::user();
        $cart = CartItem::with(['variant.product'])
            ->where('user_id', $user->id)
            ->get();
        if ($cart->isEmpty()) {
            return response()->json(['message' => 'Keranjang kosong'], 422);
        }
        $r = $request->result;
        $statusMap = [
            'settlement' => 'paid',
            'capture' => 'paid',
            'pending' => 'pending',
            'deny' => 'cancelled',
            'cancel' => 'cancelled',
            'expire' => 'cancelled',
        ];
        $status = $statusMap[$r['transaction_status'] ?? 'pending'] ?? 'pending';

        $total = $cart->reduce(fn($c, $ci) => $c + ((int) $ci->variant->price * (int) $ci->qty), 0);
        $shippingCost = $this->defaultShippingCost();
        $finalTotal = $total + $shippingCost;

        // Ambil alamat utama pengguna (bila ada) agar format sesuai dengan seeder
        $addr = \Illuminate\Support\Facades\DB::table('user_addresses')
            ->where('user_id', $user->id)
            ->where('is_primary', true)
            ->first();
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
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => $request->order_id,
            'total_price' => $total,
            'shipping_cost' => $shippingCost,
            'final_total_amount' => $finalTotal,
            'status' => $status,
            'snap_token' => $r['token'] ?? null,
            'shipping_address_json' => $shippingAddress,
        ]);

        foreach ($cart as $ci) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $ci->variant->id,
                'product_name' => $ci->variant->product->name,
                'variant_info' => trim(($ci->variant->voltage ?? '') . '/' . ($ci->variant->wattage ?? ''), '/'),
                'price' => (int) $ci->variant->price,
                'quantity' => (int) $ci->qty,
            ]);
        }

        Payment::create([
            'order_id' => $order->id,
            'midtrans_transaction_id' => $r['transaction_id'] ?? ($r['order_id'] ?? ''),
            'payment_type' => $r['payment_type'] ?? '-',
            'gross_amount' => $finalTotal,
            'transaction_status' => $r['transaction_status'] ?? '-',
            'fraud_status' => $r['fraud_status'] ?? null,
            'pdf_url' => $r['pdf_url'] ?? null,
            'payment_time' => $r['transaction_time'] ?? now(),
        ]);

        // Kosongkan keranjang setelah order dibuat
        CartItem::where('user_id', $user->id)->delete();

        return response()->json(['message' => 'Pesanan tersimpan', 'order_id' => $order->order_number]);
    }

    public function retrySnap(Order $order): JsonResponse
    {
        // Pastikan user pemilik pesanan
        if ($order->user_id !== Auth::id()) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $order->load('items');
        if ($order->items->isEmpty()) {
            return response()->json(['message' => 'Order tidak memiliki item'], 422);
        }

        $serverKey = config('services.midtrans.server_key');
        $isProd = config('services.midtrans.is_production');
        $baseUrl = $isProd ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';

        // Gunakan nomor order dengan suffix RETRY agar unik
        $orderId = ($order->order_number ?: ('ORD-' . $order->id)) . '-RETRY-' . now()->format('YmdHis');
        $gross = (int) $order->final_total_amount;

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $gross,
            ],
            'customer_details' => [
                'first_name' => optional($order->user)->name ?? 'Customer',
                'email' => optional($order->user)->email ?? 'customer@example.com',
            ],
            'item_details' => $order->items->map(function ($it) {
                return [
                    'id' => (string) $it->product_variant_id,
                    'price' => (int) $it->price,
                    'quantity' => (int) $it->quantity,
                    'name' => $it->product_name . ' ' . ($it->variant_info ?? ''),
                ];
            })->all(),
        ];

        $client = new Client(['base_uri' => $baseUrl]);
        $resp = $client->post('/snap/v1/transactions', [
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
                'Content-Type' => 'application/json',
            ],
            'json' => $payload,
            'http_errors' => false,
        ]);

        $body = json_decode((string) $resp->getBody(), true) ?? [];
        if ($resp->getStatusCode() >= 300) {
            Log::error('Midtrans retry snap error', ['status' => $resp->getStatusCode(), 'body' => $body]);
            return response()->json(['message' => 'Gagal membuat transaksi', 'detail' => $body], 500);
        }

        return response()->json([
            'token' => $body['token'] ?? null,
            'redirect_url' => $body['redirect_url'] ?? null,
            'order_id' => $orderId,
            'client_key' => config('services.midtrans.client_key'),
            'is_production' => $isProd,
        ]);
    }
}
