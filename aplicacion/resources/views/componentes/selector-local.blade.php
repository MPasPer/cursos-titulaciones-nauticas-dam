@php
    $controlId = 'selector-'.\Illuminate\Support\Str::uuid();
    $valorPrevio = $seleccion ?? old($campo);
    $valorPrevio = is_scalar($valorPrevio) ? (string) $valorPrevio : '';
@endphp
@once
<link rel="stylesheet" href="{{ asset('css/selectores-54.css') }}">
@endonce
@once
@include('acceso.preferencias-cliente')
@endonce
<fieldset data-selector data-tipo="{{ $tipo ? '1' : '0' }}" data-campo="{{ $campo }}" data-previo="{{ $valorPrevio }}"
    data-usuario="{{ session('acceso.usuario') }}" data-orden="{{ $tipo ? config('selectores.orden_tipos','grupo') : 'nombre' }}"
    @isset($depende) disabled data-depende="{{ $depende }}" data-aviso="{{ $avisoDependencia }}" @endisset>
    <legend>{{ $etiqueta }} @unless(($opcional ?? false) || isset($codigosConMarca))<span data-marca-requerida>*</span>@endunless</legend>
    <div class="herramientas-selector">
        @foreach(['buscar'=>'Buscar','orden'=>'Orden'] as $accion=>$nombreAccion)
            <button type="button" data-alternar="{{ $accion }}" aria-label="{{ $nombreAccion }} · {{ $etiqueta }}"
                aria-controls="{{ $controlId }}-{{ $accion }}" aria-expanded="false" title="{{ $nombreAccion }}">
                <img src="{{ asset('imagenes/selector-'.$accion.'.svg') }}" alt="" hidden><span>{{ $nombreAccion }}</span>
            </button>
        @endforeach
    </div>
    <label hidden id="{{ $controlId }}-buscar">Buscar <input type="search" data-buscar autocomplete="off"></label>
        <label hidden id="{{ $controlId }}-orden">Orden
            <select data-ordenar>
                <option value="">Según configuración</option>
                <option value="grupo">Orden del grupo</option>
                <option value="nombre">Alfabético</option>
                <option value="codigo">Orden de creación</option>
            </select>
            <select data-sentido aria-label="Sentido del orden"><option value="1">Ascendente</option><option value="-1">Descendente</option></select>
        </label>
    @if($opcional ?? false)
        <input type="hidden" name="{{ $campo }}" value="">
    @endif
    <label>{{ $etiqueta }}
        <select size="6" style="display:block; min-width: min(100%, 18rem); max-width:100%" name="{{ $campo }}" @required(!($opcional ?? false))>
            <option value="">{{ $textoPendiente ?? 'Seleccionar' }}</option>
            @foreach($opciones as $opcion)
                <option value="{{ $opcion->id }}" data-padre="{{ $opcion->centro_id ?? '' }}"
                    data-usuario="{{ session('acceso.usuario') }}" data-orden="{{ $opcion->orden ?? 0 }}" data-codigo="{{ $opcion->codigo ?? '' }}"
                    @selected($valorPrevio === (string) $opcion->id) @if($tipo) hidden @endif>{{ $opcion->nombre }}{{ in_array($opcion->codigo ?? null,$codigosConMarca ?? [],true) ? ' *' : '' }}</option>
            @endforeach
        </select>
    </label>
    @if($opcional ?? false)
        <button type="button" data-quitar>{{ ($sinBotonPendiente ?? false) ? 'Quitar selección' : 'Dejar pendiente' }}</button>
    @endif
    <span role="status" data-estado>{{ $avisoDependencia ?? '' }}</span>
</fieldset>
