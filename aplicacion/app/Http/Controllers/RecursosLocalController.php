<?php

namespace App\Http\Controllers;

use App\Services\EscritorioCursos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class RecursosLocalController extends Controller
{
    public function __invoke(Request $request, string $empresa, string $clase, ?string $id = null)
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file',503);
        $usuario = $request->session()->get('acceso.usuario');
        if (!$usuario) return redirect()->route('acceso.formulario');
        $escritorio = app(EscritorioCursos::class);
        abort_unless($escritorio->admiteRecursos($escritorio->perfiles($usuario,$empresa),$empresa),403);
        $centro = $clase === 'centros';
        $vista = $centro ? 'v_recursos_centro_local_63' : 'v_recursos_buque_local_63';
        $consulta = DB::table($vista)->where('empresa',$empresa);
        $ruta = compact('empresa','clase');
        $campos = ['nombre'=>'Nombre'] + ($centro ? ['nombre_comercial'=>'Nombre comercial'] :
            ['matricula'=>'Matrícula','modelo'=>'Modelo','fabricante'=>'Fabricante']) + ['descripcion'=>'Descripción','observaciones'=>'Observaciones'];
        if (!$id) {
            abort_unless($request->isMethod('get'),405);
            $lista = $consulta->orderBy('nombre')->orderBy('id')->simplePaginate(25);
            return response()->view('recursos.catalogo',compact('ruta','lista','clase'))->header('Cache-Control','private, no-store');
        }
        $consulta->where('id',$id);
        return DB::transaction(function () use ($request,$consulta,$campos,$id,$clase,$empresa,$usuario,$ruta) {
            $fila = DB::table($clase)->where('id',$id);
            if ($request->isMethod('post')) {
                abort_unless((clone $fila)->whereIn('id',(clone $consulta)->select('id'))->lockForUpdate()->first(['id']),404);
            }
            $ficha = $consulta->first();
            abort_unless($ficha,404);
            $sello = hash('sha256',json_encode($ficha,JSON_THROW_ON_ERROR));
            if ($request->isMethod('get')) {
                return response()->view('recursos.catalogo',compact('ruta','ficha','campos','clase','sello'))->header('Cache-Control','private, no-store');
            }
            $reglas = ['nombre'=>'required|string|max:255','sello'=>'required|string|size:64'];
            foreach ($campos as $campo=>$etiqueta) {
                if ($campo !== 'nombre') $reglas[$campo] = 'sometimes|nullable|string|max:'.match ($campo) {
                    'matricula'=>'100','descripcion','observaciones'=>'6000',default=>'255'
                };
            }
            $datos = $request->validate($reglas);
            abort_unless(hash_equals($sello,$datos['sello']),409,'La ficha ha cambiado. Ábrela de nuevo.');
            unset($datos['sello']);
            $fila->update($datos);
            $tipos = [];
            foreach (['accion_auditoria_id'=>'0110000002','origen_auditoria_id'=>'0113000001','resultado_auditoria_id'=>'0118000001'] as $campo=>$codigo) {
                $valor=DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('t.codigo',$codigo)
                    ->where('g.codigo',substr($codigo,0,6))->where('t.activo',1)->where('g.activo',1)
                    ->whereNull('t.deleted_at')->whereNull('g.deleted_at')->value('t.id');
                abort_unless($valor,409,'Revisa el catálogo de auditoría.');
                $tipos[$campo]=$valor;
            }
            $actor=DB::table('usuarios')->where('id',$usuario)->value('username');
            DB::table('auditorias')->insert($tipos + ['actor_id'=>$usuario,'referencia_actor'=>$actor,
                'referencia_elemento'=>$clase.':'.$id,'contexto_actuacion'=>'editar_'.$clase,'referencia_origen'=>'recursos.web.local',
                'referencia_fuente'=>$actor.' · '.$ficha->nombre,'referencia_correlacion'=>(string)Str::uuid(),
                'referencia_condiciones'=>$empresa,'fundamento_registro'=>'Modificación de ficha de recurso','created_at'=>now('UTC')]);
            return redirect()->route('recursos.ficha',$ruta+['id'=>$id])->with('estado','Cambios guardados.');
        },3);
    }
}
