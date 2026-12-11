<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Vincular centro · {{ $ficha->referencia }}</title><link rel="stylesheet" href="{{ asset('css/inicio-cursos.css') }}"><link rel="stylesheet" href="{{ asset('css/campos-acta.css') }}">@include('acceso.preferencias-cliente')
</head>
<body><header>@include('acceso.marca-empresa')</header><main class="proyecto"><h1>Vincular un centro · {{ $ficha->referencia }}</h1>
@include('actas.recorrido-acta',['contexto'=>$ruta,'actual'=>'centros','activa'=>false])
<dl><dt>Nombre del Acta</dt><dd>{{ $ficha->nombre }}</dd></dl>
@if($errors->any()) <ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
@if($centros->isEmpty() || $funciones->isEmpty()) <p>Faltan centros o funciones disponibles para esta empresa.</p>
@else
<form method="post" action="{{ route('actas.centros.local',$ruta) }}">@csrf
@include('componentes.selector-local', ['campo'=>'centro_id', 'etiqueta'=>'Centro',
    'opciones'=>$centros->map(fn($nombre,$id)=>(object)['id'=>$id,'nombre'=>$nombre]), 'tipo'=>false])
@include('componentes.selector-local', ['campo'=>'funcion_id', 'etiqueta'=>'Función en el Acta',
    'opciones'=>$funciones, 'tipo'=>true, 'depende'=>'centro_id', 'avisoDependencia'=>'Selecciona primero el centro.'])
<noscript>Activa JavaScript para consultar las funciones disponibles para cada centro.</noscript>
<script defer src="{{ asset('js/selectores-54.js') }}"></script>
<p><label>Participación prevista <span data-marca-requerida>*</span><br>
<textarea name="contexto" required maxlength="500">{{ old('contexto') }}</textarea></label></p>
<button class="boton" type="submit">Guardar participación</button></form>@endif
@include('componentes.volver-local', ['destinos'=>['Volver al Acta'=>route('actas.borradores.local',$ruta)]])
</main>@include('componentes.pie-campos')
</body></html>
