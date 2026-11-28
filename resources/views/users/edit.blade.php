@extends('layouts.app')

@section('title', 'Edit Staff Member')

@section('content')
    <div class="card narrow">
        <h1>Edit Staff Member</h1>
        <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data" novalidate>
            @method('PUT')
            @include('users._form', ['user' => $user])
        </form>
    </div>
@endsection