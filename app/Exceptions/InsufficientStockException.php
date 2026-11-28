<?php

namespace App\Exceptions;

use App\Models\Product;
use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(Product $product, int $requested)
    {
        parent::__construct(sprintf(
            'Not enough stock for "%s": you asked for %d, but only %d %s available.',
            $product->name,
            $requested,
            $product->stock_quantity,
            $product->stock_quantity === 1 ? 'unit is' : 'units are',
        ));
    }
}