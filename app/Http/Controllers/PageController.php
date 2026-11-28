<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;

class PageController extends Controller
{
    public function home()
    {
        $stats = auth()->check() ? [
            'products' => Product::count(),
            'customers' => Customer::count(),
            'sales' => Sale::count(),
            'revenue' => Sale::sum('total_price'),
            'lowStock' => Product::where('stock_quantity', '<=', Product::LOW_STOCK_THRESHOLD)
                ->orderBy('stock_quantity')
                ->get(),
        ] : null;

        return view('home', compact('stats'));
    }

    public function about()
    {
        return view('about');
    }
}
