<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $q = trim((string) $request->get('q', ''));
        $categoryId = $request->get('category');
        // Gunakan filled() agar input kosong tidak dianggap 0
        $min = $request->filled('min_price') ? (int) $request->query('min_price') : null;
        $max = $request->filled('max_price') ? (int) $request->query('max_price') : null;

        $query = Product::withoutGlobalScopes()->with(['variants', 'images', 'category'])
            ->when($q, fn($qq) => $qq->where(function ($w) use ($q) {
                $w->where('name', 'like', "%$q%")
                    ->orWhere('description', 'like', "%$q%");
            }))
            ->when($categoryId, fn($qq) => $qq->where('category_id', $categoryId))
            ->when($min !== null || $max !== null, function ($qq) use ($min, $max) {
                $qq->whereHas('variants', function ($v) use ($min, $max) {
                    if ($min !== null) $v->where('price', '>=', $min);
                    if ($max !== null) $v->where('price', '<=', $max);
                });
            })
            ->orderByDesc('id');

        // Home shows a small showcase of latest products (max 4)
        $products = $query->take(4)->get()->map(function ($p) {
            $minPrice = optional($p->variants)->min('price') ?? 0;
            $primary = $p->images->firstWhere('is_primary', true) ?? $p->images->first();
            $image = $primary?->image_url;
            if ($image && !str_starts_with($image, 'http')) {
                $image = asset('storage/' . $image);
            }
            return [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category?->name ?? '-',
                'min_price' => (int) $minPrice,
                'variants_count' => $p->variants->count(),
                'image' => $image,
            ];
        });

        return view('customer.home', compact('categories', 'products', 'q', 'categoryId', 'min', 'max'));
    }

    public function detail(int $id): View
    {
        $product = Product::with(['variants', 'images', 'category'])->findOrFail($id);
        $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
        $image = $primary?->image_url;
        if ($image && !str_starts_with($image, 'http')) {
            $image = asset('storage/' . $image);
        }

        return view('customer.detail', [
            'product' => $product,
            'primaryImage' => $image,
        ]);
    }

    public function products(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $q = trim((string) $request->get('q', ''));
        $categoryId = $request->get('category');
        // Gunakan filled() agar input kosong tidak dianggap 0
        $min = $request->filled('min_price') ? (int) $request->query('min_price') : null;
        $max = $request->filled('max_price') ? (int) $request->query('max_price') : null;

        $products = Product::withoutGlobalScopes()->with(['variants', 'images', 'category'])
            ->when($q, fn($qq) => $qq->where(function ($w) use ($q) {
                $w->where('name', 'like', "%$q%")
                    ->orWhere('description', 'like', "%$q%");
            }))
            ->when($categoryId, fn($qq) => $qq->where('category_id', $categoryId))
            ->when($min !== null || $max !== null, function ($qq) use ($min, $max) {
                $qq->whereHas('variants', function ($v) use ($min, $max) {
                    if ($min !== null) $v->where('price', '>=', $min);
                    if ($max !== null) $v->where('price', '<=', $max);
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('customer.products', compact('categories', 'products', 'q', 'categoryId', 'min', 'max'));
    }
}
