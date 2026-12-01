<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexProductsRequest;
use App\Http\Requests\Api\ShowProductRequest;
use App\Http\Requests\Api\StoreProductRequest;
use App\Http\Requests\Api\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function index(IndexProductsRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();
        $relations = isset($validated['with']) ? [$validated['with']] : [];

        $query = Product::query()->with($relations);
        $search = $validated['search'] ?? null;

        if ($search !== null && $search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if (($validated['sort'] ?? null) === 'price') {
            $query->orderBy('price', $validated['direction'] ?? 'asc');
        }

        $products = $query
            ->orderBy('id')
            ->simplePaginate($validated['per_page'] ?? 15)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated())->refresh();

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(ShowProductRequest $request, Product $product): ProductResource
    {
        $validated = $request->validated();

        if (isset($validated['with'])) {
            $product->load($validated['with']);
        }

        return new ProductResource($product);
    }

    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return new ProductResource($product->refresh());
    }

    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }
}
