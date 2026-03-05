<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Product::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'purity' => ['required', 'numeric', 'between:0,100'],
            'price_per_gram' => ['required', 'numeric', 'min:0'],
            'stock_weight_grams' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold_grams' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }
}
