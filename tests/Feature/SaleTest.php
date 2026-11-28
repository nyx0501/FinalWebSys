<?php

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

beforeEach(function () {
    $this->staff = User::factory()->create();
    $this->actingAs($this->staff);
    $this->product = Product::factory()->create(['name' => 'Rice 1kg', 'price' => 58.00, 'stock_quantity' => 10]);
});

test('recording a sale decreases stock and stores the total, seller and customer', function () {
    $customer = Customer::factory()->create();

    $this->post('/sales', ['product_id' => $this->product->id, 'customer_id' => $customer->id, 'quantity' => 3])
        ->assertRedirect(route('sales.index'))
        ->assertSessionHas('success');

    $sale = Sale::sole();
    expect($this->product->refresh()->stock_quantity)->toBe(7)
        ->and($sale->quantity)->toBe(3)
        ->and($sale->total_price)->toBe('174.00')
        ->and($sale->sold_by)->toBe($this->staff->id)
        ->and($sale->customer_id)->toBe($customer->id);
});

test('the customer is optional', function () {
    $this->post('/sales', ['product_id' => $this->product->id, 'customer_id' => '', 'quantity' => 1])
        ->assertRedirect(route('sales.index'));

    expect(Sale::sole()->customer_id)->toBeNull();
});

test('selling exactly the remaining stock is allowed', function () {
    $this->post('/sales', ['product_id' => $this->product->id, 'quantity' => 10])->assertRedirect(route('sales.index'));

    expect($this->product->refresh()->stock_quantity)->toBe(0);
});

test('a sale for more than the available stock is rejected with a clear message', function () {
    $this->from('/sales/create')
        ->post('/sales', ['product_id' => $this->product->id, 'quantity' => 11])
        ->assertRedirect('/sales/create')
        ->assertSessionHasErrors(['quantity' => 'Not enough stock for "Rice 1kg": you asked for 11, but only 10 units are available.']);

    expect($this->product->refresh()->stock_quantity)->toBe(10)->and(Sale::count())->toBe(0);
});

test('quantity must be a positive whole number', function (mixed $quantity) {
    $this->post('/sales', ['product_id' => $this->product->id, 'quantity' => $quantity])
        ->assertSessionHasErrors('quantity');

    expect($this->product->refresh()->stock_quantity)->toBe(10);
})->with([0, -2, 'abc', 1.5, '']);

test('the product is required, must exist, and archived products cannot be sold', function () {
    $this->post('/sales', ['quantity' => 1])->assertSessionHasErrors('product_id');
    $this->post('/sales', ['product_id' => 9999, 'quantity' => 1])->assertSessionHasErrors('product_id');

    $this->product->delete();
    $this->post('/sales', ['product_id' => $this->product->id, 'quantity' => 1])->assertSessionHasErrors('product_id');

    expect(Sale::count())->toBe(0);
});

test('an unknown customer is rejected', function () {
    $this->post('/sales', ['product_id' => $this->product->id, 'customer_id' => 9999, 'quantity' => 1])
        ->assertSessionHasErrors('customer_id');
});

test('the total is computed on the server, ignoring any submitted total', function () {
    $this->post('/sales', ['product_id' => $this->product->id, 'quantity' => 2, 'total_price' => 1])
        ->assertRedirect(route('sales.index'));

    expect(Sale::sole()->total_price)->toBe('116.00');
});

test('the sales history lists product, customer, staff, quantity, total and date', function () {
    $customer = Customer::factory()->create(['full_name' => 'Maria Santos']);
    $this->post('/sales', ['product_id' => $this->product->id, 'customer_id' => $customer->id, 'quantity' => 2]);

    $this->get('/sales')->assertOk()
        ->assertSeeInOrder(['Rice 1kg', 'Maria Santos', $this->staff->full_name, '2', '₱116.00'])
        ->assertSee(now()->format('M j, Y'));
});

test('the history still shows sales of an archived product and of a deleted customer', function () {
    $customer = Customer::factory()->create();
    $this->post('/sales', ['product_id' => $this->product->id, 'customer_id' => $customer->id, 'quantity' => 1]);

    $this->product->delete();
    $customer->delete();

    $this->get('/sales')->assertOk()->assertSee('Rice 1kg')->assertSee('archived');
});

test('the record-sale form hides archived products', function () {
    $archived = Product::factory()->create(['name' => 'Old Gadget']);
    $archived->delete();

    $this->get('/sales/create')->assertOk()->assertSee('Rice 1kg')->assertDontSee('Old Gadget');
});