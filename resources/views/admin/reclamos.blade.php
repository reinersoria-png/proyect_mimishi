@extends('layouts.admin')
@section('title', 'Atención de reclamos')
@section('content')
<p class="muted">Consulta las solicitudes de los clientes y registra una respuesta.</p>
<form method="GET" action="{{ route('admin.reclamos.index') }}" class="toolbar">
    <input name="buscar" aria-label="Buscar reclamo o cliente" placeholder="Reclamo o cliente" maxlength="100" value="{{ request('buscar') }}">
    <select name="estado" aria-label="Estado del reclamo">
        <option value="">Todos los estados</option>
        @foreach(['pendiente'=>'Pendiente','en_revision'=>'En revisión','resuelto'=>'Resuelto'] as $valor=>$texto)
            <option value="{{ $valor }}" @selected(request('estado') === $valor)>{{ $texto }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn">Filtrar</button>
    <a class="btn secondary" href="{{ route('admin.reclamos.index') }}">Limpiar</a>
</form>
@php
    $estados = ['pendiente'=>'Pendiente','en_revision'=>'En revisión','resuelto'=>'Resuelto'];
@endphp
@forelse($reclamos as $r)
    <section class="card reclamo-card">
        <div class="reclamo-header">
            <div>
                <small class="muted">{{ ucfirst($r->tipo) }} · {{ \Illuminate\Support\Carbon::parse($r->fecha_presentacion, 'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}</small>
                <h2>{{ $r->numero_reclamo }}</h2>
            </div>
            <span class="pill reclamo-{{ $r->estado }}">{{ $estados[$r->estado] ?? ucfirst(str_replace('_',' ',$r->estado)) }}</span>
        </div>
        <div class="reclamo-info">
            <div><small class="muted">Cliente</small><strong>{{ $r->nombre_cliente }}</strong><span>{{ $r->email }}</span></div>
            <div><small class="muted">Pedido asociado</small><strong>{{ $r->numero_pedido ?: 'Sin pedido asociado' }}</strong></div>
        </div>
        <div class="reclamo-info reclamo-detalle">
            <div><strong>Descripción</strong><p>{{ $r->descripcion }}</p></div>
            <div><strong>Solución solicitada</strong><p>{{ $r->pedido_cliente }}</p></div>
        </div>
        @if($r->estado !== 'resuelto')
            <form class="reclamo-respuesta" method="POST" action="{{ route('admin.reclamos.update', $r->id) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="reclamo_formulario" value="{{ $r->id }}">
                <h3>Respuesta al cliente</h3>
                <label for="estado-{{ $r->id }}">Estado</label>
                <select id="estado-{{ $r->id }}" name="estado" required>
                    <option value="en_revision" @selected((old('reclamo_formulario') == $r->id ? old('estado') : $r->estado) !== 'resuelto')>En revisión</option>
                    <option value="resuelto" @selected(old('reclamo_formulario') == $r->id && old('estado') === 'resuelto')>Resuelto</option>
                </select>
                <label for="respuesta-{{ $r->id }}">Respuesta</label>
                <textarea id="respuesta-{{ $r->id }}" name="respuesta" rows="4" maxlength="2000" placeholder="Escribe la respuesta que recibirá el cliente..." required>{{ old('reclamo_formulario') == $r->id ? old('respuesta', $r->respuesta) : $r->respuesta }}</textarea>
                <div class="actions"><button class="btn" type="submit">Guardar respuesta</button></div>
            </form>
        @else
            <div class="reclamo-respuesta"><h3>Respuesta registrada</h3><p>{{ $r->respuesta }}</p></div>
        @endif
    </section>
@empty
    <div class="card">No hay reclamos con los filtros seleccionados.</div>
@endforelse

@include('partials.admin-pagination', ['items' => $reclamos])
@endsection
