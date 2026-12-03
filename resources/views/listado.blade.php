@extends('landing.layouts.plantilla')
@section('titulo', 'Listado de cortos')
@section('contenido')
<section class="lista-cortos">
@forelse ($cortos as $corto)
<article class="corto">
<h2>{{ $corto["titulo"] }}</h2>
<div class="autor">{{ $corto["director"] }}</div>
<p>{{ $corto["sinapsis"] }}</p>
<a href="{{ route("corto", $corto["id"]) }}" class="btn">Detalles</a>
</article>
@empty
<p>No se han encontrado cortos</p>
@endforelse
</section>
@endsection