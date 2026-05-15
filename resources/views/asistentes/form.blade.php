@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="evento_id">Evento</label>
        <select class="form-select" id="evento_id" name="evento_id" required>
            <option value="">Seleccionar evento</option>
            @foreach ($eventos as $eventoOption)
                <option value="{{ $eventoOption->id }}" @selected((int) old('evento_id', $asistente->evento_id) === $eventoOption->id)>{{ $eventoOption->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="apellido">Apellido</label>
        <input type="text" class="form-control" id="apellido" name="apellido" value="{{ old('apellido', $asistente->apellido) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="nombre">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $asistente->nombre) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="dni">DNI</label>
        <input type="text" class="form-control" id="dni" name="dni" value="{{ old('dni', $asistente->dni) }}">
    </div>
    <div class="col-md-5">
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $asistente->email) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="telefono">Telefono</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $asistente->telefono) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="institucion">Institucion</label>
        <input type="text" class="form-control" id="institucion" name="institucion" value="{{ old('institucion', $asistente->institucion) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="categoria">Categoria</label>
        <input type="text" class="form-control" id="categoria" name="categoria" value="{{ old('categoria', $asistente->categoria) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="estado_pago">Estado de pago</label>
        <select class="form-select" id="estado_pago" name="estado_pago" required>
            @foreach (['pendiente' => 'Pendiente', 'pagado' => 'Pagado', 'exento' => 'Exento'] as $value => $label)
                <option value="{{ $value }}" @selected(old('estado_pago', $asistente->estado_pago) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="observaciones">Observaciones</label>
        <textarea class="form-control" id="observaciones" name="observaciones" rows="3">{{ old('observaciones', $asistente->observaciones) }}</textarea>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar asistente</button>
</div>
