@extends('layouts.admin')
@section('title', 'Detalle del pedido ' . $pedido->numero_pedido)

@section('content')
    {{-- CABECERA SUPERIOR DEL PEDIDO --}}
    <div class="order-topbar">
        <div class="order-topbar-left">
            <a class="btn secondary" href="{{ route('admin.pedidos.index') }}">&larr; Volver a pedidos</a>
            <h2 class="order-code">{{ $pedido->numero_pedido }}</h2>
            <span class="pill pill-{{ $pedido->estado }}">
                {{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}
            </span>
        </div>
        @if($pedido->created_at)
            <span class="muted" style="font-size: 13.5px;">
                Registrado el {{ $pedido->created_at->setTimezone('America/Lima')->format('d/m/Y H:i') }}
            </span>
        @endif
    </div>

    {{-- ALERTA DE REEMBOLSO (SI EXISTE) --}}
    @if($reembolso)
        <div class="card" style="border-left: 4px solid #ff8a00;">
            <div class="card-header">
                <h3>Solicitud de reembolso</h3>
                <span class="pill {{ $reembolso->estado === 'pendiente' ? 'pill-pendiente' : 'ok' }}">
                    {{ ucfirst($reembolso->estado) }} · S/ {{ number_format($reembolso->monto, 2) }}
                </span>
            </div>
            <p style="margin: 0 0 12px;"><strong>Motivo:</strong> {{ $reembolso->motivo }}</p>
            @if($reembolso->estado === 'pendiente')
                <form method="POST" action="{{ route('admin.pedidos.reembolso', $pedido->id) }}" onsubmit="return confirm('¿Confirmar devolución de prueba (sin movimiento bancario)?')">
                    @csrf
                    <button class="btn" type="submit">Autorizar reembolso</button>
                </form>
            @endif
        </div>
    @endif

    {{-- CUERPO PRINCIPAL EN 2 COLUMNAS --}}
    <div class="order-layout">

        {{-- COLUMNA IZQUIERDA: PRODUCTOS + GESTIÓN DELIVERY --}}
        <div class="order-main">
            <div class="tablewrap">
                <div style="padding: 18px 20px 12px; border-bottom: 1px solid #f2e8df; display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0;">Productos del pedido</h3>
                    <span class="muted" style="font-size: 13px;">{{ $pedido->detalles->count() }} {{ $pedido->detalles->count() === 1 ? 'artículo' : 'artículos' }}</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th style="text-align: center;">Cant.</th>
                            <th style="text-align: right;">Precio unit.</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedido->detalles as $d)
                            <tr>
                                <td><strong>{{ $d->nombre_producto }}</strong></td>
                                <td style="text-align: center;">{{ $d->cantidad }}</td>
                                <td style="text-align: right;">S/ {{ number_format($d->precio_unitario, 2) }}</td>
                                <td style="text-align: right;"><strong>S/ {{ number_format($d->subtotal, 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- BLOQUE DE GESTIÓN DE DELIVERY --}}
            @include('admin.delivery.gestion')
        </div>

        {{-- COLUMNA DERECHA: CLIENTE, TOTALES, PAGO E HISTORIAL --}}
        <aside class="order-sidebar" style="background: transparent; color: inherit; padding: 0;">
            {{-- TARJETA: CLIENTE Y ENTREGA --}}
            <div class="card">
                <div class="card-header">
                    <h3>Cliente y dirección de entrega</h3>
                </div>
                <div class="info-list">
                    <div class="info-row">
                        <span class="info-label">Cliente</span>
                        <span class="info-val">{{ $pedido->user?->name ?? '—' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Correo</span>
                        <span class="info-val">{{ $pedido->user?->email ?? '—' }}</span>
                    </div>
                    <hr class="soft-divider" style="margin: 6px 0;">
                    <div class="info-row">
                        <span class="info-label">Destinatario</span>
                        <span class="info-val">{{ $pedido->destinatario }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teléfono</span>
                        <span class="info-val">{{ $pedido->telefono_entrega }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Dirección</span>
                        <span class="info-val">
                            {{ $pedido->direccion_entrega }}<br>
                            <small class="muted">{{ $pedido->distrito_entrega }}, {{ $pedido->provincia_entrega }}, {{ $pedido->departamento_entrega }}</small>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Referencia</span>
                        <span class="info-val">{{ $pedido->referencia_entrega ?: '—' }}</span>
                    </div>
                </div>
            </div>

            {{-- TARJETA: RESUMEN FINANCIERO Y PAGO --}}
            <div class="card">
                <div class="card-header">
                    <h3>Resumen y pago</h3>
                </div>
                <span class="env-badge">Entorno de pruebas · sin cargos reales</span>

                <div class="totals-box">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>S/ {{ number_format($pedido->subtotal, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span>Descuento</span>
                        <span>- S/ {{ number_format($pedido->descuento, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span>Costo de envío</span>
                        <span>S/ {{ number_format($pedido->costo_envio, 2) }}</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total pagado</span>
                        <span>S/ {{ number_format($pedido->total, 2) }}</span>
                    </div>
                </div>

                <hr class="soft-divider">
                <h3 style="margin-bottom: 10px;">Detalle de pago</h3>
                @forelse($pedido->pagos as $p)
                    <div class="info-row" style="margin-bottom: 6px;">
                        <span class="info-label" style="text-transform: uppercase; font-weight: 700;">{{ $p->metodo_pago }}</span>
                        <span class="info-val">
                            <span class="pill pill-{{ $p->estado }}">{{ ucfirst($p->estado) }}</span>
                            &nbsp;S/ {{ number_format($p->monto, 2) }}
                        </span>
                    </div>
                @empty
                    <p class="muted" style="margin: 0; font-size: 13.5px;">No hay pagos registrados.</p>
                @endforelse

                @if($pedido->envios->isNotEmpty())
                    <hr class="soft-divider">
                    <h3 style="margin-bottom: 10px;">Envíos asociados</h3>
                    @foreach($pedido->envios as $e)
                        <div class="kpi-box" style="margin-bottom: 8px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <strong>{{ $e->numero_envio }}</strong>
                                <span class="pill pill-{{ $e->estado }}">{{ ucfirst(str_replace('_', ' ', $e->estado)) }}</span>
                            </div>
                            <small style="margin-top: 4px; margin-bottom: 0;">Tracking: <strong>{{ $e->codigo_seguimiento }}</strong></small>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- TARJETA: HISTORIAL DE ESTADOS DEL PEDIDO --}}
            <div class="card">
                <div class="card-header">
                    <h3>Historial de estados</h3>
                </div>
                @if($pedido->estados->isNotEmpty())
                    <div class="timeline">
                        @foreach($pedido->estados->sortByDesc('created_at') as $e)
                            <div class="timeline-item">
                                <div class="timeline-head">
                                    <span class="timeline-title">{{ ucfirst(str_replace('_', ' ', $e->estado_nuevo)) }}</span>
                                    <span class="timeline-date">{{ $e->created_at->setTimezone('America/Lima')->format('d/m/Y H:i') }}</span>
                                </div>
                                @if($e->observacion)
                                    <p class="timeline-desc">{{ $e->observacion }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="muted" style="margin: 0; font-size: 13.5px;">Sin historial registrado.</p>
                @endif
            </div>
        </aside>
    </div>
@endsection