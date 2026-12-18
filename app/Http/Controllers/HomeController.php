<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::with('category')
            ->whereNotNull('featured_order')
            ->orderBy('featured_order')
            ->get();

        return view('index', compact('featured'));
    }
}
