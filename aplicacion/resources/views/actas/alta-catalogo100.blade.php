@php $tituloCatalogo=['practica'=>'práctica','convocatoria'=>'convocatoria','lugar'=>'lugar de examen','normativa'=>'normativa'][$catalogoClave]; @endphp
<button type="button" data-icono="alta" data-abrir="catalogo-{{ $catalogoClave }}100" aria-label="Registrar {{ $tituloCatalogo }} en el catálogo">Registrar {{ $tituloCatalogo }} en el catálogo</button>
<dialog id="catalogo-{{ $catalogoClave }}100" @if(old('accion')==='catalogo_ficha' && old('catalogo')===$catalogoClave && $errors->any()) data-reabrir @endif>
<h3>Registrar {{ $tituloCatalogo }} en el catálogo</h3>
<form method="post">@csrf
<input type="hidden" name="accion" value="catalogo_ficha"><input type="hidden" name="catalogo" value="{{ $catalogoClave }}"><input type="hidden" name="sello" value="{{ $sello }}">
@foreach(\App\Support\CatalogosFichaActa::CAMPOS[$catalogoClave] as $campo=>$etiqueta)
<label>{{ $etiqueta }}<input required name="{{ $campo }}" value="{{ old('catalogo')===$catalogoClave ? old($campo) : '' }}"></label>
@endforeach
@if($catalogoClave==='practica')
<label>Tipo de práctica<select required name="tipo_practica_id">@foreach($tiposPractica as $t)<option value="{{ $t->id }}" @selected(old('tipo_practica_id')==$t->id)>{{ $t->nombre }}</option>@endforeach</select></label>
@endif
@unless($admin)
<label>Usuario administrador de esta empresa<input required name="usuario_admin" autocomplete="off"></label>
<label>Contraseña de autorización<input required type="password" name="password" autocomplete="off"></label>
@endunless
<button data-icono="guardar">Guardar en el catálogo</button><button type="button" data-cerrar>Cancelar</button>
</form></dialog>
