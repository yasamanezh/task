<div class="list-group-item border-0" style="padding-left: {{ $level * 1.5 }}rem;">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <div class="fw-semibold">{{ $node->name }}</div>
            <small class="text-muted">{{ $node->slug }}</small>
        </div>
        <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-secondary" wire:click="create({{ $node->id }})">افزودن زیرمجموعه</button>
            <button class="btn btn-outline-secondary" wire:click="edit({{ $node->id }})">ویرایش</button>
            <button class="btn btn-outline-danger" wire:click="delete({{ $node->id }})"
                    onclick="return confirm('این دسته حذف شود؟')">حذف</button>
        </div>
    </div>
</div>

@foreach($node->childrenRecursive as $child)
    @include('livewire.categories.partials.node', ['node' => $child, 'level' => $level + 1])
@endforeach

