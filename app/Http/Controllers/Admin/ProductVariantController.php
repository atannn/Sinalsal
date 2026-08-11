<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    private function validatedVariantData(Request $request, Product $product): array
    {
        $rules = [
            'sku' => ['required', 'string', 'max:50'],
            'voltage' => ['required', 'string', 'max:20'],
            'wattage' => ['required', 'string', 'max:20'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ];

        if ($product->product_type === 'paket') {
            $rules = array_merge($rules, [
                'installation_type' => ['required', 'in:on_grid,off_grid'],
                'nominal_kwp' => ['required', 'numeric', 'gt:0'],
                'inverter_kw' => ['required', 'numeric', 'gt:0'],
                'battery_ah' => ['nullable', 'numeric', 'min:0'],
                'roof_area_m2' => ['required', 'numeric', 'gt:0'],
                'is_consultant_ready' => ['nullable', 'boolean'],
            ]);
        }

        $data = $request->validate($rules);

        if ($product->product_type !== 'paket') {
            $data['installation_type'] = null;
            $data['nominal_kwp'] = null;
            $data['inverter_kw'] = null;
            $data['battery_ah'] = null;
            $data['roof_area_m2'] = null;
            $data['is_consultant_ready'] = false;
            return $data;
        }

        if (($data['installation_type'] ?? null) === 'off_grid') {
            $request->validate([
                'battery_ah' => ['required', 'numeric', 'gt:0'],
            ]);
            $data['battery_ah'] = $request->input('battery_ah');
        } else {
            $data['battery_ah'] = null;
        }

        $data['is_consultant_ready'] = $request->boolean('is_consultant_ready');

        return $data;
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedVariantData($request, $product);
        $data['product_id'] = $product->id;
        ProductVariant::create($data);
        return back()->with('status', 'Varian ditambahkan');
    }

    public function update(Request $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_if($variant->product_id !== $product->id, 404);
        $data = $this->validatedVariantData($request, $product);
        $variant->update($data);
        return back()->with('status', 'Varian diperbarui');
    }

    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_if($variant->product_id !== $product->id, 404);

        try {
            $variant->delete();
        } catch (QueryException) {
            return back()->with('error', 'Varian tidak dapat dihapus karena masih terhubung ke data lain.');
        }

        return back()->with('status', 'Varian dihapus');
    }
}
