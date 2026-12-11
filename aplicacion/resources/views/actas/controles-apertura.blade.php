<ul>@foreach($controles as $nombre=>$ok)<li><strong>{{ $ok ? 'Cumplida' : 'Pendiente' }}</strong> · {{ $nombre }}</li>@endforeach</ul>
