<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Consultation;
use App\Services\Consultant\ConsultantRecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultantController extends Controller
{
    public function __construct(
        private readonly ConsultantRecommendationService $consultantRecommendationService
    ) {
    }

    public function index(Request $request): View
    {
        $consultation = null;
        $histories = collect();

        if ($request->user()) {
            $histories = $request->user()
                ->consultations()
                ->with(['recommendations.productVariant.product.images'])
                ->latest()
                ->take(10)
                ->get();
        }

        return view('customer.consultant', [
            'consultation' => $consultation,
            'histories' => $histories,
            'supportPhone' => AppSetting::first()?->support_phone ?? '+62 858-5624-1903',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'installation_type' => ['required', 'in:on_grid,off_grid'],
            'placement_type' => ['required', 'in:atap,lahan'],
            'available_area_m2' => ['nullable', 'numeric', 'gt:0'],
            'pln_power_va' => ['nullable', 'integer', 'gt:0'],
            'monthly_bill_rp' => ['nullable', 'numeric', 'gt:0'],
            'target_savings_percent' => ['nullable', 'numeric', 'gt:0', 'lte:100'],
            'items' => ['nullable', 'array'],
            'items.*.device_name' => ['nullable', 'string', 'max:150'],
            'items.*.quantity' => ['nullable', 'integer', 'gt:0'],
            'items.*.power_watt' => ['nullable', 'integer', 'gt:0'],
            'items.*.usage_hour_per_day' => ['nullable', 'numeric', 'gt:0', 'lte:24'],
        ]);

        if ($data['installation_type'] === 'on_grid') {
            $request->validate([
                'pln_power_va' => ['required', 'integer', 'gt:0'],
                'monthly_bill_rp' => ['required', 'numeric', 'gt:0'],
                'target_savings_percent' => ['required', 'numeric', 'gt:0', 'lte:100'],
            ]);
        }

        $data['items'] = $this->normalizeItems($request->input('items', []));

        if ($data['installation_type'] === 'off_grid' && empty($data['items'])) {
            return back()
                ->withErrors(['items' => 'Tambahkan minimal satu alat untuk konsultasi off-grid.'])
                ->withInput();
        }

        $consultation = $this->consultantRecommendationService
            ->createConsultation($request->user(), $data);

        return redirect()
            ->route('customer.consultant.show', $consultation)
            ->with('status', 'Hasil konsultasi berhasil dibuat.');
    }

    public function show(Request $request, Consultation $consultation): View
    {
        abort_unless(
            $request->user()->id === $consultation->user_id || $request->user()->role === 'admin',
            403
        );

        $consultation->load([
            'items',
            'recommendations.productVariant.product.images',
        ]);

        $histories = $request->user()
            ->consultations()
            ->with(['recommendations.productVariant.product.images'])
            ->latest()
            ->take(10)
            ->get();

        return view('customer.consultant', [
            'consultation' => $consultation,
            'histories' => $histories,
            'supportPhone' => AppSetting::first()?->support_phone ?? '+62 858-5624-1903',
        ]);
    }

    public function destroy(Request $request, Consultation $consultation): RedirectResponse
    {
        abort_unless(
            $request->user()->id === $consultation->user_id || $request->user()->role === 'admin',
            403
        );

        $consultation->delete();

        return redirect()
            ->route('customer.consultant')
            ->with('status', 'Hasil consultant berhasil dihapus.');
    }

    private function normalizeItems(array $items): array
    {
        return collect($items)
            ->map(function ($item) {
                return [
                    'device_name' => trim((string) ($item['device_name'] ?? '')),
                    'quantity' => (int) ($item['quantity'] ?? 0),
                    'power_watt' => (int) ($item['power_watt'] ?? 0),
                    'usage_hour_per_day' => (float) ($item['usage_hour_per_day'] ?? 0),
                ];
            })
            ->filter(function ($item) {
                return $item['device_name'] !== ''
                    && $item['quantity'] > 0
                    && $item['power_watt'] > 0
                    && $item['usage_hour_per_day'] > 0;
            })
            ->values()
            ->all();
    }
}
