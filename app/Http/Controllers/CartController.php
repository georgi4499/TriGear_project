<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::with('product.category')
            ->where('user_id', auth()->id())
            ->orderBy('id')
            ->get();

        $total = $items->sum(fn ($item) => $item->subtotal);

        return view('cart', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $item = CartItem::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ]);

        $newQty = ($item->exists ? $item->quantity : 0) + 1;

        if ($newQty > $product->stock) {
            $message = 'Sorry, not enough stock for ' . $product->name . '.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $item->quantity = $newQty;
        $item->save();

        $count = (int) CartItem::where('user_id', auth()->id())->sum('quantity');

        if ($request->expectsJson()) {
            return response()->json(['count' => $count, 'message' => $product->name . ' added to cart.']);
        }

        return back()->with('success', $product->name . ' added to cart.');
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max(1, $item->product->stock)],
        ]);

        $item->update(['quantity' => $data['quantity']]);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function destroy(CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 404);

        $item->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
