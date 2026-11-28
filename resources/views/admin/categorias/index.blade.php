@extends('layouts.admin')
@section('title', 'Categorías')
@section('content')
<form method="GET" class="toolbar" style="flex-wrap:wrap"><input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar categoría"><select name="estado" aria-label="Estado"><option value="">Todos los estados</option><option value="1" @selected(request('estado')==='1')>Activos</option><option value="0" @selected(request('estado')==='0')>Inactivos</option></select><button>Filtrar</button><a href="{{ route('admin.categorias.index') }}">Limpiar</a></form>

    <div class="topbar">
        <div>
            <h2>Gestión de categorías</h2>
            <p>Administra las categorías de productos para gatos.</p>
        </div>

        <a href="{{ route('admin.categorias.create') }}" class="btn">
            + Nueva categoría
        </a>
    </div>

    @if (session('success'))
        <div class="alerta">
            {{ session('success') }}
        </div>
    @endif

    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categorias as $categoria)
                    <tr>
                        <td>
                            @if ($categoria->imagen)
                                <img
                                    src="{{ asset('storage/' . $categoria->imagen) }}"
                                    alt="{{ $categoria->nombre }}"
                                    width="60"
                                    height="60"
                                    style="object-fit:cover;border-radius:8px;"
                                >
                            @else
                                Sin imagen
                            @endif
                        </td>

                        <td>{{ $categoria->nombre }}</td>
                        <td>{{ $categoria->descripcion ?? 'Sin descripción' }}</td>

                        <td>
                            <span class="estado {{ $categoria->estado ? 'activo' : 'inactivo' }}">
                                {{ $categoria->estado ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.categorias.edit', $categoria) }}"
                                class="btn btn-edit"
                            >
                                Editar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Todavía no hay categorías registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            @include('partials.admin-pagination',['items'=>$categorias])
        </div>
    </div>

@endsection
