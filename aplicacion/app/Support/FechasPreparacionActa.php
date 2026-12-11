<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class FechasPreparacionActa
{
    public static function opciones()
    {
        return DB::table('v_fechas_planificables_acta')->orderBy('orden')->orderBy('id')->get();
    }

    public static function guardar(int $acta,array $valores,array $hitos=[],?string $descripcionInicio=null): void
    {
        $opciones = self::opciones()->keyBy('id');
        foreach ($valores as $tipo => $valor) {
            if ($valor === null) continue;
            $hitos[]=['tipo'=>$tipo,'fecha'=>$valor,'descripcion'=>($opciones->get($tipo)->codigo ?? null)==='2220000001' ? $descripcionInicio : null];
        }
        $inicioRegistrado=false;
        foreach ($hitos as $hito) {
            $tipo=$hito['tipo'];
            $valor=$hito['fecha'] ?? null;
            if (!$opciones->has($tipo)) {
                throw ValidationException::withMessages(['fechas'=>'Revisa el tipo de la fecha indicada.']);
            }
            if (blank($valor)) {
                if (in_array($opciones[$tipo]->codigo,['2220000001','2220000002'],true)) {
                    throw ValidationException::withMessages(['fechas'=>'Indica la fecha de inicio o fin seleccionada, o quita la fila para dejarla pendiente.']);
                }
                if (filled($hito['descripcion'] ?? null)) {
                    throw ValidationException::withMessages(['fechas'=>'Indica una fecha para conservar su descripción.']);
                }
                continue;
            }
            if (($opciones[$tipo]->codigo ?? null)==='2220000001') {
                if ($inicioRegistrado) throw ValidationException::withMessages(['fechas'=>'Indica una sola fecha de inicio.']);
                $inicioRegistrado=true;
            }
            [$anio,$mes,$dia] = array_map('intval',explode('-',$valor));
            DB::table('fechas')->insert(['entidad_type'=>'acta','entidad_id'=>$acta,
                'tipo_fecha_id'=>$tipo,'anio'=>$anio,'mes'=>$mes,'dia'=>$dia,'origen_oficial'=>0,
                'referencia_contexto'=>'Planificación inicial'] + (filled($hito['descripcion'] ?? null) ? ['descripcion'=>$hito['descripcion']] : []));
        }
        if (filled($descripcionInicio) && !$inicioRegistrado) {
            throw ValidationException::withMessages(['fechas'=>'Indica la fecha de inicio para guardar su descripción.']);
        }
    }
}
