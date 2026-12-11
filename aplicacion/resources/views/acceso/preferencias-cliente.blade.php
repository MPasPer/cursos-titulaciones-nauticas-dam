@once
<link rel="stylesheet" href="{{ asset('css/tema-65.css') }}">
@if(session('acceso.usuario'))
<script defer src="{{ asset('js/preferencias-64.js') }}" data-url="{{ route('ajustes.selector') }}" data-pantalla="{{ request()->route()?->getName() ?? 'inicio' }}" data-token="{{ csrf_token() }}"></script>
@endif
@endonce
