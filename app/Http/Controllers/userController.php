<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('daftarpenjuals', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        
        // Load relationships for better performance
        $user->load(['produk' => function($query) {
            $query->latest()->take(10); // Load latest 10 products
        }]);
        
        // Calculate seller metrics
        $totalProducts = $user->produk()->count();
        $totalOrders = Order::whereIn('product_id', $user->produk()->pluck('id'))->count();
        $totalPaidOrders = Order::whereIn('product_id', $user->produk()->pluck('id'))
            ->where('payment_status', 'paid')
            ->count();
        $totalRevenue = Order::whereIn('product_id', $user->produk()->pluck('id'))
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        
        // Get recent transactions
        $recentTransactions = Order::whereIn('product_id', $user->produk()->pluck('id'))
            ->latest()
            ->take(5)
            ->get();
        
        // Get all products with their metrics
        $products = $user->produk()->with(['orders' => function($query) {
            $query->where('payment_status', 'paid');
        }])->get();
        
        $data = compact('user', 'totalProducts', 'totalOrders', 'totalPaidOrders', 'totalRevenue', 'recentTransactions', 'products');
        
        return view('detailpenjual', $data);
    }


    
}
