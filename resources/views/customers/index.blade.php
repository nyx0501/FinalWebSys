@extends('layouts.app')

@section('title', 'Customers')

@section('content')
    <div class="page-head">
        <h1>Customer Accounts</h1>
        <a href="{{ route('customers.create') }}" class="btn">Add customer</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?: '—' }}</td>
                        <td class="actions">
                            <a href="{{ route('customers.edit', $customer) }}" class="btn small secondary">Edit</a>
                            <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                  onsubmit="return confirm('Delete {{ e(addslashes($customer->full_name)) }}? Their past sales will be kept without a customer.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn small danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection