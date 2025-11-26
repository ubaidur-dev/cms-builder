<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\VariationOption;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductRepositoryEloquent extends BaseRepository implements ProductRepository
{
    public function model()
    {
        return Product::class;
    }

    public function createProduct(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (empty($data['slug']) && !empty($data['name'])) {
                $data['slug'] = $this->generateUniqueSlug($data['name']);
            }

            if (empty($data['sku'])) {
                $data['sku'] = $this->generateUniqueSKU();
            }

            $product = parent::create($data);

            if (isset($data['categories'])) {
                $this->syncCategories($product, $data['categories']);
            }

            if (request()->hasFile('main_image')) {
                $product->clearMediaCollection('products');
                $product->addMediaFromRequest('main_image')
                    ->toMediaCollection('products');
            }

            if (request()->hasFile('gallery_images')) {
                foreach (request()->file('gallery_images') as $image) {
                    $product->addMedia($image)
                        ->toMediaCollection('products');
                }
            }

            if (isset($data['variations'])) {
                $this->createProductVariations($product, $data['variations']);
            }

            return $product;
        });
    }

    public function updateProduct(array $data, $id)
    {
        return DB::transaction(function () use ($data, $id) {
            $product = $this->find($id);

             if ((!empty($data['name']) && $data['name'] !== $product->name && empty($data['slug'])) ||
                (!empty($data['slug']) && $data['slug'] !== $product->slug)) {

                if (empty($data['slug'])) {
                    $data['slug'] = $this->generateUniqueSlug($data['name'], $product->id);
                } else {
                    $existingSlug = Product::where('slug', $data['slug'])
                        ->where('id', '!=', $product->id)
                        ->exists();

                    if ($existingSlug) {
                        $data['slug'] = $this->generateUniqueSlug($data['slug'], $product->id);
                    }
                }
            }

            $product = parent::update($data, $id);

            if (isset($data['categories'])) {
                $this->syncCategories($product, $data['categories']);
            }

            if (request()->hasFile('main_image')) {
                $product->clearMediaCollection('products');
                $product->addMediaFromRequest('main_image')
                    ->toMediaCollection('products');
            }

            if (isset($data['remove_main_image']) && $data['remove_main_image']) {
                $product->clearMediaCollection('products');
            }

            if (request()->hasFile('gallery_images')) {
                foreach (request()->file('gallery_images') as $image) {
                    $product->addMedia($image)
                        ->toMediaCollection('products');
                }
            }

            if (isset($data['remove_gallery_images'])) {
                foreach ($data['remove_gallery_images'] as $mediaId) {
                    $product->deleteMedia($mediaId);
                }
            }

            if (isset($data['existing_variations'])) {
                $this->updateProductVariations($product, $data['existing_variations']);
            }

            if (isset($data['variations'])) {
                $this->createProductVariations($product, $data['variations']);
            }

            if (isset($data['remove_variations'])) {
                ProductVariation::whereIn('id', $data['remove_variations'])->delete();
            }

            return $product;
        });
    }

    public function deleteProduct($id)
    {
        return DB::transaction(function () use ($id) {
            $product = $this->find($id);

            $product->clearMediaCollection('products');

            $product->variations()->delete();

            $product->categories()->detach();

            return parent::delete($id);
        });
    }

    public function getProductsWithRelations()
    {
        return $this->model->with([
            'categories',
            'variations.variationOptions.variation',
            'media'
        ])->get();
    }

    public function bulkAction($action, $ids)
    {
        return DB::transaction(function () use ($action, $ids) {
            $productIds = explode(',', $ids);

            switch ($action) {
                case 'activate':
                    Product::whereIn('id', $productIds)->update(['is_active' => true]);
                    break;

                case 'deactivate':
                    Product::whereIn('id', $productIds)->update(['is_active' => false]);
                    break;

                case 'feature':
                    Product::whereIn('id', $productIds)->update(['is_featured' => true]);
                    break;

                case 'unfeature':
                    Product::whereIn('id', $productIds)->update(['is_featured' => false]);
                    break;

                case 'delete':
                    $products = Product::whereIn('id', $productIds)->get();
                    foreach ($products as $product) {
                        $product->clearMediaCollection('products');
                        $product->variations()->delete();
                        $product->categories()->detach();
                        $product->delete();
                    }
                    break;

                default:
                    throw new \Exception('Invalid action');
            }

            return true;
        });
    }

    public function syncCategories($product, array $categoryIds)
    {
        $product->categories()->sync($categoryIds);
    }

    public function createProductVariations($product, array $variationData)
    {
        foreach ($variationData as $variation) {
            $productVariation = ProductVariation::create([
                'product_id' => $product->id,
                'sku' => $variation['sku'] ?? $this->generateVariationSKU($product->sku),
                'price' => $variation['price'],
                'sale_price' => $variation['sale_price'] ?? null,
                'stock_quantity' => $variation['stock_quantity'] ?? 0,
                'manage_stock' => $variation['manage_stock'] ?? true,
                'weight' => $variation['weight'] ?? null,
                'is_active' => $variation['is_active'] ?? true,
            ]);

            if (isset($variation['options'])) {
                $productVariation->variationOptions()->sync($variation['options']);
            }

            // if (isset($variation['image']) && $variation['image']) {
            //     $productVariation->addMedia($variation['image'])->toMediaCollection('variation_images');
            // }
        }
    }

    public function updateProductVariations($product, array $variationData)
    {
        $existingVariationIds = [];

        foreach ($variationData as $variation) {
            if (isset($variation['id'])) {
                $productVariation = ProductVariation::find($variation['id']);
                if ($productVariation) {
                    $productVariation->update([
                        'sku' => $variation['sku'],
                        'price' => $variation['price'],
                        'sale_price' => $variation['sale_price'] ?? null,
                        'stock_quantity' => $variation['stock_quantity'] ?? 0,
                        'manage_stock' => $variation['manage_stock'] ?? true,
                        'weight' => $variation['weight'] ?? null,
                        'is_active' => $variation['is_active'] ?? true,
                    ]);

                    if (isset($variation['options'])) {
                        $productVariation->variationOptions()->sync($variation['options']);
                    }

                    $existingVariationIds[] = $variation['id'];
                }
            } else {
                $this->createProductVariations($product, [$variation]);
            }
        }

        $product->variations()
            ->whereNotIn('id', $existingVariationIds)
            ->delete();
    }

    private function generateUniqueSlug($name, $excludeId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        $query = Product::where('slug', $slug);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;

            $query = Product::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    private function generateUniqueSKU()
    {
        do {
            $sku = 'PROD-' . strtoupper(Str::random(8));
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }

    private function generateVariationSKU($baseSKU)
    {
        $counter = 1;
        do {
            $sku = $baseSKU . '-V' . $counter;
            $counter++;
        } while (ProductVariation::where('sku', $sku)->exists());

        return $sku;
    }

    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
}
