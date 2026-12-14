<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class DocenciaCentroActa
{
    public static function sesiones($acta, $composicion)
    {
        $resultado = collect();
        if (!$composicion->has('centros')) return $resultado;
        $principal = DB::table('centros_acta as c')->join('tipos as t','t.id','=','c.funcion_id')
            ->where('c.acta_id',$acta)->where('t.codigo','2115100007')
            ->whereIn('c.id',$composicion->get('centros')->pluck('registro'))->orderBy('c.id')->value('c.id');
        $practicas = DB::table('actas_practicas')->where('acta_id',$acta)->whereIn('id',$composicion->get('practicas',collect())->pluck('registro'))
            ->get(['id','centro_acta_id','lugar_practica_id'])->keyBy('id');
        $centrosTeoria=DB::table('centros_actividad_teorica')->whereIn('actividad_id',$composicion->get('teoria',collect())->pluck('registro'))
            ->pluck('centro_acta_id','actividad_id');
        foreach (['teoria','practicas'] as $grupo) {
            foreach ($composicion->get($grupo,collect()) as $sesion) {
                $centro = $grupo === 'teoria' ? $centrosTeoria->get($sesion->registro,$principal) : $principal;
                if ($grupo === 'practicas') {
                    $practica = $practicas->get($sesion->registro);
                    if (!$practica || $practica->lugar_practica_id) continue;
                    $centro = $practica->centro_acta_id ?? $principal;
                }
                if ($centro) $resultado->push((object)['centro'=>$centro,'grupo'=>$grupo,'id'=>$sesion->registro,
                    'clave'=>$grupo.'-'.$sesion->registro,'nombre'=>$sesion->nombre]);
            }
        }
        return $resultado;
    }

    public static function actualizar($sesiones, array $seleccion, $docencia, $docentes, string $referencia): void
    {
        foreach ($seleccion as $clave=>$entrada) {
            $sesion=$sesiones->firstWhere('clave',$clave);
            abort_unless($sesion,422);
            $previos=$docencia->get($clave,collect())->pluck('instructor_id')->unique();
            $elegidos=collect($entrada['ids'] ?? [])->unique();
            $nuevos=$elegidos->diff($previos);
            abort_if($nuevos->diff($docentes->pluck('id'))->isNotEmpty(),422);
            $practica=$sesion->grupo==='practicas';
            $tabla=$practica ? 'actas_practicas_instructores' : 'actividades_teoricas_instructores';
            $fk=$practica ? 'acta_practica_id' : 'actividad_teorica_id';
            $retirados=$previos->diff($elegidos);
            if ($retirados->isNotEmpty()) {
                $q=DB::table($tabla)->where($fk,$sesion->id)->whereIn('instructor_id',$retirados)->where('activo',1)->whereNull('deleted_at');
                if ((clone $q)->where(fn($f)=>$f->whereNotNull('intervencion_efectiva')->orWhereNotNull('duracion_intervencion_horas'))->exists())
                    throw ValidationException::withMessages(['docencias'=>'Esta asignación ya tiene una intervención registrada.']);
                $q->update(['activo'=>0,'deleted_at'=>now('UTC')]);
            }
            foreach ($nuevos as $id) DB::table($tabla)->insert([$fk=>$sesion->id,'instructor_id'=>$id,
                'contexto_intervencion'=>'Docencia asignada desde el centro','referencia_condiciones'=>$referencia.' · '.$sesion->nombre]);
        }
    }
}
