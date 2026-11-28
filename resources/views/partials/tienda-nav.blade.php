<header class="mimishi-nav-wrap" id="mimishiNavWrap">
    <nav class="floating-navbar mimishi-nav visible" id="floatingNavbar" aria-label="Navegación principal">
        <a href="{{ route('home') }}" class="mimishi-nav-logo" aria-label="MIMISHI, inicio">
            <img src="{{ asset('images/LogoMimishi.png') }}" alt="MIMISHI">
        </a>

        <div class="mimishi-nav-links">
            <a href="{{ route('home') }}" class="nav-item" @if(request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
            <button type="button" class="nav-item" id="productosMenuBtn" aria-expanded="false" aria-controls="productosMegaMenu">
                Productos <span class="nav-chevron">▾</span>
            </button>
            <a href="{{ route('blog.index') }}" class="nav-item" @if(request()->routeIs('blog.*')) aria-current="page" @endif>Blog</a>
            <a href="{{ route('nosotros') }}" class="nav-item" @if(request()->routeIs('nosotros')) aria-current="page" @endif>Nosotros</a>
            <a href="{{ route('contacto') }}" class="nav-item" @if(request()->routeIs('contacto')) aria-current="page" @endif>Contacto</a>
        </div>

        <div class="mimishi-nav-actions">
            @auth
                @if(auth()->user()->hasRole('Cliente'))
                    <a href="{{ route('carrito.index') }}" class="nav-icon-btn" aria-label="Mi carrito" title="Mi carrito">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="20" r="1.5"/>
                            <circle cx="18" cy="20" r="1.5"/>
                            <path d="M2.5 3.5h2.4l2.2 11.2a1.8 1.8 0 0 0 1.8 1.4h8.8a1.8 1.8 0 0 0 1.7-1.3l1.6-6.8H6.1"/>
                        </svg>
                    </a>
                @endif

                <details class="mimishi-account" id="mimishiAccount">
                    <summary class="nav-icon-btn" aria-label="Mi cuenta" title="Mi cuenta">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="9" r="3.1" fill="currentColor" stroke="none"/>
                            <path d="M6.4 18.8a6.3 6.3 0 0 1 11.2 0" fill="currentColor" stroke="none"/>
                        </svg>
                    </summary>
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
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Cerrar sesión</button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('carrito.index') }}" class="nav-icon-btn" data-auth="login" data-auth-next="{{ route('carrito.index') }}" aria-label="Carrito" title="Carrito">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.5"/>
                        <circle cx="18" cy="20" r="1.5"/>
                        <path d="M2.5 3.5h2.4l2.2 11.2a1.8 1.8 0 0 0 1.8 1.4h8.8a1.8 1.8 0 0 0 1.7-1.3l1.6-6.8H6.1"/>
                    </svg>
                </a>

                <details class="mimishi-account" id="mimishiAccount">
                    <summary class="nav-icon-btn" aria-label="Acceso de usuario" title="Ingresar o crear cuenta">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="9" r="3.1" fill="currentColor" stroke="none"/>
                            <path d="M6.4 18.8a6.3 6.3 0 0 1 11.2 0" fill="currentColor" stroke="none"/>
                        </svg>
                    </summary>
                    <div class="mimishi-account-menu">
                        <a href="{{ route('login.form') }}" data-auth="login" class="account-menu-primary">Ingresar</a>
                        <a href="{{ route('registro.form') }}" data-auth="registro">Crear cuenta</a>
                    </div>
                </details>
            @endauth
        </div>
    </nav>
</header>