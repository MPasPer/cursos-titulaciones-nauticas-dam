<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ isset($ficha) ? $ficha->referencia : 'Borradores de Actas' }} · Cursos</title>
<link rel="stylesheet" href="{{ asset('css/inicio-cursos.css') }}"><link rel="stylesheet" href="{{ asset('css/campos-acta.css') }}">@include('acceso.preferencias-cliente')
</head>
<body><header>@include('acceso.marca-empresa')</header><main class="proyecto">
@isset($lista)
    <a href="{{ route('actas.abiertas.local',['empresa'=>$empresa]) }}">Consultar Actas activas</a>
    <h1>Borradores de Actas · {{ $empresa === 'prueba_ambito_a' ? 'Empresa A' : 'Empresa B' }}</h1>
    <div style="overflow:auto"><table><thead><tr>
        <th>Código (interno)</th><th>Título</th><th>Fecha Inicio</th><th>Nombre del Acta</th>
        <th><abbr title="Número de alumnos incorporados">Nº Alu</abbr></th><th>Centro</th>
    </tr></thead><tbody>
    @forelse($lista as $item)
        <tr><td>{{ $item->codigo ?? 'Pendiente' }}</td><td>{{ $item->titulo ?? 'Pendiente' }}</td>
            <td>{{ $item->fecha_inicio ?? 'Pendiente' }}</td>
            <td><a href="{{ route('actas.borradores.local',['empresa'=>$empresa,'acta'=>$item->acta_id]) }}">{{ $item->nombre }}</a></td>
            <td>{{ $item->alumnos }}</td><td>{{ $item->centro ?? 'Pendiente' }}</td></tr>
    @empty
        <tr><td colspan="6">No hay borradores en esta empresa.</td></tr>
    @endforelse
    </tbody></table></div>
    {{ $lista->links() }}
@else
    <h1>{{ $ficha->nombre }}</h1>
@include('actas.recorrido-acta',['contexto'=>['empresa'=>$empresa,'acta'=>$ficha->acta_id],'actual'=>'ficha','activa'=>false])
@if(session('acta_creada'))
<p role="status">Borrador guardado · {{ $ficha->referencia }}</p>
@endif

<p><a href="{{ route('plantillas.nueva',['empresa'=>$empresa,'acta'=>$ficha->acta_id]) }}">Crear plantilla desde esta Acta</a></p><p><button type="button" data-adjuntar99 data-icono="alta" aria-haspopup="dialog" aria-controls="adjuntar100">Añadir documento al Acta</button></p>
@include('actas.dialogo-documento100',['rutaDocumento'=>[$empresa,'acta',$ficha->acta_id]])

    <a class="boton" href="{{ route('actas.decision.local',['empresa'=>$empresa,'acta'=>$ficha->acta_id]) }}">Revisar y decidir la apertura</a>
    <p><a class="boton" href="{{ route('actas.planificacion.local',['empresa'=>$empresa,'acta'=>$ficha->acta_id]) }}">Revisar y editar la planificación</a></p>
    <dl>
        <dt>Empresa responsable</dt><dd>{{ $ficha->empresa_nombre }}</dd>
        <dt>Ejercicio</dt><dd>{{ $ficha->ejercicio_referencia }}</dd>
        <dt>Referencia</dt><dd>{{ $ficha->referencia }}</dd>
        <dt>Título</dt><dd>{{ $ficha->titulo ?? 'Pendiente de identificar' }}</dd>
        <dt>Motivo</dt><dd>{{ $ficha->motivo_iniciativa ?? 'Sin registrar' }}</dd>
        @if($ficha->plantilla_origen_id ?? null)
            <dt>Procedencia al crear</dt><dd>{{ $ficha->procedencia_iniciativa }}</dd>
            <dt>Condiciones de la plantilla al crear</dt><dd>{{ $ficha->contexto_condiciones }}</dd>
        @endif
        <dt>Estado</dt><dd>{{ $ficha->estado }}</dd>
        <dt>Decisión de realización</dt><dd>{{ is_null($ficha->decision_realizacion) ? 'Pendiente' : ($ficha->decision_realizacion ? 'Realizar' : 'No realizar') }}</dd>
    </dl>
    @error('titulo_id') <p role="alert">{{ $message }}</p> @enderror
    @if(session('titulo_completado')) <p role="status">Título asignado al borrador.</p> @endif
    @if($ficha->titulo === null)
        @if($titulos->isEmpty())
            <p>No hay títulos activos disponibles.</p>
        @else
            <form method="post" action="{{ route('actas.completar-titulo.local',['empresa'=>$empresa,'acta'=>$ficha->acta_id]) }}">
                @csrf
                @include('componentes.selector-local',['campo'=>'titulo_id','etiqueta'=>'Título','opciones'=>$titulos,'tipo'=>false])
                <button class="boton" type="submit">Asignar título al borrador</button>
            </form>
            <script defer src="{{ asset('js/selectores-54.js') }}"></script>
        @endif
    @endif
    @if($puedePersonas)
        <p><a href="{{ route('personas.indice', ['empresa'=>$empresa,'acta'=>$ficha->acta_id]) }}">Buscar o registrar una persona</a></p>
    @endif
    <h2>Centros participantes</h2>
    @if(session('centro_registrado')) <p role="status">Participación registrada.</p> @endif
    <p><a href="{{ route('actas.centros.local', ['empresa'=>$empresa, 'acta'=>$ficha->acta_id]) }}">Vincular un centro</a></p>
    @forelse($centros as $participacion)
        <dl><dt>Centro</dt><dd>{{ $participacion->centro }}</dd><dt>Función</dt><dd>{{ $participacion->funcion }}</dd></dl>
    @empty
        <p>Sin centros vinculados al Acta.</p>
    @endforelse

@endisset
@include('componentes.volver-local', ['destinos'=>[...(isset($ficha) ? ['Volver a los borradores'=>route('actas.borradores.local',['empresa'=>$empresa])] : []),
    'Volver a la preparación'=>route('actas.preparar.local',['empresa'=>$empresa])]])
</main>@include('componentes.pie-campos')
</body></html>
