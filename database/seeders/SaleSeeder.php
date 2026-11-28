<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\SalesService;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(SalesService $sales): void
    {
        if (Sale::exists()) {
            return;
        }

        $staff = User::all();
        $customers = Customer::all();
        $products = Product::all();

        $plan = [
            ['Bottled Water 500ml', 0, 6],
            ['Cup Noodles Spicy Beef', 1, 4],
            ['Jasmine Rice 1kg', null, 2],
            ['Instant Coffee 3-in-1 (10 sachets)', 2, 3],
            ['Canned Sardines in Tomato Sauce', null, 5],
            ['Cooking Oil 1L', 3, 1],
            ['Notebook, 80 leaves', 4, 2],
        ];

        foreach ($plan as $i => [$name, $customerIndex, $quantity]) {
            $sales->record(
                $staff[$i % $staff->count()],
                $products->firstWhere('name', $name)->id,
                $customerIndex === null ? null : $customers[$customerIndex]->id,
                $quantity,
            );
        }
    }
}