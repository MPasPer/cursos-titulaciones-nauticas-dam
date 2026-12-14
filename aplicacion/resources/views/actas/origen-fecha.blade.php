<label>Origen de la fecha<select name="origen_oficial">
<option value="0">Organizativo</option><option value="1" @selected($registro?->origen_oficial)>Oficial</option></select></label>
<fieldset data-fuente-oficial @disabled(!$registro?->origen_oficial)>
@include('componentes.selector-local',['campo'=>'tipo_referencia_id','etiqueta'=>'Tipo de referencia oficial','tipo'=>false,'opcional'=>true,'opciones'=>$fuentes,'seleccion'=>$registro?->tipo_referencia_id])
</fieldset>
<label>Referencia de origen<input name="referencia_origen" maxlength="1000" value="{{ $registro?->referencia_origen }}" placeholder="Documento, resolución o referencia del organismo"></label>
