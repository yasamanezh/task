<?php

namespace App\Livewire\Categories;

use App\Actions\Categories\CreateCategory;
use App\Actions\Categories\DeleteCategory;
use App\Actions\Categories\UpdateCategory;
use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ManageCategories extends Component
{
    use AuthorizesRequests;

    public array $form = [];
    public ?int $editingId = null;
    public bool $showForm = false;

    protected CategoryRepositoryInterface $categories;

    public function boot(CategoryRepositoryInterface $categoryRepository): void
    {
        $this->categories = $categoryRepository;
    }

    public function mount(): void
    {
        $this->resetForm();
    }

    public function updatedFormName(string $value): void
    {
        if (! $this->editingId) {
            $this->form['slug'] = Str::of($value)->slug()->value();
        }
    }

    public function create(?int $parentId = null): void
    {
        $this->authorize('create', Category::class);
        $this->resetForm();
        $this->form['parent_id'] = $parentId;
        $this->showForm = true;
    }

    public function edit(int $categoryId): void
    {
        $category = $this->findCategoryOrFail($categoryId);
        $this->authorize('update', $category);

        $this->editingId = $categoryId;
        $this->form = [
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'parent_id' => $category->parent_id,
            'is_active' => $category->is_active,
        ];
        $this->showForm = true;
    }

    public function save(CreateCategory $createCategory, UpdateCategory $updateCategory): void
    {
        $data = $this->validateForm();

        if ($this->editingId) {
            $category = $this->findCategoryOrFail($this->editingId);
            $this->authorize('update', $category);
            $updateCategory->handle($this->editingId, $data);
        } else {
            $this->authorize('create', Category::class);
            $createCategory->handle($data);
        }

        $this->resetForm();
        $this->showForm = false;
        session()->flash('status', 'دسته‌بندی ذخیره شد.');
    }

    public function cancel(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    public function delete(int $categoryId, DeleteCategory $deleteCategory): void
    {
        $category = $this->findCategoryOrFail($categoryId);
        $this->authorize('delete', $category);
        $deleteCategory->handle($categoryId);
        session()->flash('status', 'دسته‌بندی حذف شد.');
    }

    public function render()
    {
        $this->authorize('viewAny', Category::class);

        $tree = $this->categories->getTree();

        return view('livewire.categories.manage-categories', [
            'tree' => $tree,
            'flatCategories' => $this->flattenTree($tree),
        ]);
    }

    protected function validateForm(): array
    {
        return $this->validate([
            'form.name' => ['required', 'max:255'],
            'form.slug' => [
                'required',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($this->editingId),
            ],
            'form.description' => ['nullable', 'string'],
            'form.parent_id' => ['nullable', 'exists:categories,id'],
            'form.is_active' => ['boolean'],
        ])['form'];
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->form = [
            'name' => '',
            'slug' => '',
            'description' => '',
            'parent_id' => null,
            'is_active' => true,
        ];
    }

    protected function findCategoryOrFail(int $categoryId): Category
    {
        $category = $this->categories->find($categoryId);
        abort_if(! $category, 404);

        return $category;
    }

    protected function flattenTree($nodes, int $depth = 0, array &$carry = []): array
    {
        foreach ($nodes as $node) {
            $carry[] = [
                'id' => $node->id,
                'label' => str_repeat('— ', $depth) . $node->name,
            ];

            if ($node->childrenRecursive->isNotEmpty()) {
                $this->flattenTree($node->childrenRecursive, $depth + 1, $carry);
            }
        }

        return $carry;
    }
}
