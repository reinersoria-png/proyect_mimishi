<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Tienda') | MIMISHI</title>
<link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
<style>
    /* CABECERA SUPERIOR LIMPIA */
    .shop-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        position: relative;
        z-index: 90;
    }
    .shop-header nav {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    /* BARRA FLOTANTE IDÉNTICA AL HOME */
    .floating-navbar {
        position: fixed;
        top: 18px;
        left: 50%;
        transform: translate(-50%, -140%);
        opacity: 0;
        pointer-events: none;
        z-index: 1002;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 138, 0, 0.25);
        box-shadow: 0 12px 32px rgba(60, 36, 23, 0.16);
        border-radius: 50px;
        padding: 10px 26px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
    }
    .floating-navbar.visible {
        transform: translate(-50%, 0);
        opacity: 1;
        pointer-events: auto;
    }
    .floating-logo {
        color: #ff8a00;
        font-weight: 900;
        font-size: 18px;
        margin-right: 10px;
        padding-right: 14px;
        border-right: 2px solid #fff0df;
        text-decoration: none;
    }
    .floating-navbar a.nav-item,
    .floating-navbar button.nav-item {
        background: transparent;
        border: none;
        font-family: inherit;
        color: #3c2417;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.35s ease;
    }
    .floating-navbar a.nav-item:hover,
    .floating-navbar button.nav-item:hover,
    .floating-navbar button.nav-item.active {
        background: #ff8a00;
        color: #ffffff;
    }
    .nav-chevron {
        font-size: 10px;
        transition: transform 0.25s ease;
    }
    .floating-navbar button.nav-item.active .nav-chevron {
        transform: rotate(180deg);
    }

    /* MEGA MENÚ DESPLEGABLE DE PRODUCTOS */
    .mega-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(25, 18, 12, 0.52);
        z-index: 1000;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }
    .mega-backdrop.open {
        opacity: 1;
        pointer-events: auto;
    }
    .mega-dropdown {
        position: fixed;
        top: 82px;
        left: 50%;
        transform: translate(-50%, -14px);
        width: min(1240px, 95vw);
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 24px 60px rgba(34, 20, 10, 0.24);
        border: 1px solid rgba(255, 138, 0, 0.2);
        padding: 34px 40px;
        z-index: 1001;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.28s ease, transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        text-align: left;
    }
    .mega-dropdown.open {
        opacity: 1;
        pointer-events: auto;
        transform: translate(-50%, 0);
    }
    .mega-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr 1.35fr;
        gap: 34px;
        align-items: start;
    }
    .mega-heading {
        font-size: 15px;
        font-weight: 800;
        color: #3c2417;
        margin: 0 0 16px;
    }
    .mega-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 13px;
    }
    .mega-list a {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: #4f463f;
        text-decoration: none;
        transition: color 0.2s ease, transform 0.2s ease;
    }
    .mega-list a:hover {
        color: #e26900;
        transform: translateX(4px);
    }
    .paw-bullet {
        color: #ff8a00;
        font-size: 14px;
        line-height: 1.35;
        flex-shrink: 0;
    }
    .mega-search-input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 10px;
        margin-bottom: 10px;
        font-size: 14px;
    }
    .mega-btn-orange {
        display: inline-block;
        background: #ff8a00;
        color: #ffffff;
        border: none;
        padding: 12px 22px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .mega-btn-orange:hover {
        background: #e26900;
    }
    .mega-pill-all {
        display: inline-block;
        background: #fff0df;
        color: #3c2417;
        border-radius: 50px;
        padding: 10px 18px;
        margin-top: 10px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .mega-pill-all:hover {
        background: #ffc34d;
    }
    .mega-banners {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .mega-promo-card {
        border-radius: 14px;
        padding: 20px 22px;
        min-height: 118px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .mega-promo-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(60, 36, 23, 0.14);
    }
    .mega-promo-card.orange-card {
        background: linear-gradient(120deg, #ff7b00 0%, #ffaa2b 100%);
        color: #ffffff;
    }
    .mega-promo-card.cream-card {
        background: linear-gradient(120deg, #ffe9cc 0%, #ffd299 100%);
        color: #3c2417;
    }
    .mega-promo-card h5 {
        font-size: 15px;
        font-weight: 900;
        line-height: 1.25;
        margin: 0 0 8px;
    }
    .mega-promo-pill {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 4px 12px;
        border-radius: 50px;
        background: #3c2417;
        color: #ffffff;
    }
    .mega-promo-emoji {
        font-size: 46px;
        line-height: 1;
        flex-shrink: 0;
    }

    /* FOOTER E-COMMERCE MIMISHI */
    .site-footer {
        display: grid;
        grid-template-columns: 1fr 380px;
        background: #ff7b00;
        color: #ffffff;
        text-align: left;
        margin-top: 40px;
    }
    .footer-main {
        padding: 60px 4.5% 40px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 48px;
    }
    .footer-columns {
        display: grid;
        grid-template-columns: repeat(4, minmax(150px, 1fr));
        gap: 28px;
    }
    .footer-col h4 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 16px;
        color: #ffffff;
    }
    .footer-col ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .footer-col a {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.92);
        text-decoration: none;
        transition: opacity 0.25s ease, transform 0.25s ease;
        display: inline-block;
    }
    .footer-col a:hover {
        color: #ffffff;
        opacity: 1;
        transform: translateX(3px);
        text-decoration: underline;
    }
    .footer-trust {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 28px;
        padding-top: 10px;
    }
    .footer-trust-block h5 {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 12px;
        color: #ffffff;
    }
    .social-links {
        display: flex;
        gap: 12px;
    }
    .social-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #ffffff;
        color: #1f1f1f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .social-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.18);
    }
    .payment-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 6px;
    }
    .pay-badge {
        background: #ffffff;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 900;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    .pay-yape { color: #742284; }
    .pay-card { color: #1a1f71; }
    .reclamaciones-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        border: 1.5px solid rgba(255, 255, 255, 0.78);
        border-radius: 10px;
        padding: 12px 20px;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.25;
        text-decoration: none;
        transition: background 0.25s ease, transform 0.25s ease;
        margin-top: 8px;
    }
    .reclamaciones-btn:hover {
        background: rgba(255, 255, 255, 0.14);
        transform: translateY(-2px);
    }
    .footer-copyright {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.9);
        padding-top: 8px;
        margin: 0;
    }
    .footer-newsletter {
        position: relative;
        background: #ff9429;
        padding: 60px 36px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        overflow: hidden;
    }
    .footer-newsletter::before {
        content: '';
        position: absolute;
        width: 340px;
        height: 340px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        bottom: -70px;
        right: -60px;
        pointer-events: none;
    }
    .newsletter-content {
        position: relative;
        z-index: 1;
    }
    .newsletter-content h3 {
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 10px;
        line-height: 1.2;
        color: #ffffff;
    }
    .newsletter-content p {
        font-size: 14px;
        line-height: 1.45;
        margin: 0 0 22px;
        color: rgba(255, 255, 255, 0.95);
    }
    .newsletter-btn {
        display: inline-block;
        background: #ffffff;
        color: #ff7b00;
        border: none;
        border-radius: 8px;
        padding: 11px 24px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .newsletter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.14);
    }

    @media (max-width: 1060px) {
        .site-footer { grid-template-columns: 1fr; }
        .footer-columns { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 650px) {
        .floating-navbar {
            width: 94%;
            padding: 8px 12px;
            justify-content: center;
            flex-wrap: wrap;
            border-radius: 20px;
        }
        .floating-logo { display: none; }
        .floating-navbar a.nav-item,
        .floating-navbar button.nav-item { padding: 6px 10px; font-size: 13px; }
        .mega-dropdown { top: 76px; padding: 22px; max-height: 78vh; overflow-y: auto; }
        .mega-grid { grid-template-columns: 1fr; gap: 22px; }
        .footer-columns { grid-template-columns: 1fr; }
    }
</style>
</head>
<body>
@php
    $navCategorias = \Illuminate\Support\Facades\DB::table('categorias')
        ->where('estado', 1)
        ->orderBy('nombre')
        ->get();

    if ($navCategorias->isEmpty()) {
        $navCategorias = \Illuminate\Support\Facades\DB::table('categorias')->orderBy('nombre')->get();
    }

    $catAccesorios = $navCategorias->first(fn($c) => mb_strtolower(trim($c->nombre)) === 'accesorios')
        ?? $navCategorias->first(fn($c) => str_contains(mb_strtolower($c->nombre), 'accesorio'));
@endphp

<header class="shop-header">
    <a href="{{ route('home') }}"><img src="{{ asset('images/LogoMimishi.png') }}" alt="MIMISHI" class="logo"></a>
    <nav>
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

<!-- BARRA FLOTANTE (APARECE AL BAJAR LA PÁGINA) -->
<nav class="floating-navbar" id="floatingNavbar" aria-label="Navegación rápida">
    <a href="{{ route('home') }}" class="floating-logo">🐾</a>
    <a href="{{ route('home') }}" class="nav-item">Inicio</a>
    <a href="{{ route('home') }}#blogs" class="nav-item">Blogs</a>
    <button type="button" class="nav-item" id="productosMenuBtn" aria-expanded="false" aria-controls="productosMegaMenu">
        Productos <span class="nav-chevron">&#9662;</span>
    </button>
    <a href="{{ route('nosotros') }}" class="nav-item">Nosotros</a>
    <a href="{{ route('contacto') }}" class="nav-item">Contacto</a>
</nav>

<!-- FONDO OSCURECIDO Y MEGA MENÚ DE PRODUCTOS -->
<div class="mega-backdrop" id="megaBackdrop"></div>
<div class="mega-dropdown" id="productosMegaMenu" role="region" aria-label="Catálogo por categoría">
    <div class="mega-grid">
        <div>
            <h4 class="mega-heading">Por categoría</h4>
            <ul class="mega-list">
                @foreach($navCategorias as $catNav)
                    <li>
                        <a href="{{ route('productos.index', ['categoria' => $catNav->id]) }}">
                            <span class="paw-bullet">🐾</span><span>{{ $catNav->nombre }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div>
            <h4 class="mega-heading">Explora la tienda</h4>
            <form action="{{ route('productos.index') }}" method="GET">
                <input class="mega-search-input" name="buscar" placeholder="Buscar productos" aria-label="Buscar productos" value="{{ request('buscar') }}">
                <button type="submit" class="mega-btn-orange">Buscar</button>
            </form>
            <a class="mega-pill-all" href="{{ route('productos.index') }}">Ver todos los productos</a>
        </div>
        <div class="mega-banners">
            <a href="{{ route('productos.index') }}" class="mega-promo-card orange-card">
                <div>
                    <h5>¡Engríe a tu michi<br>como se merece!</h5>
                    <span class="mega-promo-pill">Venta exclusiva</span>
                </div>
                <span class="mega-promo-emoji">🐈</span>
            </a>
            <a href="{{ route('productos.index', $catAccesorios ? ['categoria' => $catAccesorios->id] : []) }}" class="mega-promo-card cream-card">
                <div>
                    <span style="font-size:12px; font-weight:700; display:block;">Lo mejor en</span>
                    <h5 style="font-size:18px; margin:2px 0 0;">ACCESORIOS</h5>
                </div>
                <span class="mega-promo-emoji">🐾</span>
            </a>
        </div>
    </div>
</div>

<main class="shop-main">
    @if(session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="notice error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @yield('content')
</main>

<!-- FOOTER E-COMMERCE MIMISHI -->
<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-columns">
            <div class="footer-col">
                <h4>MIMISHI</h4>
                <ul>
                    <li><a href="{{ route('nosotros') }}">Quiénes somos</a></li>
                    <li><a href="{{ route('contacto') }}">Contáctanos</a></li>
                    <li><a href="{{ route('informacion') }}#preguntas-frecuentes">Preguntas frecuentes (FAQ)</a></li>
                    <li><a href="{{ route('home') }}#blogs">Blog gatuno / Consejos</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Mi cuenta</h4>
                <ul>
                    <li><a href="{{ auth()->check() ? (auth()->user()->hasRole('Cliente') ? route('perfil.edit').'#datos' : route('admin.dashboard')) : route('login.form') }}">Mis datos</a></li>
                    @if(!auth()->check() || auth()->user()->hasRole('Cliente'))
                    <li><a href="{{ auth()->check() ? route('pedidos.index') : route('login.form') }}">Mis pedidos</a></li>
                    @endif
                    <li><a href="{{ auth()->check() ? (auth()->user()->hasRole('Cliente') ? route('perfil.edit').'#direccion' : route('admin.dashboard')) : route('login.form') }}">Mis direcciones</a></li>
                    <li><a href="{{ auth()->check() ? (auth()->user()->hasRole('Cliente') ? route('perfil.edit').'#contrasena' : route('admin.dashboard')) : route('login.form') }}">Cambiar contraseña</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Categorías</h4>
                <ul>
                    @foreach($navCategorias as $categoria)
                        <li><a href="{{ route('productos.index', ['categoria'=>$categoria->id]) }}">{{ $categoria->nombre }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-col">
                <h4>Legales</h4>
                <ul>
                    <li><a href="{{ route('informacion') }}#politica-envio">Política de envío</a></li>
                    <li><a href="{{ route('informacion') }}#politica-devoluciones">Política de cambios y devoluciones</a></li>
                    <li><a href="{{ route('informacion') }}#politica-privacidad">Política de privacidad</a></li>
                    <li><a href="{{ route('informacion') }}#terminos-condiciones">Términos y condiciones</a></li>
                    <li><a href="{{ route('informacion') }}#terminos-promociones">Promociones</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-trust">
            <div class="footer-trust-block">
                <h5>Síguenos</h5>
                <div class="social-links">
                    <a href="https://facebook.com" target="_blank" rel="noopener" class="social-btn" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener" class="social-btn" aria-label="TikTok">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                    </a>
                </div>
            </div>

            <div class="footer-trust-block">
                <h5>Métodos de pago</h5>
                <small>Entorno de pruebas</small>
                <div class="payment-badges">
                    <span class="pay-badge pay-yape">Yape</span>
                    <span class="pay-badge pay-card">VISA / MC</span>
                </div>
            </div>

            <div class="footer-trust-block">
                <a href="{{ auth()->check() && auth()->user()->hasRole('Administrador') ? route('admin.reclamos.index') : route('reclamos.index') }}" class="reclamaciones-btn">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                    <span>Atención de<br>reclamos</span>
                </a>
            </div>
        </div>

        <p class="footer-copyright">© 2026 MIMISHI. Todos los derechos reservados.</p>
    </div>

    <div class="footer-newsletter">
        <div class="newsletter-content">
            <h3>¡Únete al club michi!</h3>
            <p>Descubre nuestras novedades y ofertas en el catálogo.</p>
            <a class="newsletter-btn" href="{{ route('productos.index') }}">Ver ofertas</a>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const floatingNav = document.getElementById('floatingNavbar');
        const prodBtn = document.getElementById('productosMenuBtn');
        const megaMenu = document.getElementById('productosMegaMenu');
        const megaBackdrop = document.getElementById('megaBackdrop');

        const toggleMegaMenu = (forceState) => {
            const isOpen = typeof forceState === 'boolean'
                ? forceState
                : !megaMenu.classList.contains('open');
            megaMenu.classList.toggle('open', isOpen);
            megaBackdrop.classList.toggle('open', isOpen);
            prodBtn.classList.toggle('active', isOpen);
            prodBtn.setAttribute('aria-expanded', String(isOpen));
        };

        prodBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleMegaMenu();
        });

        megaBackdrop.addEventListener('click', () => toggleMegaMenu(false));
        megaMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => toggleMegaMenu(false));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleMegaMenu(false);
        });

        window.addEventListener('scroll', () => {
            const isVisible = window.scrollY > 140;
            floatingNav.classList.toggle('visible', isVisible);
            if (!isVisible) toggleMegaMenu(false);
        }, { passive: true });
    });
</script>
</body></html>