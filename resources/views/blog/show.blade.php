@extends('layouts.app')
@section('title',$articulo['titulo'])
@section('content')
<div class="mimishi-info"><a class="btn outline" href="{{ route('blog.index') }}">← Volver al blog</a><section class="mimishi-info-hero" style="margin-top:18px"><div class="mimishi-info-inner"><div><span class="eyebrow">{{ $articulo['categoria'] }}</span><h1>{{ $articulo['titulo'] }}</h1><p>{{ $articulo['resumen'] }}</p></div><div class="mimishi-info-art mimishi-photo-frame"><img src="{{ asset('images/blogs/blog'.$articuloId.'.webp') }}" alt="{{ $articulo['titulo'] }}"></div></div></section><article class="panel mimishi-article">@foreach($articulo['contenido'] as $parrafo)<p>{{ $parrafo }}</p>@endforeach<p class="muted">Contenido general de cuidado felino. Ante problemas de salud, consulta a un veterinario.</p><a class="btn" href="{{ route('productos.index') }}">Explorar productos</a></article></div>
@endsection
