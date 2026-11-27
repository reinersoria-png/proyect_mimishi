<nav class="floating-navbar mimishi-nav visible" id="floatingNavbar" aria-label="Navegación principal">
    <a href="{{ route('home') }}" class="mimishi-nav-logo" aria-label="MIMISHI, inicio"><img src="{{ asset('images/LogoMimishi.png') }}" alt="MIMISHI"></a>
    <div class="mimishi-nav-links">
        <a href="{{ route('home') }}" class="nav-item" @if(request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
        <button type="button" class="nav-item" id="productosMenuBtn" aria-expanded="false" aria-controls="productosMegaMenu">Productos <span class="nav-chevron">▾</span></button>
        <a href="{{ route('blog.index') }}" class="nav-item" @if(request()->routeIs('blog.*')) aria-current="page" @endif>Blog</a>
        <a href="{{ route('nosotros') }}" class="nav-item" @if(request()->routeIs('nosotros')) aria-current="page" @endif>Nosotros</a>
        <a href="{{ route('contacto') }}" class="nav-item" @if(request()->routeIs('contacto')) aria-current="page" @endif>Contacto</a>
    </div>
    <div class="mimishi-nav-actions">
        @auth
            @if(auth()->user()->hasRole('Cliente'))
                <a href="{{ route('carrito.index') }}" class="nav-item mimishi-cart" aria-label="Mi carrito">🛒 <span>Carrito</span></a>
            @endif
            <details class="mimishi-account" id="mimishiAccount"><summary class="nav-item">Mi cuenta ▾</summary>
                <div class="mimishi-account-menu">
                    <strong>{{ auth()->user()->name }}</strong>
                    @if(auth()->user()->hasRole('Administrador'))
                        <a href="{{ route('admin.dashboard') }}">Administración</a>
                    @else
                        <a href="{{ route('perfil.edit') }}">Mi perfil</a>
                        <a href="{{ route('pedidos.index') }}">Mis pedidos</a>
                        <a href="{{ route('notificaciones.index') }}">Notificaciones</a>
                        <a href="{{ route('reclamos.index') }}">Mis reclamos</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form>
                </div>
            </details>
        @else
            <a href="{{ route('carrito.index') }}" class="nav-item mimishi-cart" data-auth="login" data-auth-next="{{ route('carrito.index') }}" aria-label="Ingresar para ver el carrito">🛒 <span>Carrito</span></a>
            <a href="{{ route('login.form') }}" data-auth="login" class="nav-item mimishi-signin">Ingresar</a>
            <a href="{{ route('registro.form') }}" data-auth="registro" class="nav-item mimishi-signup">Crear cuenta</a>
        @endauth
    </div>
</nav>
