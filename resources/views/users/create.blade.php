@extends('layouts.app')

@section('title', 'New Staff Member')

@section('content')
    <div class="card narrow">
        <h1>New Staff Member</h1>
        <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" novalidate>
            @include('users._form', ['user' => null])
        </form>
    </div>
@endsection