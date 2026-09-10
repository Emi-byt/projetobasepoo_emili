<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'sometimes|nullable|exists:categories,id',
            'name' => 'sometimes|string',
            'description' => 'sometimes|nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'enabled' => 'sometimes|boolean',
            'stock' => 'sometimes|integer|min:0',
            'position' => 'sometimes|integer|min:0',
        ];
    }
}