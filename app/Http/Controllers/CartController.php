<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItems;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $userCart = null;

        if (session()->has("user")) {
            $userId = session()->get("user")->id;

            $userCart = Cart::with(['cartItems.product'])
                ->where("user_id", $userId)
                ->first();
        }
        return view('cart.cart', ['cart' => $userCart]);
    }

    public function store(Request $request, $id)
    {
        $userId = session()->get("user")->id;

        $cart = Cart::firstOrCreate(['user_id' => $userId]);


        $cartItem = CartItems::where('cart_id', $cart->id)
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            CartItems::create([
                'cart_id' => $cart->id,
                'product_id' => $id,
                'quantity' => 1
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Proizvod je dodat u korpu!'
        ]);
    }

    public function delete($id)
    {
        $item = CartItems::find($id);

        if ($item) {
            $item->delete();
            return redirect()->back()->with('success', 'Stavka obrisana.');
        }
        return redirect()->back()->with('error', 'Stavka nije pronađena.');
    }

    public function update(Request $request)
    {
        $item = CartItems::where('product_id', $request->item_id)->first();

        if ($item) {
            $item->quantity = $request->quantity;
            $item->save();

            return response()->json([
                'success' => true,
                'message' => 'Količina uspešno izmenjena'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Stavka sa ID-jem ' . $request->item_id . ' nije pronađena.'
        ], 404);
    }
}
