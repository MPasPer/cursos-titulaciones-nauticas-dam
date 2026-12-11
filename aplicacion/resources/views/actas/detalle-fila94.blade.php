@php
$datosFila=$resumen->get($grupo,collect())->where('registro',$fila->registro);
$datosDetalle=$datosFila->where('apartado','<>','Centro');
if ($grupo==='practicas') {
    $datosDetalle=$datosDetalle->whereNotIn('apartado',['Buque','Recursos de la práctica']);
}
@endphp
@if($datosDetalle->isNotEmpty())
<dl class="detalle-acta94">@foreach($datosDetalle as $dato)<dt>{{ $dato->apartado }}</dt><dd>{{ $dato->nombre }} @if(filled($dato->detalle))· {{ $dato->detalle }}@endif</dd>@endforeach</dl>
@endif
@if($grupo==='centros' && ($centro=$datosFila->firstWhere('apartado','Centro')))
<a data-icono="ver" href="{{ route('recursos.ficha',[$ruta['empresa'],'centros',$centro->recurso_id]) }}" aria-label="Ver ficha de {{ $centro->nombre }}">Ver ficha de centro</a>
@endif
@if($grupo==='teoria')
@php
$docentesSesion=$docencia->get($grupo.'-'.$fila->registro,collect())->pluck('docente');
$participaciones=$matriculas->get($grupo.'-'.$fila->registro,collect())->pluck('alumno_acta_id');
$nombresAlumnos=$composicion->get('alumnos',collect())->whereIn('registro',$participaciones)->pluck('nombre');
@endphp
<details class="detalle-sesion94"><summary>Detalle de la actividad</summary>
<dl><dt>Docencia prevista</dt><dd>{{ ($docentesSesion->isEmpty() ? $instructores : $docentesSesion)->filter()->implode(', ') ?: 'Pendiente' }}</dd>
<dt>Participantes ({{ $nombresAlumnos->count() }})</dt><dd>{{ $nombresAlumnos->implode(', ') ?: 'Sin alumnos asignados' }}</dd></dl></details>
@endif
