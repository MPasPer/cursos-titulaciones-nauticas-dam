@php
$buque=$asignaciones->firstWhere('acta_practica_id',$fila->registro);
$recurso=$buque->nombre_buque ?? $resumen->get('practicas',collect())->where('registro',$fila->registro)->firstWhere('apartado','Recursos de la práctica')?->nombre;
@endphp
<td>{{ $recurso ?: '—' }}</td>
