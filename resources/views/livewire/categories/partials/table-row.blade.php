<tr>
    <td style="padding-left: {{ $level * 1.5 }}rem;">
        <div class="fw-semibold">{{ $node->name }}</div>
        <small class="text-muted">{{ $node->children_recursive_count ?? $node->children?->count() }} زیرمجموعه</small>
    </td>
    <td>{{ $node->slug }}</td>
    <td>
        <span class="badge bg-{{ $node->is_active ? 'success' : 'secondary' }}">
            {{ $node->is_active ? 'فعال' : 'غیرفعال' }}
        </span>
    </td>
    <td class="text-end">
        <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-secondary d-inline-flex align-items-center"
                    wire:click="create({{ $node->id }})"
                    wire:loading.attr="disabled"
                    wire:target="create">
                <span>افزودن زیرمجموعه</span>
                <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="create"></span>
            </button>
            <button class="btn btn-outline-secondary d-inline-flex align-items-center"
                    wire:click="edit({{ $node->id }})"
                    wire:loading.attr="disabled"
                    wire:target="edit">
                <span>ویرایش</span>
                <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="edit"></span>
            </button>
            <button class="btn btn-outline-danger d-inline-flex align-items-center"
                    wire:click="delete({{ $node->id }})"
                    wire:loading.attr="disabled"
                    wire:target="delete"
                    onclick="return confirm('این دسته حذف شود؟')">
                <span>حذف</span>
                <span class="spinner-border spinner-border-sm ms-1" wire:loading wire:target="delete"></span>
            </button>
        </div>
    </td>
</tr>

@foreach($node->childrenRecursive as $child)
    @include('livewire.categories.partials.table-row', ['node' => $child, 'level' => $level + 1])
@endforeach

