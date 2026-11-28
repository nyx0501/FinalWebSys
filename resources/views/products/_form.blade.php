@php($product = $product ?? null)

@csrf

<div class="form-row">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product?->name) }}"
           class="@error('name') invalid @enderror" maxlength="100" required>
    @error('name') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="price">Price (₱)</label>
    <input type="number" id="price" name="price" value="{{ old('price', $product?->price) }}"
           class="@error('price') invalid @enderror" step="0.01" min="0" required>
    @error('price') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="stock_quantity">Stock quantity</label>
    <input type="number" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $product?->stock_quantity ?? 0) }}"
           class="@error('stock_quantity') invalid @enderror" step="1" min="0" required>
    @error('stock_quantity') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="image">Product image</label>
    @if ($product?->image)
        <div class="preview">
            <img src="{{ $product->image_url }}" alt="Current image of {{ $product->name }}">
            <span class="muted">Current image. Choose a new file to replace it.</span>
        </div>
    @endif
    <input type="file" id="image" name="image" accept="image/png,image/jpeg"
           class="@error('image') invalid @enderror">
    <div class="hint">JPG or PNG, up to 2 MB. It is cropped to a square and resized automatically.</div>
    @error('image') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn">Save product</button>
    <a href="{{ route('products.index') }}" class="btn secondary">Cancel</a>
</div>