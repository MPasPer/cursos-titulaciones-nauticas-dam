@extends('acceso.marco')
@section('titulo','Revisión de apertura · '.($ficha->codigo ?? $ficha->referencia))
@section('menu')
<nav aria-label="Navegación">@unless($abierta)<a href="{{ route('actas.borradores.local',$ruta) }}">Volver al borrador</a>@endunless
<a href="{{ route('actas.abiertas.local',['empresa'=>$ruta['empresa']]) }}">Actas activas</a>
<a href="{{ route('actas.alumnado.local',$ruta) }}">Alumnado del Acta</a>
<a href="{{ route('acceso.panel',['empresa'=>$ruta['empresa']]) }}">Mi cuenta</a></nav>
@endsection
@section('contenido')
<p class="antetitulo">{{ $ficha->ejercicio_referencia }} · {{ $ficha->codigo ?? $ficha->referencia }}</p>
<h1>{{ $ficha->nombre }}</h1>
@include('actas.recorrido-acta',['contexto'=>$ruta,'actual'=>'revision','activa'=>$abierta])

<p><a href="{{ route('plantillas.nueva',['empresa'=>$ruta['empresa'],'acta'=>$ficha->acta_id]) }}">Crear plantilla desde esta Acta</a></p>
<p><strong>{{ $abierta ? 'Activa (Abierta)' : 'Borrador' }}</strong> · Revisión de apertura</p>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<div role="alert" class="error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="columnas"><section class="tarjeta"><h2>Datos del Acta</h2>
<dl><dt>Título</dt><dd>{{ $ficha->titulo ?? 'Pendiente' }}</dd></dl>
@include('actas.equipo-preparacion',['centro'=>$ficha->centro])
@unless($abierta)<p><a href="{{ route('actas.planificacion.local',$ruta) }}">Editar planificación</a> ·
<a href="{{ route('actas.centros.local',$ruta) }}">Revisar centros</a></p>@endunless</section>
<section class="tarjeta">@unless($abierta)<h2>Condiciones de apertura</h2>
@if($equipo['docentes']->first()->ficha_persona ?? null)<p><a href="{{ route('personas.ficha',['empresa'=>$ruta['empresa'],'id'=>$equipo['docentes']->first()->ficha_persona,'acta'=>$ruta['acta']]) }}">Comprobar identificación y contacto del instructor</a></p>@endif
@include('actas.controles-apertura')
@endunless
@if($ficha->decision_realizacion !== null)<h3>Última decisión</h3><p>{{ $ficha->decision_realizacion ? 'Realizar' : 'No realizar' }} · {{ $ficha->fundamento_decision }}</p>@endif
@unless($abierta)
<form method="post" action="{{ route('actas.decision.local',$ruta) }}">@csrf
<input type="hidden" name="sello" value="{{ $sello }}">
<label>Fundamento de la decisión <span data-marca-requerida>*</span><textarea name="fundamento" required maxlength="3000" rows="3">{{ old('fundamento') }}</textarea></label>
<label><input type="checkbox" name="impedimentos" value="revisados"> He revisado las cuestiones pendientes y ninguna impide realizar este curso.</label>
<p><button name="decision" value="realizar" @disabled(in_array(false,$controles,true))>Realizar y pasar a Activa</button></p>
<button name="decision" value="no_realizar">Registrar decisión de no realizar</button>
</form>@endunless</section></div>
@endsection
