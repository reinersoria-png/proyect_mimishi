@if($envio)
@php
    $etiquetas = [
        'pendiente'       => 'Pendiente de preparación',
        'en_preparacion'  => 'En preparación',
        'listo_despacho'  => 'Listo para despacho',
        'en_camino'       => 'En camino',
        'entregado'       => 'Entregado',
        'cliente_ausente' => 'Cliente ausente',
        'reprogramado'    => 'Reprogramado',
        'cancelado'       => 'Cancelado',
    ];
    $acciones = [
        'pendiente'      => 'Iniciar preparación',
        'en_preparacion' => 'Marcar listo para despacho',
        'listo_despacho' => 'Iniciar reparto',
        'reprogramado'   => 'Reiniciar reparto',
        'en_camino'      => 'Confirmar entrega',
    ];
    $editable = $pedido->fecha_pago && !$pedido->fecha_cancelacion && !in_array($envio->estado, ['entregado', 'cancelado']);
@endphp

<section class="card">
    <div class="card-header">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <h2>Gestión de delivery</h2>
            <span class="pill pill-{{ $envio->estado }}">{{ $etiquetas[$envio->estado] ?? $envio->estado }}</span>
        </div>
        <a class="btn secondary" href="{{ route('admin.delivery.index') }}">Ver entregas</a>
    </div>

    {{-- DATOS CLAVE DEL ENVÍO --}}
    <div class="kpi-strip">
        <div class="kpi-box">
            <small>Código de seguimiento</small>
            <strong>{{ $envio->codigo_seguimiento }}</strong>
        </div>
        <div class="kpi-box">
            <small>Modalidad</small>
            <span>{{ $envio->tipo_envio === 'propio' ? 'Reparto propio' : 'Transportista externo' }}</span>
        </div>
        <div class="kpi-box">
            <small>Horario reservado (Perú)</small>
            <span>
                @if($reserva)
                    {{ \Illuminate\Support\Carbon::parse($reserva->fecha)->format('d/m/Y') }} · {{ substr($reserva->hora_inicio, 0, 5) }} – {{ substr($reserva->hora_fin, 0, 5) }}
                @else
                    Sin horario vigente
                @endif
            </span>
        </div>
        <div class="kpi-box">
            <small>Transporte</small>
            <span>{{ $envio->transportista?->nombre ?? 'Sin asignar' }}</span>
        </div>
    </div>

    {{-- CONTROLES DE ASIGNACIÓN Y AVANCE --}}
    @if($editable)
        @if(in_array($envio->estado, ['pendiente', 'en_preparacion', 'listo_despacho', 'reprogramado', 'cliente_ausente']))
            <form method="POST" action="{{ route('admin.delivery.actualizar', $pedido->id) }}" class="inline-assign">
                @csrf
                <input type="hidden" name="accion" value="asignar">
                <input type="hidden" name="estado_esperado" value="{{ $envio->estado }}">
                <div class="field-grow">
                    <label for="transporte">Transporte asignado</label>
                    <select id="transporte" name="transportista_id" required>
                        <option value="">Seleccionar transportista...</option>
                        @foreach($transportistas as $t)
                            <option value="{{ $t->id }}" @selected($envio->transportista_id == $t->id)>{{ $t->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-dark">Asignar transporte</button>
            </form>
        @endif

        @if(isset($acciones[$envio->estado]) || $envio->estado === 'cliente_ausente')
            <form method="POST" action="{{ route('admin.delivery.actualizar', $pedido->id) }}">
                @csrf
                <input type="hidden" name="estado_esperado" value="{{ $envio->estado }}">
                <div class="formgrid">
                    <div>
                        <label for="ubicacion">Ubicación informativa (opcional)</label>
                        <input id="ubicacion" name="ubicacion" maxlength="200" placeholder="Ej. Santa Anita">
                    </div>
                    <div>
                        <label for="observacion">Nota visible al cliente (opcional)</label>
                        <input id="observacion" name="observacion" maxlength="500" placeholder="Ej. Pedido listo para salir">
                    </div>
                </div>
                <div class="actions" style="margin-top: 16px; margin-bottom: 0;">
                    @if(isset($acciones[$envio->estado]))
                        <button type="submit" class="btn" name="accion" value="avanzar">{{ $acciones[$envio->estado] }}</button>
                    @endif
                    @if($envio->estado === 'en_camino')
                        <button class="btn secondary" type="submit" name="accion" value="ausente" onclick="return confirm('¿Registrar cliente ausente y buscar el siguiente horario?')">
                            Registrar cliente ausente
                        </button>
                    @endif
                    @if($envio->estado === 'cliente_ausente')
                        <button class="btn" type="submit" name="accion" value="reprogramar">Buscar nuevo horario</button>
                        <a class="btn secondary" href="{{ route('admin.delivery.horarios') }}">Gestionar horarios</a>
                    @endif
                </div>
            </form>
        @endif
        <hr class="soft-divider">
    @endif

    {{-- LÍNEA DE TIEMPO DE EVENTOS DE SEGUIMIENTO --}}
    <h3>Eventos de seguimiento</h3>
    @if($envio->seguimientos->isNotEmpty())
        <div class="timeline">
            @foreach($envio->seguimientos->sortByDesc('id') as $evento)
                <div class="timeline-item">
                    <div class="timeline-head">
                        <span class="timeline-title">{{ $etiquetas[$evento->estado] ?? $evento->estado }}</span>
                        <span class="timeline-date">{{ $evento->fecha_evento->setTimezone('America/Lima')->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="timeline-desc">
                        {{ $evento->descripcion }}
                        @if($evento->ubicacion)
                            <span class="muted"> · 📍 {{ $evento->ubicacion }}</span>
                        @endif
                    </p>
                </div>
            @endforeach
        </div>
    @else
        <p class="muted" style="margin: 0; font-size: 13.5px;">Sin eventos de seguimiento registrados.</p>
    @endif
</section>
@endif