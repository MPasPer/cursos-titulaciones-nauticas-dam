<section id="calendario-acta" class="tarjeta">
<h2>Calendario del Acta · {{ $cabecera->codigo }}</h2>
@php
$porDia=collect();
$claseCurso=str_starts_with((string)$cabecera->codigo,'PER-')?'per':'teoria';
foreach ($horarios as $h) {
    $sesion=$composicion->get($h->grupo,collect())->firstWhere('registro',$h->registro);
    $texto=$sesion?->nombre ?? $h->titulo;
    $elementosHorario=collect();
    if ($sesion) {
        $claveHorario=$h->grupo.'-'.$h->registro;
        $asignacion=$sesionesCentro->firstWhere('clave',$claveHorario);
        $centroHorario=$composicion->get('centros',collect())->firstWhere('registro',$asignacion?->centro);
        $docentesHorario=$docencia->get($claveHorario,collect())->pluck('docente');
        $idsHorario=$matriculas->get($claveHorario,collect())->pluck('alumno_acta_id');
        $elementosHorario=collect([$centroHorario?->nombre ?? $sesion->detalle])
            ->concat($docentesHorario->isEmpty() ? $instructores : $docentesHorario)
            ->concat($composicion->get('alumnos',collect())->whereIn('registro',$idsHorario)->pluck('nombre'));
        if ($h->grupo==='practicas') $elementosHorario=$elementosHorario->concat($asignaciones->where('acta_practica_id',$h->registro)->pluck('nombre_buque'));
    }
    $porDia->push(['dia'=>$h->dia,'inicio'=>substr($h->inicio,0,5),'fin'=>substr($h->fin,0,5),'texto'=>$texto,
        'elementos'=>$elementosHorario->push($h->lugar)->filter()->unique()->implode(' · '),'tipo'=>$h->grupo==='teoria'?$claseCurso:$h->grupo]);
}
foreach ($filas->concat($usos)->concat($fechasActividad) as $fecha) {
    if (!checkdate((int)$fecha->mes,(int)$fecha->dia,(int)$fecha->anio)) continue;
    $porDia->push(['dia'=>sprintf('%04d-%02d-%02d',$fecha->anio,$fecha->mes,$fecha->dia),
        'inicio'=>isset($fecha->hora)?sprintf('%02d:%02d',$fecha->hora,$fecha->minuto ?? 0):null,
        'fin'=>null,'texto'=>$fecha->tipo,'elementos'=>$fecha->nombre ?? $fecha->descripcion ?? '', 'tipo'=>match($fecha->entidad ?? ''){'acta_practica'=>'practicas','actividad_teorica'=>$claseCurso,default=>'general'}]);
}
$minutos=static fn($h)=>(int)substr($h,0,2)*60+(int)substr($h,3,2);
@endphp
@if($porDia->isEmpty())<p>Sin fechas ni horarios registrados para esta Acta.</p>
@else
<style>
.agenda-acta{overflow-x:auto}.agenda-acta table{min-width:49rem;width:100%;border-collapse:collapse}.agenda-acta th,.agenda-acta td{text-align:left;padding:.4rem;border-bottom:1px solid #ccd8df}.agenda-acta .horas{width:44%}.escala-acta{display:flex;justify-content:space-between;font-size:.8rem}.pista-acta{height:.9rem;position:relative;background:repeating-linear-gradient(90deg,#d4e0e5 0 1px,transparent 1px 4.1667%)}.marca-acta{position:absolute;height:100%;min-width:2px;background:var(--evento)}.leyenda-acta span{margin-right:1rem}.leyenda-acta i{display:inline-block;width:.8rem;height:.8rem;background:var(--evento)}.agenda-acta tr[data-tipo]{border-left:4px solid var(--evento)}
#calendario-acta [data-tipo]{--evento:#854416}#calendario-acta [data-tipo=teoria]{--evento:#006850}#calendario-acta [data-tipo=per]{--evento:#125289}#calendario-acta [data-tipo=practicas]{--evento:#007788}#calendario-acta [data-tipo=examen]{--evento:#513b92}
</style>
@foreach($porDia->sortBy(fn($e)=>$e['dia'].($e['inicio'] ?? ''))->groupBy(fn($e)=>substr($e['dia'],0,7)) as $mes=>$eventos)
<h3>{{ \Carbon\Carbon::parse($mes.'-01')->locale('es')->translatedFormat('F Y') }}</h3>
<div class="agenda-acta"><table><thead><tr><th>Día</th><th>Horario</th><th class="horas"><span class="escala-acta"><span>00 h</span><span>06 h</span><span>12 h</span><span>18 h</span><span>24 h</span></span></th><th>Actividad y elementos asignados</th></tr></thead><tbody>
@foreach($eventos as $evento)
<tr data-tipo="{{ $evento['tipo'] }}"><th scope="row">{{ \Carbon\Carbon::parse($evento['dia'])->locale('es')->translatedFormat('D d/m') }}</th>
<td>{{ $evento['inicio'] ?? 'Sin hora' }}{{ $evento['fin'] ? '–'.$evento['fin'] : '' }}</td>
<td><div class="pista-acta">@if($evento['inicio'])<span class="marca-acta" style="left:{{ 100*$minutos($evento['inicio'])/1440 }}%;width:{{ $evento['fin'] ? 100*($minutos($evento['fin'])-$minutos($evento['inicio']))/1440 : 0 }}%"></span>@endif</div></td>
<td><strong>{{ $evento['texto'] }}</strong><br>{{ $evento['elementos'] }}</td></tr>
@endforeach</tbody></table></div>
@endforeach
<p class="leyenda-acta">@foreach(['general'=>'Fecha o elemento del Acta',$claseCurso=>'Teoría','practicas'=>'Práctica','examen'=>'Examen'] as $k=>$etiqueta)<span data-tipo="{{ $k }}"><i></i> {{ $etiqueta }}</span>@endforeach</p>
@endif
</section>
