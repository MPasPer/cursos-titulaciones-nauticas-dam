@extends('acceso.marco')
@section('titulo','Mis preferencias')
@section('contenido')
<a href="{{ route('acceso.panel') }}">Mi cuenta</a><h1>Mis preferencias</h1>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($empresa->preferencias==='lectura')<p>Tu acceso es de solo lectura.</p>@endif
<form method="post" class="tarjeta">@csrf<fieldset @disabled($empresa->preferencias!=='modificacion')><legend>Presentación</legend>
<label>Colores<select name="tema">@foreach(['mar'=>'Mar','tierra'=>'Tierra','arena'=>'Arena','contraste'=>'Alto contraste'] as $k=>$n)<option value="{{ $k }}" @selected(($ajustes->tema ?? 'mar')===$k)>{{ $n }}</option>@endforeach</select></label>
<label>Orden general de los selectores<select name="orden">@foreach(['grupo'=>'Orden del grupo','nombre'=>'Alfabético','codigo'=>'Orden de creación'] as $k=>$n)<option value="{{ $k }}" @selected(($ajustes->orden ?? 'grupo')===$k)>{{ $n }}</option>@endforeach</select></label>
@if($empresa->preferencias==='modificacion')<button>Guardar preferencias</button>@endif</fieldset></form>
<p><a href="{{ route('agenda.colores') }}">Colores del calendario</a></p>
@endsection
