<?php

use App\Models\User;

test('public pages are open to guests', function () {
    $this->get('/')->assertOk();
    $this->get('/about')->assertOk();
    $this->get('/login')->assertOk();
});

test('every management page redirects guests to the login page', function (string $uri) {
    $this->get($uri)->assertRedirect(route('login'));
})->with([
    '/products', '/products/create', '/customers', '/customers/create',
    '/users', '/users/create', '/sales', '/sales/create',
]);

test('guests cannot submit management forms', function () {
    $this->post('/products', ['name' => 'X', 'price' => 1, 'stock_quantity' => 1])->assertRedirect(route('login'));
    $this->post('/sales', ['product_id' => 1, 'quantity' => 1])->assertRedirect(route('login'));
    $this->delete('/users/1')->assertRedirect(route('login'));
});

test('staff can log in with a username and password', function () {
    $user = User::factory()->create(['username' => 'cashier1']);

    $this->post('/login', ['username' => 'cashier1', 'password' => 'password'])
        ->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);
});

test('a wrong password is rejected', function () {
    User::factory()->create(['username' => 'cashier1']);

    $this->from('/login')
        ->post('/login', ['username' => 'cashier1', 'password' => 'wrong'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

test('staff can log out', function () {
    $this->actingAs(User::factory()->create())
        ->post('/logout')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('a logged-in user is sent away from the login page', function () {
    $this->actingAs(User::factory()->create())->get('/login')->assertRedirect();
});