<!-- Nombre de la Carrera -->
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre de la Carrera</label>
    <input type="text" name="nombre" id="nombre" class="form-control" 
           value="{{ old('nombre', $carrera->nombre ?? '') }}" required>
</div>

<!-- Descripción -->
<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required>{{ old('descripcion', $carrera->descripcion ?? '') }}</textarea>
</div>