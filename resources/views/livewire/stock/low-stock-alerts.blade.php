<div wire:poll.15s>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">هشدار کمبود موجودی</h5>
            <span class="badge bg-danger">{{ $alerts->count() }}</span>
        </div>
        <div class="list-group list-group-flush">
            @forelse($alerts as $product)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $product->name }}</div>
                        <small class="text-muted">کد کالا: {{ $product->sku }}</small>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-warning text-dark">
                            {{ $product->stock }} / {{ $product->low_stock_threshold }} {{ $product->unit }}
                        </div>
                        <div class="small text-muted">
                            آستانه هشدار پر شده است
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-muted">
                    موجودی انبار مناسب است. 🎉
                </div>
            @endforelse
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            (function () {
                const subscribeToAlerts = () => {
                    if (!window.Echo) {
                        setTimeout(subscribeToAlerts, 500);
                        return;
                    }

                    window.Echo.private('stock-alerts')
                        .listen('.LowStockAlertRaised', function () {
                            console.log('LowStockAlertRaised event received:', arguments[0]);
                            alert('رویداد کمبود موجودی دریافت شد');
                            Livewire.dispatch('refreshLowStockAlerts');
                        });
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', subscribeToAlerts);
                } else {
                    subscribeToAlerts();
                }
            })();
        </script>
    @endpush
@endonce









