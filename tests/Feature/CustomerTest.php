<?php

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

beforeEach(fn () => $this->actingAs(User::factory()->create()));

test('a customer can be created', function () {
    $this->post('/customers', ['full_name' => 'Ana Reyes', 'email' => 'ana@example.com', 'phone' => '0917-123-4567'])
        ->assertRedirect(route('customers.index'));

    expect(Customer::firstWhere('email', 'ana@example.com')->full_name)->toBe('Ana Reyes');
});

test('full name and a valid email are required', function () {
    $this->from('/customers/create')
        ->post('/customers', ['full_name' => '', 'email' => 'not-an-email', 'phone' => 'call me'])
        ->assertRedirect('/customers/create')
        ->assertSessionHasErrors(['full_name', 'email', 'phone'])
        ->assertSessionHasInput('email', 'not-an-email');
});

test('the edit form is pre-filled and updating saves changes', function () {
    $customer = Customer::factory()->create(['full_name' => 'Old Name']);

    $this->get("/customers/{$customer->id}/edit")->assertOk()->assertSee('Old Name');

    $this->put("/customers/{$customer->id}", ['full_name' => 'New Name', 'email' => 'new@example.com'])
        ->assertRedirect(route('customers.index'));

    expect($customer->refresh()->full_name)->toBe('New Name');
});

test('deleting a customer keeps their past sales without a customer', function () {
    $customer = Customer::factory()->create();
    $sale = Sale::create([
        'product_id' => Product::factory()->create()->id,
        'customer_id' => $customer->id,
        'sold_by' => User::factory()->create()->id,
        'quantity' => 1,
        'total_price' => 10,
    ]);

    $this->delete("/customers/{$customer->id}")->assertRedirect(route('customers.index'));

    $this->assertModelMissing($customer);
    expect($sale->refresh()->customer_id)->toBeNull();
});