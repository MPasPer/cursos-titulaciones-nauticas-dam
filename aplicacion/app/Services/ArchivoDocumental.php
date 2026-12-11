<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

final class ArchivoDocumental
{
    public function extension(string $mime): string
    {
        return match ($mime) {
            'application/pdf'=>'pdf', 'image/jpeg'=>'jpg', 'image/png'=>'png',
            default=>throw new RuntimeException('Formato documental desconocido.'),
        };
    }

    public function ruta(int $empresa,string $bytes,string $mime): string
    {
        $huella=hash('sha256',$bytes);
        return 'documentos/empresa-'.$empresa.'/'.substr($huella,0,2).'/'.$huella.'.'.$this->extension($mime);
    }

    public function conservar(int $empresa,string $bytes,string $mime): string
    {
        $huella=hash('sha256',$bytes);
        $relativa=$this->ruta($empresa,$bytes,$mime);
        $destino=config('archivo_documental.raiz',storage_path('app/private')).'/'.$relativa;
        File::ensureDirectoryExists(dirname($destino),0700);
        if (is_file($destino) && hash_file('sha256',$destino)===$huella) return $relativa;
        $temp=tempnam(dirname($destino),'doc-');
        if (!$temp) throw new RuntimeException('No se puede crear el archivo temporal.');
        try {
            if (file_put_contents($temp,$bytes)!==strlen($bytes)) throw new RuntimeException('Escritura incompleta.');
            if (!@rename($temp,$destino) && !(is_file($destino) && hash_file('sha256',$destino)===$huella)) {
                throw new RuntimeException('No se pudo conservar la copia documental.');
            }
        } finally {
            if (is_file($temp)) unlink($temp);
        }
        return $relativa;
    }

    public function conservarAnterior(object $fila): void
    {
        $copia=DB::table('v_adjuntos_persona_local_70')->where('id',$fila->id)
            ->where('empresa_id',$fila->empresa_id)->where('persona_id',$fila->persona_id)->first();
        abort_unless($copia,409);
        $this->conservar($fila->empresa_id,$copia->contenido,$copia->tipo_medio);
    }
}
