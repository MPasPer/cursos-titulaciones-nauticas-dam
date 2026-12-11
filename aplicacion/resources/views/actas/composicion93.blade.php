@php
$secciones=['centros'=>'Centros','practicas'=>'Prácticas','teoria'=>'Teoría','alumnos'=>'Alumnos','documentos'=>'Documentos del Acta'];
@endphp
@php $contactosAlumnos=$resumen->get('contactos_alumnos',collect())->keyBy('registro'); @endphp
@foreach($secciones as $grupo=>$titulo)
@php
$lista=$composicion->get($grupo,collect());
$sesion=in_array($grupo,['practicas','teoria'],true);
$puedeCrearSesion=$sesion;
@endphp
<section class="tarjeta" id="grupo-{{ $grupo }}" data-tabla93>
<div class="cabecera-grupo97"><h2>{{ $titulo }}</h2>
<div class="herr93">
@if($grupo==='centros' && $opcionesCentro->isNotEmpty())
<button type="button" data-abrir="centro93" data-icono="alta">Vincular centro</button>
@elseif($sesion && $puedeCrearSesion)
<button type="button" data-icono="alta" data-abrir="alta-{{ $grupo }}">Añadir {{ $grupo==='practicas'?'práctica':'actividad de teoría' }}</button>
@elseif($grupo==='alumnos' && $gestionaAlumnos)
<a data-icono="alta" href="{{ route('actas.alumnado.local',$ruta) }}">Incorporar o crear alumno</a>
@elseif($grupo==='documentos')
<button type="button" data-icono="alta" data-adjuntar99 aria-haspopup="dialog" aria-controls="adjuntar100">Añadir documento</button>

@endif
</div></div>
@if($grupo==='documentos')
@include('actas.dialogo-documento100',['rutaDocumento'=>[$ruta['empresa'],'acta',$ruta['acta']]])
@endif
@if($grupo==='centros' && $opcionesCentro->isNotEmpty())
<dialog id="centro93"><h3>Vincular centro</h3><form method="post">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="accion" value="composicion"><input type="hidden" name="operacion" value="alta"><input type="hidden" name="grupo" value="centros">
@include('componentes.selector-local',['campo'=>'centro_id','etiqueta'=>'Centro','tipo'=>false,'opciones'=>$opcionesCentro->unique('centro_id')->map(fn($c)=>(object)['id'=>$c->centro_id,'nombre'=>$c->centro])])
@include('componentes.selector-local',['campo'=>'funcion_id','etiqueta'=>'Función','tipo'=>true,'depende'=>'centro_id','avisoDependencia'=>'Elige primero el centro.','opciones'=>$opcionesCentro->map(fn($c)=>(object)['id'=>$c->funcion_id,'nombre'=>$c->funcion,'codigo'=>$c->codigo,'orden'=>$c->orden,'centro_id'=>$c->centro_id])])
<label>Participación prevista<textarea name="texto" required maxlength="500"></textarea></label>
<button data-icono="guardar">Guardar</button><button type="button" data-cerrar>Cancelar</button></form></dialog>
@endif
@if($sesion && $puedeCrearSesion)
<dialog id="alta-{{ $grupo }}"><h3>Añadir {{ $titulo }}</h3>
<form method="post">@csrf
<input type="hidden" name="accion" value="composicion"><input type="hidden" name="operacion" value="alta"><input type="hidden" name="grupo" value="{{ $grupo }}"><input type="hidden" name="sello" value="{{ $sello }}">
@if($grupo==='practicas')
<label>Práctica<select name="eleccion_practica" required>
<option value="">Selecciona una práctica</option>
@foreach($catalogo as $p)<option value="titulo-{{ $p->requisito_id }}">{{ $p->nombre }} · prevista para el título</option>@endforeach
@foreach($catalogosFicha['practica'] as $p)<option value="general-{{ $p->id }}">{{ $p->nombre }}
@if(($tipo=$tiposPractica->firstWhere('id',$p->tipo_practica_id)) && $tipo->nombre!==$p->nombre)
 · {{ $tipo->nombre }}
@endif
</option>@endforeach
</select></label>
<label>Nombre en el Acta<input name="nombre" maxlength="255"></label>
<p>Para una práctica del catálogo general, indica sus condiciones y la fuente que las respalda.</p>
<label>Condiciones<textarea name="condiciones" maxlength="6000"></textarea></label>
<label>Referencia de condiciones<textarea name="fuente" maxlength="6000"></textarea></label>
@else
<label>Nombre<input name="nombre" maxlength="255" required></label><label>Condiciones<textarea name="condiciones" maxlength="6000"></textarea></label><label>Referencia de condiciones<textarea name="fuente" maxlength="6000"></textarea></label>
@endif
<label>Instructor específico<select name="docente"><option value="">Usar la asignación vigente</option>@foreach($docentes as $i)<option value="{{ $i->id }}">{{ $i->nombre }}</option>@endforeach</select></label>
@if($grupo==='practicas')<label>Lugar específico<select name="ubicacion"><option value="">Centro principal del Acta</option>@foreach($composicion->get('centros',collect()) as $c)<option value="centro-{{ $c->registro }}">{{ $c->nombre }} · {{ $c->detalle }}</option>@endforeach
@foreach($lugares as $l)<option value="lugar-{{ $l->id }}">{{ $l->nombre }}</option>@endforeach</select></label>@endif
<button data-icono="guardar">Guardar</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button>
</form></dialog>
@endif
@if($grupo==='centros' && $opcionesCentro->isEmpty())
<p>No quedan centros con una función disponible para esta Acta.</p>
@endif
@if($lista->isEmpty())
<p>{{ match($grupo){'centros'=>'No existen centros asignados al Acta','practicas'=>'No existe práctica asignada al Acta','teoria'=>'No hay actividades de teoría asignadas.','alumnos'=>'No hay alumnos inscritos en el Acta.',default=>'No hay documentos del Acta.'} }}</p>
@else
<div style="overflow:auto"><table>
<thead><tr>
    <th>Nombre</th>
    <th>{{ $grupo==='practicas'?'Lugar':'Detalle' }}</th>
    @if($sesion || $grupo==='centros')
        <th>Instructor</th>
    @endif
    @if($grupo==='alumnos')
        <th>Teléfono</th>
        <th>Correo electrónico</th>
    @elseif($grupo==='practicas')
        <th>Nº alumnos</th><th>Recurso</th>
    @else
        <th>Observaciones</th>
    @endif
    <th>Acciones</th>
</tr></thead><tbody>
@foreach($lista as $fila)
@php
$clave=$grupo.'-'.$fila->registro;
$profes=$docencia->get($clave,collect())->pluck('docente');
$inscritos=$matriculas->get($clave,collect())->pluck('alumno_acta_id');
@endphp
<tr><td><strong>{{ $fila->nombre }}</strong>
@include('actas.detalle-fila94')
</td><td>{{ $fila->detalle ?? ($sesion ? $ficha->centro : '') }}</td>
@if($sesion || $grupo==='centros')<td>{{ ($profes->isEmpty() ? $instructores : $profes)->implode(', ') }}</td>@endif
@if($grupo==='alumnos')
@php $contacto=$contactosAlumnos->get($fila->registro); @endphp
<td>{{ \App\Services\TelefonoPresentacion::mostrar($contacto->nombre ?? null) ?: '—' }}</td><td>{{ $contacto->detalle ?? '—' }}</td>
@elseif($grupo==='practicas')
@include('actas.columnas-practica102')
@else
<td>{{ $fila->notas }}</td>
@endif
<td class="acciones-fila94"><div class="botonera94">
@if($grupo==='alumnos' && $gestionaAlumnos)<a data-icono="editar" href="{{ route('actas.alumnado.local',$ruta+['participacion'=>$fila->registro]) }}#alumno-{{ $fila->registro }}">Modificar</a> <a data-icono="borrar" href="{{ route('actas.alumnado.local',$ruta+['participacion'=>$fila->registro]) }}#baja-{{ $fila->registro }}">Retirar</a>
@elseif($grupo==='documentos')<a data-icono="ver" href="{{ route('archivo.mostrar',[$ruta['empresa'],'acta',$ruta['acta'],$fila->registro]) }}">Ver documento</a>
@if($documentosEditables->contains($fila->registro))
<button type="button" data-abrir="doc-{{ $fila->registro }}" data-icono="editar">Modificar</button>
<dialog id="doc-{{ $fila->registro }}"><h3>Nombre del documento</h3><form method="post">@csrf
<input type="hidden" name="accion" value="documento"><input type="hidden" name="operacion" value="editar"><input type="hidden" name="documento_id" value="{{ $fila->registro }}"><input type="hidden" name="sello" value="{{ $sello }}">
<label>Nombre<input name="nombre" required maxlength="255" value="{{ $fila->nombre }}"></label><div class="botonera94"><button data-icono="guardar">Guardar</button><button type="button" data-cerrar>Cancelar</button><a download data-icono="descargar" href="{{ route('archivo.mostrar',[$ruta['empresa'],'acta',$ruta['acta'],$fila->registro,'descargar'=>1]) }}">Descargar documento guardado</a></div></form></dialog>
<form method="post" style="display:inline" onsubmit="return confirm('¿Dar de baja este documento del Acta?')">@csrf
<input type="hidden" name="accion" value="documento"><input type="hidden" name="operacion" value="baja"><input type="hidden" name="documento_id" value="{{ $fila->registro }}"><input type="hidden" name="sello" value="{{ $sello }}"><button data-icono="borrar">Eliminar</button></form>
@endif
@elseif($sesion || $grupo==='centros')
<button type="button" data-icono="editar" data-abrir="editar-{{ $clave }}">Modificar</button>
<dialog id="editar-{{ $clave }}"><h3>{{ $fila->nombre }}</h3><form method="post">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="accion" value="composicion"><input type="hidden" name="grupo" value="{{ $grupo }}"><input type="hidden" name="operacion" value="editar"><input type="hidden" name="registro" value="{{ $fila->registro }}">
@if($sesion)<label>Nombre<input name="nombre" required maxlength="255" value="{{ $fila->nombre }}"></label>@endif
<label>{{ $sesion?'Descripción':'Participación prevista' }}<textarea name="texto" @required(!$sesion)>{{ $fila->notas }}</textarea></label>
@if($sesion)
<label>Instructor específico<select name="docente"><option value="">Usar la asignación vigente</option>@foreach($docentes as $i)<option value="{{ $i->id }}">{{ $i->nombre }}</option>@endforeach</select></label>
@if($grupo==='practicas')<label><input type="checkbox" name="cambiar_lugar" value="1"> Cambiar lugar de la práctica</label><label>Nuevo lugar específico<select name="ubicacion"><option value="">Centro principal del Acta</option>@foreach($composicion->get('centros',collect()) as $c)<option value="centro-{{ $c->registro }}">{{ $c->nombre }} · {{ $c->detalle }}</option>@endforeach
@foreach($lugares as $l)<option value="lugar-{{ $l->id }}">{{ $l->nombre }}</option>@endforeach</select></label>@endif
@endif
<button data-icono="guardar">Guardar</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button></form></dialog>
@if($grupo==='practicas')
@include('actas.buque-practica95')
@endif
@if($bajas->contains($clave) && ($grupo!=='practicas' || !$asignaciones->contains('acta_practica_id',$fila->registro)))
<form method="post" style="display:inline" onsubmit="return confirm('¿Dar de baja este registro del Acta?')">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="accion" value="composicion"><input type="hidden" name="grupo" value="{{ $grupo }}"><input type="hidden" name="operacion" value="baja"><input type="hidden" name="registro" value="{{ $fila->registro }}"><button data-icono="borrar">Eliminar</button></form>
@endif
@if($sesion && $gestionaAlumnos)
<button type="button" data-icono="alumnos" data-abrir="participantes-{{ $clave }}">Participantes ({{ $inscritos->count() }})</button>
<dialog id="participantes-{{ $clave }}"><h3>Alumnado · {{ $fila->nombre }}</h3><form method="post">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="accion" value="composicion"><input type="hidden" name="grupo" value="{{ $grupo }}"><input type="hidden" name="operacion" value="incorporar"><input type="hidden" name="registro" value="{{ $fila->registro }}">
<label><input type="checkbox" data-todos> Seleccionar todos los disponibles</label>
@foreach($composicion->get('alumnos',collect()) as $a)
<label><input type="checkbox" name="alumnos[]" value="{{ $a->registro }}" @disabled($inscritos->contains($a->registro))> {{ $a->nombre }} {{ $inscritos->contains($a->registro)?'· Inscrito':'' }}</label>
@endforeach
<button data-icono="guardar">Incorporar selección</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button></form></dialog>
@if($inscritos->isNotEmpty())
<button type="button" data-abrir="retirar-{{ $clave }}" data-icono="borrar">Retirar participantes</button>
<dialog id="retirar-{{ $clave }}"><h3>Retirar participantes · {{ $fila->nombre }}</h3>
<form method="post" onsubmit="return confirm('¿Retirar los alumnos seleccionados de esta sesión?')">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="accion" value="composicion"><input type="hidden" name="grupo" value="{{ $grupo }}"><input type="hidden" name="operacion" value="retirar"><input type="hidden" name="registro" value="{{ $fila->registro }}">
<label><input type="checkbox" data-todos> Seleccionar todos</label>
@foreach($composicion->get('alumnos',collect())->whereIn('registro',$inscritos) as $a)
<label><input type="checkbox" name="alumnos[]" value="{{ $a->registro }}"> {{ $a->nombre }}</label>
@endforeach
<button data-icono="borrar">Retirar selección</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button></form></dialog>
@endif
@endif
@endif
</div></td></tr>
@endforeach
</tbody></table></div>
@endif
</section>
@endforeach
