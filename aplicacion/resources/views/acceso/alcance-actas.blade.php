<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $empresa }} · {{ $usuario }} · Cursos</title>
    <link rel="stylesheet" href="{{ asset('css/inicio-cursos.css') }}">
@include('acceso.preferencias-cliente')
</head>
<body><header>@include('acceso.marca-empresa')</header>
<main class="proyecto">
    <h1>Permisos académicos · {{ $empresa }}</h1>
    <p>Cuenta conectada: <strong>{{ $usuario }}</strong></p>
    @if($operaciones->isEmpty())
        <p>Esta cuenta tiene 0 operaciones académicas asignadas en esta empresa.</p>
    @else
        <h2>Operaciones asignadas ({{ $operaciones->count() }})</h2>
        <ul>
            @foreach($operaciones as $operacion)
                <li>{{ $etiquetas[$operacion] ?? $operacion }}</li>
            @endforeach
        </ul>
    @endif
    @if($operaciones->contains('acta_crear_preparar') && \Illuminate\Support\Facades\Route::has('actas.preparar.local'))
        <p><a href="{{ route('actas.preparar.local', ['empresa' => request()->route('empresa')]) }}">Preparar un Acta</a></p>
    @endif
@include('componentes.volver-local', ['destinos'=>[]])
</main>
@include('componentes.pie-campos')
</body>
</html>
