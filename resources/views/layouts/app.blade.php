<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Tienda') | MIMISHI</title>
<link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
</head>
<body>
<header class="shop-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/LogoMimishi.png') }}" alt="MIMISHI" class="logo"></a>
    <nav>
        <a href="{{ route('home') }}">Inicio</a><a href="{{ route('productos.index') }}">Productos</a><a href="{{ route('nosotros') }}">Nosotros</a><a href="{{ route('contacto') }}">Contacto</a>
        @auth
            @if(auth()->user()->hasRole('Administrador'))
                <a href="{{ route('admin.dashboard') }}">Administración</a>
            @else
                <a href="{{ route('perfil.edit') }}">Mi perfil</a><a href="{{ route('pedidos.index') }}">Mis pedidos</a><a href="{{ route('reclamos.index') }}">Reclamos</a><a href="{{ route('notificaciones.index') }}">Notificaciones</a><a href="{{ route('carrito.index') }}">🛒 Mi carrito</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn" type="submit">Salir</button></form>
        @else
            <a href="{{ route('login.form') }}">Ingresar</a><a class="btn" href="{{ route('registro.form') }}">Crear cuenta</a>
        @endauth
    </nav>
</header>
<main class="shop-main">
    @if(session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="notice error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @yield('content')
</main>
<footer class="shop-footer"><strong>MIMISHI 🐾</strong><span>Todo para tu michi</span><a href="{{ route('nosotros') }}">Nosotros</a><a href="{{ route('contacto') }}">Contacto</a></footer>
</body></html>
