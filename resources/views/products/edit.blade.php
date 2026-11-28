@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="card narrow">
        <h1>Edit Product</h1>
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" novalidate>
            @method('PUT')
            @include('products._form', ['product' => $product])
        </form>
    </div>
@endsection