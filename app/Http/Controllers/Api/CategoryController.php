<?php

namespace App\Http\Controllers\Api;

use App\Actions\Categories\CreateCategory;
use App\Actions\Categories\DeleteCategory;
use App\Actions\Categories\UpdateCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\Response;

/**
 * @OA\Tag(
 *     name="Categories",
 *     description="مدیریت دسته‌بندی"
 * )
 */
class CategoryController extends Controller
{
    public function __construct(private readonly CategoryRepositoryInterface $categories)
    {
        $this->middleware('can:viewAny,' . Category::class)->only(['index']);
        $this->middleware('can:view,category')->only(['show']);
        $this->middleware('can:create,' . Category::class)->only(['store']);
        $this->middleware('can:update,category')->only(['update']);
        $this->middleware('can:delete,category')->only(['destroy']);
    }

    /**
     * @OA\Get(
     *     path="/api/categories",
     *     tags={"Categories"},
     *     summary="لیست دسته‌ها",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="tree", in="query", @OA\Schema(type="boolean")),
     *     @OA\Response(response=200, description="موفقیت")
     * )
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $tree = $request->boolean('tree', false);

        if ($tree) {
            $categories = $this->categories->getTree();
        } else {
            $categories = $this->categories->all();
        }

        return CategoryResource::collection($categories);
    }

    /**
     * @OA\Post(
     *     path="/api/categories",
     *     tags={"Categories"},
     *     summary="ایجاد دسته",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/CategoryRequest")),
     *     @OA\Response(response=201, description="ایجاد شد")
     * )
     */
    public function store(CategoryRequest $request, CreateCategory $createCategory): JsonResponse
    {
        $category = $createCategory->handle($request->validated());

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *     path="/api/categories/{id}",
     *     tags={"Categories"},
     *     summary="نمایش دسته",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="موفقیت")
     * )
     */
    public function show(Category $category): CategoryResource
    {
        $category->load(['parent', 'children']);

        return new CategoryResource($category);
    }

    /**
     * @OA\Put(
     *     path="/api/categories/{id}",
     *     tags={"Categories"},
     *     summary="ویرایش دسته",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/CategoryRequest")),
     *     @OA\Response(response=200, description="موفقیت")
     * )
     */
    public function update(
        CategoryRequest $request,
        Category $category,
        UpdateCategory $updateCategory
    ): CategoryResource {
        $updateCategory->handle($category->id, $request->validated());

        $category->refresh();
        $category->load(['parent', 'children']);

        return new CategoryResource($category);
    }

    /**
     * @OA\Delete(
     *     path="/api/categories/{id}",
     *     tags={"Categories"},
     *     summary="حذف دسته",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="حذف شد")
     * )
     */
    public function destroy(Category $category, DeleteCategory $deleteCategory): JsonResponse
    {
        $deleteCategory->handle($category->id);

        return response()->json([
            'message' => 'دسته‌بندی حذف شد.',
        ]);
    }
}
