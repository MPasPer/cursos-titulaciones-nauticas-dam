<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Mockery;
use RuntimeException;
use Tests\TestCase;

final class ComprobarEntornoCursosTest extends TestCase
{
    public function test_un_destino_incorrecto_no_consulta_el_catalogo(): void
    {
        $conexion = Mockery::mock(Connection::class);
        $conexion->shouldReceive('getDriverName')->andReturn('mysql');
        $conexion->shouldReceive('selectOne')->once()->andReturn((object) ['nombre_base' => 'otra_base', 'puerto' => 3316]);
        $conexion->shouldNotReceive('table');
        DB::shouldReceive('connection')->once()->andReturn($conexion);
        $this->artisan('cursos:comprobar-entorno', ['--base' => 'cursos_nauticos_pruebas'])->assertFailed();
    }

    public function test_un_fallo_de_conexion_no_muestra_el_mensaje_tecnico(): void
    {
        DB::shouldReceive('connection')->once()->andThrow(new RuntimeException('secreto-no-publicable'));
        $this->artisan('cursos:comprobar-entorno')->doesntExpectOutputToContain('secreto-no-publicable')->assertFailed();
    }

    public function test_un_catalogo_con_ampliaciones_no_se_rechaza_por_superar_94(): void
    {
        $conexion = Mockery::mock(Connection::class);
        $conexion->shouldReceive('getDriverName')->andReturn('mysql');
        $conexion->shouldReceive('selectOne')->once()->andReturn((object) ['nombre_base' => 'cursos_nauticos_pruebas', 'puerto' => 3316]);
        $consulta = Mockery::mock(Builder::class);
        $consulta->shouldReceive('count')->once()->andReturn(95);
        $conexion->shouldReceive('table')->with('tipos')->once()->andReturn($consulta);
        DB::shouldReceive('connection')->once()->andReturn($conexion);
        $this->artisan('cursos:comprobar-entorno', ['--base' => 'cursos_nauticos_pruebas', '--puerto' => '3316'])->assertSuccessful();
    }
}
