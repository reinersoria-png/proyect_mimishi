@if($envio)
@php
    $etiquetas=['pendiente'=>'Pendiente de preparación','en_preparacion'=>'En preparación','listo_despacho'=>'Listo para despacho','en_camino'=>'En camino','entregado'=>'Entregado','cliente_ausente'=>'Cliente ausente','reprogramado'=>'Reprogramado','cancelado'=>'Cancelado'];
    $acciones=['pendiente'=>'Iniciar preparación','en_preparacion'=>'Marcar listo para despacho','listo_despacho'=>'Iniciar reparto','reprogramado'=>'Reiniciar reparto','en_camino'=>'Confirmar entrega'];
    $editable=$pedido->fecha_pago && !$pedido->fecha_cancelacion && !in_array($envio->estado,['entregado','cancelado']);
@endphp
<section class="card">
    <div class="actions"><h2 style="margin:0">Gestión de delivery</h2><span class="pill">{{ $etiquetas[$envio->estado] ?? $envio->estado }}</span><a class="btn secondary" href="{{ route('admin.delivery.index') }}">Ver entregas</a></div>
    <div class="grid"><div><small class="muted">Código de seguimiento</small><p><strong>{{ $envio->codigo_seguimiento }}</strong></p></div><div><small class="muted">Modalidad</small><p>{{ $envio->tipo_envio === 'propio' ? 'Reparto propio' : 'Transportista externo' }}</p></div><div><small class="muted">Horario reservado (Perú)</small><p>@if($reserva){{ \Illuminate\Support\Carbon::parse($reserva->fecha)->format('d/m/Y') }} · {{ substr($reserva->hora_inicio,0,5) }} – {{ substr($reserva->hora_fin,0,5) }}@else Sin horario vigente @endif</p></div><div><small class="muted">Transporte</small><p>{{ $envio->transportista?->nombre ?? 'Sin asignar' }}</p></div></div>
    @if($editable)
        @if(in_array($envio->estado,['pendiente','en_preparacion','listo_despacho','reprogramado','cliente_ausente']))
        <form method="POST" action="{{ route('admin.delivery.actualizar',$pedido->id) }}" class="toolbar">
            @csrf<input type="hidden" name="accion" value="asignar"><input type="hidden" name="estado_esperado" value="{{ $envio->estado }}">
            <label for="transporte">Transporte asignado</label><select id="transporte" name="transportista_id" required><option value="">Seleccionar</option>@foreach($transportistas as $t)<option value="{{ $t->id }}" @selected($envio->transportista_id==$t->id)>{{ $t->nombre }}</option>@endforeach</select><button type="submit">Asignar</button>
        </form>
        @endif
        <hr>
        @if(isset($acciones[$envio->estado]) || $envio->estado==='cliente_ausente')
        <form method="POST" action="{{ route('admin.delivery.actualizar',$pedido->id) }}">
            @csrf<input type="hidden" name="estado_esperado" value="{{ $envio->estado }}">
            <div class="formgrid"><div><label for="ubicacion">Ubicación informativa (opcional)</label><input id="ubicacion" name="ubicacion" maxlength="200" placeholder="Ej. Santa Anita"></div><div><label for="observacion">Nota visible al cliente (opcional)</label><input id="observacion" name="observacion" maxlength="500" placeholder="Ej. Pedido listo"></div></div>
            <div class="actions" style="margin-top:16px">
            @if(isset($acciones[$envio->estado]))<button type="submit" name="accion" value="avanzar">{{ $acciones[$envio->estado] }}</button>@endif
            @if($envio->estado==='en_camino')<button class="secondary" type="submit" name="accion" value="ausente" onclick="return confirm('¿Registrar cliente ausente y buscar el siguiente horario?')">Cliente ausente</button>@endif
            @if($envio->estado==='cliente_ausente')<button type="submit" name="accion" value="reprogramar">Buscar nuevo horario</button><a class="btn secondary" href="{{ route('admin.delivery.horarios') }}">Gestionar horarios</a>@endif
            </div>
        </form>
        @endif
    @endif
    <h3>Eventos de seguimiento</h3>
    @forelse($envio->seguimientos->sortByDesc('id') as $evento)
    <p><strong>{{ $etiquetas[$evento->estado] ?? $evento->estado }}</strong> · {{ $evento->fecha_evento->setTimezone('America/Lima')->format('d/m/Y H:i') }}<br>{{ $evento->descripcion }} @if($evento->ubicacion) · {{ $evento->ubicacion }} @endif</p>
    @empty<p>Sin eventos.</p>@endforelse
</section>
@endif
