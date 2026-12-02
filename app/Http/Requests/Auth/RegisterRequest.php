<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['username' => trim((string) $this->input('username'))]);
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash:ascii', 'unique:users,username'],
            'password' => ['required', 'string', 'confirmed', Password::min(8), 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'username' => 'username',
            'password' => 'kata sandi',
        ];
    }
}
