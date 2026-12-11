<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class BorradoresActaLocalController extends Controller
{
    public function __invoke(Request $request, string $empresa, ?string $acta = null)
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);
        $usuario = $request->session()->get('acceso.usuario');
        if (!$usuario) {
            return redirect()->route('acceso.formulario');
        }
        $permiso = DB::table('v_preparacion_acta_local_39')
            ->where('usuario_id', $usuario)->where('empresa', $empresa);
        abort_unless($permiso->exists(), 403);
        $consulta = DB::table('v_borradores_actas_local_41')
            ->where('usuario_id', $usuario)->where('empresa', $empresa);

        if ($acta === null) {
            $lista = DB::table('v_borradores_resumen_82')->where('usuario_id',$usuario)->where('empresa',$empresa)
                ->orderByDesc('acta_id')->simplePaginate(10);
            return response()->view('actas.borradores-local', compact('empresa', 'lista'))
                ->header('Cache-Control', 'no-store, private');
        }
        $filas = $consulta->where('acta_id', $acta)->orderBy('participacion_id')->get();
        abort_if($filas->isEmpty(), 404);
        $ficha = $filas->first();
        if ($request->isMethod('post')) {
            $url = route('actas.borradores.local', ['empresa'=>$empresa,'acta'=>$acta]);
            $reglas = validator($request->only('titulo_id'), ['titulo_id'=>'required|integer|min:1']);
            if ($reglas->fails()) {
                return redirect($url)->withErrors($reglas);
            }
            try {
                DB::statement('CALL completar_titulo_borrador_48(?,?,?,?)',
                    [$usuario, $empresa, $acta, $reglas->validated()['titulo_id']]);
            } catch (\Illuminate\Database\QueryException $error) {
                $motivo = $error->errorInfo[2] ?? '';
                abort_if($motivo === 'ACTA_NO_ADMITIDA',403);
                if (!in_array($motivo,['TITULO_NO_DISPONIBLE','TITULO_YA_ASIGNADO'],true)) {
                    throw $error;
                }
                return redirect($url)->withErrors(['titulo_id'=>'Revisa el título del borrador y el catálogo disponible.']);
            }
            return redirect($url)->with('titulo_completado',true);
        }
        $titulos = $ficha->titulo === null
            ? DB::table('titulos')->where('activo',1)->whereNull('deleted_at')->orderBy('nombre')->get(['id','nombre'])
            : collect();
        $escritorio = app(\App\Services\EscritorioCursos::class);
        $puedePersonas = $escritorio->admitePersonas($escritorio->perfiles($usuario, $empresa), $empresa);
        return response()->view('actas.borradores-local', [
            'puedePersonas' => $puedePersonas,
            'empresa' => $empresa, 'ficha' => $ficha, 'titulos' => $titulos,
            'centros' => $filas->whereNotNull('participacion_id'),
        ])->header('Cache-Control', 'no-store, private');
    }
}
