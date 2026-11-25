@extends('layouts.admin')
@section('title', 'Producto')
@section('content')

    <div class="card formcard">
        <h2>{{ $producto->exists ? 'Editar producto' : 'Registrar producto' }}</h2>

        <form
            method="POST" enctype="multipart/form-data"
            action="{{ $producto->exists ? route('admin.productos.update', $producto) : route('admin.productos.store') }}"
        >
            @csrf
            @if($producto->exists)
                @method('PUT')
            @endif

            <label for="categoria_id">Categoría *</label>
            <select name="categoria_id" id="categoria_id" required>
                <option value="">Selecciona una categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id') <div class="error">{{ $message }}</div> @enderror

            <div class="formgrid">
                <div>
                    <label for="sku">SKU *</label>
                    <input id="sku" name="sku" required maxlength="50"
                        value="{{ old('sku', $producto->sku) }}">
                    @error('sku') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="nombre">Nombre *</label>
                    <input id="nombre" name="nombre" required maxlength="200"
                        value="{{ old('nombre', $producto->nombre) }}">
                    @error('nombre') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion">{{ old('descripcion', $producto->descripcion) }}</textarea>
            @error('descripcion') <div class="error">{{ $message }}</div> @enderror

            <div class="formgrid">
                <div>
                    <label for="marca">Marca</label>
                    <input id="marca" name="marca" maxlength="100"
                        value="{{ old('marca', $producto->marca) }}">
                    @error('marca') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="presentacion">Presentación</label>
                    <input id="presentacion" name="presentacion" maxlength="100"
                        value="{{ old('presentacion', $producto->presentacion) }}">
                    @error('presentacion') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="formgrid">
                <div>
                    <label for="precio">Precio (S/) *</label>
                    <input type="number" step="0.01" min="0" id="precio"
                        name="precio" required
                        value="{{ old('precio', $producto->precio) }}">
                    @error('precio') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="estado">Estado *</label>
                    <select name="estado" id="estado" required>
                        <option value="1" @selected(old('estado', $producto->exists ? (string)(int)$producto->estado : '1') == '1')>Activo</option>
                        <option value="0" @selected(old('estado', $producto->exists ? (string)(int)$producto->estado : '1') == '0')>Inactivo</option>
                    </select>
                    @error('estado') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="formgrid"><div><label for="stock_actual">Stock actual *</label><input type="number" id="stock_actual" name="stock_actual" min="0" max="1000000" value="{{ old('stock_actual',$producto->inventario?->stock_actual ?? 0) }}" required></div><div><label for="stock_minimo">Stock mínimo *</label><input type="number" id="stock_minimo" name="stock_minimo" min="0" max="1000000" value="{{ old('stock_minimo',$producto->inventario?->stock_minimo ?? 5) }}" required></div></div>
            <label for="imagen">Imagen del producto (opcional)</label>@if($imagen)<img class="thumb" src="{{ asset('storage/'.$imagen) }}" alt="Imagen actual">@endif<input id="imagen" type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
            <div class="actions">
                <button type="submit" class="btn primary">
                    {{ $producto->exists ? 'Guardar cambios' : 'Registrar producto' }}
                </button>
                <a class="btn secondary" href="{{ route('admin.productos.index') }}">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

@endsection
