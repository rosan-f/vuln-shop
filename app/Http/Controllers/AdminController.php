<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    /**
     * Admin dashboard - NO auth middleware.
     * Accessible by anyone.
     */
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'revenue' => Order::where('status', 'completed')->sum('total'),
        ];
        $recentOrders = Order::with(['user', 'product'])->latest()->limit(10)->get();

        return view('admin.index', compact('stats', 'recentOrders'));
    }

    /**
     * List all users with password hashes visible - NO auth.
     */
    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    /**
     * Delete any user - NO auth.
     */
    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'The user has been deleted.');
    }
}
