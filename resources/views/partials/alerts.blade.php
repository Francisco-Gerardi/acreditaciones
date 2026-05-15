@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('warning'))
    <div class="alert alert-warning">{{ session('warning') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Revisa los datos cargados.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('import_summary'))
    @php($summary = session('import_summary'))
    <div class="alert alert-info">
        <div class="fw-semibold mb-1">Resumen de importacion</div>
        <div>Importados: {{ $summary['importados'] }} | Duplicados omitidos: {{ $summary['duplicados'] }} | Errores: {{ count($summary['errores']) }}</div>
        @if (count($summary['errores']))
            <ul class="mb-0 mt-2">
                @foreach ($summary['errores'] as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
