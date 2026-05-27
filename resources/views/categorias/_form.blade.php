@csrf

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $categoria->nombre ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripcion</label>
    <textarea id="descripcion" name="descripcion" rows="4" class="form-control">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Guardar' }}</button>
<a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
