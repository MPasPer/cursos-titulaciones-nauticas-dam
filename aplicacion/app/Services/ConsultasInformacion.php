<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

final class ConsultasInformacion
{
    public static function enEmpresa(string $empresa): Builder
    {
        return DB::table('v_fichas_persona_local_53 as f')
            ->join('seguimiento_consultas_local_57 as c','c.solicitud_id','=','f.id')
            ->leftJoin('vinculos_consultas_local_73 as v','v.consulta_id','=','f.id')
            ->join('v_fichas_persona_local_53 as titular',function ($join) {
                $join->on('titular.id','=',DB::raw('COALESCE(v.ficha_id,f.id)'))->on('titular.empresa','=','f.empresa');
            })->where('f.empresa',$empresa)->select('f.*','c.estado as estado_consulta','c.resultado','c.resuelta_at',
                'titular.nombre as titular_nombre','titular.primer_apellido as titular_primero','titular.segundo_apellido as titular_segundo');
    }
}
