<nav aria-label="Navegación de regreso">
    <a data-atras href="{{ route('acceso.panel') }}">Atrás</a>
    · <a href="{{ route('acceso.panel') }}">Volver a Mi cuenta</a>
    @if(!empty($destinos))
        <details><summary>Otros destinos</summary>
            <ul>@foreach($destinos as $texto => $url)
                <li><a href="{{ $url }}">{{ $texto }}</a></li>
            @endforeach</ul>
        </details>
    @endif
</nav>
<script defer src="{{ asset('js/volver-local-47.js') }}"></script>
