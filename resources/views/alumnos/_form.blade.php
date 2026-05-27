<!-- DNI -->
<div class="mb-3">
    <label for="dni" class="form-label">DNI</label>
    {{-- El segundo parámetro de old() es un valor "por defecto". Si $alumno existe (estamos editando), usa su DNI. Si no (estamos creando), usa un string vacío. --}}
    <input type="text" name="dni" id="dni" class="form-control" 
           value="{{ old('dni', $alumno->dni ?? '') }}" required>
</div>

<!-- Nombre -->
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" name="nombre" id="nombre" class="form-control" 
           value="{{ old('nombre', $alumno->nombre ?? '') }}" required>
</div>

<!-- Apellido -->
<div class="mb-3">
    <label for="apellido" class="form-label">Apellido</label>
    <input type="text" name="apellido" id="apellido" class="form-control" 
           value="{{ old('apellido', $alumno->apellido ?? '') }}" required>
</div>

<!-- Dirección -->
<div class="mb-3">
    <label for="direccion" class="form-label">Dirección</label>
    <input type="text" name="direccion" id="direccion" class="form-control" 
           value="{{ old('direccion', $alumno->direccion ?? '') }}" required>
</div>

<!-- Selector de Carrera -->
<div class="mb-3">
    <label for="carrera_id" class="form-label">{{__('alumno.career')}}</label>
    <select name="carrera_id" id="carrera_id" class="form-select" required>
        <option value="">-- Seleccione una carrera --</option>
        @foreach($carreras as $carrera)
            {{-- Usamos el ?? null para que no tire error si estamos creando un alumno nuevo --}}
            <option value="{{ $carrera->id }}" 
                {{ (old('carrera_id', $alumno->carrera_id ?? null) == $carrera->id) ? 'selected' : '' }}>
                {{ $carrera->nombre }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="imagen" class="form-label">Foto de Perfil</label>
    <input type="file" name="imagen" id="imagen" class="form-control">
</div>