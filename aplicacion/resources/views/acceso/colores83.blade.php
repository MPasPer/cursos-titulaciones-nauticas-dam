@extends('acceso.marco')
@section('titulo','Colores del calendario')
@section('contenido')
<h1>Colores del calendario</h1>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
<form method="post">@csrf
<fieldset @disabled($empresa->preferencias!=='modificacion')><legend>Mis colores por tipo de evento</legend>
@foreach($tipos->where('activo',1) as $tipo)
<label>{{ $tipo->nombre }} <input type="color" name="colores[{{ $tipo->id }}]" value="{{ $tipo->color }}"></label>
@endforeach
@if($empresa->preferencias==='modificacion')<button>Guardar colores</button>@endif
</fieldset></form>
@endsection
