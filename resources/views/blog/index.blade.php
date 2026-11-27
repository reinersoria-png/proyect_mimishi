@extends('layouts.app')
@section('title','Blog gatuno')
@section('content')
<div class="mimishi-info">
<section class="mimishi-info-hero"><div class="mimishi-info-inner"><div><span class="eyebrow">GUÍA FELINA MIMISHI</span><h1>Un poquito más de mundo gatuno.</h1><p>Consejos para disfrutar cada día con tu michi.</p></div><div class="mimishi-info-art mimishi-photo-frame"><img src="{{ asset('images/blog/portada.webp') }}" alt="Guía de cuidados para gatos" ></div></div></section>
<section class="mimishi-info-section"><div class="mimishi-info-heading"><h2>Explora nuestros consejos</h2><p>Nutrición, higiene, diversión y cuidado.</p></div><div class="mimishi-info-cards">
@foreach($articulos as $id=>$articulo)
<article class="mimishi-info-card blog-article-card"><div class="mimishi-blog-image"><img src="{{ asset('images/blogs/blog'.$id.'.webp') }}" alt="{{ $articulo['titulo'] }}" loading="lazy"></div><span class="kicker">{{ $articulo['categoria'] }}</span><h3>{{ $articulo['titulo'] }}</h3><p>{{ $articulo['resumen'] }}</p><a class="btn outline" href="{{ route('blog.show',$id) }}">Leer artículo →</a></article>
@endforeach
</div></section></div>
@endsection
