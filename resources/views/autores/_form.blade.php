@csrf

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $autor->nombre ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="biografia" class="form-label">Biografia</label>
    <textarea id="biografia" name="biografia" rows="4" class="form-control">{{ old('biografia', $autor->biografia ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Guardar' }}</button>
<a href="{{ route('autores.index') }}" class="btn btn-secondary">Cancelar</a>
