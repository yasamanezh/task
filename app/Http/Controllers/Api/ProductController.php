<?php

namespace App\Http\Controllers\Api;

use App\Actions\Products\AdjustProductStock;
use App\Actions\Products\CreateProduct;
use App\Actions\Products\DeleteProduct;
use App\Actions\Products\UpdateProduct;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\Response;

/**
 * @OA\Tag(
 *     name="Products",
 *     description="عملیات مربوط به محصولات"
 * )
 */
class ProductController extends Controller
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
        $this->middleware('can:viewAny,' . Product::class)->only(['index']);
        $this->middleware('can:view,product')->only(['show']);
        $this->middleware('can:create,' . Product::class)->only(['store']);
        $this->middleware('can:update,product')->only(['update']);
        $this->middleware('can:delete,product')->only(['destroy']);
    }

    /**
     * @OA\Get(
     *     path="/api/products",
     *     tags={"Products"},
     *     summary="لیست محصولات",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="q", in="query", description="عبارت جستجو", @OA\Schema(type="string")),
     *     @OA\Parameter(name="category_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer", default=15)),
     *     @OA\Response(response=200, description="موفقیت")
     * )
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = $this->products->search([
            'q' => $request->query('q'),
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
        ], $request->integer('per_page', 15));

        $products->load('category');

        return ProductResource::collection($products);
    }

    /**
     * @OA\Post(
     *     path="/api/products",
     *     tags={"Products"},
     *     summary="ایجاد محصول",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/ProductRequest")
     *     ),
     *     @OA\Response(response=201, description="ایجاد شد")
     * )
     */
    public function store(ProductRequest $request, CreateProduct $createProduct): JsonResponse
    {
        $product = $createProduct->handle($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *     path="/api/products/{id}",
     *     tags={"Products"},
     *     summary="جزئیات محصول",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="موفقیت")
     * )
     */
    public function show(Product $product): ProductResource
    {
        $product->load('category');

        return new ProductResource($product);
    }

    /**
     * @OA\Put(
     *     path="/api/products/{id}",
     *     tags={"Products"},
     *     summary="ویرایش محصول",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ProductRequest")),
     *     @OA\Response(response=200, description="به‌روزرسانی شد")
     * )
     */
    public function update(ProductRequest $request, Product $product, UpdateProduct $updateProduct): ProductResource
    {
        $updateProduct->handle($product->id, $request->validated());

        $product->refresh();

        return new ProductResource($product);
    }

    /**
     * @OA\Delete(
     *     path="/api/products/{id}",
     *     tags={"Products"},
     *     summary="حذف محصول",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="حذف شد")
     * )
     */
    public function destroy(Product $product, DeleteProduct $deleteProduct): JsonResponse
    {
        $deleteProduct->handle($product->id);

        return response()->json([
            'message' => 'محصول حذف شد.',
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/products/{id}/adjust-stock",
     *     tags={"Products"},
     *     summary="اصلاح موجودی",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="quantity", type="integer", example=10)
     *         )
     *     ),
     *     @OA\Response(response=200, description="موجودی اصلاح شد")
     * )
     */
    public function adjustStock(Product $product, Request $request, AdjustProductStock $adjustProductStock): ProductResource
    {
        $this->authorize('update', $product);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'between:-100000,100000'],
        ]);

        $product = $adjustProductStock->handle($product->id, (int) $data['quantity']);

        return new ProductResource($product);
    }
}
