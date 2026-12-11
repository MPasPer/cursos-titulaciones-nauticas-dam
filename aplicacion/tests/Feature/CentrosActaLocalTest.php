<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class CentrosActaLocalTest extends TestCase
{
    private const URL = '/empresas/prueba_ambito_a/actas/borradores/3/centros';
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        self::assertSame(':memory:', DB::connection()->getDatabaseName());
        foreach ([
            'v_preparacion_acta_local_39'=>'usuario_id INTEGER,empresa TEXT',
            'v_borradores_actas_local_41'=>'usuario_id INTEGER,empresa TEXT,acta_id INTEGER,nombre TEXT,referencia TEXT',
            'v_centros_empresa_local_42'=>'id INTEGER,nombre TEXT,empresa TEXT',
            'v_funciones_disponibles_local_43'=>'usuario_id INTEGER,empresa TEXT,acta_id INTEGER,centro_id INTEGER,id INTEGER,nombre TEXT,codigo TEXT,orden INTEGER',
        ] as $tabla=>$cols) {
            DB::statement("CREATE TABLE $tabla ($cols)");
        }
        DB::statement("INSERT INTO v_preparacion_acta_local_39 VALUES (2,'prueba_ambito_a')");
        DB::statement("INSERT INTO v_borradores_actas_local_41 VALUES (2,'prueba_ambito_a',3,'Acta ensayo','R-3')");
        DB::statement("INSERT INTO v_centros_empresa_local_42 VALUES (8,'Centro A1','prueba_ambito_a'),(9,'Centro B1','prueba_ambito_b')");
        DB::statement("INSERT INTO v_funciones_disponibles_local_43 VALUES (2,'prueba_ambito_a',3,8,1,'Principal','2115100007',10)");
    }

    public function test_visitante_y_basico_no_abren_el_formulario(): void
    {
        $this->get(self::URL)->assertRedirect(route('acceso.formulario'));
        $this->withSession(['acceso.usuario'=>1])->get(self::URL)->assertForbidden();
    }
    public function test_selector_presenta_solo_los_centros_de_a(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()
            ->assertSeeText('Centro A1')->assertSeeText('Principal')->assertDontSeeText('Centro B1');
    }
    public function test_las_opciones_se_limitan_al_usuario_empresa_y_acta(): void
    {
        foreach ([[3,'prueba_ambito_a',3], [2,'prueba_ambito_b',3], [2,'prueba_ambito_a',4]] as [$uid,$empresa,$acta]) {
            DB::table('v_funciones_disponibles_local_43')->insert([
                'usuario_id'=>$uid, 'empresa'=>$empresa, 'acta_id'=>$acta, 'centro_id'=>8,
                'id'=>2, 'nombre'=>'Fuera de ámbito', 'codigo'=>'2115100002', 'orden'=>20,
            ]);
        }
        $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()
            ->assertSeeText('Principal')->assertDontSeeText('Fuera de ámbito');
    }

    public function test_las_opciones_muestran_el_nombre_sin_el_codigo_interno(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()
            ->assertSeeText('Principal')->assertDontSeeText('2115100007')
            ->assertSee('size="6"', false);
    }

    public function test_el_grupo_funcion_se_entrega_bloqueado_y_centro_disponible(): void
    {
        $html = $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()->getContent();
        $dom = new \DOMDocument();
        $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($dom);
        self::assertSame(1, $xpath->query('//fieldset[@data-campo="centro_id" and not(@disabled)]')->length);
        $grupo = '//fieldset[@data-campo="funcion_id" and @data-depende="centro_id" and @disabled]';
        foreach (['input[@data-buscar]', 'select[@data-ordenar]', 'select[@name="funcion_id"]'] as $control) {
            self::assertSame(1, $xpath->query($grupo.'//'.$control)->length);
        }
    }

    public function test_el_formulario_pide_solo_el_texto_de_participacion(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()
            ->assertSee('name="contexto"', false)->assertDontSee('name="condiciones"', false)
            ->assertDontSee('name="fuente"', false)->assertDontSee('name="fundamento"', false);
    }

    public function test_guarda_con_centro_funcion_y_participacion(): void
    {
        $conexion = DB::connection();
        DB::shouldReceive('table')->andReturnUsing(fn($tabla) => $conexion->table($tabla));
        DB::shouldReceive('statement')->once()
            ->with('CALL vincular_centro_acta_local_47(?,?,?,?,?,?,?,?,?)',
                [2,'prueba_ambito_a','3',8,1,'Coordinar el curso',null,null,null])->andReturn(true);
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,[
            'centro_id'=>8,'funcion_id'=>1,'contexto'=>'Coordinar el curso',
        ])->assertRedirect()->assertSessionHas('centro_registrado', true);
    }

    public function test_la_vinculacion_permite_volver_al_acta_y_a_mi_cuenta(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()
            ->assertSeeText('Atrás')->assertSeeText('Volver a Mi cuenta')
            ->assertSee(route('acceso.panel'))->assertSeeText('Volver al Acta');
    }

    public function test_empresa_y_acta_se_comprueban_antes_de_escribir(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post(str_replace('ambito_a','ambito_b',self::URL))->assertForbidden();
        $this->post(str_replace('/3/','/4/',self::URL))->assertNotFound();
    }
    public function test_campos_obligatorios_se_validan_en_conjunto(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,[])
            ->assertSessionHasErrors(['centro_id','funcion_id','contexto'])
            ->assertSessionDoesntHaveErrors(['condiciones','fuente','fundamento']);
    }
}
