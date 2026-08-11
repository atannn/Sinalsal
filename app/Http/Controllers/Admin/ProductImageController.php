<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'max:4096'],
            'is_primary' => ['nullable', 'boolean'],
        ]);
        // Jika ditandai sebagai utama, pastikan hanya satu gambar utama per produk
        if (!empty($data['is_primary'])) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        }
        $path = $request->file('image')->store('products', 'public');
        $new = ProductImage::create([
            'product_id' => $product->id,
            'image_url' => $path, // simpan path relatif di disk 'public'
            'is_primary' => (bool) ($data['is_primary'] ?? false),
        ]);
        // Tegaskan lagi status utama setelah insert
        if (!empty($data['is_primary'])) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            $new->update(['is_primary' => true]);
        }
        return back()->with('status', 'Gambar diunggah');
    }

    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);
        // Hapus file lokal jika bukan URL eksternal
        $imgPath = (string) $image->image_url;
        if (!filter_var($imgPath, FILTER_VALIDATE_URL) && $imgPath !== '') {
            Storage::disk('public')->delete($imgPath);
        }
        $image->delete();
        return back()->with('status', 'Gambar dihapus');
    }

    public function setPrimary(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);
        ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        return back()->with('status', 'Gambar utama disetel');
    }
}
