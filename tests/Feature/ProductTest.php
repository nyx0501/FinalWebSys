<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

test('the product list shows products', function () {
    Product::factory()->create(['name' => 'Green Tea']);

    $this->get('/products')->assertOk()->assertSee('Green Tea');
});

test('a product can be created with an image that is resized and stored by filename', function () {
    $this->post('/products', [
        'name' => 'Mug',
        'price' => '149.50',
        'stock_quantity' => 12,
        'image' => UploadedFile::fake()->image('mug.png', 1200, 800),
    ])->assertRedirect(route('products.index'));

    $product = Product::firstWhere('name', 'Mug');
    expect($product->stock_quantity)->toBe(12)
        ->and($product->image)->toMatch('/^[0-9a-f-]{36}\.png$/');   // filename only, no directory

    Storage::disk('public')->assertExists('products/'.$product->image);

    [$width, $height] = getimagesizefromstring(Storage::disk('public')->get('products/'.$product->image));
    expect([$width, $height])->toBe([600, 600]);
});

test('invalid product input is rejected and the old input is kept', function () {
    $this->from('/products/create')
        ->post('/products', ['name' => '', 'price' => '-5', 'stock_quantity' => 'abc'])
        ->assertRedirect('/products/create')
        ->assertSessionHasErrors(['name', 'price', 'stock_quantity'])
        ->assertSessionHasInput('price', '-5');

    expect(Product::count())->toBe(0);
});

test('image uploads are restricted by type and size', function (UploadedFile $file) {
    $this->post('/products', ['name' => 'Mug', 'price' => 1, 'stock_quantity' => 1, 'image' => $file])
        ->assertSessionHasErrors('image');

    expect(Product::count())->toBe(0);
})->with([
    'a gif' => fn () => UploadedFile::fake()->image('a.gif'),
    'a pdf' => fn () => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
    'a php file renamed to png' => fn () => UploadedFile::fake()->createWithContent('shell.png', '<?php echo 1;'),
    'a 3 MB png' => fn () => UploadedFile::fake()->image('big.png')->size(3000),
]);

test('editing a product replaces its image and deletes the old file', function () {
    $this->post('/products', ['name' => 'Mug', 'price' => 1, 'stock_quantity' => 1,
        'image' => UploadedFile::fake()->image('one.jpg', 300, 300)]);
    $product = Product::first();
    $old = $product->image;

    $this->put("/products/{$product->id}", ['name' => 'Big Mug', 'price' => 2, 'stock_quantity' => 3,
        'image' => UploadedFile::fake()->image('two.jpg', 300, 300)])
        ->assertRedirect(route('products.index'));

    $product->refresh();
    expect($product->name)->toBe('Big Mug')->and($product->image)->not->toBe($old);
    Storage::disk('public')->assertMissing('products/'.$old);
    Storage::disk('public')->assertExists('products/'.$product->image);
});

test('deleting archives a product, keeps its sales, and it can be restored', function () {
    $product = Product::factory()->create();

    $this->delete("/products/{$product->id}")->assertRedirect(route('products.index'));
    $this->assertSoftDeleted($product);

    $this->get('/products')->assertDontSee($product->name);
    $this->get('/products?archived=1')->assertSee($product->name);

    $this->patch("/products/{$product->id}/restore")->assertRedirect(route('products.index'));
    expect(Product::find($product->id))->not->toBeNull();
});