@extends('acceso.marco')
@section('titulo'){{ $ficha ? 'Consulta' : 'Nueva consulta' }}@if($titular) · {{ trim($titular->nombre.' '.$titular->primer_apellido.' '.$titular->segundo_apellido) }} @endif
@endsection
@section('contenido')
@php $origen=array_filter(['empresa'=>$empresa,'acta'=>$acta?->acta_id]); @endphp
<nav><a href="{{ route('personas.indice',$origen+array_filter(['seccion'=>'consultas','estado'=>request('estado_lista'),'buscar'=>request('buscar'),'page'=>request('page')])) }}">← Volver a Consultas</a> · <a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">Mi cuenta</a></nav>
<h1>{{ $ficha ? 'Seguimiento de la consulta' : 'Nueva consulta de información' }}</h1>
@if(!$ficha)
<p><a href="{{ asset('demostracion/calendario-academico-diciembre-2026.pdf') }}" target="_blank" rel="noopener">Ver calendario de ejemplo de diciembre de 2026 (PDF, nueva pestaña)</a></p>
@endif
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<div class="error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@if($titular)<h2>{{ trim($titular->nombre.' '.$titular->primer_apellido.' '.$titular->segundo_apellido) }}</h2>
@if($titular->persona_id)<p>Persona identificada · <a href="{{ route('personas.ficha',$origen+['id'=>$titular->id]) }}">Abrir Persona</a></p>
@else<a href="{{ route('personas.ficha',$origen+['id'=>$titular->id,'modo'=>'persona']) }}">Dar de alta una Persona desde esta consulta</a>@endif
@endif
@if($ficha)
<section class="tarjeta" id="resumen"><h2>Resumen de seguimiento</h2><dl>
<dt>Fecha</dt><dd>{{ $ficha->fecha_solicitud }}</dd><dt>Solicitud</dt><dd style="white-space:pre-wrap">{{ $ficha->pendiente ?: 'Sin asunto anotado' }}</dd>
<dt>Respuesta</dt><dd style="white-space:pre-wrap">{{ $ficha->resultado ?: 'Pendiente de respuesta' }}</dd>
<dt>Estado</dt><dd>{{ ucfirst($ficha->estado_consulta ?? 'pendiente') }}</dd>
<dt>Título solicitado</dt><dd>{{ $ficha->titulo ?? 'Pendiente' }}</dd><dt>Contacto</dt><dd>{{ $ficha->contacto_solicitud ?: 'Sin indicar' }}</dd></dl>
<button type="button" onclick="window.print()">Imprimir resumen guardado</button></section>
@endif
@if($ficha?->persona_id)
<form data-consulta-guardada @if($errors->any()) data-revisar @endif method="post" class="tarjeta" action="{{ route('personas.seguimiento',$origen+['id'=>$ficha->id,'modo'=>'consulta']+request()->only('estado_lista','buscar','page')) }}">@csrf
<input type="hidden" name="revision" value="{{ old('revision',$ficha->revision) }}">
@if(!$ficha->titulo_id || $titulos->contains('id',$ficha->titulo_id))
@include('componentes.selector-local',['campo'=>'titulo_id','etiqueta'=>'Título solicitado','opciones'=>$titulos,'textoPendiente'=>'Título pendiente','seleccion'=>old('titulo_id',$ficha->titulo_id),'tipo'=>false,'opcional'=>true])
@endif
<label>Contacto para esta solicitud<input name="contacto_solicitud" maxlength="255" value="{{ old('contacto_solicitud',$ficha->contacto_solicitud) }}"></label>
<label>Solicitud<textarea rows="4" name="pendiente" maxlength="2000">{{ old('pendiente',$ficha->pendiente) }}</textarea></label>
@include('personas.estado-consulta')
<button data-guardar-consulta>Guardar seguimiento de la consulta</button></form>
@else
<form @if($ficha) data-consulta-guardada @if($errors->any()) data-revisar @endif @endif id="ficha-persona"   method="post" action="{{ route('personas.guardar', $origen + array_filter(['id'=>$ficha?->id])+['modo'=>'consulta']+request()->only('buscar','estado_lista','page')) }}">@csrf
@if(request()->filled('desde_alumnado'))<input type="hidden" name="desde_alumnado" value="{{ $acta->acta_id }}">@endif
<input type="hidden" name="revision"  value="{{ old('revision',$ficha?->revision) }}">@unless($ficha)<input type="hidden" name="token_alta" value="{{ old('token_alta',(string) \Illuminate\Support\Str::uuid()) }}">@endunless
@if(!$ficha && $titular)<input type="hidden" name="titular" value="{{ $titular->id }}">@endif
<div class="columnas"><section class="tarjeta"><h2>Consulta de información</h2><label>Nombre <span data-marca-requerida>*</span><input name="nombre" @readonly($titular && (!$ficha || $ficha->id!=$titular->id)) required maxlength="255" value="{{ old('nombre',$titular?->nombre) }}"></label>
@foreach(['primer_apellido'=>'Primer apellido','segundo_apellido'=>'Segundo apellido'] as $campo=>$etiqueta)
<label>{{ $etiqueta }}<input name="{{ $campo }}" @readonly($titular && (!$ficha || $ficha->id!=$titular->id)) maxlength="255" value="{{ old($campo,$titular?->$campo) }}"></label>@endforeach
</section>
<section class="tarjeta"><h2>Solicitud y seguimiento</h2>
@include('componentes.selector-local',['campo'=>'titulo_id','etiqueta'=>'Título solicitado','opciones'=>$titulos,'textoPendiente'=>'Título pendiente','seleccion'=>old('titulo_id',$ficha?->titulo_id),'tipo'=>false,'opcional'=>true])
<label>Medio de contacto para esta solicitud <input name="contacto_solicitud" maxlength="255" value="{{ old('contacto_solicitud',$ficha?->contacto_solicitud) }}"></label>
<label>Qué solicita o qué gestión queda por hacer <textarea style="width:100%;font:inherit" rows="4" maxlength="2000" name="pendiente">{{ old('pendiente',$ficha?->pendiente) }}</textarea></label>
@unless($alta) @include('personas.estado-consulta') @endunless
@if($acta)<p>Acta de procedencia · {{ $acta->referencia }}. Guardar la ficha conserva la solicitud para su posterior incorporación.</p>@endif
</section></div>
<button data-guardar-consulta name="accion" value="guardar">Guardar solicitud</button></form>
@endif
@if($ficha)<section class="tarjeta"><h2>Consultas de la persona interesada</h2>
<a href="{{ route('personas.nueva',$origen+['titular'=>$titular->id]) }}">Registrar otra consulta</a>
@include('personas.historial-consultas')
</section>@endif
<style media="print">nav,header,form,button,section:not(#resumen){display:none}</style>
<script defer src="{{ asset('js/selectores-54.js').'?v=71' }}"></script>
@endsection
