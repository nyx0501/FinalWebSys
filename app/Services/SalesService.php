<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SalesService
{
    /**
     *
     *
     *
     *
     *
     * @throws InsufficientStockException
     */
    public function record(User $staff, int $productId, ?int $customerId, int $quantity): Sale
    {
        return DB::transaction(function () use ($staff, $productId, $customerId, $quantity) {
            $product = Product::lockForUpdate()->findOrFail($productId);

            if ($quantity > $product->stock_quantity) {
                throw new InsufficientStockException($product, $quantity);
            }

            $product->decrement('stock_quantity', $quantity);

            return Sale::create([
                'product_id' => $product->id,
                'customer_id' => $customerId,
                'sold_by' => $staff->id,
                'quantity' => $quantity,
                'total_price' => number_format((float) $product->price * $quantity, 2, '.', ''),
            ]);
        });
    }
}