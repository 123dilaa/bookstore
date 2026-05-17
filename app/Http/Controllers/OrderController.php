<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->is_admin) {
                abort(403, 'Unauthorized.');
            }
            return $next($request);
        })->only(['index', 'updateStatus']);
    }
    public function index()
    {
        $orders = Order::with('items.book','user')->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $data['status']]);

        return redirect('/admin/orders')->with('success', 'Status order diperbarui.');
    }

    public function userOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.book')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}
