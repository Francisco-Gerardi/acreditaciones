<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="h3 mb-0">Check-in</h1>
                <div class="text-muted">{{ $evento->nombre }}</div>
            </div>
            <a href="{{ route('eventos.show', $evento) }}" class="btn btn-outline-secondary">Volver al evento</a>
        </div>
    </x-slot>

    <div class="container">
        @include('partials.alerts')

        <form class="bg-white border rounded-2 p-3 mb-3" method="GET" action="{{ route('eventos.check-in.index', $evento) }}">
            <div class="input-group input-group-lg">
                <input class="form-control" type="search" name="q" value="{{ $busqueda }}" placeholder="Buscar por DNI, apellido, nombre o email" autofocus>
                <button class="btn btn-primary" type="submit">Buscar</button>
            </div>
        </form>

        <div class="bg-white border rounded-2 table-responsive">
            <table class="table table-hover align-middle mb-0 table-operativa">
                <thead>
                    <tr>
                        <th>Asistente</th>
                        <th>DNI</th>
                        <th>Contacto</th>
                        <th>Pago</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($asistentes as $asistente)
                        <tr class="{{ $asistente->estado_pago !== 'pagado' && $asistente->estado_pago !== 'exento' ? 'table-warning' : '' }}">
                            <td>
                                <div class="fw-semibold fs-5">{{ $asistente->nombre_completo }}</div>
                                <div class="text-muted small">{{ $asistente->categoria ?: 'Sin categoria' }} @if($asistente->institucion) | {{ $asistente->institucion }} @endif</div>
                            </td>
                            <td class="font-monospace">{{ $asistente->dni ?: '-' }}</td>
                            <td>
                                <div>{{ $asistente->email ?: '-' }}</div>
                                <div class="text-muted small">{{ $asistente->telefono ?: '' }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-{{ $asistente->estado_pago === 'pagado' ? 'success' : ($asistente->estado_pago === 'exento' ? 'info' : 'warning') }}">{{ ucfirst($asistente->estado_pago) }}</span>
                                @if ($asistente->estado_pago === 'pendiente')
                                    <div class="small text-danger fw-semibold mt-1">Pago pendiente</div>
                                @endif
                            </td>
                            <td>
                                @if ($asistente->acreditado)
                                    <div class="text-success fw-semibold">Ya acreditado</div>
                                    <div class="small text-muted">{{ $asistente->fecha_acreditacion?->format('d/m/Y H:i') }}</div>
                                @else
                                    <div class="text-muted">Pendiente</div>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($asistente->acreditado)
                                    <button class="btn btn-outline-secondary btn-sm" disabled>Acreditado</button>
                                @else
                                    <form method="POST" action="{{ route('eventos.check-in.store', [$evento, $asistente]) }}">
                                        @csrf
                                        <button class="btn btn-success" type="submit">Acreditar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                @if ($busqueda)
                                    No se encontraron asistentes con esa busqueda.
                                @else
                                    Ingrese un dato para buscar asistentes.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
