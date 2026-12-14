<div class="tabla-acta94"><table><thead><tr><th>Tipo de centro</th><th>Centro</th><th>Actividad</th><th>Instructor</th><th>Acciones</th></tr></thead><tbody>
@foreach($lista as $centro)
@php $actividades=$sesionesCentro->where('centro',$centro->registro); @endphp
@foreach($actividades->isEmpty() ? [null] : $actividades as $actividad)
@php
$claveFila=$centro->registro.'-'.($actividad?->clave ?? 'sin-actividad');
$actuales=$actividad ? $docencia->get($actividad->clave,collect())->pluck('docente','instructor_id') : collect();
$nombres=$actuales->isEmpty() ? $instructores : $actuales;
$asignados=$actividad ? ($nombres->filter()->unique()->implode(', ') ?: 'Sin asignar') : '—';
$etiqueta=$actividad ? ($actividad->grupo==='teoria'?'Teoría':'Práctica').' · '.$actividad->nombre : 'Sin actividad asignada';
@endphp
<tr><td>{{ $centro->detalle }}</td><td>{{ $centro->nombre }}</td><td>{{ $etiqueta }}</td><td>{{ $asignados }}</td>
<td><button type="button" data-icono="ver" data-abrir="ver-asignacion-{{ $claveFila }}">Ver asignación · {{ $etiqueta }}</button>
<dialog id="ver-asignacion-{{ $claveFila }}"><h3>Asignación en {{ $cabecera->codigo }}</h3>
<p>{{ $centro->nombre }} · {{ $centro->detalle }}</p><dl><dt>Actividad</dt><dd>{{ $etiqueta }}</dd><dt>Instructor</dt><dd>{{ $asignados }}</dd>
<dt>Participación del centro</dt><dd>{{ $centro->notas ?: 'Sin especificar' }}</dd></dl><form method="dialog"><button type="submit">Cerrar</button></form></dialog>
@if($editable)
<button type="button" data-icono="editar" data-abrir="asignacion-{{ $claveFila }}">Modificar asignación · {{ $etiqueta }}</button>
<dialog id="asignacion-{{ $claveFila }}"><h3>{{ $etiqueta }}</h3><form method="post">@csrf
<input type="hidden" name="sello" value="{{ $sello }}">
@if($actividad)
<input type="hidden" name="accion" value="asignacion_centro"><input type="hidden" name="actividad" value="{{ $actividad->clave }}">
<input type="hidden" name="centro_origen" value="{{ $centro->registro }}">
<label>Centro de la actividad<select name="centro_destino" required>
@foreach($lista as $destino)<option value="{{ $destino->registro }}" @selected($centro->registro==$destino->registro)>{{ $destino->nombre }} · {{ $destino->detalle }}</option>@endforeach
</select></label>
<fieldset><legend>Instructores de esta actividad</legend>
@foreach($docentes->pluck('nombre','id')->union($actuales) as $id=>$nombre)
<label><input type="checkbox" name="docentes[]" value="{{ $id }}" @checked($actuales->has($id))> {{ $nombre }}</label>
@endforeach
<p>Si dejas la selección vacía, se muestra el equipo del Acta.</p></fieldset>
@else
<input type="hidden" name="accion" value="composicion"><input type="hidden" name="grupo" value="centros"><input type="hidden" name="registro" value="{{ $centro->registro }}"><input type="hidden" name="operacion" value="editar">
<label>Participación de {{ $centro->nombre }} en el Acta<textarea name="texto" required maxlength="6000">{{ $centro->notas }}</textarea></label>
@endif
<button data-icono="guardar">Guardar asignación</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button>
</form></dialog>
@if(!$actividad && $bajas->contains('centros-'.$centro->registro))
<form method="post" onsubmit="return confirm('¿Retirar este centro del Acta?')">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="accion" value="composicion"><input type="hidden" name="grupo" value="centros"><input type="hidden" name="registro" value="{{ $centro->registro }}"><input type="hidden" name="operacion" value="baja"><button data-icono="borrar">Retirar del Acta</button></form>
@endif
@endif
</td></tr>
@endforeach
@endforeach
</tbody></table></div>
