<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create()
    {
        $items = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->orderBy('id')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $items->sum(fn ($item) => $item->subtotal);

        return view('checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:' . implode(',', array_keys(Order::PAYMENT_METHODS))],
        ]);

        $user = $request->user();

        $items = CartItem::where('user_id', $user->id)->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($items, $data, $user) {
            $total = 0;
            $lines = [];

            foreach ($items as $item) {
                // kunci baris produk supaya stok tidak balapan antar pembeli
                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                if (! $product || $product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Not enough stock for ' . ($product->name ?? 'a product') . '. Please update your cart.',
                    ]);
                }

                $total += $product->price * $item->quantity;
                $lines[] = [$product, $item->quantity];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'code' => 'TG-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                'total' => $total, // dihitung ulang dari harga di database, bukan dari browser
                'status' => Order::PENDING,
                'payment_method' => $data['payment_method'],
                'payment_reference' => $data['payment_method'] === 'bank_transfer'
                    ? '88' . random_int(1000000000, 9999999999)
                    : 'QR-' . strtoupper(Str::random(10)),
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
            ]);

            foreach ($lines as [$product, $qty]) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'image' => $product->image,
                    'price' => $product->price,
                    'quantity' => $qty,
                ]);

                $product->decrement('stock', $qty);
            }

            CartItem::where('user_id', $user->id)->delete();

            return $order;
        });

        return redirect()->route('orders.pay', $order)->with('success', 'Order created. Please complete your payment.');
    }
}
