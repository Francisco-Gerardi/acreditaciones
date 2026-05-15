<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="h3 mb-0">Asistentes</h1>
                @if ($evento)
                    <div class="text-muted">{{ $evento->nombre }}</div>
                @endif
            </div>
            <a href="{{ route('asistentes.create', ['evento_id' => $evento?->id]) }}" class="btn btn-primary">Nuevo asistente</a>
        </div>
    </x-slot>

    <div class="container">
        @include('partials.alerts')

        <form class="bg-white border rounded-2 p-3 mb-3" method="GET">
            <div class="row g-2">
                @unless ($evento)
                    <div class="col-md-4">
                        <select class="form-select" name="evento_id">
                            <option value="">Todos los eventos</option>
                            @foreach ($eventos as $eventoOption)
                                <option value="{{ $eventoOption->id }}" @selected(request('evento_id') == $eventoOption->id)>{{ $eventoOption->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                @endunless
                <div class="col-md">
                    <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Buscar por DNI, apellido, nombre o email">
                </div>
                <div class="col-md-auto d-grid">
                    <button class="btn btn-outline-primary" type="submit">Buscar</button>
                </div>
            </div>
        </form>

        <div class="bg-white border rounded-2 table-responsive">
            <table class="table table-hover align-middle mb-0 table-operativa">
                <thead>
                    <tr>
                        <th>Asistente</th>
                        <th>DNI</th>
                        <th>Email</th>
                        <th>Pago</th>
                        <th>Acreditacion</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($asistentes as $asistente)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $asistente->nombre_completo }}</div>
                                <div class="text-muted small">{{ $asistente->evento->nombre }}</div>
                            </td>
                            <td>{{ $asistente->dni ?: '-' }}</td>
                            <td>{{ $asistente->email ?: '-' }}</td>
                            <td><span class="badge text-bg-{{ $asistente->estado_pago === 'pagado' ? 'success' : ($asistente->estado_pago === 'exento' ? 'info' : 'warning') }}">{{ ucfirst($asistente->estado_pago) }}</span></td>
                            <td>
                                @if ($asistente->acreditado)
                                    <span class="text-success">Acreditado</span>
                                    <div class="small text-muted">{{ $asistente->fecha_acreditacion?->format('d/m/Y H:i') }}</div>
                                @else
                                    <span class="text-muted">Pendiente</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('asistentes.show', $asistente) }}">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay asistentes para mostrar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $asistentes->links() }}</div>
    </div>
</x-app-layout>
