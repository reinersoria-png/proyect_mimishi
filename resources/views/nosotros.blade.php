@extends('layouts.app')
@section('title', 'Nosotros')
@section('content')
<div class="mimishi-info">
<section class="mimishi-info-hero">
    <div class="mimishi-info-inner">
        <div>
            <span class="eyebrow">CONOCE NUESTRA ESENCIA</span>
            <h1>Un mundo más feliz para tu michi.</h1>
            <p>
                En MIMISHI creemos que cada gato merece
                cuidado, diversión y muchísimo amor.
            </p>
            <a href="{{ route('productos.index') }}" class="btn">
                Descubrir productos
            </a>
        </div>

        <div class="mimishi-info-art mimishi-photo-frame"><img src="{{ asset('images/nosotros/bienvenida.webp') }}" alt="Artículos y gato en un ambiente acogedor" ></div>
    </div>
</section>

<section class="mimishi-info-section">
    <div class="mimishi-info-container">
        <div class="mimishi-info-heading">
            <h2>¿Quiénes somos?</h2>
            <p>
                Una tienda enfocada en productos que acompañan
                cada etapa de la vida de nuestros gatos.
            </p>
        </div>

        <div class="mimishi-info-feature">
            <div class="mimishi-info-visual mimishi-photo-frame"><img src="{{ asset('images/nosotros/historia.webp') }}" alt="Ilustración fotográfica del cuidado de gatos" loading="lazy"></div>
            <div>
                <span class="eyebrow">NUESTRA HISTORIA</span>
                <h2>Nacimos del amor por los gatos</h2>
                <p>
                    MIMISHI es una tienda especializada en artículos para gatos. Reunimos alimentos, juguetes, accesorios y nuestra propia marca de arena sanitaria en un solo lugar.
                </p>
                <p>
                    Queremos que encontrar lo necesario para tu michi
                    sea fácil, cómodo y agradable.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="mimishi-info-section">
    <div class="mimishi-info-container">
        <div class="mimishi-info-heading">
            <h2>Lo que nos mueve</h2>
            <p>Los principios que orientan nuestra propuesta.</p>
        </div>

        <div class="mimishi-info-cards">
            <article class="mimishi-info-card">
                <div class="mimishi-info-icon">🎯</div>
                <h3>Nuestra misión</h3>
                <p>
                    Facilitar el acceso a productos para gatos
                    mediante una experiencia de compra sencilla,
                    confiable y agradable.
                </p>
            </article>

            <article class="mimishi-info-card">
                <div class="mimishi-info-icon">✨</div>
                <h3>Nuestra visión</h3>
                <p>
                    Ser una tienda reconocida por su especialización,
                    atención al cliente y compromiso con el
                    bienestar felino.
                </p>
            </article>

            <article class="mimishi-info-card">
                <div class="mimishi-info-icon">❤️</div>
                <h3>Nuestros valores</h3>
                <p>
                    Amor por los animales, responsabilidad,
                    transparencia y mejora continua en
                    cada experiencia de compra.
                </p>
            </article>
        </div>
    </div>
</section>

<section class="mimishi-info-cta">
    <h2>Tu michi merece lo mejor 🐾</h2>
    <p>Explora nuestras categorías y encuentra algo especial.</p>
    <a href="{{ route('productos.index') }}" class="btn btn-orange">
        Ver productos
    </a>
</section>

</div>
@endsection
