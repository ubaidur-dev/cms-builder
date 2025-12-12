<?php

namespace App\Repositories;

use App\Models\Product;
use Prettus\Repository\Eloquent\BaseRepository;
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
            $data['slug'] = $this->generateUniqueSlug($data['name']);

            if (empty($data['sku'])) {
                $data['sku'] = $this->generateUniqueSKU();
            }

            $product = parent::create($data);

            if (isset($data['categories'])) {
                $product->categories()->sync($data['categories']);
            }

            if (request()->hasFile('main_image')) {
                $product->clearMediaCollection('products');
                $product->addMediaFromRequest('main_image')->toMediaCollection('products');
            }

            if (request()->hasFile('gallery_images')) {
                foreach (request()->file('gallery_images') as $image) {
                    $product->addMedia($image)->toMediaCollection('products');
                }
            }

            return $product;
        });
    }

    public function updateProduct(array $data, $id)
    {
        return DB::transaction(function () use ($data, $id) {
            $product = $this->find($id);

            if ($data['name'] !== $product->name && empty($data['slug'])) {
                $data['slug'] = $this->generateUniqueSlug($data['name'], $product->id);
            }

            $product = parent::update($data, $id);

            if (isset($data['categories'])) {
                $product->categories()->sync($data['categories']);
            }

            if (request()->hasFile('main_image')) {
                $product->clearMediaCollection('products');
                $product->addMediaFromRequest('main_image')->toMediaCollection('products');
            }

            if (isset($data['remove_main_image']) && $data['remove_main_image']) {
                $product->clearMediaCollection('products');
            }

            if (request()->hasFile('gallery_images')) {
                foreach (request()->file('gallery_images') as $image) {
                    $product->addMedia($image)->toMediaCollection('products');
                }
            }

            if (isset($data['remove_gallery_images']) && is_array($data['remove_gallery_images'])) {
                $mediaItems = $product->getMedia('products');
                foreach ($data['remove_gallery_images'] as $mediaId) {
                    $mediaItem = $mediaItems->firstWhere('id', $mediaId);
                    if ($mediaItem) {
                        $mediaItem->delete();
                        // $product->clearMediaCollection('products');
                    }
                }
            }

            return $product;
        });
    }

    public function deleteProduct($id)
    {
        return DB::transaction(function () use ($id) {
            $product = $this->find($id);
            $product->clearMediaCollection('products');
            $product->categories()->detach();
            return parent::delete($id);
        });
    }

    public function getProductsWithRelations()
    {
        return $this->model->with(['categories', 'media'])->latest()->get();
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
                    Product::whereIn('id', $productIds)->delete();
                    break;
            }

            return true;
        });
    }

    private function generateUniqueSlug($name, $excludeId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    private function slugExists($slug, $excludeId = null)
    {
        $query = Product::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        return $query->exists();
    }

    private function generateUniqueSKU()
    {
        do {
            $sku = 'PROD-' . strtoupper(Str::random(8));
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }
}
