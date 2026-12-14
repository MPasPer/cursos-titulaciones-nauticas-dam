@php $sesionesDelCentro=$sesionesCentro->where('centro',$fila->registro); @endphp
<td>{{ $fila->detalle }}
@if(filled($fila->notas))<div>{{ $fila->notas }}</div>@endif
@foreach($sesionesDelCentro as $sesionCentro)<div>{{ $sesionCentro->grupo==='teoria' ? 'Teoría' : 'Práctica' }} · {{ $sesionCentro->nombre }}</div>@endforeach
</td>
<td>
@foreach($sesionesDelCentro as $sesionCentro)
@php $asignados=$docencia->get($sesionCentro->clave,collect())->pluck('docente'); @endphp
<div>{{ ($asignados->isEmpty() ? $instructores : $asignados)->filter()->unique()->implode(', ') ?: 'Sin asignar' }}</div>
@endforeach
@if($sesionesDelCentro->isEmpty())—@endif
</td>
