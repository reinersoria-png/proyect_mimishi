@extends('layouts.admin')
@section('title', 'Nueva categoría')
@section('content')

        <div class="card formcard">
            <h2>Registrar nueva categoría</h2>
            <p>Completa los datos de la categoría.</p>

            @if ($errors->any())
                <div class="alert-error">
                    Revisa los campos marcados antes de continuar.
                </div>
            @endif

            <form
                action="{{ route('admin.categorias.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <label for="nombre">Nombre de la categoría *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    maxlength="100"
                    required
                >
                @error('nombre')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="descripcion">Descripción</label>
                <textarea
                    id="descripcion"
                    name="descripcion"
                >{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="imagen">Imagen de la categoría</label>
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
                    <option value="1" @selected(old('estado', '1') == '1')>
                        Activo
                    </option>
                    <option value="0" @selected(old('estado') === '0')>
                        Inactivo
                    </option>
                </select>
                @error('estado')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        Guardar categoría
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
