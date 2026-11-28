@php($customer = $customer ?? null)

@csrf

<div class="form-row">
    <label for="full_name">Full name</label>
    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $customer?->full_name) }}"
           class="@error('full_name') invalid @enderror" maxlength="100" required>
    @error('full_name') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $customer?->email) }}"
           class="@error('email') invalid @enderror" maxlength="100" required>
    @error('email') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="phone">Phone <span class="muted">(optional)</span></label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $customer?->phone) }}"
           class="@error('phone') invalid @enderror" maxlength="20">
    @error('phone') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn">Save customer</button>
    <a href="{{ route('customers.index') }}" class="btn secondary">Cancel</a>
</div>