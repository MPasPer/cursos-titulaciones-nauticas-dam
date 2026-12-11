<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class AuditoriaLocalController extends Controller
{
    public function __invoke(Request $request)
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);
        $usuario = $request->session()->get('acceso.usuario');
        if (!$usuario) {
            return redirect()->route('acceso.formulario');
        }

        $filas = DB::table('v_auditoria_local_38')
            ->where('usuario_id', $usuario)->orderByDesc('evento_id')
            ->get(['evento_id', 'created_at', 'contexto_actuacion', 'grupo']);
        abort_if($filas->isEmpty(), 403);
        return response()->view('acceso.auditoria-local', [
            'eventos' => $filas->whereNotNull('evento_id'),
        ])->header('Cache-Control', 'private, no-store');
    }
}
