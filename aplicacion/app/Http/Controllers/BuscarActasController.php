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
        $campos=['codigo'=>'Código interno','nombre'=>'Nombre del Acta','referencia'=>'Referencia','ejercicio_referencia'=>'Ejercicio','estado'=>'Estado'];
        $d=$request->validate(['buscar'=>'nullable|string|max:100','buscar_en'=>['nullable',\Illuminate\Validation\Rule::in(['todos',...array_keys($campos)])],'campo'=>'nullable|in:codigo,nombre,referencia,ejercicio_referencia,estado','orden'=>'nullable|in:asc,desc','estado'=>'nullable|string|max:100']);
        $q=DB::table('v_directorio_actas_88 as a')->where('a.usuario_id',$actor)->where('a.empresa',$empresa);
        $estados=DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('g.codigo','200000')
            ->where('t.activo',1)->whereNull('t.deleted_at')->orderBy('t.orden')->orderBy('t.codigo')
            ->get(['t.codigo as estado_codigo','t.nombre as estado']);
        $estados=$estados->concat((clone $q)->select('estado_codigo','estado')->distinct()->orderBy('estado')->get())->unique('estado_codigo')->values();
        $estadoSeleccionado=$request->has('estado') ? ($d['estado'] ?? 'todos') : '2000000002';
        if ($estadoSeleccionado !== 'todos') $q->where('a.estado_codigo',$estadoSeleccionado);
        $buscarEn=$d['buscar_en'] ?? 'todos';
        $columnas=$buscarEn==='todos' ? array_keys($campos) : [$buscarEn];
        foreach (preg_split('/\s+/u',trim($d['buscar'] ?? ''),-1,PREG_SPLIT_NO_EMPTY) as $palabra) {
            $like='%'.strtr($palabra,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $q->where(function ($fila) use ($like,$columnas) {
                foreach ($columnas as $campo) {
                    $fila->orWhereRaw("a.$campo LIKE ? ESCAPE '!'",[$like]);
                }
            });
        }
        $actas=$q->select('a.codigo','a.acta_id','a.nombre','a.referencia','a.ejercicio_referencia','a.estado_codigo','a.estado')
            ->orderBy('a.'.($d['campo'] ?? 'codigo'),$d['orden'] ?? 'asc')->orderBy('a.acta_id')->simplePaginate(15)->withQueryString()->appends(['estado'=>$estadoSeleccionado]);
        return response()->view('actas.buscar-codigo',compact('actas','empresa','estados','estadoSeleccionado','campos','buscarEn'))->header('Cache-Control','private, no-store');
    }
}
