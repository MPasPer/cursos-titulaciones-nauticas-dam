<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class AlcanceActasLocalController extends Controller
{
    public function __invoke(Request $request, string $empresa)
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);

        $usuario = $request->session()->get('acceso.usuario');
        if (!$usuario) {
            return redirect()->route('acceso.formulario');
        }

        $cuenta = DB::table('usuarios')
            ->where('id', $usuario)->where('activo', 1)->whereNull('deleted_at')
            ->whereNull('situacion_acceso_id')
            ->where(function ($query) {
                $query->whereNull('bloqueado_hasta')
                    ->orWhere('bloqueado_hasta', '<=', now('UTC')->format('Y-m-d H:i:s.u'));
            });

        $titular = (clone $cuenta)->first(['id', 'username']);
        if (!$titular) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('acceso.formulario');
        }

        $permisos = $cuenta->join('v_prueba_alcance_actas_32 as v', 'v.usuario_id', '=', 'usuarios.id')
            ->where('v.empresa', $empresa)->orderBy('v.permiso')->pluck('v.permiso');

        if ($request->accepts('text/html') && !$request->acceptsAnyContentType() && !$request->wantsJson()) {
            return response()->view('acceso.alcance-actas', [
                'empresa' => $empresa === 'prueba_ambito_a' ? 'Empresa A' : 'Empresa B',
                'usuario' => $titular->username ?? ('#'.$titular->id),
                'operaciones' => $permisos,
                'etiquetas' => [
                    'acta_crear_preparar' => 'Crear y preparar un Acta',
                    'acta_incorporar_alumno' => 'Incorporar un alumno a un Acta',
                    'acta_trasladar_alumno' => 'Trasladar un alumno entre Actas',
                    'alumno_cambiar_titulacion' => 'Cambiar de titulación',
                ],
            ])->header('Cache-Control', 'no-store, private')->header('Vary', 'Accept');
        }

        return response()->json([
            'empresa' => $empresa,
            'permisos_academicos' => $permisos->count(),
            'operaciones' => $permisos,
        ])->header('Cache-Control', 'no-store, private')->header('Vary', 'Accept');
    }
}
