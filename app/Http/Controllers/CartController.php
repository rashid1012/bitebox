<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {

        $userId = $request->user()->id;
        $dishId = $request->dish_id;

        $dish = Product::find($dishId);

        if ($dish == null) {
            return response()->json([
                'status' => false,
                'message' => 'Dish not found.',
                'data' => []
            ], 404);
        }

        $cart = Cart::where('user_id', $userId)->firstOrCreate();

        if ($cart) {

            $cartItem = CartItem::where(['product_id' => $dishId, 'cart_id' => $cart->id])->first();
            if ($cartItem) {
                $cartItem->qty = $cartItem->qty + 1;
                $cartItem->save();
            } else {
                $cartItem = new CartItem;
                $cartItem->product_id = $dishId;
                $cartItem->qty = 1;
                $cartItem->cart_id = $cart->id;
                $cartItem->save();
            }

        } else {
            $cartItem = new CartItem;
            $cartItem->product_id = $dishId;
            $cartItem->qty = 1;
            $cartItem->cart_id = $cart->id;
            $cartItem->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Dish added to cart successfully.',
            'data' => []
        ], 200);
    }

    public function fetchCartItems() {}

    public function updateCartItem() {}

    public function removeCartItem() {}
}
