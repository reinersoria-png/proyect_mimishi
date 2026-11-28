@extends('layouts.app')
@section('title','Horario y pago')
@section('content')
<p class="kicker">Paso 3 de 3 · Horario y pago</p><h1>Finaliza tu compra</h1><p class="muted">Pedido {{ $orden->numero_pedido }} · Pago pendiente</p>
@if(!$zona)
<div class="notice error">La dirección de este pedido no tiene cobertura de entrega. Registra una compra nueva en una zona disponible.</div><a class="btn outline" href="{{ route('pedidos.index') }}">Mis pedidos</a>
@else
<form method="POST" action="{{ route('compra.pagar',$orden->id) }}" id="checkout-pago" class="cart-layout checkout-form">@csrf
<input type="hidden" name="total_centimos" value="{{ $total }}">
<div>
<section class="panel"><h2>1. Programa la entrega</h2><p>{{ $orden->direccion_entrega }}, {{ $orden->distrito_entrega }}, {{ $orden->provincia_entrega }}</p><p class="muted">{{ $zona->tipo_entrega === 'propio' ? 'Delivery propio MIMISHI' : 'Transportista externo' }} · Horarios de Perú</p>
<label>Fecha y rango horario<select name="horario_id" required><option value="">Seleccionar horario</option>@foreach($horarios as $h)<option value="{{ $h->id }}" @selected((string)old('horario_id') === (string)$h->id)>{{ \Illuminate\Support\Carbon::parse($h->fecha)->format('d/m/Y') }} · {{ substr($h->hora_inicio,0,5) }} – {{ substr($h->hora_fin,0,5) }} ({{ $h->capacidad_maxima-$h->ocupados }} cupos)</option>@endforeach</select></label>
@if($horarios->isEmpty())<p class="notice error">No hay horarios disponibles en esta zona. Intenta más tarde.</p>@endif
<p class="muted">El cupo se confirma únicamente cuando el pago es aprobado.</p></section>
<section class="panel"><h2>2. Comprobante</h2>
<label>Tipo<select name="tipo_comprobante" id="tipo-comprobante"><option value="boleta" @selected(old('tipo_comprobante')==='boleta')>Boleta</option><option value="factura" @selected(old('tipo_comprobante')==='factura')>Factura</option></select></label>
<label id="documento-label" for="documento">DNI</label><input id="documento" name="numero_documento" inputmode="numeric" maxlength="11" value="{{ old('numero_documento') }}" required>
<label id="razon-label" for="razon">Nombre completo</label><input id="razon" name="nombre_razon_social" maxlength="200" value="{{ old('nombre_razon_social',$orden->destinatario) }}" required>
<div id="fiscal-bloque"><label for="fiscal">Dirección fiscal</label><input id="fiscal" name="direccion_fiscal" maxlength="255" value="{{ old('direccion_fiscal') }}"></div>
<p class="muted">El documento emitido es interno y no tiene validez tributaria.</p></section>
<section class="panel mimishi-pay-panel"><h2>3. Medio de pago</h2>
<p class="muted" role="note">Entorno de pruebas · sin cargos reales. Usa datos ficticios con formato válido. No ingreses números de tarjeta, CVV ni códigos de tu cuenta real.</p>
<fieldset class="mimishi-pay-options"><legend>Elige cómo pagar</legend><label><input style="width:auto;display:inline-block" type="radio" name="medio" value="tarjeta" @checked(old('medio','tarjeta')==='tarjeta')> <img class="method-icon" src="{{ asset('images/pagos/tarjeta-icon.svg') }}" alt="" > Tarjeta de crédito o débito</label><label><input style="width:auto;display:inline-block" type="radio" name="medio" value="yape" @checked(old('medio')==='yape')> <img class="method-icon" src="{{ asset('images/pagos/yape-icon.svg') }}" alt="" > Yape</label></fieldset>
<input type="hidden" name="credencial" id="credencial-pago" value="">
<div id="pago-tarjeta"><img class="mimishi-payment-photo" src="{{ asset('images/pagos/tarjeta.webp') }}" alt="Ilustración de pago con tarjeta" ><label for="tarjeta-numero">Número de tarjeta</label><input id="tarjeta-numero" inputmode="numeric" maxlength="19" autocomplete="off" placeholder="0000 0000 0000 0000" aria-describedby="ayuda-tarjeta">
<label for="tarjeta-titular">Titular de la tarjeta</label><input id="tarjeta-titular" maxlength="100" autocomplete="off" placeholder="Nombre y apellido">
<label for="tarjeta-fecha">Vencimiento (MM/AA)</label><input id="tarjeta-fecha" maxlength="5" inputmode="numeric" autocomplete="off" placeholder="MM/AA">
<label for="tarjeta-cvv">Código de seguridad</label><input id="tarjeta-cvv" type="password" inputmode="numeric" maxlength="3" autocomplete="off" placeholder="CVV">
<small id="ayuda-tarjeta" class="muted">16 dígitos con número válido, titular, vencimiento vigente y CVV de 3 dígitos.</small><details><summary>Ejemplos opcionales de prueba</summary><p>4242 4242 4242 4242 o 5555 5555 5555 4444. Puedes variar el titular, vencimiento y CVV ficticios. Para comprobar el rechazo: 4000 0000 0000 0002.</p></details></div>
<div id="pago-yape" hidden><div class="mimishi-yape-banner"><img class="mimishi-payment-photo" src="{{ asset('images/pagos/yape.webp') }}" alt="Ilustración de pago con Yape" ><div><strong>yape</strong><span>Pago desde tu celular</span></div></div><label for="yape-celular">Número de celular</label><input id="yape-celular" inputmode="numeric" maxlength="9" autocomplete="off" placeholder="9XXXXXXXX" aria-describedby="ayuda-yape"><label for="yape-codigo">Código de aprobación</label><input id="yape-codigo" type="password" inputmode="numeric" maxlength="6" autocomplete="off" placeholder="Código de 6 dígitos"><small id="ayuda-yape" class="muted">Celular ficticio de 9 dígitos que empiece por 9 y código ficticio de 6 dígitos.</small><details><summary>Ejemplos opcionales de prueba</summary><p>900000001 con código 654321. Para comprobar el rechazo, usa el código 000000.</p></details></div>
<p id="pago-error" role="alert" class="notice error" hidden></p><noscript><p class="notice error">Activa JavaScript para validar el formulario de pago.</p></noscript></section>
</div><aside class="panel summary"><h2>Resumen de pago</h2><div class="receipt-line"><span>Productos</span><strong>S/ {{ number_format($orden->subtotal,2) }}</strong></div><div class="receipt-line"><span>Descuento</span><strong>S/ {{ number_format($orden->descuento,2) }}</strong></div><div class="receipt-line"><span>Envío</span><strong>S/ {{ number_format($zona->costo_envio,2) }}</strong></div><hr><p class="price">S/ {{ number_format($total/100,2) }}</p><button class="btn" @disabled($horarios->isEmpty())>Pagar S/ {{ number_format($total/100,2) }}</button><a href="{{ route('pedidos.index') }}" class="btn outline" style="margin-top:10px">Pagar más tarde</a></aside>
</form>
<script src="{{ asset('js/pago.js') }}?v=20261127-2" defer></script>
@endif
@endsection
