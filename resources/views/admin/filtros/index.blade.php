@extends('layouts.admin')
@section('title', 'Filtros del catálogo')
@section('content')
<div class="topbar">
    <div>
        <h2>Gestión de filtros</h2>
        <p>Administra las opciones que se muestran en el catálogo y en el registro de productos.</p>
    </div>
    <a class="btn" href="{{ route('admin.filtros.create') }}">+ Nuevo filtro</a>
</div>

@if(session('success'))
    <div class="alerta">{{ session('success') }}</div>
@endif

<form method="GET" class="toolbar" style="flex-wrap:wrap">
    <input name="buscar" placeholder="Buscar valor o grupo" value="{{ request('buscar') }}">
    <select name="subcategoria">
        <option value="">Todas las subcategorías</option>
        @foreach($grupos as $sub => $opciones)
            <option value="{{ $sub }}" @selected(request('subcategoria') === $sub)>{{ mb_convert_case($sub, MB_CASE_TITLE) }}</option>
        @endforeach
    </select>
    <select name="activo">
        <option value="">Todos los estados</option>
        <option value="1" @selected(request('activo') === '1')>Activo</option>
        <option value="0" @selected(request('activo') === '0')>Inactivo</option>
    </select>
    <button class="btn">Buscar</button>
    <a href="{{ route('admin.filtros.index') }}">Limpiar</a>
</form>

<div class="tablewrap">
    <table>
        <thead>
            <tr>
                <th>Subcategoría</th>
                <th>Grupo</th>
                <th>Opción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($filtros as $filtro)
                <tr>
                    <td>{{ mb_convert_case($filtro->subcategoria, MB_CASE_TITLE) }}</td>
                    <td>{{ $filtro->grupo }}</td>
                    <td>{{ $filtro->valor }}</td>
                    <td>
                        <span class="estado {{ $filtro->activo ? 'activo' : 'inactivo' }}">
                            {{ $filtro->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>
                        <a class="btn btn-edit" href="{{ route('admin.filtros.edit', $filtro) }}">Editar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay filtros que coincidan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @include('partials.admin-pagination', ['items' => $filtros])
</div>
@endsection