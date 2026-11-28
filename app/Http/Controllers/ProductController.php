<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const IMAGE_DIR = 'products';

    public function __construct(private ImageService $images) {}

    public function index(Request $request)
    {
        $showArchived = $request->boolean('archived');

        $products = ($showArchived ? Product::onlyTrashed() : Product::query())
            ->orderBy('name')
            ->get();

        return view('products.index', compact('products', 'showArchived'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), self::IMAGE_DIR, 600);
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product added.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $newImage = $this->images->store($request->file('image'), self::IMAGE_DIR, 600);
            $this->images->delete($product->image, self::IMAGE_DIR);
            $data['image'] = $newImage;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product archived. It can no longer be sold.');
    }

    public function restore(Product $product): RedirectResponse
    {
        $product->restore();

        return redirect()->route('products.index')->with('success', 'Product restored.');
    }
}