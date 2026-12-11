<?php

namespace App\Http\Controllers;

use App\Support\PreparacionActa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class DecisionActaLocalController extends Controller
{
    private function cuenta(Request $request)
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);
        return $request->session()->get('acceso.usuario');
    }

    public function abiertas(Request $request, string $empresa)
    {
        if (!$actor = $this->cuenta($request)) return redirect()->route('acceso.formulario');
        abort_unless(DB::table('v_preparacion_acta_local_39')->where('usuario_id', $actor)->where('empresa', $empresa)->exists(), 403);
        $lista = DB::table('v_decision_acta_local_59')->where('empresa', $empresa)->where('usuario_id', $actor)
            ->where('estado_codigo', '2000000002')->where('preparacion_consolidada', 1)
            ->orderByDesc('ejercicio_referencia')->orderBy('referencia')->paginate(20);
        return response()->view('actas.abiertas-local', compact('lista', 'empresa'))->header('Cache-Control', 'private, no-store');
    }

    public function __invoke(Request $request, string $empresa, string $acta)
    {
        if (!$actor = $this->cuenta($request)) return redirect()->route('acceso.formulario');

        return DB::transaction(function () use ($request, $actor, $empresa, $acta) {
            $ruta = compact('empresa', 'acta');
            $consulta = DB::table('v_decision_acta_local_59')->where('usuario_id', $actor)
                ->where('empresa', $empresa)->where('acta_id', $acta);
            $fila = DB::table('actas')->where('id', $acta);
            if ($request->isMethod('post')) {
                // Acquire the parent lock before the first consistent read in this transaction.
                abort_unless((clone $fila)->whereIn('id', (clone $consulta)->select('acta_id'))
                    ->lockForUpdate()->first(['id']), 404);
            }
            $ficha = $consulta->first();
            abort_unless($ficha, 404);
            $ficha->codigo=(clone $fila)->value('codigo');
            $plan = DB::table('revisiones_plan_acta_local_58')->where('acta_id', $acta)->orderByDesc('revision')->first();
            $ultimaDecision = DB::table('decisiones_preparacion_local_59')->where('acta_id', $acta)->max('id');
            $equipo = PreparacionActa::equipo($acta);
            $contexto = ['equipo'=>$equipo,'perfil'=>'apertura-ficha-103','ficha'=>$ficha,'plan'=>$plan,'decision_anterior'=>$ultimaDecision];
            $json = json_encode($contexto, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $sello = hash('sha256', $json);
            $controles = PreparacionActa::controles($ficha,$equipo);
            $abierta = $ficha->estado_codigo === '2000000002';
            if ($request->isMethod('get')) {
                return response()->view('actas.decision-local', compact('ficha','plan','sello','controles','equipo','abierta','ruta'))
                    ->header('Cache-Control', 'private, no-store');
            }
            $datos = $request->validate(['sello'=>'required|string|size:64','decision'=>'required|in:realizar,no_realizar',
                'fundamento'=>'required|string|max:3000','impedimentos'=>'nullable|in:revisados']);
            abort_if($abierta || $ficha->preparacion_consolidada || !hash_equals($sello,$datos['sello']), 409,
                'El Acta ha cambiado. Abre de nuevo la revisión.');
            $realizar = $datos['decision'] === 'realizar';
            if ($realizar && (in_array(false,$controles,true) || empty($datos['impedimentos']))) {
                return back()->withErrors(['decision'=>'Completa los controles y confirma la revisión de impedimentos.'])->withInput();
            }
            $cambios = ['decision_realizacion'=>$realizar,'fundamento_decision'=>$datos['fundamento']];
            if ($realizar) {
                $cambios += ['estado_acta_id'=>$this->tipo('2000000002'),'preparacion_consolidada'=>1];
            }
            $fila->update($cambios);
            DB::table('decisiones_preparacion_local_59')->insert(['acta_id'=>$acta,'usuario_id'=>$actor,
                'realizar'=>$realizar,'fundamento'=>$datos['fundamento'],'contexto'=>$json]);
            $usuario = DB::table('usuarios')->where('id',$actor)->value('username');
            DB::table('auditorias')->insert(['actor_id'=>$actor,'referencia_actor'=>$usuario,
                'accion_auditoria_id'=>$this->tipo('0110000002'),'origen_auditoria_id'=>$this->tipo('0113000001'),
                'resultado_auditoria_id'=>$this->tipo('0118000001'),'referencia_elemento'=>'acta:'.$acta,
                'contexto_actuacion'=>'decidir_realizacion_acta','referencia_origen'=>'actas.web.local',
                'referencia_fuente'=>$usuario.' · '.($ficha->codigo ?? $ficha->referencia),'referencia_correlacion'=>(string)Str::uuid(),
                'referencia_condiciones'=>$empresa,'fundamento_registro'=>$realizar?'Apertura del Acta':'Decisión de no realizar',
                'created_at'=>now('UTC')]);
            return redirect()->route('actas.decision.local',$ruta)->with('estado',$realizar?'Acta activa.':'Decisión guardada. El Acta continúa en borrador.');
        }, 3);
    }

    private function tipo(string $codigo)
    {
        $id = DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('t.codigo',$codigo)
            ->where('g.codigo',substr($codigo,0,6))->where('t.activo',1)->where('g.activo',1)
            ->whereNull('t.deleted_at')->whereNull('g.deleted_at')->value('t.id');
        abort_unless($id,409,'Revisa el catálogo de estados y auditoría.');
        return $id;
    }
}
