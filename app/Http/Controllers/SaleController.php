<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\SaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SalesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(private SalesService $sales) {}

    public function index()
    {
        $sales = Sale::with(['product', 'customer', 'seller'])
            ->latest()
            ->latest('id')
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(Request $request)
    {
        return view('sales.create', [
            'products' => Product::orderBy('name')->get(),
            'customers' => Customer::orderBy('full_name')->get(),
            'selectedProduct' => $request->integer('product') ?: null,
        ]);
    }

    public function store(SaleRequest $request): RedirectResponse
    {
        try {
            $sale = $this->sales->record(
                $request->user(),
                $request->integer('product_id'),
                $request->filled('customer_id') ? $request->integer('customer_id') : null,
                $request->integer('quantity'),
            );
        } catch (InsufficientStockException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('sales.index')->with(
            'success',
            sprintf('Sale #%d recorded: %d × %s for ₱%s.', $sale->id, $sale->quantity, $sale->product->name, number_format($sale->total_price, 2)),
        );
    }
}