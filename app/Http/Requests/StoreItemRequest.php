<?php

namespace App\Http\Requests;

use App\Enums\ItemCondition;
use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Item::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'series' => trim((string) $this->input('series')),
            'is_mystery' => $this->boolean('is_mystery'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'series' => ['required', 'string', 'min:2', 'max:100'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'condition' => ['required', Rule::enum(ItemCondition::class)],
            'is_mystery' => ['boolean'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
        ];
    }

    public function itemData(): array
    {
        return $this->safe()->only(['title', 'series', 'category_id', 'price', 'condition', 'is_mystery']);
    }
}
