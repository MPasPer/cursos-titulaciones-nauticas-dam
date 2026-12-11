<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

final class ComprobarEntornoCursos extends Command
{
    protected $signature = 'cursos:comprobar-entorno
        {--base= : Nombre de la base que se espera alcanzar}
        {--puerto= : Puerto que se espera alcanzar}
        {--tipos-minimos=94 : Recuento mínimo de tipos esperado en este arranque}';

    protected $description = 'Comprueba por consola la conexión MySQL y el recuento de tipos, sin modificar datos.';

    public function handle(): int
    {
        $minimo = filter_var($this->option('tipos-minimos'), FILTER_VALIDATE_INT);
        $puerto = $this->option('puerto');
        if ($minimo === false || $minimo < 0 || ($puerto !== null &&
            (filter_var($puerto, FILTER_VALIDATE_INT) === false || (int) $puerto < 1 || (int) $puerto > 65535))) {
            $this->error('Indica un recuento no negativo y un puerto válido.');
            return self::INVALID;
        }

        try {
            $conexion = DB::connection();
            if ($conexion->getDriverName() !== 'mysql') {
                $this->error('La conexión predeterminada debe utilizar MySQL. Revisa DB_CONNECTION.');
                return self::FAILURE;
            }
            $destino = $conexion->selectOne('SELECT DATABASE() AS nombre_base, @@port AS puerto');
            if (!$destino || !$destino->nombre_base) {
                $this->error('La conexión no tiene una base de datos seleccionada.');
                return self::FAILURE;
            }
            if (($this->option('base') !== null && $destino->nombre_base !== $this->option('base')) ||
                ($puerto !== null && (int) $destino->puerto !== (int) $puerto)) {
                $this->error('El destino no coincide con la base o el puerto esperados. No se ha consultado el catálogo.');
                return self::FAILURE;
            }
            $cantidad = $conexion->table('tipos')->count();
            $this->table(['Comprobación', 'Resultado'], [
                ['Base de datos', $destino->nombre_base],
                ['Puerto', (string) $destino->puerto],
                ['Tipos presentes', (string) $cantidad],
            ]);
            if ($cantidad < $minimo) {
                $this->error('El catálogo tiene menos registros de los esperados. Revisa la carga.');
                return self::FAILURE;
            }
            $this->info('Conexión y lectura comprobadas. No se han modificado datos.');
            $this->line('El recuento no valida el contenido ni la procedencia de los tipos; para ello utiliza el script 04.');
            return self::SUCCESS;
        } catch (Throwable) {
            // No mostrar excepciones SQL ni configuración que puedan contener secretos.
            $this->error('No se pudo completar la comprobación. Revisa el servicio, el destino, las credenciales y el permiso SELECT sobre tipos.');
            return self::FAILURE;
        }
    }
}
