@extends('acceso.marco')
@section('titulo', $seccion==='tipos'?'Tipos':'Calendario')
@section('contenido')
<a href="{{ route('acceso.panel') }}">← Mi cuenta</a>
<h1>{{ $seccion==='tipos'?'Tipos':'Configuración del calendario' }}</h1>
<p>Selecciona un grupo para consultar las opciones y su estado.</p>
@if($grupo)<a href="{{ route('ajustes.catalogos',$seccion) }}">Todos los grupos</a><h2>{{ $grupo->nombre }}</h2>@endif
@if($grupo)<p><a class="primario" href="{{ route('ajustes.tipos.mantener',$grupo->id) }}">Mantener este grupo</a></p>@endif
<ul>@forelse(($grupo ? $filas : $raices) as $fila)<li>@if($conHijos->has($fila->id))<a href="{{ route('ajustes.catalogos',['seccion'=>$seccion,'grupo'=>$fila->id]) }}">{{ $fila->nombre }}</a>@else<a href="{{ route('ajustes.tipos.mantener',$fila->id) }}">{{ $fila->nombre }}</a>@endif @unless($fila->activo) · Inactivo @endunless</li>@empty<li>Este grupo todavía no contiene tipos.</li>@endforelse</ul>
@endsection
