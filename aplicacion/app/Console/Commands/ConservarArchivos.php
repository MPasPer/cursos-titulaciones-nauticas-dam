<?php

namespace App\Console\Commands;

use App\Services\ArchivoDocumental;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ConservarArchivos extends Command
{
    protected $signature='cursos:conservar-documentos';
    protected $description='Genera o comprueba las copias privadas del archivo documental y de las evidencias del bloque 70';

    public function handle(ArchivoDocumental $archivo): int
    {
        $total=0;
        foreach (DB::table('v_adjuntos_persona_local_70')->lazyById(10) as $fila) {
            $archivo->conservar($fila->empresa_id,$fila->contenido,$fila->tipo_medio);
            $total++;
        }
        foreach (DB::table('v_archivo_documental_71')->select('documento_id','empresa_id','contenido','tipo_medio','huella','ruta_relativa')->distinct()->lazyById(10,'documento_id') as $fila) {
            if (hash('sha256',$fila->contenido)!==$fila->huella || $archivo->conservar($fila->empresa_id,$fila->contenido,$fila->tipo_medio)!==$fila->ruta_relativa) {
                $this->error('Revisa el documento '.$fila->documento_id);
                return self::FAILURE;
            }
            $total++;
        }
        $this->info("Copias comprobadas: $total");
        return self::SUCCESS;
    }
}
