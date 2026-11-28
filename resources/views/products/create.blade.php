@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <div class="card narrow">
        <h1>Add Product</h1>
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" novalidate>
            @include('products._form', ['product' => null])
        </form>
    </div>
@endsection