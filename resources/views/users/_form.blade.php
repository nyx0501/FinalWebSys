@php($user = $user ?? null)

@csrf

<div class="form-row">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="{{ old('username', $user?->username) }}"
           class="@error('username') invalid @enderror" maxlength="50" autocomplete="off" required>
    @error('username') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="full_name">Full name</label>
    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $user?->full_name) }}"
           class="@error('full_name') invalid @enderror" maxlength="100" required>
    @error('full_name') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="password">Password @if ($user) <span class="muted">(leave blank to keep the current one)</span> @endif</label>
    <input type="password" id="password" name="password" class="@error('password') invalid @enderror"
           autocomplete="new-password" @required(! $user)>
    <div class="hint">At least 8 characters.</div>
    @error('password') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="password_confirmation">Confirm password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" @required(! $user)>
</div>

<div class="form-row">
    <label for="avatar">Profile picture</label>
    @if ($user?->avatar)
        <div class="preview">
            <img src="{{ $user->avatar_url }}" alt="Current avatar of {{ $user->full_name }}" style="border-radius:50%">
            <span class="muted">Current picture. Choose a new file to replace it.</span>
        </div>
    @endif
    <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg"
           class="@error('avatar') invalid @enderror">
    <div class="hint">JPG or PNG, up to 2 MB. It is cropped to a square thumbnail automatically.</div>
    @error('avatar') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn">Save staff member</button>
    <a href="{{ route('users.index') }}" class="btn secondary">Cancel</a>
</div>