<dialog id="adjuntar100" style="width:min(42rem,94vw)" data-selector="{{ asset('js/selectores-54.js') }}" data-url="{{ route('archivo.indice',$rutaDocumento+['nuevo'=>1,'modal'=>1]) }}" aria-labelledby="nombre-adjunto100">
<h2 id="nombre-adjunto100">Añadir documento al Acta</h2>
<button type="button" data-fin-adjunto100 data-icono="volver">Volver a la ficha</button>
<p role="status" data-carga100></p><div data-archivo100 @unless(isset($clasesDocumento)) data-clases-url="{{ route('archivo.indice',$rutaDocumento+['clases'=>1]) }}" @endunless>
@include('documentos.contenido-archivo101',['enActa'=>true,'ruta'=>$rutaDocumento,'filas'=>collect(),'tipos'=>$clasesDocumento ?? collect()])
</div>
</dialog><p role="status" data-confirmacion100 hidden></p>
<link rel="stylesheet" href="{{ asset('css/selectores-54.css') }}">
<script defer src="{{ asset('js/archivo-71.js') }}?v=101"></script>
<script defer src="{{ asset('js/documento-acta-100.js') }}?v=101"></script>
