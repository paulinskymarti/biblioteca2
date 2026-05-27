<!-- Selector de Alumno -->
<div class="mb-3">
    <label for="alumno_id" class="form-label">Alumno</label>
    <select name="alumno_id" id="alumno_id" class="form-select" required>
        <option value="">-- Seleccione al alumno --</option>
        @foreach($alumnos as $alumno)
            <option value="{{ $alumno->id }}" 
                {{ (old('alumno_id', $pedido->alumno_id ?? '') == $alumno->id) ? 'selected' : '' }}>
                {{ $alumno->dni }} - {{ $alumno->apellido }}, {{ $alumno->nombre }}
            </option>
        @endforeach
    </select>
</div>

<!-- Selector de Libro -->
<div class="mb-3">
    <label for="libro_id" class="form-label">Libro solicitado</label>
    <select name="libro_id" id="libro_id" class="form-select" required>
        <option value="">-- Seleccione el libro --</option>
        @foreach($libros as $libro)
            <option value="{{ $libro->id }}" 
                {{ (old('libro_id', $pedido->libro_id ?? '') == $libro->id) ? 'selected' : '' }}>
                {{ $libro->titulo }}
            </option>
        @endforeach
    </select>
</div>

<!-- Fecha del Pedido -->
<div class="mb-3">
    <label for="fecha" class="form-label">Fecha</label>
    {{-- Si es un pedido nuevo, le ponemos la fecha de hoy por defecto --}}
    <input type="date" name="fecha" id="fecha" class="form-control" 
           value="{{ old('fecha', $pedido->fecha ?? date('Y-m-d')) }}" required>
</div>