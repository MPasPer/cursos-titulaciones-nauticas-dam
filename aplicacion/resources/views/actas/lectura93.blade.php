@extends('acceso.marco')
@section('titulo','Ficha del Acta · '.$cabecera->codigo)
@section('contenido')
<h1>@yield('titulo')</h1>
@include('actas.recorrido-acta',['contexto'=>$ruta])
<section id="grupo-identificacion"><div class="cabecera-grupo97"><h2>Identificación del Acta</h2><div class="herr93">
@if($admin && $estados->isNotEmpty())
<button type="button" data-abrir="estado93" data-icono="editar">Cambio excepcional de estado</button>
@endif
</div></div><p><strong>{{ $ficha->nombre }}</strong> · <strong>{{ $ficha->estado }} · {{ $ficha->ejercicio_referencia }}</strong></p>
<p><strong>{{ $ficha->titulo }} · {{ $cabecera->referencia }}</strong></p><p><strong>{{ $cabecera->descripcion }}</strong></p><p><strong>{{ $cabecera->observaciones }}</strong></p>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@include('actas.estado93')
</section><section id="grupo-fechas" class="tarjeta" data-tabla93 data-todas-columnas><div class="cabecera-grupo97"><h2>Fechas</h2><div class="herr93"></div></div><table><thead><tr><th>Tipo</th><th>Fecha</th></tr></thead><tbody>@foreach($filas as $f)<tr><td>{{ $f->tipo }}</td><td>{{ $f->dia }}/{{ $f->mes }}/{{ $f->anio }}</td></tr>@endforeach</tbody></table>
</section>
@foreach(['centros'=>'Centros','practicas'=>'Prácticas','teoria'=>'Teoría','alumnos'=>'Alumnos','documentos'=>'Documentos'] as $g=>$nombre)
<section id="grupo-{{ $g }}" data-tabla93 data-todas-columnas><div class="cabecera-grupo97"><h2>{{ $nombre }}</h2><div class="herr93"></div></div>
@php $contactosAlumnos=$resumen->get('contactos_alumnos',collect())->keyBy('registro'); @endphp
@if($composicion->get($g,collect())->isEmpty())<p>Sin registros.</p>
@elseif($g==='centros') @include('actas.asignaciones-centro',['lista'=>$composicion->get($g)])
@else<div class="tabla-acta94"><table><thead><tr><th>{{ match($g){'alumnos'=>'Alumno','documentos'=>'Documento',default=>'Actividad'} }}</th><th>{{ in_array($g,['practicas','teoria'])?'Centro / Lugar':($g==='alumnos'?'Código de alumno':'Clase') }}</th>@if($g==='alumnos')<th>Documento</th><th>Teléfono</th><th>Correo electrónico</th>@elseif(in_array($g,['practicas','teoria']))
<th>Instructor</th><th>Nº alumnos</th>@if($g==='practicas')<th>Recurso</th>@endif
@elseif($g==='centros')<th>Instructor</th>@endif</tr></thead><tbody>
@foreach($composicion->get($g,collect()) as $fila)
@php $clave=$g.'-'.$fila->registro; $lugarActividad=$composicion->get('centros',collect())->firstWhere('registro',$sesionesCentro->firstWhere('clave',$clave)?->centro)?->nombre ?? $fila->detalle ?? $ficha->centro; @endphp
<tr><td><strong>{{ $fila->nombre }}</strong>@include('actas.detalle-fila94',['grupo'=>$g,'fila'=>$fila])</td>@if($g==='centros') @include('actas.celda-centro') @else<td>{{ in_array($g,['practicas','teoria'])?$lugarActividad:$fila->detalle }}</td>@endif
@if($g==='alumnos')
@php $contacto=$contactosAlumnos->get($fila->registro); @endphp
<td>{{ $documentosAlumnos->get($fila->registro) ?: '—' }}</td><td>{{ \App\Services\TelefonoPresentacion::mostrar($contacto->nombre ?? null) ?: '—' }}</td><td>{{ $contacto->detalle ?? '—' }}</td>
@elseif(in_array($g,['practicas','teoria']))
@php $profes=$docencia->get($clave,collect())->pluck('docente'); @endphp
<td>{{ ($profes->isEmpty()?$instructores:$profes)->implode(', ') }}</td><td>{{ $matriculas->get($clave,collect())->pluck('alumno_acta_id')->unique()->count() }}</td>@if($g==='practicas') @include('actas.recurso-celda') @endif
@endif</tr>
@endforeach</tbody></table></div>@endif
</section>
@endforeach
@include('actas.otros-grupos94')
@include('actas.calendario-ficha')
@endsection
