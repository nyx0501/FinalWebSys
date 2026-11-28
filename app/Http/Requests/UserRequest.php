<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        $editing = $this->route('user');

        return [
            'username' => [
                'required', 'string', 'max:50', 'alpha_dash:ascii',
                Rule::unique('users', 'username')->ignore($editing),
            ],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => [$editing ? 'nullable' : 'required', 'confirmed', Password::min(8)],
            'avatar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}