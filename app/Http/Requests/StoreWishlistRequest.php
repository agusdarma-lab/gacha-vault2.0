<?php

namespace App\Http\Requests;

use App\Models\Wishlist;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreWishlistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['series' => trim((string) $this->input('series'))]);
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'series' => ['required', 'string', 'min:2', 'max:100', function (string $attribute, mixed $value, Closure $fail): void {
                $duplicate = $this->user()->wishlists()
                    ->where('category_id', $this->integer('category_id'))
                    ->where('series_key', Wishlist::normalizeSeries((string) $value))
                    ->exists();

                if ($duplicate) {
                    $fail('Seri ini sudah ada di wishlist kamu untuk kategori yang sama.');
                }
            }],
        ];
    }
}
