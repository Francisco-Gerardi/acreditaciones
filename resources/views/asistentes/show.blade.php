<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="h3 mb-0">{{ $asistente->nombre_completo }}</h1>
                <div class="text-muted">{{ $asistente->evento->nombre }}</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('asistentes.edit', $asistente) }}" class="btn btn-outline-secondary">Editar</a>
                <a href="{{ route('eventos.check-in.index', ['evento' => $asistente->evento, 'q' => $asistente->dni ?: $asistente->email]) }}" class="btn btn-success">Ir a check-in</a>
            </div>
        </div>
    </x-slot>

    <div class="container">
        @include('partials.alerts')
        <div class="bg-white border rounded-2 p-4">
            <div class="row g-3">
                <div class="col-md-3"><div class="text-muted small">DNI</div><div>{{ $asistente->dni ?: '-' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Email</div><div>{{ $asistente->email ?: '-' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Telefono</div><div>{{ $asistente->telefono ?: '-' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Pago</div><div>{{ ucfirst($asistente->estado_pago) }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Institucion</div><div>{{ $asistente->institucion ?: '-' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Categoria</div><div>{{ $asistente->categoria ?: '-' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Acreditado</div><div>{{ $asistente->acreditado ? 'Si' : 'No' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Fecha acreditacion</div><div>{{ $asistente->fecha_acreditacion?->format('d/m/Y H:i') ?: '-' }}</div></div>
                <div class="col-12"><div class="text-muted small">Codigo unico</div><div class="font-monospace">{{ $asistente->codigo_unico }}</div></div>
                <div class="col-12"><div class="text-muted small">Observaciones</div><div>{{ $asistente->observaciones ?: '-' }}</div></div>
            </div>
        </div>
    </div>
</x-app-layout>
