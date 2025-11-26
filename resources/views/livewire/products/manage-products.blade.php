<div>
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <div class="d-flex flex-wrap gap-2">
                <input type="search" class="form-control" placeholder="جستجوی نام یا کد کالا" wire:model.debounce.500ms="search">

                <select class="form-select" wire:model="statusFilter">
                    <option value="">همه وضعیت‌ها</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}">{{ $status->getLabel() }}</option>
                    @endforeach
                </select>

                <select class="form-select" wire:model="categoryFilter">
                    <option value="">همه دسته‌ها</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary d-flex align-items-center" wire:click="create" wire:loading.attr="disabled" wire:target="create">
                <span>محصول جدید</span>
                <span class="spinner-border spinner-border-sm ms-2" wire:loading wire:target="create"></span>
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>نام کالا</th>
                    <th>تصویر</th>
                    <th>دسته‌بندی</th>
                    <th>موجودی</th>
                    <th>وضعیت</th>
                    <th>قیمت</th>
                    <th>حد آستانه</th>
                    <th>اصلاح موجودی</th>
                    <th class="text-end">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                    <tr @class(['table-warning' => $product->isLowOnStock()])>
                        <td>
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <small class="text-muted">{{ $product->sku }}</small>
                        </td>
                        <td>
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded" style="width: 64px; height: 64px; object-fit: cover;">
                            @else
                                <span class="text-muted small">بدون تصویر</span>
                            @endif
                        </td>
                        <td>{{ $product->category->name ?? 'بدون دسته' }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $product->stock }} {{ $product->unit }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $product->status->getLabelColor() }}">
                                {{ $product->status->getLabel() }}
                            </span>
                        </td>
                        <td>{{ number_format($product->price, 0) }} تومان</td>
                        <td>{{ $product->low_stock_threshold }}</td>
                        <td style="width: 200px;">
                            <div class="input-group input-group-sm">
                                <input type="number" class="form-control"
                                       wire:model.lazy="adjustments.{{ $product->id }}" placeholder="± تعداد">
                                <button class="btn btn-outline-primary d-flex align-items-center" type="button"
                                        wire:click="applyStockAdjustment({{ $product->id }})"
                                        wire:loading.attr="disabled" wire:target="applyStockAdjustment">
                                    <span>اعمال</span>
                                    <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="applyStockAdjustment"></span>
                                </button>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-secondary d-flex align-items-center" wire:click="edit({{ $product->id }})"
                                        wire:loading.attr="disabled" wire:target="edit">
                                    <span>ویرایش</span>
                                    <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="edit"></span>
                                </button>
                                <button class="btn btn-outline-danger d-flex align-items-center" wire:click="delete({{ $product->id }})"
                                        wire:loading.attr="disabled" wire:target="delete"
                                        onclick="return confirm('محصول حذف شود؟')">
                                    <span>حذف</span>
                                    <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="delete"></span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            کالایی یافت نشد.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $products->links() }}
        </div>
    </div>

    @if($showForm)
        <div class="card">
            <div class="card-header">
                {{ $editingId ? 'ویرایش محصول' : 'ایجاد محصول' }}
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">نام</label>
                        <input type="text" class="form-control" wire:model.defer="form.name">
                        @error('form.name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">کد کالا (SKU)</label>
                        <input type="text" class="form-control" wire:model.defer="form.sku">
                        @error('form.sku') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">نامک</label>
                        <input type="text" class="form-control" wire:model.defer="form.slug">
                        @error('form.slug') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">دسته‌بندی</label>
                        <select class="form-select" wire:model.defer="form.category_id">
                            <option value="">بدون دسته</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('form.category_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">وضعیت</label>
                        <select class="form-select" wire:model.defer="form.status">
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->getLabel() }}</option>
                            @endforeach
                        </select>
                        @error('form.status') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">واحد</label>
                        <input type="text" class="form-control" wire:model.defer="form.unit">
                        @error('form.unit') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">تصویر محصول</label>
                        <input type="file" class="form-control" wire:model="photo" accept="image/*">
                        @error('photo') <span class="text-danger small">{{ $message }}</span> @enderror
                        <div class="mt-2">
                            @if($photo)
                                <span class="badge bg-info text-dark">تصویر جدید انتخاب شد</span>
                            @elseif($currentImage)
                                <img src="{{ $currentImage }}" alt="تصویر فعلی" class="rounded shadow-sm" style="width: 96px; height: 96px; object-fit: cover;">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">قیمت</label>
                        <input type="number" step="0.01" class="form-control" wire:model.defer="form.price">
                        @error('form.price') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">موجودی فعلی</label>
                        <input type="number" class="form-control" wire:model.defer="form.stock">
                        @error('form.stock') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">حد هشدار موجودی</label>
                        <input type="number" class="form-control" wire:model.defer="form.low_stock_threshold">
                        @error('form.low_stock_threshold') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">توضیحات</label>
                        <textarea rows="3" class="form-control" wire:model.defer="form.description"></textarea>
                        @error('form.description') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="alertsSwitch"
                               wire:model.defer="form.alerts_enabled">
                        <label class="form-check-label" for="alertsSwitch">فعال‌سازی هشدار کمبود موجودی</label>
                    </div>
                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-link me-2 d-inline-flex align-items-center" wire:click="cancel"
                                wire:loading.attr="disabled" wire:target="cancel">
                            <span>انصراف</span>
                            <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="cancel"></span>
                        </button>
                        <button type="submit" class="btn btn-success d-inline-flex align-items-center"
                                wire:loading.attr="disabled" wire:target="save">
                            <span>ذخیره</span>
                            <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="save"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
