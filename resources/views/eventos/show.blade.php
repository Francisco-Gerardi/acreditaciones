<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="h3 mb-1">{{ $evento->nombre }}</h1>
                <div class="text-muted">{{ $evento->fecha_inicio->format('d/m/Y') }} @if($evento->lugar) | {{ $evento->lugar }} @endif</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('eventos.check-in.index', $evento) }}" class="btn btn-success">Abrir check-in</a>
                <a href="{{ route('eventos.edit', $evento) }}" class="btn btn-outline-secondary">Editar</a>
            </div>
        </div>
    </x-slot>

    <div class="container">
        @include('partials.alerts')

        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="metric-card bg-white p-3"><div class="text-muted">Total asistentes</div><div class="h2">{{ $evento->asistentes_count }}</div></div></div>
            <div class="col-md-4"><div class="metric-card bg-white p-3"><div class="text-muted">Acreditados</div><div class="h2">{{ $evento->acreditados_count }}</div></div></div>
            <div class="col-md-4"><div class="metric-card bg-white p-3"><div class="text-muted">Pendientes</div><div class="h2">{{ $evento->pendientes_count }}</div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="bg-white border rounded-2 p-4">
                    <h2 class="h5">Importar asistentes</h2>
                    <form class="row g-2" method="POST" action="{{ route('eventos.asistentes.import', $evento) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-8">
                            <input class="form-control" type="file" name="archivo" accept=".xlsx,.xls,.csv,.txt" required>
                        </div>
                        <div class="col-md-4 d-grid">
                            <button class="btn btn-primary" type="submit">Importar Excel</button>
                        </div>
                    </form>
                    <div class="small text-muted mt-2">Columnas esperadas: nombre, apellido, dni, email, telefono, institucion, categoria, estado_pago.</div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-white border rounded-2 p-4">
                    <h2 class="h5">Exportar</h2>
                    <div class="d-grid gap-2">
                        <a class="btn btn-outline-secondary" href="{{ route('eventos.asistentes.export', [$evento, 'todos']) }}">Todos los asistentes</a>
                        <a class="btn btn-outline-secondary" href="{{ route('eventos.asistentes.export', [$evento, 'acreditados']) }}">Acreditados</a>
                        <a class="btn btn-outline-secondary" href="{{ route('eventos.asistentes.export', [$evento, 'no-acreditados']) }}">No acreditados</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <div class="bg-white border rounded-2 p-4">
                    <h2 class="h5">Por categoria</h2>
                    @include('eventos.stats-list', ['items' => $porCategoria])
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-white border rounded-2 p-4">
                    <h2 class="h5">Por estado de pago</h2>
                    @include('eventos.stats-list', ['items' => $porPago])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
