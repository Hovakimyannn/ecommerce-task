<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function __construct(private readonly ProductRepository $productRepository, private readonly CategoryRepository $categoryRepository)
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View
     */
    public function create(): View
    {
        $categories = $this->categoryRepository->getAll();

        return view('products.create', compact('categories'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Product $product
     * @return View
     */
    public function edit(Product $product): View
    {
        $product->load('images', 'category');

        return view('products.edit', compact('product'));
    }

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        return ProductResource::collection($this->productRepository->getFiltered($request->all()));
    }

    /**
     * @param StoreProductRequest $request
     * @return ProductResource
     * @throws Throwable
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        return new ProductResource($this->productRepository->create($request->validated()));
    }

    /**
     * @param Product $product
     * @return ProductResource
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load('category', 'images'));
    }

    /**
     * @param UpdateProductRequest $request
     * @param Product $product
     * @return ProductResource
     * @throws Throwable
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        return new ProductResource($this->productRepository->update($product, $request->validated()));
    }

    /**
     * @param Product $product
     * @return JsonResponse
     * @throws Throwable
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->productRepository->delete($product);

        return new JsonResponse(['message' => 'Deleted']);
    }
}
