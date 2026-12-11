<nav aria-label="Grupos del Acta" class="recorrido-acta">
<strong>En este Acta</strong>
<ul>@foreach(config('grupos_ficha_acta') as $clave=>$etiqueta)
<li><a href="{{ route('actas.fechas',$contexto) }}#grupo-{{ $clave }}">{{ $etiqueta }}</a></li>
@endforeach</ul></nav>
