@extends('acceso.marco')
@php
$nombre=['personas'=>'Personas','alumnos'=>'Alumnos','instructores'=>'Instructores','contactos'=>'Personas de contacto'][$seccion];
$origen=array_filter(['empresa'=>$empresa,'acta'=>$acta?->acta_id]);
@endphp
@section('titulo',$nombre)
@section('contenido')
@if($acta)<nav><a href="{{ route('actas.borradores.local',$origen) }}">Volver al Acta · {{ $acta->referencia }}</a></nav>@endif
<h1>{{ $nombre }}</h1>
<div class="columnas"><section class="tarjeta"><form method="get" id="buscar-personas">
<input type="hidden" name="seccion" value="{{ $seccion }}">@if($acta)<input type="hidden" name="acta" value="{{ $acta->acta_id }}">@endif
<label>{{ $seccion==='alumnos' ? 'Buscar alumno por nombre, apellidos, documento o código' : 'Buscar una Persona' }} <input name="buscar" type="search" maxlength="100" value="{{ request('buscar') }}" title="Introduce palabras del nombre, los apellidos, el documento o, en Alumnos, el código académico"></label>
<button>Buscar</button></form></section>
@if($seccion==='alumnos')<section class="tarjeta"><p>Para incorporar un alumno, abre el alumnado del Acta correspondiente.</p></section>@else
<section class="tarjeta"><a class="primario" href="{{ route('personas.nueva',$origen+['modo'=>'persona']+request()->only('seccion','buscar','page')) }}">Dar de alta una Persona</a>
@if($seccion==='instructores')<a href="{{ route('docencia.ficha',['empresa'=>$empresa,'vista'=>'alta']) }}">Elegir una Persona para el alta docente</a>@endif</section>@endif</div>
<p id="aviso-directorio" role="status"></p><section id="resultados-persona" aria-label="Resultados">
<div class="directorio69"><table><thead><tr><th>Nombre y apellidos</th>@if($seccion==='alumnos')<th>Documento identificativo</th>@endif<th>Teléfono</th><th>Código de alumno</th>@if($seccion!=='alumnos')<th>Código de instructor</th>@endif</tr></thead><tbody>
@forelse($filas as $fila)
@php
$destino=match($seccion){
    'instructores'=>route('docencia.ficha',[$empresa,$fila->persona_id]),
    'alumnos'=>route('alumnos.ficha',$origen+['id'=>$fila->id]+request()->only('buscar','page')),
    default=>route('personas.ficha',$origen+['id'=>$fila->id,'seccion'=>$seccion]+request()->only('buscar','page')),
};
@endphp
<tr data-ficha><td><a href="{{ $destino }}">{{ trim($fila->nombre.' '.$fila->primer_apellido.' '.$fila->segundo_apellido) }}</a></td>@if($seccion==='alumnos')<td>{{ $fila->numero_documento ?: '—' }}</td>@endif<td>{{ $fila->telefono ? \App\Services\TelefonoPresentacion::mostrar($fila->telefono) : '—' }}</td><td>{{ $fila->codigo_alumno ?? '—' }}</td>@if($seccion!=='alumnos')<td>{{ $fila->codigo_instructor ?? '—' }}</td>@endif</tr>
@empty<tr><td colspan="4">Sin personas para esta búsqueda.</td></tr>@endforelse
</tbody></table></div>{{ $filas->links() }}</section>
<script defer src="{{ asset('js/directorio-69.js') }}"></script>
@endsection
