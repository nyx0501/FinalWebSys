@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <div class="card narrow">
        <h1>Edit Customer</h1>
        <form method="POST" action="{{ route('customers.update', $customer) }}" novalidate>
            @method('PUT')
            @include('customers._form', ['customer' => $customer])
        </form>
    </div>
@endsection