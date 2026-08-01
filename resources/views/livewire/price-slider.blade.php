<div class="price mb-4">
    <h4>Price (Up to: ${{ $price ?? 0 }})</h4>
    <input
        type="range"
        min="0"
        max="{{ $maxLimit }}"
        step="1"
        class="form-range w-100"
        wire:model="price"
        wire:change="applyFilter"
    >
    <div>${{ $price ?? 0 }}</div>
</div>

@script
<script>
    $wire.on('redirect-to-price', ({ price }) => {
        const url = new URL(window.location.href.split('?')[0]);
        // Preserve existing clean params only
        const current = new URLSearchParams(window.location.search);
        ['keyword', 'category', 'parent', 'option'].forEach(key => {
            if (current.has(key)) url.searchParams.set(key, current.get(key));
        });
        if (price !== null && price !== undefined) {
            url.searchParams.set('price', price);
        }
        window.location.href = url.toString();
    });
</script>
@endscript