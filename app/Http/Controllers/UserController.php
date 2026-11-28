<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    private const AVATAR_DIR = 'avatars';

    public function __construct(private ImageService $images) {}

    public function index()
    {
        return view('users.index', [
            'users' => User::orderBy('full_name')->get(),
        ]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['username', 'full_name', 'password']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->images->store($request->file('avatar'), self::AVATAR_DIR, 200, 'avatar');
        }

        User::create($data);

        return redirect()->route('users.index')->with('success', 'Staff member added.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->safe()->only(['username', 'full_name']);

        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }

        if ($request->hasFile('avatar')) {
            $newAvatar = $this->images->store($request->file('avatar'), self::AVATAR_DIR, 200, 'avatar');
            $this->images->delete($user->avatar, self::AVATAR_DIR);
            $data['avatar'] = $newAvatar;
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Staff member updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'You cannot delete the account you are logged in with.');
        }

        if ($user->sales()->exists()) {
            return back()->with('error', "{$user->full_name} has recorded sales and cannot be deleted.");
        }

        $this->images->delete($user->avatar, self::AVATAR_DIR);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Staff member deleted.');
    }
}