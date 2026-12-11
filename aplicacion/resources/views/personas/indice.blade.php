@extends('acceso.marco')
@section('titulo','Consultas de información')
@section('contenido')
@php $origen=array_filter(['empresa'=>$empresa,'acta'=>$acta?->acta_id]); @endphp
<nav><a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">← Atrás</a> · <a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">Mi cuenta</a>
@if($acta) · <a href="{{ route('actas.borradores.local',$origen) }}">Volver al Acta</a>@endif</nav>
<h1>{{ ['pendiente'=>'Consultas pendientes','resuelta'=>'Consultas resueltas'][request('estado') ?? ''] ?? 'Consultas de información' }}</h1>
<nav aria-label="Estado de las consultas">
@foreach([''=>'Todas','pendiente'=>'Pendientes','resuelta'=>'Resueltas'] as $clave=>$texto)
<a data-filtro-consulta @if((request('estado') ?? '')===$clave) aria-current="page" @endif href="{{ route('personas.indice',$origen+['seccion'=>'consultas']+array_filter(['estado'=>$clave])+request()->only('buscar')) }}">{{ $texto }}</a>
@endforeach</nav>
<div class="columnas"><form id="buscar-personas" method="get" action="{{ route('personas.indice',$origen) }}" class="tarjeta">
<input type="hidden" name="seccion" value="consultas">
@if(request('estado'))<input type="hidden" name="estado" value="{{ request('estado') }}">@endif
@if($acta)<input type="hidden" name="acta" value="{{ $acta->acta_id }}">@endif
<label>Buscar por nombre, apellidos, solicitud o respuesta<input name="buscar" type="search" maxlength="100" value="{{ request('buscar') }}"></label>
<button>Buscar</button></form>
<p><a class="primario" href="{{ route('personas.nueva',$origen+request()->only('buscar','page')+array_filter(['estado_lista'=>request('estado')])) }}">Registrar consulta</a></p></div>
<p role="status" id="aviso-directorio"></p><section id="resultados-persona" aria-label="Consultas encontradas"><div style="overflow:auto"><table><thead><tr><th>Persona interesada</th><th>Fecha</th><th>Solicitud</th><th>Estado</th><th>Respuesta</th></tr></thead><tbody>
@forelse($filas as $fila)<tr data-ficha><td><a href="{{ route('personas.ficha',$origen+['id'=>$fila->id,'modo'=>'consulta']+request()->only('buscar','page')+array_filter(['estado_lista'=>request('estado')])) }}">{{ trim($fila->titular_nombre.' '.$fila->titular_primero.' '.$fila->titular_segundo) }}</a></td>
<td>{{ $fila->fecha_solicitud }}</td><td style="white-space:pre-wrap">{{ $fila->pendiente ?: 'Sin asunto anotado' }}</td><td>{{ ucfirst($fila->estado_consulta) }}</td><td style="white-space:pre-wrap">{{ $fila->resultado ?: 'Pendiente de respuesta' }}</td></tr>
@empty<tr><td colspan="5">Sin consultas para esta búsqueda.</td></tr>@endforelse
</tbody></table></div>{{ $filas->links() }}</section>
<script defer src="{{ asset('js/directorio-69.js').'?v=73' }}"></script>
@endsection
