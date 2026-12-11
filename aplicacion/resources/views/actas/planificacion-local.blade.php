@extends('acceso.marco')
@section('titulo','Planificación · '.$ficha->referencia)
@section('menu')
<nav aria-label="Volver"><a href="{{ route('actas.borradores.local',$ruta) }}">Volver al Acta</a>
<a href="{{ route('actas.borradores.local',['empresa'=>$ruta['empresa']]) }}">Borradores</a>
<a href="{{ route('actas.alumnado.local',$ruta) }}">Alumnado del Acta</a>
<a href="{{ route('acceso.panel',['empresa'=>$ruta['empresa']]) }}">Mi cuenta</a></nav>
@endsection
@section('contenido')
<p class="antetitulo">{{ $ficha->empresa_nombre }} · {{ $ficha->ejercicio_referencia }} · {{ $ficha->referencia }}</p>
<h1>Planificación del Acta</h1>
@include('actas.recorrido-acta',['contexto'=>$ruta,'actual'=>'plan','activa'=>false])
<p>{{ $ficha->nombre }} · {{ $ficha->estado }}</p>
@if(session('estado'))<p role="status">{{ session('estado') }} Revisión {{ $revision }}.</p>@endif
@if($errors->any())<div role="alert" class="error"><strong>Revisa la planificación</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="tarjeta"><h2>Qué falta para abrir el Acta</h2>
@include('actas.controles-apertura')
<p>Los indicadores reflejan el último guardado. <a href="{{ route('actas.decision.local',$ruta) }}">Revisar la decisión de apertura</a></p></section>
<div class="columnas"><section class="tarjeta"><h2>Preparación del borrador</h2>
<p>Puedes guardar los datos conocidos y retomar los apartados pendientes.</p>
<form id="plan-acta" method="post" action="{{ route('actas.planificacion.local',$ruta) }}">@csrf
<input type="hidden" name="sello" value="{{ old('sello',$sello) }}">
<label>Nombre del Acta <span data-marca-requerida>*</span><input required name="nombre" maxlength="255" value="{{ old('nombre',$valores['nombre']) }}"></label>
<h3>Docencia y alumnado</h3>
@include('actas.equipo-preparacion',['centro'=>$apertura->centro])
<p><a href="{{ route('actas.centros.local',$ruta) }}">Elegir o revisar el centro principal</a></p>
@include('componentes.selector-local',['campo'=>'instructor_id','etiqueta'=>'Asignar instructor principal','opciones'=>$docentes,'tipo'=>false,'opcional'=>true,'textoPendiente'=>'Pendiente en borrador','seleccion'=>old('instructor_id',$equipo['docentes']->first()->instructor_id ?? '')])
@if($equipo['docentes']->first()->ficha_persona ?? null)<p><a href="{{ route('personas.ficha',['empresa'=>$ruta['empresa'],'acta'=>$ruta['acta'],'id'=>$equipo['docentes']->first()->ficha_persona]) }}">Revisar los datos del instructor asignado</a></p>@endif
<p>Elige al docente por su ficha de Persona. Solo aparecen instructores con identificación y contacto registrados. El instructor puede quedar pendiente al guardar. Es obligatorio para abrir el Acta.</p>
@if($docentes->isEmpty())<p role="status">La empresa aún no tiene instructores disponibles.</p>@endif
<h3>Previsiones de la edición</h3>
@foreach($campos as $campo=>$etiqueta)
@if($campo !== 'fuente')
<label>{{ $etiqueta }} @if(in_array($campo,['examen','practicas'])) (puede quedar pendiente) @endif
@if($campo === 'condiciones')<small>Anota únicamente algún acuerdo particular, por ejemplo un cambio de horario respecto a la plantilla.</small>@endif
<textarea rows="2" maxlength="4000" style="width:100%;font:inherit" name="{{ $campo }}">{{ old($campo,$valores[$campo] ?? '') }}</textarea></label>
@endif
@endforeach
<fieldset><legend>Fuentes de referencia</legend>
<p>Marca las clases de fuente utilizadas. Puedes guardar sin marcar ninguna.</p>
<button type="button" id="buscar-fuentes" aria-expanded="false"><img width="18" src="{{ asset('imagenes/selector-buscar.svg') }}" alt="Buscar"></button>
<label id="filtro-fuentes" hidden>Buscar fuente <input type="search"></label>
<button type="button" id="orden-fuentes" aria-expanded="false"><img width="18" src="{{ asset('imagenes/selector-orden.svg') }}" alt="Orden"></button>
<label id="modo-fuentes" hidden>Orden <select><option value="grupo">Orden del grupo</option><option value="nombre">Alfabético</option><option value="codigo">Orden de creación</option></select></label>
<div id="fuentes-ensayo">@foreach($fuentes as $fuente)<label style="display:block" data-nombre="{{ $fuente->nombre }}" data-grupo="{{ $fuente->orden }}" data-codigo="{{ $fuente->codigo }}"><input type="checkbox" name="fuentes[]" value="{{ $fuente->id }}" @checked(in_array($fuente->id, old('sello') ? (array)old('fuentes',[]) : $seleccion))> {{ $fuente->nombre }}</label>@endforeach</div></fieldset>
<button class="primario">Guardar planificación</button></form></section>
<aside><section class="tarjeta"><h2>Contexto actual</h2>
<dl><dt>Título</dt><dd>{{ $ficha->titulo ?? 'Pendiente de identificar' }}</dd><dt>Centros y funciones</dt>
@forelse($detalle->whereNotNull('participacion_id') as $centro)<dd>{{ $centro->centro }} · {{ $centro->funcion }}</dd>@empty<dd>Sin centros vinculados</dd>@endforelse
@if($ficha->plantilla_origen_id)<dt>Procedencia al crear</dt><dd>{{ $ficha->procedencia_iniciativa }}</dd><dt>Condiciones originales</dt><dd>{{ $ficha->contexto_condiciones }}</dd>@endif
</dl><a href="{{ route('actas.borradores.local',$ruta) }}">Abrir ficha del Acta</a></section>
<section class="tarjeta"><h2>Revisiones guardadas</h2>
@forelse($cambios as $cambio)<details><summary>Revisión {{ $cambio->revision }} · {{ $cambio->nombre }}</summary><dl>
@foreach($campos as $campo=>$etiqueta)<dt>{{ $etiqueta }}</dt><dd>{{ $cambio->$campo ?? 'Sin indicar' }}</dd>@endforeach
</dl></details>@empty<p>Aún no hay revisiones guardadas.</p>@endforelse
{{ $cambios->links() }}</section></aside></div>
<script defer src="{{ asset('js/selectores-54.js') }}"></script>
<script>
(() => {
 const opciones = document.querySelector('#fuentes-ensayo');
 const filtro = document.querySelector('#filtro-fuentes input');
 const orden = document.querySelector('#modo-fuentes select');
 const normalizar = s => s.normalize('NFD').replace(/\p{M}/gu,'').toLocaleLowerCase('es');
 for (const [boton,panel] of [['buscar-fuentes','filtro-fuentes'],['orden-fuentes','modo-fuentes']]) {
   document.getElementById(boton).onclick = e => {
     const area = document.getElementById(panel);
     area.hidden = !area.hidden;
     e.currentTarget.setAttribute('aria-expanded',String(!area.hidden));
     if (!area.hidden) area.querySelector('input,select').focus();
   };
 }
 filtro.oninput = () => { for (const fila of opciones.children) fila.style.display = normalizar(fila.dataset.nombre).includes(normalizar(filtro.value)) ? 'block':'none'; };
 orden.value = @json(config('selectores.orden_tipos','grupo'));
 orden.onchange = () => [...opciones.children].sort((a,b) => a.dataset[orden.value].localeCompare(b.dataset[orden.value],'es',{numeric:true})).forEach(fila=>opciones.append(fila));
 if (orden.value) orden.onchange();
})();
</script>
<script>
(() => {
    const form = document.getElementById('plan-acta');
    let editado = false;
    form.addEventListener('input', () => { editado = true; });
    form.addEventListener('submit', () => { editado = false; });
    window.addEventListener('beforeunload', event => {
        if (editado) { event.preventDefault(); event.returnValue = ''; }
    });
})();
</script>
@endsection
