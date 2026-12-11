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
</section><section id="grupo-fechas" data-tabla93 data-todas-columnas><div class="cabecera-grupo97"><h2>Fechas</h2><div class="herr93"></div></div><table><thead><tr><th>Tipo</th><th>Fecha</th></tr></thead><tbody>@foreach($filas as $f)<tr><td>{{ $f->tipo }}</td><td>{{ $f->dia }}/{{ $f->mes }}/{{ $f->anio }}</td></tr>@endforeach</tbody></table>
</section>
@foreach(['centros'=>'Centros','practicas'=>'Prácticas','teoria'=>'Teoría','alumnos'=>'Alumnos','documentos'=>'Documentos'] as $g=>$nombre)
<section id="grupo-{{ $g }}" data-tabla93 data-todas-columnas><div class="cabecera-grupo97"><h2>{{ $nombre }}</h2><div class="herr93"></div></div>
@php $contactosAlumnos=$resumen->get('contactos_alumnos',collect())->keyBy('registro'); @endphp
@if($composicion->get($g,collect())->isEmpty())<p>Sin registros.</p>
@else<div class="tabla-acta94"><table><thead><tr><th>Nombre</th><th>{{ $g==='practicas'?'Lugar':'Detalle' }}</th>@if($g==='alumnos')<th>Teléfono</th><th>Correo electrónico</th>@elseif($g==='practicas')
<th>Nº alumnos</th><th>Recurso</th>
@else<th>Observaciones</th>@endif</tr></thead><tbody>
@foreach($composicion->get($g,collect()) as $fila)
<tr><td><strong>{{ $fila->nombre }}</strong>@include('actas.detalle-fila94',['grupo'=>$g,'fila'=>$fila])</td><td>{{ $fila->detalle }}</td>
@if($g==='alumnos')
@php $contacto=$contactosAlumnos->get($fila->registro); @endphp
<td>{{ \App\Services\TelefonoPresentacion::mostrar($contacto->nombre ?? null) ?: '—' }}</td><td>{{ $contacto->detalle ?? '—' }}</td>
@elseif($g==='practicas')
@include('actas.columnas-practica102')
@else<td>{{ $fila->notas }}</td>@endif</tr>
@endforeach</tbody></table></div>@endif
</section>
@endforeach
@include('actas.otros-grupos94')
@endsection
