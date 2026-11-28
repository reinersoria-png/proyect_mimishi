@extends('layouts.app')
@section('title','Mi perfil')
@section('content')
<p class="kicker">Mi cuenta</p><h1>Mi perfil</h1><p class="muted">Administra tus datos y dirección de entrega.</p>
<div class="cart-layout"><section class="panel"><h2 id="datos">Datos personales</h2><form method="POST" action="{{ route('perfil.update') }}">@csrf @method('PATCH')
@foreach(['name'=>'Nombre completo','email'=>'Correo electrónico','telefono'=>'Teléfono'] as $campo=>$texto)<label for="{{ $campo }}">{{ $texto }}</label><input id="{{ $campo }}" name="{{ $campo }}" type="{{ $campo==='email'?'email':($campo==='telefono'?'tel':'text') }}" @if($campo==='telefono') inputmode="numeric" maxlength="9" pattern="9[0-9]{8}" title="9 dígitos empezando por 9" @endif value="{{ old($campo,$usuario->$campo) }}" required>@endforeach
<button class="btn" type="submit">Guardar datos</button></form><hr><h2 id="direccion">Mi dirección</h2><form method="POST" action="{{ route('perfil.direccion') }}">@csrf @method('PATCH')
@foreach(['departamento'=>'Departamento','provincia'=>'Provincia','distrito'=>'Distrito','direccion'=>'Dirección','referencia'=>'Referencia (opcional)'] as $campo=>$texto)<label for="{{ $campo }}">{{ $texto }}</label><input id="{{ $campo }}" name="{{ $campo }}" value="{{ old($campo,$direccion?->$campo) }}" @required($campo!=='referencia')>@endforeach
<button class="btn" type="submit">Guardar dirección</button></form></section><aside class="panel"><h2 id="contrasena">Cambiar contraseña</h2>@include('perfil.contrasena')<hr><a class="btn outline" href="{{ route('pedidos.index') }}">Mis pedidos</a><a class="btn outline" href="{{ route('reclamos.index') }}">Mis reclamos</a></aside></div>
@endsection