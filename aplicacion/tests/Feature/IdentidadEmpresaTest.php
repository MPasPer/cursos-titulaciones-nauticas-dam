<?php
namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class IdentidadEmpresaTest extends TestCase
{
    public function test_guarda_nombre_con_punto_medio_y_valida_el_logotipo(): void
    {
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        foreach ([
            'v_empresas_usuario_64'=>'usuario_id INTEGER,codigo,principal INTEGER',
            'v_perfiles_escritorio_local_52'=>'usuario_id INTEGER,empresa,perfil',
            'empresas'=>'id INTEGER PRIMARY KEY,codigo,nombre_comercial,razon_social,logotipo,activo INTEGER,deleted_at',
            'usuarios'=>'id INTEGER PRIMARY KEY,username,activo INTEGER,deleted_at',
            'acceso_empresa_local_64'=>'usuario_id INTEGER',
            'historial_config_local_64'=>'actor_id,destino_id,accion,detalle',
        ] as $tabla=>$campos) DB::statement("CREATE TABLE $tabla ($campos)");
        DB::statement("INSERT INTO usuarios VALUES(1,'admin',1,NULL)");
        DB::statement("INSERT INTO empresas VALUES(1,'prueba_ambito_a','Anterior','Empresa A',NULL,1,NULL)");
        DB::statement("INSERT INTO v_empresas_usuario_64 VALUES(1,'prueba_ambito_a',1)");
        DB::statement("INSERT INTO v_perfiles_escritorio_local_52 VALUES(1,'prueba_ambito_a','administrador_sistema')");
        $this->withSession(['acceso.usuario'=>1]);
        $datos=['accion'=>'marca','empresa_id'=>1,'nombre_comercial'=>'Federación Andaluza de Vela · Málaga'];
        $this->post('/administracion/empresas',$datos+['logotipo'=>'ajeno.txt'])->assertSessionHasErrors('logotipo');
        $this->post('/administracion/empresas',$datos+['logotipo'=>'federacion-vela.png'])->assertRedirect('/mi-cuenta');
        $this->assertDatabaseHas('empresas',['id'=>1,'nombre_comercial'=>$datos['nombre_comercial'],'logotipo'=>'federacion-vela.png']);
    }
}
