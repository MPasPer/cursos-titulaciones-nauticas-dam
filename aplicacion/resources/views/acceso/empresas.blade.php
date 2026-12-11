@extends('acceso.marco')
@section('titulo','Empresa y usuarios')
@section('contenido')
<a href="{{ route('acceso.panel') }}">Mi cuenta</a><h1>Empresa y usuarios</h1>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<div class="columnas"><section class="tarjeta"><h2>Asignación por usuario</h2>
<form method="get"><label>Cuenta<select name="usuario">@foreach($usuarios as $u)<option value="{{ $u->id }}" @selected($u->id==$seleccion)>{{ $u->username }}</option>@endforeach</select></label><button>Consultar asignación</button></form>
<form method="post">@csrf<input type="hidden" name="usuario" value="{{ $seleccion }}">
@foreach(['principal_id'=>'Empresa principal','adicional_id'=>'Otra empresa autorizada'] as $campo=>$nombre)
<label>{{ $nombre }}<select name="{{ $campo }}" @required($campo==='principal_id')>
<option value="">{{ $campo==='principal_id'?'Seleccionar':'Ninguna' }}</option>
@foreach($empresas as $e)<option value="{{ $e->id }}" @selected(($politica->$campo ?? null)==$e->id)>{{ $e->nombre_comercial ?: $e->razon_social }}</option>@endforeach</select></label>@endforeach
<label>Preferencias personales<select name="preferencias">@foreach(['ninguno'=>'Sin acceso','lectura'=>'Solo lectura','modificacion'=>'Lectura y modificación'] as $k=>$n)<option value="{{ $k }}" @selected(($politica->preferencias ?? '')===$k)>{{ $n }}</option>@endforeach</select></label>
<button>Guardar asignación</button></form></section>
<section class="tarjeta"><h2>Identidad en la cabecera</h2>@foreach($empresas as $e)
<form method="post">@csrf<input type="hidden" name="accion" value="marca"><input type="hidden" name="empresa_id" value="{{ $e->id }}">
<h3>{{ $e->razon_social }}</h3><label>Nombre visible<input required name="nombre_comercial" value="{{ $e->nombre_comercial ?: $e->razon_social }}"></label>
<label>Logotipo en public/imagenes<input name="logotipo" value="{{ $e->logotipo }}" placeholder="por-ejemplo.png"></label><button>Guardar identidad</button></form>@endforeach</section></div>
@endsection
