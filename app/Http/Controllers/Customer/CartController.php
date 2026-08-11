<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function items(): JsonResponse
    {
        $user = Auth::user();
        $items = CartItem::with(['variant.product.images'])
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($ci) {
                $v = $ci->variant;
                $p = $v->product;
                $primaryImage = optional($p->images->firstWhere('is_primary', true) ?? $p->images->first())->image_url ?? null;
                return [
                    'variant_id' => $v->id,
                    'name' => $p->name,
                    'price' => (int) $v->price,
                    'quantity' => (int) $ci->qty,
                    'variant_info' => trim(($v->voltage ?? '') . '/' . ($v->wattage ?? ''), '/'),
                    'image' => $primaryImage ? (str_starts_with($primaryImage, 'http') ? $primaryImage : asset('storage/' . $primaryImage)) : null,
                ];
            });

        return response()->json(['items' => $items]);
    }

    public function sync(Request $request): JsonResponse
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*.variant_id' => ['required', 'integer', 'min:1'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);
        $user = Auth::user();
        $variantIds = collect($request->items)->pluck('variant_id')->all();

        // Remove items not in payload
        CartItem::where('user_id', $user->id)
            ->whereNotIn('product_variant_id', $variantIds)
            ->delete();

        foreach ($request->items as $it) {
            CartItem::updateOrCreate(
                ['user_id' => $user->id, 'product_variant_id' => $it['variant_id']],
                ['qty' => $it['quantity']]
            );
        }
        return response()->json(['message' => 'Cart synced']);
    }

    public function clear(): JsonResponse
    {
        $user = Auth::user();
        CartItem::where('user_id', $user->id)->delete();
        return response()->json(['message' => 'Cart cleared']);
    }

    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
        $user = Auth::user();
        $item = CartItem::firstOrNew(['user_id' => $user->id, 'product_variant_id' => $data['variant_id']]);
        $item->qty = (int) ($item->exists ? ((int)$item->qty + (int)$data['quantity']) : (int)$data['quantity']);
        $item->save();
        return response()->json(['message' => 'Added', 'quantity' => (int) $item->qty]);
    }

    public function update(Request $request, int $variant): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
        $user = Auth::user();
        CartItem::where(['user_id' => $user->id, 'product_variant_id' => $variant])
            ->update(['qty' => $data['quantity']]);
        return response()->json(['message' => 'Updated']);
    }

    public function remove(int $variant): JsonResponse
    {
        $user = Auth::user();
        CartItem::where(['user_id' => $user->id, 'product_variant_id' => $variant])->delete();
        return response()->json(['message' => 'Removed']);
    }
}
