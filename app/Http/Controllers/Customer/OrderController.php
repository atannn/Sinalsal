<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status'); // all|pending|paid|cancelled|history
        $query = Order::with(['items.variant.product', 'payment'])
            ->where('user_id', Auth::id())
            ->orderByDesc('id');

        if ($status === 'pending') {
            $query->where('status', 'pending');
        } elseif ($status === 'paid') {
            $query->where('status', 'paid');
        } elseif ($status === 'cancelled') {
            $query->whereIn('status', ['cancelled', 'deny', 'expire']);
        } elseif ($status === 'history') {
            $query->whereIn('status', ['paid', 'cancelled', 'deny', 'expire']);
        }

        $orders = $query->paginate(10)->withQueryString();
        return view('customer.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 404);
        $order->load(['items.variant.product', 'payment']);
        return view('customer.orders.show', compact('order'));
    }
}
