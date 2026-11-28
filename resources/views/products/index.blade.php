@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="page-head">
        <h1>{{ $showArchived ? 'Archived Products' : 'Products' }}</h1>
        <div>
            @if ($showArchived)
                <a href="{{ route('products.index') }}" class="btn secondary">Back to active products</a>
            @else
                <a href="{{ route('products.index', ['archived' => 1]) }}" class="btn secondary">View archived</a>
                <a href="{{ route('products.create') }}" class="btn">Add product</a>
            @endif
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th class="num">Price</th>
                    <th class="num">Stock</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><img src="{{ $product->image_url }}" alt="" class="thumb"></td>
                        <td>{{ $product->name }}</td>
                        <td class="num">₱{{ number_format($product->price, 2) }}</td>
                        <td class="num">
                            @if ($product->stock_quantity === 0)
                                <span class="badge out">Out of stock</span>
                            @elseif ($product->isLowStock())
                                <span class="badge low">{{ $product->stock_quantity }} left</span>
                            @else
                                {{ $product->stock_quantity }}
                            @endif
                        </td>
                        <td class="actions">
                            @if ($showArchived)
                                <form method="POST" action="{{ route('products.restore', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn small secondary">Restore</button>
                                </form>
                            @else
                                <a href="{{ route('sales.create', ['product' => $product->id]) }}" class="btn small secondary">Sell</a>
                                <a href="{{ route('products.edit', $product) }}" class="btn small secondary">Edit</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}"
                                      onsubmit="return confirm('Archive {{ e(addslashes($product->name)) }}? It can no longer be sold, but past sales are kept.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn small danger">Archive</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">{{ $showArchived ? 'No archived products.' : 'No products yet. Add your first one.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection