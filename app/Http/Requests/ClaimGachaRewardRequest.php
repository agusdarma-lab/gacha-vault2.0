<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClaimGachaRewardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('claim', $this->route('draw')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['shipping_address' => trim((string) $this->input('shipping_address'))]);
    }

    public function rules(): array
    {
        return [
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }
}
