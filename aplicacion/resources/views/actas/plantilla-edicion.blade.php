@extends('acceso.marco')
@section('titulo')
{{ $p ? 'Plantilla · '.$p->nombre : 'Crear plantilla de Acta' }}
@endsection
@section('contenido')
@php
$volver=['empresa'=>$empresa]+request()->only('vista','buscar','page');
$campos=\App\Http\Controllers\CatalogoPlantillasController::CAMPOS;
$obligatorios=\App\Http\Controllers\CatalogoPlantillasController::OBLIGATORIOS;
$propuesta=$origen ? ['nombre'=>$origen->nombre,'titulo_id'=>$origen->titulo_id,'contexto_reutilizacion'=>$origen->motivo_iniciativa,
    'referencia_condiciones'=>$origen->referencia_condiciones,'referencia_fuente'=>'Acta · '.$origen->referencia,'condiciones_materializacion'=>$origen->contexto_condiciones] : [];
@endphp
<nav><a href="{{ route('plantillas.catalogo',$volver) }}">← Volver a Plantillas</a> · <a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">Mi cuenta</a></nav>
<h1>{{ $p?->nombre ?? 'Nueva plantilla de Acta' }}</h1>
@if(session('estado'))
<p role="status">{{ session('estado') }}</p>
@endif
@if($errors->any())
<div class="error" role="alert"><strong>Revisa la plantilla</strong>@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
@endif
@if($origen)
<p class="dato70">Propuesta tomada del Acta {{ $origen->referencia }}. Revisa los valores antes de guardar.</p>
@endif
@if($p)
<section class="tarjeta"><h2>Resumen</h2><dl><dt>Estado</dt><dd>{{ $p->activo ? 'Activa' : 'Retirada' }}</dd><dt>Título</dt><dd>{{ implode(' · ',array_filter([$p->titulo,$p->abreviatura])) ?: 'Pendiente' }}</dd>
@foreach($campos as $campo=>$texto)
@if(filled($p->$campo))
<dt>{{ $texto }}</dt><dd style="white-space:pre-wrap">{{ $p->$campo }}</dd>
@endif
@endforeach
</dl>
@if($p->activo && (!$p->titulo_id || ($p->titulo_activo && !$p->titulo_baja)))
<form method="post" action="{{ route('actas.preparar.local',[$empresa]) }}">@csrf
<input type="hidden" name="paso" value="cargar_plantilla"><input type="hidden" name="plantilla_id" value="{{ $p->id }}">
<button>Preparar un Acta con esta plantilla</button></form>
@endif
</section>
@endif
<details class="tarjeta" @if(!$p || $errors->any()) open @endif><summary>{{ $p ? 'Modificar plantilla o cambiar su estado' : 'Datos de la plantilla' }}</summary>
<form method="post" action="{{ route('plantillas.guardar',$volver+array_filter(['id'=>$p?->id])) }}">@csrf
@if($p)
<input type="hidden" name="revision" value="{{ old('revision',$revision) }}">
@else
<input type="hidden" name="token" value="{{ old('token',(string)\Illuminate\Support\Str::uuid()) }}">
@endif
<label>Nombre <span data-marca-requerida>*</span><input required name="nombre" maxlength="255" value="{{ old('nombre',$p?->nombre ?? $propuesta['nombre'] ?? '') }}"></label>
@include('componentes.selector-local',['campo'=>'titulo_id','etiqueta'=>'Título de la plantilla','tipo'=>false,'opcional'=>true,'opciones'=>$titulos,'seleccion'=>old('titulo_id',$p?->titulo_id ?? $propuesta['titulo_id'] ?? null)])
@foreach($campos as $campo=>$texto)
<label>{{ $texto }} {{ in_array($campo,$obligatorios,true) ? '*' : '' }}
<textarea rows="2" name="{{ $campo }}" maxlength="6000" @required(in_array($campo,$obligatorios,true))>{{ old($campo,$p?->$campo ?? $propuesta[$campo] ?? '') }}</textarea></label>
@endforeach
@unless($admin)
<fieldset><legend>Autorización para esta operación</legend>
<label>Cuenta administradora<input name="usuario_admin" autocomplete="off" maxlength="255" required></label>
<label>Contraseña de la cuenta administradora<input name="password" type="password" autocomplete="off" required></label></fieldset>
@endunless
<button name="accion" value="guardar">Guardar plantilla</button>
@if($p)
<button formnovalidate name="accion" value="{{ $p->activo ? 'retirar' : 'reactivar' }}">{{ $p->activo ? 'Retirar plantilla' : 'Reactivar plantilla' }}</button>
@endif
</form></details>
<script defer src="{{ asset('js/selectores-54.js').'?v=71' }}"></script>
@endsection
