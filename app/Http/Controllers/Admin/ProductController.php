<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = Product::with('category')
            ->withCount('variants');
        if ($search = $request->get('q')) {
            $q->where('name', 'like', "%{$search}%");
        }
        $products = $q->orderByDesc('id')->paginate(12)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->pluck('name', 'id');
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,inactive'],
            'product_type' => ['required', 'in:paket,non_paket'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $product = Product::create($data);
        return redirect()->route('admin.products.edit', $product)->with('status', 'Produk dibuat. Tambahkan varian & gambar.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->pluck('name', 'id');
        $product->load(['category', 'variants', 'images']);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,inactive'],
            'product_type' => ['required', 'in:paket,non_paket'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $product->update($data);
        return redirect()->route('admin.products.edit', $product)->with('status', 'Produk diperbarui');
    }                  

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $product->delete();
        } catch (QueryException) {
            return redirect()->route('admin.products.edit', $product)
                ->with('error', 'Produk tidak dapat dihapus karena masih terhubung ke data lain.');
        }

        return redirect()->route('admin.products.index')->with('status', 'Produk dihapus');
    }
}
