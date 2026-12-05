@extends('layouts.admin')
@section('title', 'Delivery')

@section('content')
@php
    $estados = [
        'pendiente'       => 'Pendiente',
        'en_preparacion'  => 'En preparación',
        'listo_despacho'  => 'Listo para despacho',
        'en_camino'       => 'En camino',
        'cliente_ausente' => 'Cliente ausente',
        'reprogramado'    => 'Reprogramado',
        'entregado'       => 'Entregado',
        'cancelado'       => 'Cancelado',
    ];
@endphp

<div class="topbar">
    <form method="GET" class="toolbar" style="margin-bottom: 0;">
        <select name="estado" aria-label="Estado">
            <option value="">Todos los estados</option>
            @foreach($estados as $clave => $label)
                <option value="{{ $clave }}" @selected($estado === $clave)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn">Filtrar</button>
        @if($estado)
            <a href="{{ route('admin.delivery.index') }}" class="link-btn" style="font-size: 13px;">Limpiar</a>
        @endif
    </form>

    <div class="actions">
        <a class="btn" href="{{ route('admin.delivery.horarios') }}">Gestionar horarios</a>
        <a class="btn secondary" href="{{ route('admin.pedidos.index') }}">Todos los pedidos</a>
    </div>
</div>

<div class="tablewrap">
    <table>
        <thead>
            <tr>
                <th>Pedido / Seguimiento</th>
                <th>Destinatario</th>
                <th>Zona / Modalidad</th>
                <th>Transporte</th>
                <th>Estado</th>
                <th>Fecha programada</th>
                <th style="text-align: right;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($envios as $e)
                <tr>
                    <td>
                        <strong>{{ $e->numero_pedido }}</strong><br>
                        <small class="muted">{{ $e->codigo_seguimiento }}</small>
                    </td>
                    <td>{{ $e->destinatario }}</td>
                    <td>
                        {{ $e->zona }}<br>
                        <small class="muted">{{ $e->tipo_envio === 'propio' ? 'Reparto propio' : 'Externo' }}</small>
                    </td>
                    <td>{{ $e->transportista ?? 'Sin asignar' }}</td>
                    <td>
                        <span class="pill pill-{{ $e->estado }}" style="margin-bottom: 0;">
                            {{ $estados[$e->estado] ?? $e->estado }}
                        </span>
                    </td>
                    <td>
                        {{ $e->fecha_programada ? \Illuminate\Support\Carbon::parse($e->fecha_programada)->setTimezone('America/Lima')->format('d/m/Y H:i') : 'Sin horario' }}
                    </td>
                    <td style="text-align: right;">
                        <a class="btn secondary" href="{{ route('admin.pedidos.show', $e->pedido_id) }}">Gestionar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px;" class="muted">
                        No hay envíos registrados en esta vista.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @include('partials.admin-pagination', ['items' => $envios])
</div>
@endsection