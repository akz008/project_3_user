<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // getCartByUser() — dengan JOIN ke products
    public function index(Request $request) {
        $cart = Cart::with('product')
                    ->where('user_id', $request->user()->id)
                    ->get()
                    ->map(function($item) {
                        return [
                            'id'         => $item->id,
                            'user_id'    => $item->user_id,
                            'product_id' => $item->product_id,
                            'quantity'   => $item->quantity,
                            'selected'   => $item->selected,
                            'name'       => $item->product->name,
                            'price'      => $item->product->price,
                            'image_url'  => $item->product->image_url,
                            'unit'       => $item->product->unit,
                        ];
                    });
        return response()->json($cart);
    }

    // addToCart()
    public function store(Request $request) {
        $userId    = $request->user()->id;
        $productId = $request->product_id;
        $quantity  = $request->quantity ?? 1;

        $existing = Cart::where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();

        if ($existing) {
            $existing->update(['quantity' => $existing->quantity + $quantity]);
            return response()->json(['message' => 'Jumlah diperbarui', 'cart' => $existing]);
        }

        $cart = Cart::create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'quantity'   => $quantity,
            'selected'   => false,
        ]);
        return response()->json(['message' => 'Ditambahkan ke keranjang', 'cart' => $cart], 201);
    }

    // updateCartQuantity() & updateCartSelected()
    public function update(Request $request, $id) {
        $cart = Cart::find($id);
        if (!$cart) return response()->json(['message' => 'Item tidak ditemukan'], 404);

        if ($request->has('quantity')) {
            $cart->update(['quantity' => max(1, $request->quantity)]);
        }
        if ($request->has('selected')) {
            $cart->update(['selected' => $request->selected]);
        }
        return response()->json(['message' => 'Keranjang diperbarui', 'cart' => $cart]);
    }

    // deleteCartItem()
    public function destroy($id) {
        Cart::destroy($id);
        return response()->json(['message' => 'Item dihapus dari keranjang']);
    }

    // clearCart()
    public function clear(Request $request) {
        Cart::where('user_id', $request->user()->id)->delete();
        return response()->json(['message' => 'Keranjang dikosongkan']);
    }
}