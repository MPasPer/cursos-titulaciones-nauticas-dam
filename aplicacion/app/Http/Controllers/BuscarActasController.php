<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class BuscarActasController extends Controller
{
    public function __invoke(Request $request,string $empresa)
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver')==='file',503);
        $actor=$request->session()->get('acceso.usuario');
        if (!$actor) return redirect()->route('acceso.formulario');
        abort_unless(DB::table('v_preparacion_acta_local_39')->where('usuario_id',$actor)->where('empresa',$empresa)->exists(),403);
        $d=$request->validate(['buscar'=>'nullable|string|max:100','campo'=>'nullable|in:codigo,nombre,referencia,ejercicio_referencia,estado','orden'=>'nullable|in:asc,desc','estado'=>'nullable|string|max:100']);
        $q=DB::table('v_directorio_actas_88 as a')->where('a.usuario_id',$actor)->where('a.empresa',$empresa);
        $estados=(clone $q)->select('estado_codigo','estado')->distinct()->orderBy('estado')->get();
        if (filled($d['estado'] ?? null)) $q->where('a.estado_codigo',$d['estado']);
        if (filled($d['buscar'] ?? null)) {
            $like='%'.strtr($d['buscar'],['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $q->whereRaw("a.codigo LIKE ? ESCAPE '!'",[$like]);
        }
        $actas=$q->select('a.codigo','a.acta_id','a.nombre','a.referencia','a.ejercicio_referencia','a.estado_codigo','a.estado')
            ->orderBy('a.'.($d['campo'] ?? 'codigo'),$d['orden'] ?? 'asc')->orderBy('a.acta_id')->simplePaginate(15)->withQueryString();
        return response()->view('actas.buscar-codigo',compact('actas','empresa','estados'))->header('Cache-Control','private, no-store');
    }
}
