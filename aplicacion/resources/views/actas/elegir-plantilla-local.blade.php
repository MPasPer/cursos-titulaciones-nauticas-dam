<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Elegir plantilla de Acta</title>
<link rel="stylesheet" href="{{ asset('css/inicio-cursos.css') }}"><link rel="stylesheet" href="{{ asset('css/campos-acta.css') }}">@include('acceso.preferencias-cliente')
</head>
<body><header>@include('acceso.marca-empresa')</header><main class="proyecto"><h1>Elegir plantilla de Acta</h1>
@error('plantilla_id') <p role="alert">{{ $message }}</p> @enderror
@if($opciones->isEmpty())
    <p>No hay plantillas disponibles para esta empresa.</p>
@else
    <form method="post" action="{{ route('actas.preparar.local',['empresa'=>$empresa]) }}">
        @csrf
        <input type="hidden" name="paso" value="cargar_plantilla">
        @include('componentes.selector-local',['campo'=>'plantilla_id','etiqueta'=>'Plantilla','tipo'=>false])
        <button class="boton">Revisar propuesta</button>
    </form>
    <script defer src="{{ asset('js/selectores-54.js') }}"></script>
@endif
<p><a href="{{ route('actas.preparar.local',['empresa'=>$empresa]) }}">Preparar sin plantilla</a></p>
@include('componentes.volver-local',['destinos'=>[]])
</main>@include('componentes.pie-campos')
</body></html>
