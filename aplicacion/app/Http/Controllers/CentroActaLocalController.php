<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class CentroActaLocalController extends Controller
{
    public function __invoke(Request $request, string $empresa, string $acta)
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);
        $uid = $request->session()->get('acceso.usuario');
        if (!$uid) {
            return redirect()->route('acceso.formulario');
        }
        abort_unless(DB::table('v_preparacion_acta_local_39')->where('usuario_id',$uid)->where('empresa',$empresa)->exists(),403);
        $ficha = DB::table('v_borradores_actas_local_41')->where('usuario_id',$uid)->where('empresa',$empresa)
            ->where('acta_id',$acta)->first(['nombre','referencia']);
        abort_if(!$ficha,404);
        $ruta = ['empresa'=>$empresa, 'acta'=>$acta];
        if ($request->isMethod('post')) {
            $datos = $request->validate([
                'centro_id'=>'required|integer|min:1', 'funcion_id'=>'required|integer|min:1',
                'contexto'=>'required|string|max:500', 'condiciones'=>'nullable|string|max:500',
                'fuente'=>'nullable|string|max:500', 'fundamento'=>'nullable|string|max:500',
            ]);
            try {
                DB::statement('CALL vincular_centro_acta_local_47(?,?,?,?,?,?,?,?,?)', [
                    $uid,$empresa,$acta,$datos['centro_id'],$datos['funcion_id'],$datos['contexto'],
                    $datos['condiciones'] ?? null,$datos['fuente'] ?? null,$datos['fundamento'] ?? null,
                ]);
            } catch (QueryException $error) {
                $mensajes = [
                    'FALTA_NOMBRE_DECLARANTE'=>'La cuenta necesita un nombre de usuario para registrar la declaración.',
                    'PARTICIPACION_INVALIDA'=>'Revisa el centro, la función y los datos de la participación.',
                    'PARTICIPACION_REPETIDA'=>'Ya existe esa participación o un centro principal para esta Acta.',
                    'FALTA_PRINCIPAL'=>'Registra primero el centro principal de esta Acta.',
                ];
                $codigo = $error->errorInfo[2] ?? '';
                abort_if($codigo === 'ACTA_NO_ADMITIDA',403);
                if (!isset($mensajes[$codigo])) {
                    throw $error;
                }
                return redirect()->route('actas.centros.local',$ruta)->withErrors(['participacion'=>$mensajes[$codigo]])->withInput();
            }
            return redirect()->route('actas.borradores.local',$ruta)->with('centro_registrado',true);
        }
        $centros = DB::table('v_centros_empresa_local_42')->where('empresa',$empresa)->orderBy('nombre')->pluck('nombre','id');
        $funciones = DB::table('v_funciones_disponibles_local_43')
            ->where('usuario_id', $uid)->where('empresa', $empresa)->where('acta_id', $acta)
            ->orderBy('orden')->orderBy('id')->get(['centro_id','id','codigo','nombre','orden']);
        return response()->view('actas.centro-local',compact('ruta','ficha','centros','funciones'))->header('Cache-Control','no-store, private');
    }
}
