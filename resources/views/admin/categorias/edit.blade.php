@extends('layouts.admin')
@section('title', 'Editar categoría')
@section('content')

        <div class="card formcard">
            <h2>Editar categoría</h2>
            <p>Modifica los datos de la categoría seleccionada.</p>

            @if ($errors->any())
                <div class="alert-error">
                    Revisa los campos marcados antes de continuar.
                </div>
            @endif

            <form
                action="{{ route('admin.categorias.update', $categoria) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <label for="nombre">Nombre de la categoría *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $categoria->nombre) }}"
                    maxlength="100"
                    required
                    @readonly(in_array(mb_strtolower(trim($categoria->nombre)),array_merge(array_keys(\App\Support\CatalogoConfig::opciones()['subcategoriasPorCategoria']),['arena','arenas']),true))
                >
                @if(in_array(mb_strtolower(trim($categoria->nombre)),array_merge(array_keys(\App\Support\CatalogoConfig::opciones()['subcategoriasPorCategoria']),['arena','arenas']),true))<small class="muted">Familia principal: su nombre se conserva para mantener las subcategorías y filtros.</small>@endif
                @error('nombre')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="descripcion">Descripción</label>
                <textarea
                    id="descripcion"
                    name="descripcion"
                >{{ old('descripcion', $categoria->descripcion) }}</textarea>
                @error('descripcion')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label>Imagen actual</label>

                @if ($categoria->imagen)
                    <img
                        src="{{ asset('storage/' . $categoria->imagen) }}"
                        alt="{{ $categoria->nombre }}"
                        class="imagen-actual"
                    >
                @else
                    <p>Esta categoría todavía no tiene imagen.</p>
                @endif

                <label for="imagen">Cambiar imagen (opcional)</label>
                <input
                    type="file"
                    id="imagen"
                    name="imagen"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                @error('imagen')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="estado">Estado *</label>
                <select id="estado" name="estado" required>
                    <option
                        value="1"
                        @selected(old('estado', (string) (int) $categoria->estado) == '1')
                    >
                        Activo
                    </option>
                    <option
                        value="0"
                        @selected(old('estado', (string) (int) $categoria->estado) == '0')
                    >
                        Inactivo
                    </option>
                </select>
                @error('estado')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>

                    <a
                        href="{{ route('admin.categorias.index') }}"
                        class="btn btn-secondary"
                    >
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    
@endsection
