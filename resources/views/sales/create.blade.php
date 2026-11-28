@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')
    <div class="card narrow">
        <h1>Record Sale</h1>

        <form method="POST" action="{{ route('sales.store') }}" novalidate>
            @csrf

            <div class="form-row">
                <label for="product_id">Product</label>
                <select id="product_id" name="product_id" class="@error('product_id') invalid @enderror" required>
                    <option value="">— Select a product —</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                                data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock_quantity }}"
                                @selected((string) old('product_id', $selectedProduct) === (string) $product->id)
                                @disabled($product->stock_quantity === 0)>
                            {{ $product->name }} — ₱{{ number_format($product->price, 2) }}
                            ({{ $product->stock_quantity === 0 ? 'out of stock' : $product->stock_quantity.' in stock' }})
                        </option>
                    @endforeach
                </select>
                @error('product_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <label for="customer_id">Customer <span class="muted">(optional)</span></label>
                <select id="customer_id" name="customer_id" class="@error('customer_id') invalid @enderror">
                    <option value="">Walk-in customer</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>
                            {{ $customer->full_name }}
                        </option>
                    @endforeach
                </select>
                @error('customer_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" step="1"
                       class="@error('quantity') invalid @enderror" required>
                @error('quantity') <div class="field-error">{{ $message }}</div> @enderror
                <div class="hint" id="total-hint"></div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Record sale</button>
                <a href="{{ route('sales.index') }}" class="btn secondary">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const product = document.getElementById('product_id');
            const quantity = document.getElementById('quantity');
            const hint = document.getElementById('total-hint');

            function update() {
                const option = product.options[product.selectedIndex];
                const price = parseFloat(option && option.dataset.price);
                const qty = parseInt(quantity.value, 10);
                hint.textContent = (price && qty > 0)
                    ? 'Total: ₱' + (price * qty).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                    : '';
            }

            product.addEventListener('change', update);
            quantity.addEventListener('input', update);
            update();
        })();
    </script>
@endsection