<?php

namespace Tests\Feature;

use Tests\TestCase;

final class RecorridoActaTest extends TestCase
{
    public function test_menu_de_grupos_desde_la_ficha_y_sus_pantallas_auxiliares(): void
    {
        $ruta=['empresa'=>'prueba_ambito_a','acta'=>19];
        foreach (['ficha','alumnado','fechas'] as $actual) {
            $vista=$this->view('actas.recorrido-acta',['contexto'=>$ruta,'actual'=>$actual,'activa'=>$actual==='alumnado']);
            foreach (['identificacion','fechas','centros','practicas','teoria','alumnos','documentos','instructores','buques','desplazamientos'] as $grupo) {
                $vista->assertSee(route('actas.fechas',$ruta).'#grupo-'.$grupo);
            }
        }
    }
}
