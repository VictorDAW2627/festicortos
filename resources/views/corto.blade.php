@extends('landing.layouts.plantilla')
@section('titulo', "Corto")
@section('contenido')
<section class="lista-cortos">
<article class="corto">
<h2>{{ $corto["titulo"] }}</h2>
<div class="autor">{{ $corto["director"] }}</div>
<p>{{ $corto["sinapsis"] }}</p>
<a href="{{ route("listado_cortos") }}" class="btn">Volver</a>
</article>
</section>
@endsection