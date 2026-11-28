@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @auth
        <h1>Welcome back, {{ auth()->user()->full_name }}</h1>

        <div class="stats">
            <div class="stat"><div class="value">{{ $stats['sales'] }}</div><div class="label">Sales recorded</div></div>
            <div class="stat"><div class="value">₱{{ number_format($stats['revenue'], 2) }}</div><div class="label">Total revenue</div></div>
            <div class="stat"><div class="value">{{ $stats['products'] }}</div><div class="label">Active products</div></div>
            <div class="stat"><div class="value">{{ $stats['customers'] }}</div><div class="label">Customers</div></div>
        </div>

        <p><a href="{{ route('sales.create') }}" class="btn">Record a sale</a></p>

        @if ($stats['lowStock']->isNotEmpty())
            <h2>Low stock</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Product</th><th class="num">In stock</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($stats['lowStock'] as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td class="num">
                                    @if ($product->stock_quantity === 0)
                                        <span class="badge out">Out of stock</span>
                                    @else
                                        <span class="badge low">{{ $product->stock_quantity }} left</span>
                                    @endif
                                </td>
                                <td class="actions"><a href="{{ route('products.edit', $product) }}" class="btn small secondary">Restock</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @else
        <div class="card">
            <h1>Welcome to Simple POS</h1>
            <p>A point-of-sale system for managing products, customers and staff, and for recording sales
               with automatic stock tracking.</p>
            <p>Staff members must <a href="{{ route('login') }}">log in</a> to use the system.
               You can also learn more on the <a href="{{ route('about') }}">About</a> page.</p>
        </div>
    @endauth
@endsection