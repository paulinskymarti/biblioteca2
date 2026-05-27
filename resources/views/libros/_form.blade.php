@csrf

<div class="mb-3">
    <label for="titulo" class="form-label">Titulo</label>
    <input type="text" id="titulo" name="titulo" class="form-control" value="{{ old('titulo', $libro->titulo ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="isbn" class="form-label">ISBN</label>
    <input type="text" id="isbn" name="isbn" class="form-control" value="{{ old('isbn', $libro->isbn ?? '') }}">
</div>

<div class="mb-3">
    <label for="anio_publicacion" class="form-label">Año de publicacion</label>
    <input type="number" id="anio_publicacion" name="anio_publicacion" class="form-control" value="{{ old('anio_publicacion', $libro->anio_publicacion ?? '') }}">
</div>

<div class="mb-3">
    <label for="categoria_id" class="form-label">Categoría</label>
    <select id="categoria_id" name="categoria_id" class="form-select" required>
        <option value="">Seleccione una categoría</option>
        @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $libro->categoria_id ?? '') == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="autores" class="form-label">Autores (uno o mas)</label>
    @php
        $autoresSeleccionados = old('autores', isset($libro) ? $libro->autores->pluck('id')->all() : []);
    @endphp
    <select id="autores" name="autores[]" class="form-select" multiple required>
        @foreach($autores as $autor)
            <option value="{{ $autor->id }}" @selected(in_array($autor->id, $autoresSeleccionados))>
                {{ $autor->nombre }}
            </option>
        @endforeach
    </select>
    <small class="text-muted">Usa Ctrl/Cmd para seleccionar varios autores.</small>
</div>

<div class="mb-3">
    <label for="resumen" class="form-label">Resumen</label>
    <textarea id="resumen" name="resumen" rows="4" class="form-control">{{ old('resumen', $libro->resumen ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label for="portada" class="form-label">Portada del Libro</label>
    <input type="file" name="portada" id="portada" class="form-control">
</div>

<button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Guardar' }}</button>
<a href="{{ route('libros.index') }}" class="btn btn-secondary">Cancelar</a>
