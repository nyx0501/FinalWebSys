@extends('layouts.app')

@section('title', 'New Customer')

@section('content')
    <div class="card narrow">
        <h1>New Customer</h1>
        <form method="POST" action="{{ route('customers.store') }}" novalidate>
            @include('customers._form', ['customer' => null])
        </form>
    </div>
@endsection