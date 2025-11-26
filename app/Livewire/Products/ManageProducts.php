<?php

namespace App\Livewire\Products;

use App\Actions\Products\AdjustProductStock;
use App\Actions\Products\CreateProduct;
use App\Actions\Products\DeleteProduct;
use App\Actions\Products\QueueProductImageProcessing;
use App\Actions\Products\UpdateProduct;
use App\Enums\ProductStatus;
use App\Models\Product;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ManageProducts extends Component
{
    use AuthorizesRequests;
    use WithPagination;
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $statusFilter = '';
    public ?int $categoryFilter = null;
    public array $form = [];
    public array $adjustments = [];
    public ?TemporaryUploadedFile $photo = null;
    public ?string $currentImage = null;
    public ?int $editingId = null;
    public bool $showForm = false;

    protected ProductRepositoryInterface $products;
    protected CategoryRepositoryInterface $categories;

    public function boot(
        ProductRepositoryInterface $productRepository,
        CategoryRepositoryInterface $categoryRepository,
    ): void {
        $this->products = $productRepository;
        $this->categories = $categoryRepository;
    }

    public function mount(): void
    {
        $this->resetForm();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedFormName(string $value): void
    {
        if (! $this->editingId) {
            $this->form['slug'] = Str::of($value)->slug()->value();
            $this->form['sku'] = strtoupper(Str::of($value)->slug('-'));
        }
    }

    public function create(): void
    {
        $this->authorize('create', Product::class);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $productId): void
    {
        $product = $this->findProductOrFail($productId);
        $this->authorize('update', $product);

        $this->editingId = $productId;
        $this->form = [
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'low_stock_threshold' => $product->low_stock_threshold,
            'unit' => $product->unit,
            'status' => $product->status->value,
            'alerts_enabled' => $product->alerts_enabled,
            'category_id' => $product->category_id,
        ];
        $this->currentImage = $product->image_url;

        $this->showForm = true;
    }

    public function save(
        CreateProduct $createProduct,
        UpdateProduct $updateProduct,
        QueueProductImageProcessing $queueProductImageProcessing,
    ): void
    {
        $data = $this->validateForm();
        $this->validatePhoto();

        if ($this->editingId) {
            $product = $this->findProductOrFail($this->editingId);
            $this->authorize('update', $product);
            $updateProduct->handle($this->editingId, $data);
        } else {
            $this->authorize('create', Product::class);
            $product = $createProduct->handle($data);
        }

        if (! isset($product)) {
            $product = $this->findProductOrFail($this->editingId);
        }

        if ($this->photo) {
            $queueProductImageProcessing->handle($product, $this->photo);
            $this->photo = null;
        }

        $this->resetForm();
        $this->showForm = false;
        session()->flash('status', 'محصول با موفقیت ذخیره شد.');
    }

    public function cancel(): void
    {
        $this->resetForm();
        $this->showForm = false;
        $this->photo = null;
    }

    public function delete(int $productId, DeleteProduct $deleteProduct): void
    {
        $product = $this->findProductOrFail($productId);
        $this->authorize('delete', $product);
        $deleteProduct->handle($productId);
        session()->flash('status', 'محصول حذف شد.');
    }

    public function applyStockAdjustment(int $productId, AdjustProductStock $adjustProductStock): void
    {
        $value = (int) ($this->adjustments[$productId] ?? 0);
        if ($value === 0) {
            return;
        }

        $product = $this->findProductOrFail($productId);
        $this->authorize('update', $product);
        $adjustProductStock->handle($productId, $value);
        $this->adjustments[$productId] = 0;
        session()->flash('status', 'موجودی به‌روزرسانی شد.');
    }

    public function render()
    {
        $this->authorize('viewAny', Product::class);

        $products = $this->products->search([
            'q' => $this->search,
            'status' => $this->statusFilter ?: null,
            'category_id' => $this->categoryFilter,
        ]);

        return view('livewire.products.manage-products', [
            'products' => $products,
            'categories' => $this->categories->all(),
            'statuses' => ProductStatus::cases(),
        ]);
    }

    protected function validateForm(): array
    {
        return $this->validate([
            'form.name' => ['required', 'string', 'max:255'],
            'form.slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($this->editingId),
            ],
            'form.sku' => [
                'required',
                'string',
                'max:64',
                Rule::unique('products', 'sku')->ignore($this->editingId),
            ],
            'form.description' => ['nullable', 'string'],
            'form.price' => ['required', 'numeric', 'min:0'],
            'form.stock' => ['required', 'integer', 'min:0'],
            'form.low_stock_threshold' => ['required', 'integer', 'min:0'],
            'form.unit' => ['required', 'string', 'max:32'],
            'form.status' => ['required', Rule::in(collect(ProductStatus::cases())->map->value->all())],
            'form.alerts_enabled' => ['boolean'],
            'form.category_id' => ['nullable', 'exists:categories,id'],
        ])['form'];
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->form = [
            'name' => '',
            'slug' => '',
            'sku' => '',
            'description' => '',
            'price' => 0,
            'stock' => 0,
            'low_stock_threshold' => 5,
            'unit' => 'عدد',
            'status' => ProductStatus::DRAFT->value,
            'alerts_enabled' => true,
            'category_id' => null,
        ];
        $this->photo = null;
        $this->currentImage = null;
    }

    protected function validatePhoto(): void
    {
        if ($this->photo !== null) {
            $this->validate([
                'photo' => ['image', 'max:2048'],
            ]);
        }
    }

    protected function findProductOrFail(int $productId): Product
    {
        $product = $this->products->find($productId);
        abort_if(! $product, 404);

        return $product;
    }
}
