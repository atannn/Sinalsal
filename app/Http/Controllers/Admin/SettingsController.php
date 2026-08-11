<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $settings = AppSetting::first();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'store_name' => ['sometimes', 'required', 'string', 'max:120'],
            'store_tagline' => ['sometimes', 'required', 'string', 'max:200'],
            'store_address' => ['sometimes', 'required', 'string', 'max:500'],
            'support_email' => ['sometimes', 'required', 'email', 'max:150'],
            'support_phone' => ['sometimes', 'required', 'string', 'max:50'],
            'operating_hours' => ['sometimes', 'required', 'string', 'max:100'],
            'shipping_cost' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        $settings = AppSetting::first() ?? new AppSetting();
        $settings->fill($data);
        $settings->save();

        return back()->with('status', 'settings-updated');
    }
}
