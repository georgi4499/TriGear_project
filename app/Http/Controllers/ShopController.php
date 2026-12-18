<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Filter kategori (?category=running) ditangani JS di main.js,
        // jadi server hanya memfilter pencarian (?q=...).
        $products = Product::with('category')
            ->when($request->query('q'), function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->get();

        return view('shop', compact('products'));
    }
}
