@php $datosFila=$resumen->get($grupo,collect())->where('registro',$fila->registro); @endphp
@if(in_array($grupo,['practicas','teoria'],true))
@php
$claveActividad=$grupo.'-'.$fila->registro;
$profesActividad=$docencia->get($claveActividad,collect())->pluck('docente');
$idsParticipantes=$matriculas->get($claveActividad,collect())->pluck('alumno_acta_id');
$participantes=$composicion->get('alumnos',collect())->whereIn('registro',$idsParticipantes)->pluck('nombre');
@endphp
<details class="detalle-sesion94"><summary>Detalle de la actividad</summary><dl>
<dt>Centro / Lugar</dt><dd>{{ $lugarActividad ?: 'Sin asignar' }}</dd>
<dt>Descripción</dt><dd>{{ $fila->notas ?: 'Sin descripción' }}</dd>
<dt>Instructor</dt><dd>{{ ($profesActividad->isEmpty() ? $instructores : $profesActividad)->implode(', ') ?: 'Sin asignar' }}</dd>
<dt>Alumnos ({{ $participantes->count() }})</dt><dd>{{ $participantes->implode(', ') ?: 'Sin alumnos asignados' }}</dd>
@if($grupo==='practicas')
@foreach($asignaciones->where('acta_practica_id',$fila->registro) as $buque)<dt>Buque</dt><dd>{{ $buque->nombre_buque }}</dd>@endforeach
@endif
@foreach((array)$fichasActividad->get($claveActividad) as $campo=>$valor)
@if(!in_array($campo,['grupo','registro','acta_id'],true) && filled($valor))<dt>{{ $campo }}</dt><dd>{{ $valor }}</dd>@endif
@endforeach
@foreach($datosFila as $dato)<dt>{{ $dato->apartado }}</dt><dd>{{ $dato->nombre }} {{ $dato->detalle }}</dd>@endforeach
@foreach($fechasActividad->where('entidad',$grupo==='practicas'?'acta_practica':'actividad_teorica')->where('registro',$fila->registro) as $fecha)
<dt>{{ $fecha->tipo }}</dt><dd>{{ implode('/',array_filter([$fecha->dia,$fecha->mes,$fecha->anio])) }} @if(isset($fecha->hora)) · {{ sprintf('%02d:%02d',$fecha->hora,$fecha->minuto ?? 0) }} @endif</dd>
@endforeach
@foreach($horarios->where('grupo',$grupo)->where('registro',$fila->registro) as $h)<dt>Horario</dt><dd>{{ $h->dia }} · {{ substr($h->inicio,0,5) }}–{{ substr($h->fin,0,5) }}</dd>@endforeach
</dl></details>
@elseif($datosFila->isNotEmpty())
<dl class="detalle-acta94">@foreach($datosFila as $dato)<dt>{{ $dato->apartado }}</dt><dd>{{ $dato->nombre }} {{ $dato->detalle }}</dd>@endforeach</dl>
@endif
