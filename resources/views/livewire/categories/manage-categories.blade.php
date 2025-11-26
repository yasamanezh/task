<div>
    @if (session('status'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">دسته‌بندی‌ها</h5>
                    <button class="btn btn-primary btn-sm d-inline-flex align-items-center"
                            wire:click="create"
                            wire:loading.attr="disabled"
                            wire:target="create">
                        <span>دسته ریشه جدید</span>
                        <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="create"></span>
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th style="width: 30%">نام</th>
                            <th>نامک</th>
                            <th>وضعیت</th>
                            <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($tree as $node)
                            @include('livewire.categories.partials.table-row', ['node' => $node, 'level' => 0])
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    هنوز دسته‌ای ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($showForm)
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        {{ $editingId ? 'ویرایش دسته‌بندی' : 'ایجاد دسته‌بندی' }}
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save" class="row g-3">
                            <div class="col-12">
                                <label class="form-label">نام</label>
                                <input type="text" class="form-control" wire:model.defer="form.name">
                                @error('form.name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">نامک</label>
                                <input type="text" class="form-control" wire:model.defer="form.slug">
                                @error('form.slug') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">والد</label>
                                <select class="form-select" wire:model.defer="form.parent_id">
                                    <option value="">— دستهٔ ریشه —</option>
                                    @foreach($flatCategories as $option)
                                        <option value="{{ $option['id'] }}">{{ $option['label'] }}</option>
                                    @endforeach
                                </select>
                                @error('form.parent_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">توضیحات</label>
                                <textarea rows="3" class="form-control" wire:model.defer="form.description"></textarea>
                                @error('form.description') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-12 form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="categoryActive"
                                       wire:model.defer="form.is_active">
                                <label class="form-check-label" for="categoryActive">فعال</label>
                            </div>
                            <div class="col-12 text-end">
                        <button type="button" class="btn btn-link me-2 d-inline-flex align-items-center"
                                wire:click="cancel" wire:loading.attr="disabled" wire:target="cancel">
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
            </div>
        @endif
    </div>
</div>
