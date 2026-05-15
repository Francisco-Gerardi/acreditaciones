@forelse ($items as $item)
    <div class="d-flex justify-content-between border-bottom py-2">
        <span>{{ ucfirst($item->etiqueta) }}</span>
        <strong>{{ $item->total }}</strong>
    </div>
@empty
    <div class="text-muted">Sin datos todavia.</div>
@endforelse
