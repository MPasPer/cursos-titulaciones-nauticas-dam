<article data-documento-id="{{ $fila->documento_id }}" class="tarjeta"><strong>{{ $fila->nombre }}</strong> · {{ $fila->clase }}
<a href="{{ route('archivo.mostrar',[...$ruta,$fila->documento_id]) }}" target="_blank" rel="noopener">Ver</a>
<a download data-icono="descargar" href="{{ route('archivo.mostrar',[...$ruta,$fila->documento_id,'descargar'=>1]) }}">Descargar</a>
<details><summary>Ubicación</summary><code style="overflow-wrap:anywhere">storage/app/private/{{ $fila->ruta_relativa }}</code></details></article>
