@extends('layouts.app')

@section('title', 'Staff')

@section('content')
    <div class="page-head">
        <h1>User Accounts (Staff)</h1>
        <a href="{{ route('users.create') }}" class="btn">Add staff member</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Avatar</th>
                    <th>Full name</th>
                    <th>Username</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><img src="{{ $user->avatar_url }}" alt="Avatar of {{ $user->full_name }}" class="thumb round"></td>
                        <td>{{ $user->full_name }} @if ($user->is(auth()->user())) <span class="badge ok">You</span> @endif</td>
                        <td>{{ $user->username }}</td>
                        <td class="actions">
                            <a href="{{ route('users.edit', $user) }}" class="btn small secondary">Edit</a>
                            @unless ($user->is(auth()->user()))
                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                      onsubmit="return confirm('Delete {{ e(addslashes($user->full_name)) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn small danger">Delete</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">No staff accounts.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection