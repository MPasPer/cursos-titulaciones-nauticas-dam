@php
    $codigoMarca = request()->route('empresa') ?? session('escritorio.empresa');
    $marca = (request()->is('/') || request()->routeIs('acceso.empresas')) ? null : ($marcaAcceso ?? session('escritorio.marcas',[])[$codigoMarca] ?? null);
@endphp
<a class="marca" href="{{ session('acceso.usuario') ? route('acceso.panel') : url('/') }}">
@if($marca && !empty($marca['logotipo']))<img width="70" src="{{ asset('imagenes/'.basename($marca['logotipo'])) }}" alt="">@endif
<span>{{ $marca['nombre'] ?? 'Formación náutica deportiva' }}@if($marca)<small>Formación náutica deportiva</small>@endif</span></a>

<strong class="pantalla70">@yield('titulo')</strong>
@if(session('acceso.usuario'))<form id="salir70" method="post" action="{{ route('acceso.cerrar') }}">@csrf<button>Cerrar sesión</button></form>@endif
@if(session('acceso.usuario'))
<div class="barra70">
<div id="menu70" data-url="{{ route('acceso.panel',array_filter(['solo_menu'=>1,'empresa'=>$codigoMarca])) }}">
@if(isset($visibles,$empresas,$admin,$nivelPreferencias)) @include('acceso.menu-principal')
@else <a href="{{ route('acceso.panel') }}">Menú principal</a> @endif
</div>
<div class="acciones70" hidden><button type="button" id="guardar70">Guardar</button><button type="button" id="descartar70" hidden>Descartar cambios</button></div>
</div>@endif
<span hidden id="resultado70"  data-guardado="{{ (session('estado') || session('acta_creada')) && !$errors->any() ? 1 : 0 }}"></span>
<link rel="stylesheet" href="{{ asset('css/ficha-70.css') }}"><script defer src="{{ asset('js/cierre-70.js').'?v=persona2' }}"></script>

@if(session('acceso.usuario')) @include('acceso.agenda83') @endif
