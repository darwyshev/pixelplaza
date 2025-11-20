<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Get order details via API
     */
    public function getOrderDetails($id)
    {
        try {
            $order = Order::with('product')->findOrFail($id);
            
            // Check if user is authorized to view this order
            if (auth()->check() && $order->product->user_id === auth()->id()) {
                return response()->json([
                    'success' => true,
                    'order' => $order
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }
    }
}
