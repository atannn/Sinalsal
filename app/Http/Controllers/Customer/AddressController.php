<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'full_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $data['user_id'] = Auth::id();

        // If user has no primary address, mark this as primary
        $hasPrimary = UserAddress::where('user_id', Auth::id())->where('is_primary', true)->exists();
        $data['is_primary'] = !$hasPrimary;

        UserAddress::create($data);

        return back()->with('status', 'address-created');
    }

    public function makePrimary(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        UserAddress::where('user_id', Auth::id())->update(['is_primary' => false]);
        $address->is_primary = true;
        $address->save();

        return back()->with('status', 'address-primary-updated');
    }

    public function destroy(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();
        return back()->with('status', 'address-deleted');
    }
}
