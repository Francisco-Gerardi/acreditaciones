@csrf

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label" for="nombre">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $evento->nombre) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="estado">Estado</label>
        <select class="form-select" id="estado" name="estado" required>
            @foreach (['activo' => 'Activo', 'finalizado' => 'Finalizado', 'cancelado' => 'Cancelado'] as $value => $label)
                <option value="{{ $value }}" @selected(old('estado', $evento->estado) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="descripcion">Descripcion</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $evento->descripcion) }}</textarea>
    </div>
    <div class="col-md-8">
        <label class="form-label" for="lugar">Lugar</label>
        <input type="text" class="form-control" id="lugar" name="lugar" value="{{ old('lugar', $evento->lugar) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="cupo_estimado">Cupo estimado</label>
        <input type="number" min="0" class="form-control" id="cupo_estimado" name="cupo_estimado" value="{{ old('cupo_estimado', $evento->cupo_estimado) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label" for="fecha_inicio">Fecha inicio</label>
        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', optional($evento->fecha_inicio)->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="fecha_fin">Fecha fin</label>
        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin', optional($evento->fecha_fin)->format('Y-m-d')) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label" for="hora_inicio">Hora inicio</label>
        <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', $evento->hora_inicio ? substr($evento->hora_inicio, 0, 5) : null) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label" for="hora_fin">Hora fin</label>
        <input type="time" class="form-control" id="hora_fin" name="hora_fin" value="{{ old('hora_fin', $evento->hora_fin ? substr($evento->hora_fin, 0, 5) : null) }}">
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('eventos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar evento</button>
</div>
