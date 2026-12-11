<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class AgendaCabeceraTest extends TestCase
{
    private const URL='/mi-cuenta/agenda?desde=2026-12-01&hasta=2026-12-31';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:','session.driver'=>'array']);
        DB::purge('sqlite');
        foreach ([
            'v_empresas_usuario_64'=>'usuario_id INTEGER,id INTEGER,codigo TEXT,principal INTEGER,preferencias TEXT',
            'v_agenda_asignada_83'=>'usuario_id INTEGER,empresa_id INTEGER,titulo TEXT,tipo_id INTEGER,inicio TEXT,fin TEXT,hora_inicio TEXT,hora_fin TEXT,todo_el_dia INTEGER',
            'colores_agenda_83'=>'usuario_id INTEGER,tipo_id INTEGER,color TEXT,PRIMARY KEY(usuario_id,tipo_id)',
            'tipos'=>'id INTEGER,padre_id INTEGER,nombre TEXT,codigo TEXT,activo INTEGER,deleted_at TEXT',
            'historial_config_local_64'=>'actor_id INTEGER,destino_id INTEGER,accion TEXT,detalle TEXT'
        ] as $tabla=>$columnas) DB::statement("CREATE TABLE $tabla ($columnas)");
        DB::table('v_empresas_usuario_64')->insert(['usuario_id'=>3,'id'=>8,'codigo'=>'empresa_a','principal'=>1,'preferencias'=>'modificacion']);
        DB::table('tipos')->insert(['id'=>1,'codigo'=>'510001']);
        DB::table('tipos')->insert(['id'=>2,'padre_id'=>1,'nombre'=>'Reunión','codigo'=>'5100010001','activo'=>1]);
    }

    public function test_intervalo_y_asignacion_del_usuario_en_su_empresa(): void
    {
        foreach ([[3,8,'Visible'],[3,9,'Otra empresa'],[4,8,'Otro usuario']] as [$usuario,$empresa,$titulo]) {
            DB::table('v_agenda_asignada_83')->insert(['usuario_id'=>$usuario,'empresa_id'=>$empresa,'titulo'=>$titulo,
                'tipo_id'=>2,'inicio'=>'2026-11-30','fin'=>'2026-12-02']);
        }
        $this->withSession(['acceso.usuario'=>3])->getJson(self::URL)
            ->assertOk()->assertJsonCount(1,'eventos')->assertJsonPath('eventos.0.titulo','Visible');
    }

    public function test_color_personal_aparece_en_la_leyenda(): void
    {
        $this->withSession(['acceso.usuario'=>3])->post('/mi-cuenta/preferencias/calendario',['colores'=>[2=>'#005baa']])->assertRedirect();
        $this->assertDatabaseHas('colores_agenda_83',['usuario_id'=>3,'tipo_id'=>2,'color'=>'#005baa']);
        $this->getJson(self::URL)->assertJsonPath('tipos.0.color','#005baa');
    }

    public function test_lectura_impide_modificar_colores(): void
    {
        DB::table('v_empresas_usuario_64')->update(['preferencias'=>'lectura']);
        $this->withSession(['acceso.usuario'=>3])->post('/mi-cuenta/preferencias/calendario',['colores'=>[2=>'#ff0000']])->assertForbidden();
        $this->assertDatabaseCount('colores_agenda_83',0);
    }
}
