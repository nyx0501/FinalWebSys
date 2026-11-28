@extends('layouts.app')

@section('title', 'Sales History')

@section('content')
    <div class="page-head">
        <h1>Sales History</h1>
        <a href="{{ route('sales.create') }}" class="btn">Record sale</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Sold by</th>
                    <th class="num">Qty</th>
                    <th class="num">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>{{ $sale->id }}</td>
                        <td>{{ $sale->created_at->format('M j, Y g:i A') }}</td>
                        <td>
                            {{ $sale->product->name }}
                            @if ($sale->product->trashed()) <span class="badge low">archived</span> @endif
                        </td>
                        <td>{{ $sale->customer?->full_name ?? '—' }}</td>
                        <td>{{ $sale->seller->full_name }}</td>
                        <td class="num">{{ $sale->quantity }}</td>
                        <td class="num">₱{{ number_format($sale->total_price, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">No sales recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $sales->links('pagination.pos') }}
@endsection