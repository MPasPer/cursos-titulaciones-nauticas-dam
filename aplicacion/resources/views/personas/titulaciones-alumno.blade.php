@extends('acceso.marco')
@section('titulo','Titulaciones obtenidas')
@section('contenido')
@php
$destino=['empresa'=>$empresa,'id'=>$ficha->id]+request()->only('acta','vista','buscar','page');
$editor=$instructor ? $destino : $destino+['editar'=>'titulaciones'];
@endphp
<a href="{{ $instructor ? route('docencia.ficha',['empresa'=>$empresa,'persona'=>$ficha->persona_id]+request()->only('vista','buscar','page')) : route('alumnos.ficha',$destino) }}">← Volver a la ficha de {{ $instructor ? 'Instructor' : 'Alumno' }}</a>
<h1>{{ trim($ficha->nombre.' '.$ficha->primer_apellido.' '.$ficha->segundo_apellido) }}</h1>
<section class="tarjeta"><h2>Titulaciones obtenidas
<a data-icono="alta" href="{{ route($instructor ? 'instructores.titulaciones' : 'alumnos.ficha',$editor+['nueva'=>1]) }}">Añadir titulación</a></h2>
@forelse($titulos as $titulo)
<p><strong>{{ $titulo->nombre }}</strong> · {{ $titulo->referencia }}
<a data-icono="editar" href="{{ route($instructor ? 'instructores.titulaciones' : 'alumnos.ficha',$editor+['evidencia'=>$titulo->id]) }}">Modificar titulación · {{ $titulo->nombre }}</a></p>
@empty<p>Sin titulaciones acreditadas.</p>@endforelse
</section>
@endsection
