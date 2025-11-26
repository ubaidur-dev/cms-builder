<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'stock_quantity' => 'required|integer|min:0',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'main_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'selected_variations' => 'sometimes|array',
            'selected_variations.*' => 'exists:variations,id',
            'selected_options' => 'sometimes|array',
            'selected_options.*' => 'exists:variation_options,id',
            'variations' => 'sometimes|array',
            'variations.*.sku' => 'required|string',
            'variations.*.price' => 'required|numeric|min:0',
            'variations.*.sale_price' => 'nullable|numeric|min:0',
            'variations.*.stock_quantity' => 'required|integer|min:0',
            'variations.*.options' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Product name is required',
            'base_price.required' => 'Base price is required',
            'categories.required' => 'Please select at least one category',
            'main_image.required' => 'Main image is required',
            'variations.*.sku.required' => 'Variation SKU is required',
            'variations.*.price.required' => 'Variation price is required',
            'variations.*.stock_quantity.required' => 'Variation stock quantity is required',
        ];
    }
}
