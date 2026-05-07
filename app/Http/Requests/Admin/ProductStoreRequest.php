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
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'stock_quantity' => 'required|integer|min:0',
            'categories' => 'required|array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'categories.*' => 'exists:categories,id',
            'main_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'weight' => 'nullable|numeric|min:0',

            'variations.*.name'           => 'nullable|string|max:255',
            'variations'                  => 'nullable|array',
            'variations.*.option_ids'     => 'required_with:variations|array|min:1',
            'variations.*.option_ids.*'   => 'exists:variation_options,id',
            'variations.*.sku'            => 'nullable|string',
            'variations.*.price'          => 'nullable|numeric|min:0',
            'variations.*.sale_price'     => 'nullable|numeric|min:0',
            'variations.*.stock_quantity' => 'required_with:variations|integer|min:0',
            'variations.*.is_active'      => 'boolean',
        ];
    }
}

class ProductUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $productId = $this->route('product');

        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku,' . $productId,
            'stock_quantity' => 'required|integer|min:0',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'weight' => 'nullable|numeric|min:0',
            'is_active'   => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',

            'variations.*.name'           => 'nullable|string|max:255',
            'variations'                  => 'nullable|array',
            'variations.*.id'             => 'nullable|exists:product_variations,id',
            'variations.*.option_ids'     => 'nullable|array|min:1',
            'variations.*.option_ids.*'   => 'exists:variation_options,id',
            'variations.*.sku'            => 'nullable|string',
            'variations.*.price'          => 'nullable|numeric|min:0',
            'variations.*.sale_price'     => 'nullable|numeric|min:0',
            'variations.*.stock_quantity' => 'nullable|integer|min:0',
            'variations.*.is_active'      => 'boolean',
            'deleted_variations'          => 'nullable|array',
            'deleted_variations.*'        => 'exists:product_variations,id',
        ];
    }
}
