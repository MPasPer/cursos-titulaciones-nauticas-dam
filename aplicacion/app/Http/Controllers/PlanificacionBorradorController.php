<?php

namespace App\Http\Controllers;

use App\Support\PreparacionActa;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class PlanificacionBorradorController extends Controller
{
    public const CAMPOS = [
        'motivo'=>'Motivo de la iniciativa', 'condiciones'=>'Particularidades de esta edición (opcional)',
        'fuente'=>'Fuentes de referencia', 'teoria'=>'Observaciones sobre la teoría (opcional)',
        'examen'=>'Convocatoria u horizonte de examen', 'practicas'=>'Prácticas, recursos y disponibilidad',
        'participantes'=>'Observaciones sobre el alumnado o el aforo (opcional)', 'economia'=>'Estimación económica',
        'pendientes'=>'Impedimentos y cuestiones por resolver',
    ];

    public function __invoke(Request $request, string $empresa, string $acta)
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file',503);
        $actor = $request->session()->get('acceso.usuario');
        if (!$actor) return redirect()->route('acceso.formulario');

        return DB::transaction(function () use ($request,$empresa,$acta,$actor) {
            $permiso = DB::table('v_preparacion_acta_local_39')->where('usuario_id',$actor)->where('empresa',$empresa);
            if ($request->isMethod('get')) abort_unless($permiso->exists(),403);
            $borrador = DB::table('v_borradores_actas_local_41')->where('usuario_id',$actor)
                ->where('empresa',$empresa)->where('acta_id',$acta);
            $fila = DB::table('actas')->where('id',$acta);
            // Lock only a draft in the scope already authorised for this request.
            $base = (clone $fila)->whereIn('id',(clone $borrador)->select('acta_id'));
            if ($request->isMethod('post')) $base->lockForUpdate();
            $cabecera = $base->first(['id','nombre','motivo_iniciativa','updated_at']);
            if ($request->isMethod('post')) abort_unless($permiso->exists(),403);
            abort_unless($cabecera,404);
            $detalle = $borrador->orderBy('participacion_id')->get();
            $ficha = $detalle->first();
            abort_unless($ficha,404);
            $historico = DB::table('revisiones_plan_acta_local_58')->where('acta_id',$acta);
            $ultimaConsulta = (clone $historico)->orderByDesc('revision');
            if ($request->isMethod('post')) $ultimaConsulta->sharedLock();
            $ultimo = $ultimaConsulta->first();
            $revision = (int) ($ultimo->revision ?? 0);
            $apertura = DB::table('v_decision_acta_local_59')->where('usuario_id',$actor)->where('empresa',$empresa)->where('acta_id',$acta)->first();
            abort_unless($apertura,404);
            $equipo = PreparacionActa::equipo($acta);
            $docentes = DB::table('v_instructores_empresa_local_60')->where('empresa',$empresa)->orderBy('nombre')->orderBy('id')->get();
            $fuentes = DB::table('v_fuentes_local_60')->orderBy('orden')->orderBy('codigo')->get();
            $seleccion = DB::table('fuentes_revision_plan_local_60')->where('acta_id',$acta)->where('revision',$revision)->pluck('tipo_id')->all();
            $controles = PreparacionActa::controles($apertura,$equipo);
            $sello = hash('sha256',json_encode([$cabecera,$revision,$detalle,$equipo,$apertura],JSON_THROW_ON_ERROR));
            $ruta = ['empresa'=>$empresa,'acta'=>$acta];
            if ($request->isMethod('get')) {
                $valores = $ultimo ? (array)$ultimo : ['condiciones'=>null];
                $valores['nombre'] = $cabecera->nombre;
                $valores['motivo'] = $cabecera->motivo_iniciativa;
                $cambios = (clone $historico)->orderByDesc('revision')->simplePaginate(10);
                return response()->view('actas.planificacion-local',compact('ficha','detalle','valores','sello','revision','ruta','cambios','apertura','equipo','docentes','fuentes','seleccion','controles')+
                    ['campos'=>self::CAMPOS])->header('Cache-Control','private, no-store');
            }
            $reglas = array_fill_keys(array_keys(self::CAMPOS),'nullable|string|max:4000');
            $datos = $request->validate($reglas + ['nombre'=>'required|string|max:255','sello'=>'required|string|size:64']);
            abort_unless(hash_equals($sello,$datos['sello']),409,'El borrador ha cambiado. Vuelve a abrir la planificación para revisar los datos actuales.');
            unset($datos['sello'], $datos['fuente']);
            $usuario = DB::table('usuarios')->where('id',$actor)->value('username');
            $opciones = $request->validate(['instructor_id'=>'nullable|integer|min:1','fuentes'=>'nullable|array','fuentes.*'=>'required|integer|distinct']);
            $ids = $opciones['fuentes'] ?? [];
            $elegidas = $fuentes->whereIn('id',$ids);
            if ($elegidas->count() !== count($ids)) {
                throw ValidationException::withMessages(['fuentes'=>'Selecciona fuentes disponibles en el catálogo.']);
            }
            $datos['fuente'] = $elegidas->isEmpty() ? null : $elegidas->pluck('nombre')->implode(' · ');
            if ($request->has('instructor_id')) {
                $id = $opciones['instructor_id'] ?? null;
                if ($id && !$docentes->contains('id',$id)) {
                    throw ValidationException::withMessages(['instructor_id'=>'Selecciona un instructor disponible en esta empresa.']);
                }
                $anteriores = $equipo['docentes'];
                if ($anteriores->count() !== ($id ? 1 : 0) || ($id && (int)$anteriores->first()->instructor_id !== (int)$id)) {
                    DB::table('actas_instructores')->where('acta_id',$acta)->whereIn('id',$anteriores->pluck('asignacion'))->update(['activo'=>0]);
                    if ($id) {
                        $funcion = DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')
                            ->where('t.codigo','2114010001')->where('g.codigo','211401')->where('t.activo',1)->where('g.activo',1)
                            ->whereNull('t.deleted_at')->whereNull('g.deleted_at')->value('t.id');
                        abort_unless($funcion,409,'Revisa la función de instructor principal en el catálogo.');
                        DB::table('actas_instructores')->insert(['acta_id'=>$acta,'instructor_id'=>$id,'funcion_id'=>$funcion,
                            'es_responsable'=>1,'contexto_participacion'=>'Docencia principal','referencia_condiciones'=>'Planificación, revisión '.($revision+1),
                            'referencia_fuente'=>$usuario.' · '.$ficha->referencia,'fundamento_registro'=>'Asignación expresa en el borrador']);
                    }
                }
            }
            $fila->update(['nombre'=>$datos['nombre'],'motivo_iniciativa'=>$datos['motivo'] ?? null]);
            $historico->insert($datos + ['acta_id'=>$acta,'revision'=>$revision+1,'actor_id'=>$actor]);
            foreach ($elegidas as $fuente) {
                DB::table('fuentes_revision_plan_local_60')->insert(['acta_id'=>$acta,'revision'=>$revision+1,'tipo_id'=>$fuente->id]);
            }
            $tipos = [];
            foreach (['accion_auditoria_id'=>'0110000002','origen_auditoria_id'=>'0113000001','resultado_auditoria_id'=>'0118000001'] as $campo=>$codigo) {
                $id = DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('t.codigo',$codigo)
                    ->where('g.codigo',substr($codigo,0,6))->where('t.activo',1)->where('g.activo',1)
                    ->whereNull('t.deleted_at')->whereNull('g.deleted_at')->value('t.id');
                abort_unless($id,409,'Revisa el catálogo de auditoría.');
                $tipos[$campo]=$id;
            }
            DB::table('auditorias')->insert($tipos + [
                'actor_id'=>$actor,'referencia_actor'=>$usuario,'referencia_elemento'=>'acta:'.$acta,
                'contexto_actuacion'=>'revisar_plan_acta','referencia_origen'=>'actas.web.local',
                'referencia_fuente'=>$usuario.' · '.$ficha->referencia,'referencia_correlacion'=>(string)Str::uuid(),
                'referencia_condiciones'=>$empresa,'fundamento_registro'=>'Planificación del borrador, revisión '.($revision+1),'created_at'=>now('UTC'),
            ]);
            return redirect()->route('actas.planificacion.local',$ruta)->with('estado','Planificación guardada.');
        },3);
    }
}
