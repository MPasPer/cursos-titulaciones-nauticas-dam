@foreach($asignaciones->whereNull('acta_practica_id') as $previa)
<form method="post" id="previa95-{{ $fila->registro }}-{{ $previa->id }}" hidden>@csrf
<input type="hidden" name="accion" value="buque_practica"><input type="hidden" name="registro" value="{{ $fila->registro }}"><input type="hidden" name="sello" value="{{ $sello }}">
<input type="hidden" name="anterior" value="{{ $previa->id }}"><input type="hidden" name="buque_id" value="{{ $previa->buque_id }}">
</form>
@endforeach
<button type="button" data-abrir="buque95-{{ $fila->registro }}" data-icono="alta" aria-label="Asignar buque a {{ $fila->nombre }}">Asignar buque</button>
<dialog id="buque95-{{ $fila->registro }}" @if(old('accion')==='buque_practica' && old('registro')==$fila->registro && $errors->any()) data-reabrir @endif>
<h3>Asignar buque · {{ $fila->nombre }}</h3>
@if(old('accion')==='buque_practica' && old('registro')==$fila->registro && $errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
@foreach($asignaciones->whereNull('acta_practica_id') as $previa)
<p>{{ $previa->nombre_buque }} · Asignación anterior pendiente
<button form="previa95-{{ $fila->registro }}-{{ $previa->id }}" data-icono="guardar" aria-label="Vincular {{ $previa->nombre_buque }} a {{ $fila->nombre }}">Vincular asignación anterior</button></p>
@endforeach
<form method="post">@csrf
<input type="hidden" name="accion" value="buque_practica"><input type="hidden" name="registro" value="{{ $fila->registro }}"><input type="hidden" name="sello" value="{{ $sello }}">
@php $opciones=$buques->whereNotIn('id',$asignaciones->where('acta_practica_id',$fila->registro)->pluck('buque_id')); @endphp
@if($opciones->isNotEmpty())
<label>Buque<select name="buque_id" required><option value="">Selecciona un buque</option>@foreach($opciones as $b)<option value="{{ $b->id }}" @selected(old('buque_id')==$b->id)>{{ $b->nombre }}</option>@endforeach</select></label>
@foreach(['contexto'=>'Utilización prevista','condiciones'=>'Referencia de las condiciones','compromiso'=>'Compromiso de utilización','fundamento'=>'Fundamento de la asignación'] as $campo=>$texto)
<label>{{ $texto }}<textarea required name="{{ $campo }}" maxlength="2000">{{ old('registro')==$fila->registro ? old($campo) : '' }}</textarea></label>
@endforeach
<button data-icono="guardar">Guardar asignación</button>
@else<p>Sin otros buques disponibles.</p>@endif
<button type="button" data-cerrar>Cancelar</button></form></dialog>
