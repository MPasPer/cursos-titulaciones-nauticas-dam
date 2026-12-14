@extends('acceso.marco')
@php
$academico=$editar==='academico';
$alta=!$academico && !$prueba;
$titulo=$academico ? 'Datos académicos' : ($alta ? 'Añadir titulación' : 'Modificar titulación');
$destino=['empresa'=>$empresa,'id'=>$ficha->id]+request()->only('acta','vista','buscar','page');
$accion=$alta ? route('personas.evidencia',$destino) : route($instructor ? 'instructores.guardar' : 'alumnos.guardar',$destino+['seccion'=>$editar]+($prueba ? ['evidencia'=>$prueba->id] : []));
@endphp
@section('titulo', $titulo)
@section('contenido')
<a href="{{ $instructor ? route('docencia.ficha',['empresa'=>$empresa,'persona'=>$ficha->persona_id]+request()->only('vista','buscar','page')) : route('alumnos.ficha',$destino) }}">← Volver a la ficha de {{ $instructor ? 'Instructor' : 'Alumno' }}</a>
<h1>{{ trim($ficha->nombre.' '.$ficha->primer_apellido.' '.$ficha->segundo_apellido) }}</h1>
<section class="tarjeta"><h2>{{ $titulo }}</h2>
@if($errors->any())<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<form data-acciones-persona method="post" action="{{ $accion }}" @if($alta) enctype="multipart/form-data" @endif>
@csrf
@if(!$alta)<input type="hidden" name="revision" value="{{ old('revision',$ficha->revision) }}">@endif
@if($academico)
<label>Código de alumno<input name="codigo_alumno" maxlength="100" value="{{ old('codigo_alumno',$ficha->codigo_alumno) }}"></label>
<label>Observaciones académicas<textarea name="observaciones_academicas" rows="4" maxlength="6000">{{ old('observaciones_academicas',$ficha->observaciones_academicas) }}</textarea></label>
@else
@if($alta)
<input type="hidden" name="origen" value="{{ $instructor ? 'instructor' : 'alumno' }}"><input type="hidden" name="acreditar_titulo" value="1">
<input type="hidden" name="token" value="{{ old('token',(string) \Illuminate\Support\Str::uuid()) }}">
@endif
<label>Titulación obtenida<select name="titulo_id" required><option value="">Selecciona una titulación</option>
@foreach($opciones as $opcion)<option value="{{ $opcion->id }}" @selected(old('titulo_id',$prueba?->titulo_id)==$opcion->id)>{{ $opcion->nombre }}</option>@endforeach</select></label>
<label>Forma de acreditación<select name="metodo_id" required><option value="">Selecciona una forma de acreditación</option>
@foreach($metodos as $metodo)<option value="{{ $metodo->id }}" @selected(old('metodo_id',$prueba?->metodo_id)==$metodo->id)>{{ $metodo->nombre }}</option>@endforeach</select></label>
<label>Referencia o descripción de la evidencia<textarea name="referencia" required maxlength="1500">{{ old('referencia',$prueba?->referencia) }}</textarea></label>
@if($alta)<label>Documento · PDF, JPEG o PNG, hasta 2 MiB<input name="archivo" type="file" accept="application/pdf,image/jpeg,image/png"></label>
@elseif($prueba->contenido_id)<a href="{{ route('personas.adjunto',[$empresa,$ficha->id,$prueba->id]) }}">Descargar evidencia</a>@endif
@endif
<div class="botonera94"><button type="submit" id="guardar-persona" data-icono="guardar">Guardar cambios</button>
<button type="button" id="cancelar-persona" data-icono="cancelar" disabled>Cancelar cambios</button></div>
</form></section>
@endsection
