<div data-formulario-archivo>
<details class="tarjeta" @if($errors->any() || ($enActa ?? false) || request()->boolean('nuevo')) open @endif><summary>+ Añadir documento</summary>
<p id="aviso-archivo" role="status" aria-live="polite"></p>
<form id="adjuntar-documento" method="post" enctype="multipart/form-data" action="{{ route('archivo.guardar',array_merge($ruta,request()->only('buscar','page','acta'))) }}">@csrf
<input type="hidden" name="token" value="{{ old('token',(string)\Illuminate\Support\Str::uuid()) }}">
<label>Nombre del documento<input name="nombre" required maxlength="255" value="{{ old('nombre') }}"></label>
@if($enActa ?? false)
<label>Clase de documento<select name="clase" required><option value="">Selecciona la clase</option>
@foreach($tipos as $tipo)<option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>@endforeach
</select></label>
@else
@include('componentes.selector-local',['campo'=>'clase','etiqueta'=>'Clase de documento','opciones'=>$tipos,'seleccion'=>old('clase'),'tipo'=>true,'opcional'=>false])
@endif
<button type="button" id="abrir-clase">+ Añadir clase de documento</button>
<label>Archivo · PDF, JPEG o PNG, hasta 2 MiB<input name="archivo" required type="file" accept="application/pdf,image/jpeg,image/png"></label>
<div class="botonera94"><button>Guardar documento</button><button type="button" id="cancelar-documento" data-icono="cancelar">Cancelar documento</button></div></form></details>
<div id="documentos-guardados">
@forelse($filas as $fila)
    @include('documentos.registro-archivo')
@empty
    @unless($enActa ?? false)<p data-lista-vacia>Sin documentos en este registro.</p>@endunless
@endforelse
</div>
<dialog id="dialogo-clase"><form id="crear-clase" method="post" action="{{ route('archivo.clase',$ruta) }}">@csrf
<h2>Nueva clase de documento</h2>
<label>Denominación<input required name="nombre" maxlength="255"></label>
<label>Usuario administrador de esta empresa<input required name="usuario_admin" autocomplete="off"></label>
<label>Contraseña del administrador<input required type="password" name="password" autocomplete="off"></label>
<p role="alert"></p><button>Autorizar y añadir</button> <button type="button" id="cancelar-clase">Cancelar</button></form></dialog>
</div>
