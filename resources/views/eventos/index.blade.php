<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Eventos</h1>
            <a href="{{ route('eventos.create') }}" class="btn btn-primary">Nuevo evento</a>
        </div>
    </x-slot>

    <div class="container">
        @include('partials.alerts')
        <div class="row g-3">
            @forelse ($eventos as $evento)
                <div class="col-md-6 col-xl-4">
                    <div class="bg-white border rounded-2 p-3 h-100">
                        <div class="d-flex justify-content-between gap-2">
                            <h2 class="h5 mb-1">{{ $evento->nombre }}</h2>
                            <span class="badge text-bg-{{ $evento->estado === 'activo' ? 'success' : ($evento->estado === 'cancelado' ? 'danger' : 'secondary') }}">{{ ucfirst($evento->estado) }}</span>
                        </div>
                        <div class="text-muted small mb-3">{{ $evento->fecha_inicio->format('d/m/Y') }} @if($evento->lugar) | {{ $evento->lugar }} @endif</div>
                        <div class="d-flex gap-3 small mb-3">
                            <span>{{ $evento->asistentes_count }} asistentes</span>
                            <span>{{ $evento->acreditados_count }} acreditados</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('eventos.show', $evento) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            <a href="{{ route('eventos.check-in.index', $evento) }}" class="btn btn-sm btn-success">Check-in</a>
                            <a href="{{ route('eventos.asistentes.index', $evento) }}" class="btn btn-sm btn-outline-secondary">Asistentes</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="bg-white border rounded-2 p-4 text-center text-muted">Todavia no hay eventos cargados.</div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $eventos->links() }}</div>
    </div>
</x-app-layout>
