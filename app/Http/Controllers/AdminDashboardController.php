<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Contact;
use App\Models\Order;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->is_admin) {
                abort(403, 'Unauthorized.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $stats = [
            'users' => User::count(),
            'books' => Book::count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status','pending')->count(),
            'contacts' => Contact::count(),
        ];

        $recentOrders = Order::with('user','items.book')->latest()->take(6)->get();
        $recentContacts = Contact::latest()->take(6)->get();

        return view('admin.dashboard', compact('stats','recentOrders','recentContacts'));
    }
}
