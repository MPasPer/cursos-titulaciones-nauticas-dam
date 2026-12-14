@extends('acceso.marco')
@section('titulo')@if($ficha)Persona · {{ trim($ficha->nombre.' '.$ficha->primer_apellido.' '.$ficha->segundo_apellido) }}@else{{ $alta ? 'Alta de Persona' : 'Nueva consulta' }}@endif
@endsection
@section('contenido')
<style>
.lectura-academica{margin:.75rem 0 1rem}
.lectura-academica dt{font-size:.92em;margin-top:.85rem}
.lectura-academica dd{margin:.2rem 0 0;font-weight:600;white-space:pre-wrap;overflow-wrap:anywhere}
#ficha-persona [data-contactos-guardados]{max-height:none;overflow:visible}
#ficha-persona [data-contactos-guardados]>.dato70{display:flow-root}
#ficha-persona .contacto-lectura{float:left;max-width:calc(100% - 3.5rem);overflow-wrap:anywhere;margin:.24rem .55rem .24rem 0}
#ficha-persona .contacto-campos{clear:both;padding-top:.45rem}
#ficha-persona .persona69>.tarjeta{min-width:0}
</style>
@php $origen = array_filter(['empresa'=>$empresa,'acta'=>$acta?->acta_id]); @endphp
@if($acta || in_array(request('origen'),['docencia','instructor'],true) || (request('origen')==='alumno' && $esAlumno))
<nav aria-label="Volver al origen">
    @if(request('origen')==='alumno' && $esAlumno)
        <a href="{{ route('alumnos.ficha',$origen+['id'=>$ficha->id]+request()->only('buscar','page')) }}">← Volver a la ficha de Alumno</a>
    @elseif(request('origen')==='instructor' && $ficha?->persona_id)
        <a href="{{ route('docencia.ficha',['empresa'=>$empresa,'persona'=>$ficha->persona_id]+request()->only('vista','buscar','page')) }}">← Volver a la ficha de Instructor</a>
    @elseif(request('origen')==='docencia')
        <a href="{{ route('docencia.ficha',['empresa'=>$empresa,'vista'=>'alta']) }}">← Volver a Instructores</a>
    @endif
@if(request()->filled('desde_alumnado'))
<a href="{{ route('actas.alumnado.local',['empresa'=>$empresa,'acta'=>$acta->acta_id]) }}">Volver al alumnado del Acta</a>
@elseif($acta)<a href="{{ route('actas.borradores.local',['empresa'=>$empresa,'acta'=>$acta->acta_id]) }}">Volver al Acta · {{ $acta->referencia }}</a>@endif</nav>
@endif
<p>{{ $ficha?->persona_id ? 'Editar Persona' : 'Dar de alta una Persona' }}</p><h1>{{ $ficha ? trim($ficha->nombre.' '.$ficha->primer_apellido.' '.$ficha->segundo_apellido) : ($alta ? 'Alta de Persona' : 'Nueva consulta') }}</h1>
@if($ficha?->persona_id)<section class="tarjeta" id="resumen"><h2>Resumen</h2>
<p>Persona identificada</p>
@foreach($destinos as $destino)<p>{{ $destino }}</p>@endforeach
@foreach($direcciones as $direccion)<p>{{ $direccion }}</p>@endforeach
@if($academico?->codigo_alumno)<p>Código de alumno · {{ $academico->codigo_alumno }}</p>@endif
@if($docente)<p>Código de instructor · {{ $docente->codigo_instructor }}
<a data-icono="editar" href="{{ route('docencia.ficha',['empresa'=>$empresa,'persona'=>$ficha->persona_id]+request()->only('vista','buscar','page')) }}">Abrir ficha de Instructor</a></p>@endif
<button type="button" id="imprimir">Imprimir resumen guardado</button></section>
<style media="print">nav,header form,#ficha-persona,#imprimir,.salto,[role=status]{display:none}</style>@endif
@if($ficha?->persona_id)
<nav aria-label="Documentación de la ficha">
<a href="{{ route('archivo.indice',[$empresa,'persona',$ficha->persona_id]) }}">Documentos de la Persona</a>
@if($esAlumno)<a href="{{ route('archivo.indice',[$empresa,'alumno',$ficha->persona_id]) }}">Documentos del Alumno</a>@endif
@if($docente)<a href="{{ route('archivo.indice',[$empresa,'instructor',$ficha->persona_id]) }}">Documentos del Instructor</a>@endif
</nav>
@if($obtenidos->whereNull('titulo_id')->isNotEmpty())<h3>Documentos anteriores de la ficha</h3>
@foreach($obtenidos->whereNull('titulo_id') as $prueba)<p>{{ $prueba->referencia }} · <a href="{{ route('personas.adjunto',[$empresa,$ficha->id,$prueba->id]) }}">Descargar documento</a></p>@endforeach
@endif
@endif
@if(session('estado'))<p role="status">{{ session('estado') }} @if($ficha?->persona_id) La identidad está registrada en Personas. @elseif($ficha) Solicitud preliminar. Para dar de alta a la persona, abre «Dar de alta una Persona». @endif</p>@endif
@if($errors->any())<div class="error" role="alert"><strong>Revisa los datos de la ficha</strong><ul>@foreach($errors->all() as $mensaje)<li>{{ $mensaje }}</li>@endforeach</ul></div>@endif
@if(session('persona_equivalente'))<p><a href="{{ route('personas.ficha',$origen + ['id'=>session('persona_equivalente')]) }}">Abrir la ficha coincidente en esta empresa</a></p>@endif

<form data-acciones-persona id="ficha-persona"   method="post" action="{{ route('personas.guardar', $origen + array_filter(['id'=>$ficha?->id])+request()->only('seccion','vista','buscar','page','origen')) }}">@csrf
@if(request()->filled('desde_alumnado'))<input type="hidden" name="desde_alumnado" value="{{ $acta->acta_id }}">@endif
<input type="hidden" name="revision"  value="{{ old('revision',$ficha?->revision) }}"><input type="hidden" name="token_alta" @if(old('token_alta') && $errors->any()) data-pendiente-70 @endif value="{{ old('token_alta',(string) \Illuminate\Support\Str::uuid()) }}">
<nav aria-label="Apartados de la Persona"><a href="#identidad">Identificación</a> · <a href="#telefono">Teléfonos</a> · <a href="#direccion">Direcciones</a> · <a href="#correo">Correos</a> · <a href="#fechas">Fechas</a> · <a href="#notificaciones">Notificaciones</a> · <a href="#academico">Datos académicos</a></nav>
<div class="persona69"><section class="tarjeta" id="identidad"><h2>Identificación</h2>
@if($ficha?->persona_id)<p class="dato70">{{ $documentos->firstWhere('id',$ficha->tipo_documento_id)->nombre ?? 'Documento' }} · {{ $ficha->numero_documento }} · {{ $sexos->firstWhere('id',$ficha->sexo_id)->nombre ?? '' }}</p>@endif
<details @if(!$ficha?->persona_id || $errors->any()) open @endif><summary data-icono="editar">Modificar identificación</summary>
<p>Para guardar, indica el nombre, el primer apellido, el tipo y número de documento y el sexo registrado. Indica el segundo apellido o declara que no lo tiene.</p>
@foreach(['nombre'=>'Nombre','primer_apellido'=>'Primer apellido','segundo_apellido'=>'Segundo apellido'] as $campo=>$etiqueta)
<label>{{ $etiqueta }} @if($campo !== 'segundo_apellido') <span data-marca-requerida>*</span> @endif<input name="{{ $campo }}" maxlength="255" value="{{ old($campo,$ficha?->$campo) }}" @required($campo !== 'segundo_apellido')></label>
@endforeach
<label><input type="checkbox" name="sin_segundo_apellido" value="1" @checked(old('sin_segundo_apellido',session()->hasOldInput() ? false : $sinSegundo))> No tiene segundo apellido</label>

@include('componentes.selector-local',['campo'=>'tipo_documento_id','etiqueta'=>'Tipo de documento','opciones'=>$documentos,'seleccion'=>old('tipo_documento_id',$ficha?->tipo_documento_id),'tipo'=>true,'opcional'=>false])
<label>Número de documento <span data-marca-requerida>*</span><input aria-describedby="formato-documento" name="numero_documento" maxlength="100" value="{{ old('numero_documento',$ficha?->numero_documento) }}" required></label>
<p id="formato-documento">Ejemplos de formato: DNI 12345678Z · NIE X1234567L. Para un pasaporte, copia el número que figura en el documento.</p>
@include('componentes.selector-local',['campo'=>'sexo_id','etiqueta'=>'Sexo registrado','opciones'=>$sexos,'seleccion'=>old('sexo_id',$ficha?->sexo_id),'tipo'=>true,'opcional'=>false])
<label>Observaciones de la Persona
<textarea name="observaciones" rows="8" style="width:100%;box-sizing:border-box;resize:vertical;font:inherit" maxlength="6000">{{ old('observaciones',$notasPersona) }}</textarea></label></details></section>
@foreach(['telefono'=>['Teléfono','tipo_telefono_id'],'direccion'=>['Dirección','tipo_direccion_id'],'correo'=>['Correo','tipo_email_id']] as $clase=>[$etiqueta,$campoTipo])
@include('personas.medios-69')
@endforeach
<section class="tarjeta" id="fechas"><h2>Fechas personales</h2>
@forelse($fechasPersona as $fecha)<p class="dato70"><strong>{{ $fecha->nombre }}</strong> · {{ implode('/',array_filter([$fecha->dia,$fecha->mes,$fecha->anio],fn($v)=>$v!==null)) }}</p>@empty<p>Sin fechas registradas.</p>@endforelse
<details class="nuevo70" @if(old('fecha_tipo') || old('fecha_valor')) open @endif><summary>+ Añadir fecha</summary>
@include('componentes.selector-local',['campo'=>'fecha_tipo','etiqueta'=>'Tipo de fecha','opciones'=>$tiposFecha,'seleccion'=>old('fecha_tipo'),'tipo'=>true,'opcional'=>true,'textoPendiente'=>'Selecciona el tipo de fecha'])

<label>Fecha<input type="date" name="fecha_valor" value="{{ old('fecha_valor') }}"></label></details></section>
<section class="tarjeta" id="notificaciones"><h2>Preferencias de notificación</h2>@if($ficha?->persona_id)
@foreach(['automatico'=>'Automáticos','manual'=>'Manuales'] as $modo=>$texto)
<p class="dato70">{{ $texto }} · {{ ($destinos+['sin_opcionales'=>'No desea avisos opcionales'])[$perfilContacto[$modo] ?? ''] ?? 'Pendiente' }}</p>
@endforeach
<p>Canal · {{ $canales->firstWhere('id',$canal?->canal_id)->nombre ?? ($canal?->observaciones ?: 'Sin preferencia') }} · Prioridad · {{ $prioridades->firstWhere('id',$prioridad)->nombre ?? 'Sin preferencia' }}</p>@endif
<details @if(!$ficha?->persona_id || $errors->any()) open @endif><summary data-icono="editar">Modificar notificaciones</summary><p>Selecciona un destino para cada modalidad, o indica que la persona no desea avisos opcionales.</p>
@foreach(['automatico'=>'Avisos automáticos','manual'=>'Mensajes manuales'] as $modo=>$etiqueta)
<label>{{ $etiqueta }} <span data-marca-requerida>*</span>
<select name="{{ $modo }}" required data-destino data-restaurar="{{ old($modo) }}">
<option value="">Selecciona una opción</option>
@foreach($destinos + ['nuevo_telefono'=>'Teléfono introducido arriba','nuevo_correo'=>'Correo introducido arriba','sin_opcionales'=>'No desea avisos opcionales'] as $clave=>$valor)
<option value="{{ $clave }}" @selected(old($modo,$perfilContacto[$modo] ?? '') === $clave)>{{ $valor }}</option>
@endforeach</select></label>
@endforeach
@include('componentes.selector-local',['campo'=>'prioridad_id','etiqueta'=>'Prioridad preferida de comunicación','tipo'=>true,'opcional'=>true,'textoPendiente'=>'Sin preferencia','opciones'=>$prioridades,'seleccion'=>old('prioridad_id',$prioridad)])
@php
$opcionesCanal=$canales->concat([(object)['id'=>'otro','nombre'=>'Otra forma','orden'=>2147483647]]);
if ($canal?->canal_id && !$canales->contains('id',$canal->canal_id)) {
    $opcionesCanal=$opcionesCanal->concat([(object)['id'=>$canal->canal_id,'nombre'=>'Canal anterior (retirado)']]);
}
@endphp
@include('componentes.selector-local',['campo'=>'canal_preferido','etiqueta'=>'Canal preferido','opciones'=>$opcionesCanal,'seleccion'=>old('canal_preferido',$canal ? ($canal->canal_id ?? 'otro') : null),'tipo'=>true,'opcional'=>true,'textoPendiente'=>'Sin preferencia'])

<label>Observaciones para otra forma de comunicación<input name="otro_canal" maxlength="255" value="{{ old('otro_canal',$canal?->observaciones) }}"></label></details></section>
<div id="academico"><section class="tarjeta"><h2>Datos académicos</h2>
@php
    $altaAcademica = !$ficha?->persona_id;
    $editarAcademico = request()->query('editar') === 'academico' || $errors->has('codigo_alumno') || $errors->has('observaciones_academicas');
@endphp
@if(!$altaAcademica && !$editarAcademico)
    <dl class="lectura-academica">
        <dt>Código de alumno</dt>
        <dd>{{ $academico?->codigo_alumno ?? 'Sin asignar' }}</dd>
        <dt>Observaciones académicas</dt>
        <dd>{{ $academico?->observaciones_academicas ?? 'Sin observaciones' }}</dd>
    </dl>
    @if($esAlumno)
        <a data-icono="editar" aria-label="Abrir ficha de Alumno" href="{{ route('alumnos.ficha',$origen+['id'=>$ficha->id]+request()->only('buscar','page')) }}">Abrir ficha de Alumno</a>
    @else
        <a data-icono="editar" href="{{ route('personas.ficha',$origen+['id'=>$ficha->id,'editar'=>'academico']+request()->only('seccion','vista','buscar','page','origen')) }}#academico">Preparar datos académicos</a>
    @endif
@else
    @if($altaAcademica)
        <details @if(old('codigo_alumno') || old('observaciones_academicas') || $editarAcademico) open @endif>
        <summary data-icono="editar">Preparar datos académicos</summary>
    @endif
<label>Código de alumno<input name="codigo_alumno" maxlength="100" value="{{ old('codigo_alumno',$academico?->codigo_alumno) }}"></label>
<label>Observaciones académicas <textarea rows="4" style="width:100%" name="observaciones_academicas" maxlength="6000">{{ old('observaciones_academicas',$academico?->observaciones_academicas) }}</textarea></label>
    @if($altaAcademica)
        </details>
    @endif
@endif
</section></div>

</div></form>
@if($papelAcademico || $obtenidos->isNotEmpty())
<section class="tarjeta" id="titulaciones"><h2>Titulaciones obtenidas
@if($esAlumno)<a data-icono="editar" href="{{ route('alumnos.ficha',$origen+['id'=>$ficha->id,'editar'=>'titulaciones']+request()->only('buscar','page')) }}">Modificar titulaciones del Alumno</a>@endif
@if($docente)<a data-icono="editar" href="{{ route('instructores.titulaciones',['empresa'=>$empresa,'id'=>$ficha->id]+request()->only('vista','buscar','page')) }}">Modificar titulaciones del Instructor</a>@endif</h2>
@forelse($obtenidos->whereNotNull('titulo_id')->groupBy('titulo_id') as $pruebas)<h3>{{ $pruebas->first()->titulo ?: 'Documentos de la ficha' }}</h3>
@foreach($pruebas as $prueba)<p class="dato70">{{ $prueba->metodo }} · {{ $prueba->referencia }}
@if($prueba->contenido_id)<a href="{{ route('personas.adjunto',[$empresa,$ficha->id,$prueba->id]) }}">Descargar documento</a>@endif</p>@endforeach
@empty<p>Sin titulaciones registradas.</p>@endforelse
@if($papelAcademico)<details class="nuevo70" @if(old('token')) open @endif><summary>+ Añadir titulación</summary>
<form method="post" enctype="multipart/form-data" action="{{ route('personas.evidencia',[$empresa,$ficha->id]) }}">@csrf
<input type="hidden" name="acreditar_titulo" value="1"><input type="hidden" name="token" @if(old('token') && $errors->any()) data-pendiente-70 @endif value="{{ old('token',(string) \Illuminate\Support\Str::uuid()) }}">
@include('componentes.selector-local',['campo'=>'titulo_id','etiqueta'=>'Titulación obtenida','opciones'=>$titulos,'tipo'=>false,'opcional'=>true,'textoPendiente'=>'Selecciona una titulación','seleccion'=>old('titulo_id')])
@include('componentes.selector-local',['campo'=>'metodo_id','etiqueta'=>'Cómo se ha comprobado el título','opciones'=>$metodosTitulo,'seleccion'=>old('metodo_id'),'tipo'=>true,'opcional'=>true,'textoPendiente'=>'Selecciona una forma'])

<label>Referencia o descripción de la evidencia <span data-marca-requerida>*</span><textarea name="referencia" required maxlength="1500">{{ old('referencia') }}</textarea></label>
<label>Copia escaneada o archivo · PDF, JPEG o PNG, hasta 2 MiB<input name="archivo" type="file" accept="application/pdf,image/jpeg,image/png"></label>
<button>Guardar evidencia</button></form></details>@endif</section>@endif
@if($ficha?->persona_id)<section class="tarjeta" id="consultas"><h2>Consultas vinculadas a esta Persona</h2>
<a href="{{ route('personas.nueva',$origen+['titular'=>$ficha->id]) }}">Registrar otra solicitud de esta Persona</a>
@include('personas.historial-consultas')
</section>@endif
<div class="botonera94" aria-label="Acciones de la Persona">
<button id="guardar-persona" form="ficha-persona" type="submit" data-icono="guardar" name="accion" value="identificar">{{ $ficha?->persona_id ? 'Guardar cambios de Persona' : 'Confirmar alta de Persona' }}</button>
<button type="button" id="cancelar-persona" data-icono="cancelar" disabled>Cancelar cambios</button>
</div>
<script defer src="{{ asset('js/selectores-54.js').'?v=70' }}"></script><script defer src="{{ asset('js/ficha-persona-56.js') }}"></script>
<script defer src="{{ asset('js/contactos-62.js') }}"></script><script defer src="{{ asset('js/direcciones-69.js') }}" data-postales="{{ asset('datos/postales-es-69.json') }}"></script>
@endsection
