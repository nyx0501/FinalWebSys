<?php

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->create();
    $this->actingAs($this->admin);
});

test('a staff member is created with a hashed password and a resized avatar', function () {
    $this->post('/users', [
        'username' => 'newcashier', 'full_name' => 'New Cashier',
        'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
        'avatar' => UploadedFile::fake()->image('me.jpg', 900, 500),
    ])->assertRedirect(route('users.index'));

    $user = User::firstWhere('username', 'newcashier');
    expect($user->password)->not->toBe('secret-pass')
        ->and(Hash::check('secret-pass', $user->password))->toBeTrue()
        ->and($user->avatar)->toMatch('/^[0-9a-f-]{36}\.jpg$/');

    [$width, $height] = getimagesizefromstring(Storage::disk('public')->get('avatars/'.$user->avatar));
    expect([$width, $height])->toBe([200, 200]);
});

test('username must be unique and required fields are checked', function () {
    $this->post('/users', [
        'username' => $this->admin->username, 'full_name' => '',
        'password' => 'short', 'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['username', 'full_name', 'password']);
});

test('avatars must be a jpg or png no larger than 2 MB', function (UploadedFile $file) {
    $this->post('/users', [
        'username' => 'x1', 'full_name' => 'X', 'password' => 'password1', 'password_confirmation' => 'password1',
        'avatar' => $file,
    ])->assertSessionHasErrors('avatar');
})->with([
    'a gif' => fn () => UploadedFile::fake()->image('a.gif'),
    'a 3 MB jpg' => fn () => UploadedFile::fake()->image('a.jpg')->size(3000),
]);

test('the edit form is pre-filled and a blank password keeps the current one', function () {
    $user = User::factory()->create(['username' => 'keeper', 'password' => 'original-pass']);

    $this->get("/users/{$user->id}/edit")->assertOk()->assertSee('keeper');

    $this->put("/users/{$user->id}", ['username' => 'keeper', 'full_name' => 'Renamed'])
        ->assertRedirect(route('users.index'));

    $user->refresh();
    expect($user->full_name)->toBe('Renamed')->and(Hash::check('original-pass', $user->password))->toBeTrue();
});

test('a new password can be set on edit', function () {
    $user = User::factory()->create();

    $this->put("/users/{$user->id}", [
        'username' => $user->username, 'full_name' => $user->full_name,
        'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass',
    ])->assertRedirect(route('users.index'));

    expect(Hash::check('brand-new-pass', $user->refresh()->password))->toBeTrue();
});

test('a user can keep their own username when editing', function () {
    $this->put("/users/{$this->admin->id}", ['username' => $this->admin->username, 'full_name' => 'Me'])
        ->assertSessionDoesntHaveErrors();
});

test('staff can be deleted, but not yourself and not someone with recorded sales', function () {
    $other = User::factory()->create();
    $seller = User::factory()->create();
    Sale::create(['product_id' => Product::factory()->create()->id, 'sold_by' => $seller->id, 'quantity' => 1, 'total_price' => 5]);

    $this->delete("/users/{$this->admin->id}")->assertSessionHas('error');
    $this->delete("/users/{$seller->id}")->assertSessionHas('error');
    $this->assertModelExists($this->admin);
    $this->assertModelExists($seller);

    $this->delete("/users/{$other->id}")->assertRedirect(route('users.index'));
    $this->assertModelMissing($other);
});