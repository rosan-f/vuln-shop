<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * IDOR - Shows ANY order without ownership check.
     */
    public function show($id)
    {
        $order = Order::with(['user', 'product'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    /**
     * Business logic flaws:
     * - Accepts negative quantity (negative total)
     * - Coupon can be reused unlimited times
     * - No proper validation
     */
    public function store(Request $request)
    {
        $productId = $request->input('product_id');
        $qty = (int) $request->input('qty', 1);
        $couponCode = $request->input('coupon');

        $product = Product::findOrFail($productId);
        $total = $product->price * $qty; // Negative qty = negative total

        // Coupon - no check on 'used' count, can be reused
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon) {
                $total = $total * (1 - $coupon->discount / 100);
                // Increment used but never check it
                $coupon->increment('used');
            }
        }

        $userId = session('user.id', 1);

        $order = Order::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'qty' => $qty,
            'total' => $total,
            'status' => 'pending',
        ]);

        return redirect("/orders/{$order->id}")->with('success', 'Your order has been placed.');
    }
}
