<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class PreparacionActa
{
    public static function equipo($acta): array
    {
        return [
            'docentes'=>DB::table('v_equipo_acta_local_60')->where('acta_id',$acta)->orderBy('asignacion')->get(),
            'alumnado'=>DB::table('v_alumnado_acta_local_60')->where('acta_id',$acta)->orderBy('nombre')->orderBy('id')->get(),
        ];
    }

    public static function controles($ficha, array $equipo): array
    {
        return [
            'Título vigente'=>filled($ficha->titulo ?? $ficha->titulo_codigo ?? null),
            'Lugar de teoría: un centro principal disponible'=>(int)$ficha->principales === 1,
            'Docencia: un instructor principal disponible'=>$equipo['docentes']->count() === 1 && filled($equipo['docentes']->first()->instructor),
        ];
    }
}
