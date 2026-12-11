@php
$numeroAlumnos=$matriculas->get('practicas-'.$fila->registro,collect())->pluck('alumno_acta_id')->unique()->count();
$buque=$asignaciones->firstWhere('acta_practica_id',$fila->registro);
$recurso=$buque->nombre_buque ?? $resumen->get('practicas',collect())->where('registro',$fila->registro)->firstWhere('apartado','Recursos de la práctica')?->nombre;
@endphp
<td data-orden="{{ $numeroAlumnos }}">{{ $numeroAlumnos }}</td>
<td>{{ $recurso ?: '—' }}</td>
