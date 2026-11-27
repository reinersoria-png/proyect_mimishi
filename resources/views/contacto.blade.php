@extends('layouts.app')
@section('title', 'Contacto')
@section('content')
<div class="mimishi-info">
<section class="mimishi-info-hero">
    <div class="mimishi-info-inner">
        <div>
            <span class="eyebrow">ESTAMOS AQUÍ PARA AYUDARTE</span>
            <h1>¿Necesitas una patita de ayuda?</h1>
            <p>
                Encuentra información sobre productos,
                compras y entregas de MIMISHI.
            </p>
            <a href="#ayuda" class="btn">Ver opciones de ayuda</a>
        </div>

        <div class="mimishi-info-art mimishi-photo-frame"><img src="{{ asset('images/contacto/atencion.webp') }}" alt="Imagen ilustrativa de atención al cliente" ></div>
    </div>
</section>

<section class="mimishi-info-section" id="ayuda">
    <div class="mimishi-info-container">
        <div class="mimishi-info-heading">
            <h2>¿En qué podemos ayudarte?</h2>
            <p>
                Consulta las principales opciones de atención
                disponibles en nuestra tienda.
            </p>
        </div>

        <div class="mimishi-info-cards">
            <article class="mimishi-info-card">
                <div class="mimishi-info-icon">🛍️</div>
                <h3>Productos</h3>
                <p>
                    Explora nuestro catálogo de juguetes,
                    accesorios y artículos para el cuidado
                    de tus gatos.
                </p>
                <p>
                    <a href="{{ route('productos.index') }}"
                       style="color:#e87800;font-weight:bold;">
                        Explorar catálogo →
                    </a>
                </p>
            </article>

            <article class="mimishi-info-card">
                <div class="mimishi-info-icon">📦</div>
                <h3>Pedidos y entregas</h3>
                <p>
                    MIMISHI ofrece entregas locales y
                    envíos por transportistas externos.
                    Puedes consultar el estado de tus compras desde Mis pedidos.
                </p>
            </article>

            <article class="mimishi-info-card">
                <div class="mimishi-info-icon">👤</div>
                <h3>Mi cuenta</h3>
                <p>
                    Crea una cuenta o inicia sesión para
                    acceder a las funcionalidades disponibles.
                </p>
                <p>
                    @guest
                        <a href="{{ route('registro.form') }}"
                           style="color:#e87800;font-weight:bold;">
                            Crear mi cuenta →
                        </a>
                    @else
                        <a href="{{ route('home') }}"
                           style="color:#e87800;font-weight:bold;">
                            Volver a mi inicio →
                        </a>
                    @endguest
                </p>
            </article>
        </div>
    </div>
</section>

<section class="mimishi-info-section">
    <div class="mimishi-info-container">
        <div class="mimishi-info-feature">
            <div>
                <span class="eyebrow">ATENCIÓN MIMISHI</span>
                <h2>Queremos que compres con confianza</h2>
                <p>
                    Si tienes una consulta sobre un pedido, registra una solicitud desde tu cuenta.
                </p>
                <p>
                    Podrás consultar la respuesta desde el mismo apartado.
                </p>
                <a href="{{ auth()->check() && auth()->user()->hasRole('Administrador') ? route('admin.reclamos.index') : route('reclamos.index') }}" class="btn btn-orange">
                    Atención de reclamos
                </a>
            </div>

            <div class="mimishi-info-visual mimishi-photo-frame"><img src="{{ asset('images/blog/portada.webp') }}" alt="Rincón de lectura y gato" loading="lazy"></div>
        </div>
    </div>
</section>

<section class="mimishi-info-cta">
    <h2>¡Gracias por formar parte de MIMISHI! 🧡</h2>
    <p>Seguimos construyendo una mejor experiencia para ti y tu gato.</p>
    <a href="{{ route('home') }}" class="btn">
        Volver a la tienda
    </a>
</section>

</div>
@endsection
