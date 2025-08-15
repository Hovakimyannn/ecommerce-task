<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductImages;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductRepository
{
    /**
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getFiltered(array $filters): LengthAwarePaginator
    {
        $query = Product::query();

        if (isset($filters['category'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }

        return $query->paginate(10);
    }

    /**
     * @param array $data
     * @return Product
     * @throws Throwable
     */
    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $images = $data['images'] ?? [];
            unset($data['images']);

            $product = Product::create($data);

            if (!empty($images)) {
                foreach ($images as $image) {
                    $path = $image->store('products', 'public');

                    $product->images()->create(['path' => basename($path)]);
                }
            }

            return $product->load('category', 'images');
        });
    }

    /**
     * @param Product $product
     * @param array $data
     * @return Product|mixed
     * @throws Throwable
     */
    public function update(Product $product, array $data): mixed
    {
        return DB::transaction(function () use ($product, $data) {
            if (!empty($data['deleted_images'])) {
                $imagesToDelete = ProductImages::whereIn('id', $data['deleted_images'])->get();

                foreach ($imagesToDelete as $image) {
                    Storage::disk('public')->delete(ProductImages::IMAGE_DIRECTORY . '/' . $image->path);
                    $image->delete();
                }
            }

            if (!empty($data['images'])) {
                foreach ($data['images'] as $image) {
                    $path = $image->store(ProductImages::IMAGE_DIRECTORY, 'public');
                    $product->images()->create(['path' => basename($path)]);
                }
            }

            unset($data['images'], $data['deleted_images']);
            $product->update($data);

            return $product->load('images', 'category');
        });
    }

    /**
     * @param Product $product
     * @return mixed|void
     * @throws Throwable
     */
    public function delete(Product $product)
    {
        return DB::transaction(function () use ($product) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete(ProductImages::IMAGE_DIRECTORY . '/' . $image->path);
                $image->delete();
            }

            $product->delete();
        });
    }
}