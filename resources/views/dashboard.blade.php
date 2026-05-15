<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Dashboard</h1>
            <a href="{{ route('eventos.create') }}" class="btn btn-primary">Nuevo evento</a>
        </div>
    </x-slot>

    <div class="container">
        @include('partials.alerts')

        <div class="row g-3 mb-4">
            <div class="col-md-3"><div class="metric-card bg-white p-3"><div class="text-muted">Total asistentes</div><div class="h2">{{ $totalAsistentes }}</div></div></div>
            <div class="col-md-3"><div class="metric-card bg-white p-3"><div class="text-muted">Acreditados</div><div class="h2">{{ $totalAcreditados }}</div></div></div>
            <div class="col-md-3"><div class="metric-card bg-white p-3"><div class="text-muted">Pendientes</div><div class="h2">{{ $pendientes }}</div></div></div>
            <div class="col-md-3"><div class="metric-card bg-white p-3"><div class="text-muted">Asistencia</div><div class="h2">{{ $porcentaje }}%</div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white border rounded-2 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Eventos recientes</h2>
                        <a href="{{ route('eventos.index') }}" class="btn btn-sm btn-outline-secondary">Ver todos</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle table-operativa">
                            <thead><tr><th>Evento</th><th>Fecha</th><th>Asistentes</th><th>Acreditados</th><th></th></tr></thead>
                            <tbody>
                                @forelse ($eventos as $evento)
                                    <tr>
                                        <td><div class="fw-semibold">{{ $evento->nombre }}</div><div class="text-muted small">{{ $evento->lugar }}</div></td>
                                        <td>{{ $evento->fecha_inicio->format('d/m/Y') }}</td>
                                        <td>{{ $evento->asistentes_count }}</td>
                                        <td>{{ $evento->acreditados_count }}</td>
                                        <td class="text-end"><a class="btn btn-sm btn-success" href="{{ route('eventos.check-in.index', $evento) }}">Check-in</a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Todavia no hay eventos.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white border rounded-2 p-4 mb-4">
                    <h2 class="h5">Asistentes por categoria</h2>
                    @include('eventos.stats-list', ['items' => $porCategoria])
                </div>
                <div class="bg-white border rounded-2 p-4">
                    <h2 class="h5">Estado de pago</h2>
                    @include('eventos.stats-list', ['items' => $porPago])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
