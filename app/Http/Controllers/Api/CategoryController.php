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
use Symfony\Component\HttpFoundation\Response;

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

    public function store(CategoryRequest $request, CreateCategory $createCategory): JsonResponse
    {
        $category = $createCategory->handle($request->validated());

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Category $category): CategoryResource
    {
        $category->load(['parent', 'children']);

        return new CategoryResource($category);
    }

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

    public function destroy(Category $category, DeleteCategory $deleteCategory): JsonResponse
    {
        $deleteCategory->handle($category->id);

        return response()->json([
            'message' => 'دسته‌بندی حذف شد.',
        ]);
    }
}
