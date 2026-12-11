@extends('acceso.marco')
@php
$nombre=trim($ficha->nombre.' '.$ficha->primer_apellido.' '.$ficha->segundo_apellido);
$contexto=array_filter(['empresa'=>$empresa,'acta'=>$acta?->acta_id])+request()->only('buscar','page');
$persona=$contexto+['id'=>$ficha->id,'origen'=>'alumno','seccion'=>'alumnos'];
@endphp
@section('titulo')Alumno · {{ $nombre }}@endsection
@section('contenido')
<nav><a href="{{ route('personas.indice',$contexto+['seccion'=>'alumnos']) }}">← Volver a Alumnos</a> · <a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">Mi cuenta</a></nav>
<h1>{{ $nombre }}</h1><section class="tarjeta"><h2>Datos académicos</h2>
<dl><dt>Código de alumno</dt><dd class="dato70">{{ $ficha->codigo_alumno ?: 'Pendiente' }}</dd>
<dt>Observaciones académicas</dt><dd style="white-space:pre-wrap">{{ $ficha->observaciones_academicas ?: 'Sin observaciones' }}</dd></dl>
<a href="{{ route('personas.ficha',$persona+['editar'=>'academico']) }}#academico">Modificar datos académicos</a> · <a href="{{ route('personas.ficha',$persona) }}">Datos personales y contactos</a></section>
<section class="tarjeta"><h2>Actas del alumno</h2>
@if($actas->isEmpty())<p>Sin participaciones en las Actas accesibles de esta empresa.</p>@else
<div style="overflow:auto"><table><thead><tr><th>Ejercicio</th><th>Referencia del Acta</th><th>Nombre</th><th>Estado del Acta</th><th>Expediente en el Acta</th><th>Participación</th></tr></thead><tbody>
@foreach($actas as $fila)<tr><td>{{ $fila->ejercicio_referencia }}</td>
<td><a href="{{ route('actas.alumnado.local',['empresa'=>$empresa,'acta'=>$fila->acta_id]) }}">{{ $fila->referencia }}</a></td><td>{{ $fila->nombre }}</td><td>{{ $fila->estado }}</td><td>{{ $fila->codigo_expediente ?: 'Sin asignar' }}</td><td>{{ $fila->activo ? 'Vigente' : 'Retirada' }}</td></tr>@endforeach
</tbody></table></div>@endif</section>
<section class="tarjeta"><h2>Titulaciones obtenidas</h2>
@forelse($titulos as $prueba)<p class="dato70"><strong>{{ implode(' · ',array_filter([$prueba->nombre,$prueba->abreviatura])) }}</strong> · {{ $prueba->metodo }} · {{ $prueba->referencia }}
@if($prueba->contenido_id)<a href="{{ route('personas.adjunto',[$empresa,$ficha->id,$prueba->id]) }}">Descargar evidencia</a>@endif</p>
@empty<p>Sin titulaciones acreditadas en la ficha de Alumno de esta empresa.</p>@endforelse
<a href="{{ route('personas.ficha',$persona) }}#titulaciones">Gestionar titulaciones y evidencias</a></section>
<section class="tarjeta"><h2>Documentación</h2><a href="{{ route('archivo.indice',array_merge([$empresa,'alumno',$ficha->persona_id],request()->only('buscar','page','acta'))) }}">Abrir documentos del Alumno</a></section>
@endsection
