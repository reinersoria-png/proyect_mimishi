@extends('layouts.admin')
@section('title', $filtro->exists ? 'Editar filtro' : 'Nuevo filtro')
@section('content')
<div class="topbar"><div><h2>{{ $filtro->exists ? 'Editar filtro' : 'Nuevo filtro' }}</h2><p>Las opciones activas se muestran en el catálogo y en los productos.</p></div><a class="btn btn-edit" href="{{ route('admin.filtros.index') }}">Volver</a></div>
<div class="card">
@if($errors->any())<div class="alerta">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="POST" action="{{ $filtro->exists ? route('admin.filtros.update', $filtro) : route('admin.filtros.store') }}" style="display:grid;gap:16px;max-width:650px">
    @csrf
    @if($filtro->exists) @method('PUT') @endif
    <label>Subcategoría<select id="subcategoria" name="subcategoria" required @disabled($filtro->exists)><option value="">Selecciona una subcategoría</option>@foreach($grupos as $sub => $opciones)<option value="{{ $sub }}" @selected(old('subcategoria',$filtro->subcategoria) === $sub)>{{ mb_convert_case($sub, MB_CASE_TITLE) }}</option>@endforeach</select></label>
    <label>Grupo<select id="grupo" name="grupo" required @disabled($filtro->exists)><option value="">Selecciona un grupo</option>@foreach($grupos[is_string(old('subcategoria',$filtro->subcategoria)) ? old('subcategoria',$filtro->subcategoria) : ''] ?? [] as $grupo)<option value="{{ $grupo }}" @selected(old('grupo',$filtro->grupo) === $grupo)>{{ $grupo }}</option>@endforeach</select></label>
    <label>Valor del filtro<input name="valor" required maxlength="100" value="{{ old('valor',$filtro->valor) }}" placeholder="Ej. Vainilla"></label>
    <label>Estado<select name="activo"><option value="1" @selected((string)old('activo',(int)$filtro->activo) === '1')>Activo</option><option value="0" @selected((string)old('activo',(int)$filtro->activo) === '0')>Inactivo</option></select></label>
    @if($filtro->exists)<p>Si cambias el valor, se actualiza también en los productos que ya lo tienen. Desactivar lo oculta sin borrar el historial.</p>@endif
    <div><button class="btn" type="submit">Guardar filtro</button></div>
</form></div>
<script>
const gruposFiltro = @json($grupos);
const subFiltro = document.getElementById('subcategoria');
const grupoFiltro = document.getElementById('grupo');
subFiltro.addEventListener('change', () => {
    grupoFiltro.replaceChildren(new Option('Selecciona un grupo',''));
    for (const grupo of gruposFiltro[subFiltro.value] || []) grupoFiltro.add(new Option(grupo,grupo));
});
</script>
@endsection
