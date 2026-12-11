<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class BorradoresActaLocalTest extends TestCase
{
    private const A = '/empresas/prueba_ambito_a/actas/borradores';
    private const B = '/empresas/prueba_ambito_b/actas/borradores';
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        self::assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement("CREATE TABLE v_preparacion_acta_local_39(usuario_id,empresa)");
        DB::statement("CREATE TABLE v_perfiles_escritorio_local_52(usuario_id,empresa,perfil)");
        DB::statement("INSERT INTO v_perfiles_escritorio_local_52 VALUES (2,'prueba_ambito_a','gestor')");
        DB::statement("CREATE TABLE empresas(id,codigo,razon_social,activo,deleted_at)");
        DB::statement("CREATE TABLE actas(id INTEGER PRIMARY KEY,empresa_id,titulo_id,estado_acta_id,referencia,ejercicio_referencia,nombre,motivo_iniciativa,decision_realizacion,preparacion_consolidada,activo,deleted_at)");
        DB::statement("CREATE TABLE tipos(id,codigo,padre_id,nombre)");
        DB::statement("CREATE TABLE titulos(id,nombre,activo,deleted_at)");
        DB::statement("CREATE TABLE centros_acta(id,acta_id,centro_id,funcion_id,activo,deleted_at)");
        DB::statement("CREATE TABLE centros(id,nombre)");
        DB::statement("INSERT INTO v_preparacion_acta_local_39 VALUES (2,'prueba_ambito_a')");
        DB::statement("INSERT INTO empresas VALUES (9,'prueba_ambito_a','Empresa A',1,NULL),(10,'prueba_ambito_b','Empresa B',1,NULL)");
        DB::statement("INSERT INTO actas VALUES (3,9,1,2,'R-A',2026,'Acta de ensayo','Motivo',NULL,0,1,NULL),(4,10,1,2,'R-B',2026,'Otra Acta','Otro motivo',NULL,0,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (1,'200000',NULL,'Estados'),(2,'2000000001',1,'Borrador'),(5,'funcion',NULL,'Organización')");
        DB::statement("INSERT INTO titulos VALUES (1,'Título de ensayo',1,NULL)");
        DB::statement(<<<'SQL'
CREATE VIEW v_borradores_actas_local_41 AS
SELECT permiso.usuario_id, e.codigo AS empresa, e.razon_social AS empresa_nombre,
 a.id AS acta_id, a.referencia, a.ejercicio_referencia, a.nombre, a.motivo_iniciativa,
 t.nombre AS titulo, estado.nombre AS estado, a.decision_realizacion,
 ca.id AS participacion_id, c.nombre AS centro, funcion.nombre AS funcion
FROM v_preparacion_acta_local_39 permiso
JOIN empresas e ON e.codigo=permiso.empresa AND e.activo=1 AND e.deleted_at IS NULL
JOIN actas a ON a.empresa_id=e.id AND a.activo=1 AND a.deleted_at IS NULL AND a.preparacion_consolidada=0
JOIN tipos estado ON estado.id=a.estado_acta_id AND estado.codigo='2000000001'
JOIN tipos grupo ON grupo.id=estado.padre_id AND grupo.codigo='200000'
LEFT JOIN titulos t ON t.id=a.titulo_id
LEFT JOIN centros_acta ca ON ca.acta_id=a.id AND ca.activo=1 AND ca.deleted_at IS NULL
LEFT JOIN centros c ON c.id=ca.centro_id
LEFT JOIN tipos funcion ON funcion.id=ca.funcion_id
SQL);
        DB::statement("CREATE VIEW v_borradores_resumen_82 AS SELECT DISTINCT usuario_id,empresa,acta_id,'COD-A' codigo,titulo,nombre,NULL fecha_inicio,0 alumnos,NULL centro FROM v_borradores_actas_local_41");
    }

    public function test_visitante_y_cuenta_basica(): void
    {
        $this->get(self::A.'/3')->assertRedirect(route('acceso.formulario'));
        $this->withSession(['acceso.usuario'=>1])->get(self::A.'/3')->assertForbidden();
    }

    public function test_recupera_un_acta_sin_titulo_y_ofrece_completarla(): void
    {
        DB::table('actas')->where('id',3)->update(['titulo_id'=>null]);
        $this->withSession(['acceso.usuario'=>2])->get(self::A)->assertOk()->assertSeeText('COD-A');
        $this->get(self::A.'/3')->assertOk()->assertSeeText('Pendiente de identificar')
            ->assertSeeText('Asignar título al borrador')->assertSeeText('Título de ensayo');
    }

    public function test_asignar_titulo_exige_sesion_permiso_y_valor(): void
    {
        $this->post(self::A.'/3/titulo')->assertRedirect(route('acceso.formulario'));
        $this->withSession(['acceso.usuario'=>1])->post(self::A.'/3/titulo')->assertForbidden();
        $this->withSession(['acceso.usuario'=>2])->post(self::A.'/3/titulo')->assertSessionHasErrors('titulo_id');
    }

    public function test_listado_y_ficha_sin_centros(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::A)->assertOk()->assertSeeText('COD-A')->assertDontSeeText('Otra Acta');
        $this->get(self::A.'/3')->assertOk()->assertSeeText('Título de ensayo')->assertSeeText('Sin centros vinculados');
    }

    public function test_comprueba_empresa_y_pertenencia_del_acta(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::B.'/3')->assertForbidden();
        $this->get(self::A.'/4')->assertNotFound();
    }

    public function test_centros_vinculados_y_preparacion_consolidada(): void
    {
        DB::statement("INSERT INTO centros VALUES (8,'Centro de ensayo')");
        DB::statement("INSERT INTO centros_acta VALUES (1,3,8,5,1,NULL)");
        $this->withSession(['acceso.usuario'=>2])->get(self::A.'/3')->assertOk()
            ->assertSeeText('Centro de ensayo')->assertSeeText('Organización');
        DB::statement('UPDATE actas SET preparacion_consolidada=1 WHERE id=3');
        $this->get(self::A.'/3')->assertNotFound();
    }
}
