@extends('acceso.marco')
@section('titulo','Preparar un Acta')
@section('contenido')
<h1>Preparar un Acta</h1>
@if($errors->any())
<div class="error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<a href="{{ route('actas.preparar.local',['empresa'=>$empresa,'modo'=>'plantillas']) }}">Preparar desde una plantilla</a>
<form id="alta88" data-comprobar="{{ route('actas.identificadores',[$empresa]) }}" method="post" action="{{ route('actas.crear.local',['empresa'=>$empresa]) }}">
@csrf
<input type="hidden" name="solicitud" @if($errors->any() && old('solicitud')) data-pendiente-70 @endif value="{{ old('solicitud',(string)\Illuminate\Support\Str::uuid()) }}">
@if($plantilla)
<input type="hidden" name="plantilla_id" value="{{ $plantilla->id }}">
<input type="hidden" name="huella" value="{{ \App\Support\PlantillaActaLocal::huella($plantilla) }}">
<dl><dt>Plantilla de origen</dt><dd>{{ $plantilla->nombre }}</dd><dt>Procedencia</dt><dd>{{ $plantilla->referencia_fuente }}</dd><dt>Condiciones propuestas</dt><dd>{{ $plantilla->condiciones_materializacion }}</dd></dl>
@endif
<section class="tarjeta"><h2>Datos generales</h2>
@include('componentes.selector-local',['campo'=>'tipo_acta_id','etiqueta'=>'Tipo de Acta','tipo'=>true,'opciones'=>$tiposActa])
<label>Código interno <span data-marca-requerida>*</span><input required maxlength="100" name="codigo" value="{{ old('codigo') }}"></label>
<p id="aviso-codigo" role="status" hidden></p>
<label>Nombre del Acta <span data-marca-requerida>*</span><input required name="nombre" maxlength="255" value="{{ $campos['nombre'] }}"></label>
<label>Ejercicio <span data-marca-requerida>*</span><input type="number" required min="1" max="9999" style="width:7.5rem;min-width:12ch;max-width:100%;box-sizing:border-box" name="ejercicio" value="{{ $campos['ejercicio'] }}"></label>
<label>Referencia del organismo<input maxlength="100" name="referencia" value="{{ $campos['referencia'] }}"></label>
<p id="aviso-referencia" role="status" hidden></p>
@include('componentes.selector-local',['campo'=>'titulo_id','etiqueta'=>'Título previsto','tipo'=>false,'seleccion'=>$campos['titulo_id'],'opciones'=>$titulos->map(fn($nombre,$id)=>(object)['id'=>$id,'nombre'=>$nombre])])
@include('componentes.selector-local',['campo'=>'instructor_id','etiqueta'=>'Instructor principal','opciones'=>$docentes,'tipo'=>false,'opcional'=>true,'textoPendiente'=>'Sin asignar','sinBotonPendiente'=>true])
<label>Descripción del Acta<textarea name="descripcion" rows="5" style="width:100%;box-sizing:border-box" maxlength="6000">{{ old('descripcion') }}</textarea></label>
<label>Incidencias / observaciones<textarea name="observaciones" rows="5" style="width:100%;box-sizing:border-box" maxlength="6000">{{ old('observaciones') }}</textarea></label>
<label>Motivo<textarea name="motivo" maxlength="500" rows="4" style="width:100%;box-sizing:border-box">{{ $campos['motivo'] }}</textarea></label>
</section>
@include('actas.fechas-alta88')
<p><strong>Estado inicial</strong> · Borrador</p>
<button type="submit">Guardar y continuar al Acta</button>
</form>
<script defer src="{{ asset('js/selectores-54.js') }}"></script>
<script defer src="{{ asset('js/alta-acta88.js') }}?v=90"></script>
@endsection
