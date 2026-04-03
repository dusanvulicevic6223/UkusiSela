<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItems;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $user = session()->get('user');

        $cart = Cart::where('user_id', session()->get('user')->id)->with('cartItems')->first();

        if (!$cart || $cart->cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Vaša korpa je prazna.');
        }

        $totalPrice = 0;
        foreach ($cart->cartItems as $item) {
            $totalPrice += $item->product->price * $item->quantity;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'total'   => $totalPrice,
            'status'  => 'pending',
        ]);

        foreach ($cart->cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price
            ]);
        }

        $cart->cartItems()->delete();
        return redirect()->route('home')->with('success', 'Porudžbina je uspešno kreirana! Hvala na poverenju.');
    }
}
