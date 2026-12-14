@foreach(['instructores','buques','desplazamientos','examen','normativas'] as $g)
<section class="tarjeta" id="grupo-{{ $g }}" data-tabla93 @if($g!=='buques') data-todas-columnas @endif><div class="cabecera-grupo97"><h2>{{ config('grupos_ficha_acta.'.$g) }}</h2><div class="herr93">
@if($editable)
@if($g==='instructores')
<button type="button" data-icono="editar" data-abrir="principal101" aria-label="Asignar o cambiar instructor principal">Asignar o cambiar instructor principal</button>
<button type="button" data-icono="alta" data-abrir="docente-acta100">Añadir instructor con otra función</button>
@elseif($g==='buques')
@if($composicion->get('practicas',collect())->isEmpty())
<button type="button" data-icono="alta" data-abrir="alta-practicas" aria-label="Crear la práctica que utilizará el buque">Crear la práctica que utilizará el buque</button>
@else
@foreach($composicion->get('practicas') as $practica)
<button type="button" data-icono="alta" data-abrir="buque95-{{ $practica->registro }}" aria-label="Asignar buque a {{ $practica->nombre }}">Asignar buque a {{ $practica->nombre }}</button>
@endforeach
@endif
@elseif($g==='examen' || $g==='normativas')
<button type="button" data-icono="alta" data-abrir="asignar-{{ $g }}100">Asignar {{ $g==='examen'?'convocatoria o lugar de examen':'normativa directa' }}</button>
@endif
@endif
</div></div>
@if($editable && $g==='instructores')
<dialog id="principal101" @if(old('accion')==='principal_acta' && $errors->any()) data-reabrir @endif>
<h3>Cambiar instructor principal</h3><form method="post">@csrf
<input type="hidden" name="accion" value="principal_acta"><input type="hidden" name="sello" value="{{ $sello }}">
<label>Instructor principal<select name="instructor_id"><option value="">Sin asignar</option>@foreach($docentes as $i)<option value="{{ $i->id }}" @selected(old('instructor_id',$equipo->first()?->instructor_id)==$i->id)>{{ $i->nombre }}</option>@endforeach</select></label>
<button data-icono="guardar">Guardar instructor principal</button><button type="button" data-cerrar>Cancelar</button></form></dialog>
<dialog id="docente-acta100" @if(old('accion')==='docente_acta' && $errors->any()) data-reabrir @endif>
<h3>Añadir instructor al Acta</h3><form method="post">@csrf
<input type="hidden" name="accion" value="docente_acta"><input type="hidden" name="sello" value="{{ $sello }}">
<label>Instructor<select name="docente_id" required>@foreach($docentes as $i)<option value="{{ $i->id }}" @selected(old('docente_id')==$i->id)>{{ $i->nombre }}</option>@endforeach</select></label>
<label>Función<select name="funcion_docente" required>@foreach($funcionesDocentes as $f)<option value="{{ $f->id }}" @selected(old('funcion_docente')==$f->id)>{{ $f->nombre }}</option>@endforeach</select></label>
<label>Participación prevista<textarea name="participacion" maxlength="6000">{{ old('participacion') }}</textarea></label>
<label>Referencia de condiciones<textarea name="condiciones_docentes" maxlength="6000">{{ old('condiciones_docentes') }}</textarea></label>
<button data-icono="guardar">Guardar asignación</button><button type="button" data-cerrar>Cancelar</button></form></dialog>
@elseif($editable && $g==='examen')
<dialog id="asignar-examen100" @if(old('accion')==='examen_previsto' && $errors->any()) data-reabrir @endif>
<h3>Previsión de examen</h3>
<form method="post">@csrf
<input type="hidden" name="accion" value="examen_previsto"><input type="hidden" name="sello" value="{{ $sello }}">
@foreach(['convocatoria'=>['convocatoria_prevista_id','Convocatoria del título'],'lugar'=>['lugar_examen_previsto_id','Lugar previsto']] as $clave=>[$campo,$etiqueta])
<label>{{ $etiqueta }}<select name="{{ $campo }}"><option value="">Pendiente</option>
@if($cabecera->$campo && !$catalogosFicha[$clave]->contains('id',$cabecera->$campo))
<option value="{{ $cabecera->$campo }}" selected>Conservar la asignación anterior</option>
@endif
@foreach($catalogosFicha[$clave] as $opcion)<option value="{{ $opcion->id }}" @selected(old($campo,$cabecera->$campo)==$opcion->id)>{{ $opcion->nombre }}</option>@endforeach
</select></label>
@endforeach
<button data-icono="guardar">Guardar previsión</button><button type="button" data-cerrar>Cancelar</button></form></dialog>
@foreach(['convocatoria','lugar'] as $catalogoClave)
@include('actas.alta-catalogo100')
@endforeach
@elseif($editable && $g==='normativas')
<dialog id="asignar-normativas100" @if(old('accion')==='normativa_directa' && $errors->any()) data-reabrir @endif>
<h3>Vincular normativa directamente al Acta</h3><form method="post">@csrf
<input type="hidden" name="accion" value="normativa_directa"><input type="hidden" name="sello" value="{{ $sello }}">
<label>Normativa<select required name="normativa_id">
@foreach($catalogosFicha['normativa']->whereNotIn('id',$resumen->get('normativas',collect())->where('apartado','Directa del Acta')->pluck('registro')) as $n)<option value="{{ $n->id }}">{{ $n->nombre }}</option>@endforeach
</select></label><button data-icono="guardar">Guardar vínculo</button><button type="button" data-cerrar>Cancelar</button></form></dialog>
@include('actas.alta-catalogo100',['catalogoClave'=>'normativa'])
@endif
@php
    $registros = $resumen->get($g, collect());
    $columnas = match ($g) {
        'instructores' => ['Función', 'Instructor', 'Participación'],
        'buques' => ['Asignación', 'Buque', 'Detalle', 'Ficha'],
        'examen' => ['Concepto', 'Convocatoria o lugar', 'Detalle'],
        'normativas' => ['Ámbito', 'Normativa', 'Referencia'],
        default => ['Concepto', 'Nombre', 'Detalle'],
    };
@endphp
@if($registros->isNotEmpty())
<div class="tabla-acta94"><table>
<thead><tr>
    @foreach($columnas as $columna)
        <th scope="col">{{ $columna }}</th>
    @endforeach
</tr></thead>
<tbody>
@foreach($registros as $dato)<tr><td>{{ $dato->apartado }}</td><td><strong>{{ $dato->nombre }}</strong></td><td>{{ $dato->detalle }}</td>
@if($g==='buques')<td><a data-icono="ver" aria-label="Ver ficha de {{ $dato->nombre }}" href="{{ route('recursos.ficha',[$ruta['empresa'],'buques',$dato->recurso_id]) }}">Ver buque</a></td>@endif</tr>@endforeach
</tbody></table></div>
@else
<p>{{ match($g){'instructores'=>'Sin instructores asignados al Acta.','buques'=>'Sin buques asignados al Acta.','examen'=>'Convocatoria y lugar de examen pendientes.','desplazamientos'=>'Vinculación de desplazamientos al Acta pendiente de definir en el modelo.',default=>'Sin normativas vinculadas.'} }}</p>
@endif</section>
@endforeach
