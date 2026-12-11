<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class PlantillaActaLocal
{
    public static function consulta(string $empresa)
    {
        return DB::table('v_plantillas_acta_local_51')->where('empresa', $empresa);
    }

    public static function huella(object $p): string
    {
        return hash('sha256', json_encode([
            (string) $p->id, $p->nombre, (string) $p->titulo_id, $p->titulo,
            $p->contexto_reutilizacion, $p->condiciones_materializacion, $p->referencia_fuente,
        ], JSON_THROW_ON_ERROR));
    }
}
