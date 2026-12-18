<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::withCount('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->own($order);
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function pay(Order $order)
    {
        $this->own($order);

        if (! $order->isPending()) {
            return redirect()->route('orders.show', $order);
        }

        $order->load('items.product');

        return view('orders.pay', compact('order'));
    }

    /**
     * DEMO: tombol ini mensimulasikan pembayaran berhasil.
     * Untuk produksi, ganti dengan payment gateway (mis. Midtrans/Xendit)
     * yang mengubah status lewat webhook/callback.
     */
    public function confirm(Order $order)
    {
        $this->own($order);

        $updated = Order::whereKey($order->id)
            ->where('status', Order::PENDING)
            ->update(['status' => Order::PAID, 'paid_at' => now()]);

        return redirect()->route('orders.show', $order)->with(
            $updated ? 'success' : 'error',
            $updated ? 'Payment received. Thank you for your order!' : 'This order can no longer be paid.'
        );
    }

    public function cancel(Order $order)
    {
        $this->own($order);

        $cancelled = DB::transaction(function () use ($order) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $locked || ! $locked->isPending()) {
                return false;
            }

            foreach ($locked->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $locked->update(['status' => Order::CANCELLED]);

            return true;
        });

        return redirect()->route('orders.show', $order)->with(
            $cancelled ? 'success' : 'error',
            $cancelled ? 'Order cancelled.' : 'This order can no longer be cancelled.'
        );
    }

    private function own(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 404);
    }
}
