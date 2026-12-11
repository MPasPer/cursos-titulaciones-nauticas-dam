@extends('acceso.marco')
@section('titulo','Mantenimiento de tipos')
@section('contenido')
<nav aria-label="Volver"><a href="{{ route('ajustes.catalogos',array_filter(['seccion'=>'tipos','grupo'=>$grupo->padre_id])) }}">← Atrás</a> <a href="{{ route('acceso.panel') }}">Mi cuenta</a></nav>
<h1>Mantenimiento de tipos</h1><h2>{{ $grupo->nombre }} · {{ $grupo->activo ? 'Activo' : 'Inactivo' }}</h2>
<p>{{ $grupo->descripcion }}</p>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
@if(array_intersect(['editar_nombre','editar_descripcion','reordenar'],$grupo->operaciones))
<details @if(old('tipo')==$grupo->id) open @endif><summary>Editar {{ $grupo->nombre }}</summary>
@include('acceso.formulario-tipo',['fila'=>$grupo,'padre'=>$grupo->padre_id ?? $grupo->id])</details>@endif
@if(in_array('crear_hijo',$grupo->operaciones,true))
<details @if($errors->any() && !old('tipo')) open @endif><summary>+ Añadir tipo al grupo</summary>
@include('acceso.formulario-tipo',['fila'=>null,'padre'=>$grupo->id])</details>
@elseif($hijos->isNotEmpty())<p>Revisa la instalación de las operaciones administrativas del catálogo.</p>@endif
@if($hijos->isNotEmpty())<h2>Opciones del grupo</h2>
@foreach($hijos as $h)<article class="tarjeta"><h3>{{ $h->nombre }} · {{ $h->activo ? 'Activo' : 'Inactivo' }}</h3><p>Orden {{ $h->orden }}</p>
@if($h->descripcion)<p>{{ $h->descripcion }}</p>@endif
@if(array_intersect(['editar_nombre','editar_descripcion','reordenar'],$h->operaciones))
<details @if(old('tipo')==$h->id) open @endif><summary>Editar opción</summary>
@include('acceso.formulario-tipo',['fila'=>$h,'padre'=>$grupo->id])</details>@endif</article>@endforeach @endif
@endsection
