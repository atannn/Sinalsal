<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $revenue = Order::whereIn('status', ['paid', 'processed', 'shipped', 'completed'])->sum('final_total_amount');
        $activeOrders = Order::whereIn('status', ['pending', 'paid', 'processed', 'shipped'])->count();
        $totalProducts = Product::count();
        $newCustomers = User::where('role', 'customer')->where('created_at', '>=', now()->startOfMonth())->count();

        $recentOrders = Order::with(['user'])->withCount('items')->latest()->limit(8)->get();

        return view('admin.dashboard.index', compact(
            'revenue',
            'activeOrders',
            'totalProducts',
            'newCustomers',
            'recentOrders'
        ));
    }
}
