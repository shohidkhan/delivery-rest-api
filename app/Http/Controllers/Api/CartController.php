<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    use ApiResponse;

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        $user = Auth::user();

        $cart = $user->cart()->firstOrCreate([]);

        $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            $cart->items()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return $this->success([], 'Product added to cart successfully', 200);
    }

    public function removeFromCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = Auth::user();

        $cart = $user->cart;

        if (!$cart) {
            return $this->error([], 'Cart not found', 404);
        }

        $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

        if (!$cartItem) {
            return $this->error([], 'Product not found in cart', 404);
        }

        $cartItem->delete();

        return $this->success([], 'Product removed from cart successfully', 200);
    }

    public function viewCart()
    {
        $user = Auth::user();

        $cart = $user->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return $this->success(['items' => []], 'Cart is empty', 200);
        }

        $items = $cart->items->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'photo' => $item->product->photo,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->quantity * $item->product->price,
            ];
        });

        $totalAmount = $items->sum('subtotal');

        return $this->success([
            'items' => $items,
            'total_amount' => $totalAmount
        ], 'Cart fetched successfully', 200);
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart) {
            return $this->error([], 'Cart not found', 404);
        }

        $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

        if (!$cartItem) {
            return $this->error([], 'Product not found in cart', 404);
        }

        if ($request->quantity == 0) {
            $cartItem->delete();
            return $this->success([], 'Product removed from cart', 200);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return $this->success([], 'Cart item quantity updated successfully', 200);
    }

}
