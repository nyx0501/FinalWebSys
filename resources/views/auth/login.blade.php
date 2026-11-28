@extends('layouts.app')

@section('title', 'Staff Login')

@section('content')
    <div class="card narrow">
        <h1>Staff Login</h1>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="form-row">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                       class="@error('username') invalid @enderror" autocomplete="username" autofocus required>
                @error('username') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="@error('password') invalid @enderror" autocomplete="current-password" required>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row checkbox">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember">Keep me signed in</label>
            </div>

            <button type="submit" class="btn">Log in</button>
        </form>
    </div>
@endsection