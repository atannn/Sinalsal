<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $q = Order::with(['user'])
            ->withCount('items')
            ->orderByDesc('id');

        if ($s = $request->get('status')) {
            $q->where('status', $s);
        }
        if ($term = $request->get('q')) {
            $q->where(function ($w) use ($term) {
                $w->where('order_number', 'like', "%{$term}%")
                    ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$term}%"));
            });
        }

        $orders = $q->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.variant.product', 'payment']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,processed,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);
        $order->update($data);
        return back()->with('status', 'Pesanan diperbarui');
    }
}
