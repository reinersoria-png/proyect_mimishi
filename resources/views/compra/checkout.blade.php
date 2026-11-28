@extends('layouts.app')
@section('title','Datos de entrega')
@section('content')
<p class="kicker">Paso 2 de 3 · Entrega</p>
<h1>¿Dónde entregamos tu pedido?</h1>
<p class="muted">Confirma la dirección. En el siguiente paso elegirás un horario y seleccionarás el medio de pago.</p>
<form method="POST" action="{{ route('compra.confirmar') }}" class="cart-layout checkout-form">
@csrf
<section class="panel">
<h2>Datos de contacto</h2>
<div class="checkout-fields">
<label>Destinatario<input name="destinatario" value="{{ old('destinatario', auth()->user()->name) }}" maxlength="150" required></label>
<label>Teléfono<input name="telefono_entrega" value="{{ old('telefono_entrega', auth()->user()->telefono) }}" type="tel" inputmode="numeric" maxlength="9" pattern="9[0-9]{8}" title="9 dígitos empezando por 9" required></label>
</div>
<h2>Dirección de entrega</h2>
<label>Zona de cobertura<select name="zona_id" id="zona" required><option value="" data-costo="0">Selecciona tu zona</option>@foreach($zonas as $z)<option value="{{ $z->id }}" data-costo="{{ $z->costo_envio }}" @selected((string)old('zona_id', ($direccion && $direccion->departamento === $z->departamento && $direccion->provincia === $z->provincia) ? $z->id : '') === (string)$z->id)>{{ $z->nombre }} — {{ $z->tipo_entrega === 'propio' ? 'Delivery MIMISHI' : 'Transportista externo' }} · S/ {{ number_format($z->costo_envio,2) }}</option>@endforeach</select></label>
@if($zonas->isEmpty())<p class="notice error">No hay zonas disponibles. Contacta con administración.</p>@endif
<label>Distrito<input name="distrito_entrega" value="{{ old('distrito_entrega', $direccion?->distrito) }}" maxlength="100" required></label>
<label>Dirección<input name="direccion_entrega" value="{{ old('direccion_entrega', $direccion?->direccion) }}" maxlength="255" required></label>
<label>Referencia (opcional)<input name="referencia_entrega" value="{{ old('referencia_entrega', $direccion?->referencia) }}" maxlength="255"></label>
<label>Observaciones (opcional)<textarea name="observaciones" rows="3" maxlength="1000">{{ old('observaciones') }}</textarea></label>
<p class="muted">Tu dirección se guardará para facilitar futuras compras.</p>
<a href="{{ route('carrito.index') }}" class="btn outline">← Volver al carrito</a>
</section>
<aside class="panel summary"><h2>Resumen de compra</h2>@foreach($articulos as $a)<div class="receipt-line"><span>{{ $a->nombre }} × {{ $a->cantidad }}</span><strong>S/ {{ number_format($a->precio*$a->cantidad,2) }}</strong></div>@endforeach<hr><div class="receipt-line"><span>Subtotal</span><strong>S/ {{ number_format($subtotal,2) }}</strong></div><div class="receipt-line"><span>Envío</span><strong id="costo">Por seleccionar</strong></div><h2 class="price" id="total">S/ {{ number_format($subtotal,2) }}</h2><button type="submit" class="btn" @disabled($zonas->isEmpty())>Continuar al pago →</button><p class="muted" style="margin-top:12px">El pedido queda pendiente hasta confirmar el pago.</p></aside>
</form>
<script>
const zona=document.getElementById('zona'); const subtotal={{ (float)$subtotal }};
function actualizar(){ const costo=Number(zona.selectedOptions[0]?.dataset.costo||0); document.getElementById('costo').textContent=zona.value?'S/ '+costo.toFixed(2):'Por seleccionar'; document.getElementById('total').textContent='S/ '+(subtotal+costo).toFixed(2); }
zona.addEventListener('change',actualizar); actualizar();
</script>
@endsection
