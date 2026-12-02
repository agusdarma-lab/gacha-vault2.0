<?php

namespace App\Http\Requests;

class UpdateItemRequest extends StoreItemRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('item')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge(['remove_image' => $this->boolean('remove_image')]);
    }

    public function rules(): array
    {
        return parent::rules() + [
            'remove_image' => ['boolean'],
        ];
    }
}
