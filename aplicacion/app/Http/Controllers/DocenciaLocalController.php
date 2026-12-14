<?php
namespace App\Http\Controllers;

use App\Services\EscritorioCursos;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class DocenciaLocalController extends Controller
{
    private function acceso(Request $r,string $empresa,bool $transporte=false): int
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver')==='file',503);
        $actor=$r->session()->get('acceso.usuario');
        if (!$actor) abort(redirect()->route('acceso.formulario'));
        $s=app(EscritorioCursos::class);
        $roles=$s->perfiles($actor,$empresa);
        abort_unless($transporte ? $s->admiteRecursos($roles,$empresa) : $s->admitePersonas($roles,$empresa),403);
        return $actor;
    }

    public function transporte(Request $r,string $empresa)
    {
        $this->acceso($r,$empresa,true);
        $conjuntos=DB::table('v_transporte_empresa_64')->where('empresa',$empresa)->orderBy('buque')->get();
        return response()->view('recursos.transporte',compact('conjuntos','empresa'))->header('Cache-Control','no-store');
    }

    public function __invoke(Request $r,string $empresa,?int $persona=null)
    {
        $actor=$this->acceso($r,$empresa);
        $personas=DB::table('v_fichas_persona_local_53')->where('empresa',$empresa)->whereNotNull('persona_id');
        if (!$persona) {
            abort_unless($r->isMethod('get'),405);
            $datos=$r->validate(['vista'=>'nullable|in:activos,alta,retirados','buscar'=>'nullable|string|max:100']);
            $vista=$datos['vista'] ?? 'activos';
            $consulta=$personas->leftJoin('instructores as i','i.id','=','persona_id')->whereNull('i.deleted_at');
            if ($vista==='alta') $consulta->whereNull('i.id');
            else $consulta->where('i.activo',$vista==='activos' ? 1 : 0);
            foreach (preg_split('/\s+/u',trim($datos['buscar'] ?? ''),-1,PREG_SPLIT_NO_EMPTY) as $palabra) {
                $patron='%'.strtr($palabra,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
                $consulta->where(function ($q) use ($patron) {
                    foreach (['nombre','primer_apellido','segundo_apellido','i.codigo_instructor'] as $campo) {
                        $q->orWhereRaw("$campo LIKE ? ESCAPE '!'",[$patron]);
                    }
                });
            }
            $lista=$consulta->orderBy('primer_apellido')->orderBy('segundo_apellido')->orderBy('nombre')->orderBy('persona_id')
                ->simplePaginate(10,['persona_id','nombre','primer_apellido','segundo_apellido','i.codigo_instructor','i.activo as docente'])->withQueryString();
            return response()->view('personas.docencia',compact('empresa','lista','vista'))->header('Cache-Control','private, no-store');
        }
        $ficha=$personas->where('persona_id',$persona)->first();
        abort_unless($ficha,404);
        $fila=DB::table('instructores')->where('id',$persona);
        if ($r->isMethod('get')) {
            $docente=$fila->first();
            abort_if($docente && $docente->deleted_at!==null,404);
            $asignado=$docente && $docente->activo && DB::table('actas_instructores')->where('instructor_id',$persona)
                ->where('activo',1)->whereNull('deleted_at')->exists();
            $revision=hash('sha256',json_encode($docente,JSON_THROW_ON_ERROR));
            $editar=$r->query('editar') === 'docencia';
            $titulos=collect();
            if ($docente?->activo && !$editar) {
                $empresaId=DB::table('empresas')->where('codigo',$empresa)->value('id');
                $titulos=DB::table('evidencias_persona_local_70 as e')->join('titulos as t','t.id','=','e.titulo_id')
                    ->leftJoin('tipos as m','m.id','=','e.metodo_id')
                    ->where('e.empresa_id',$empresaId)->where('e.persona_id',$persona)->where('e.instructor_id',$persona)
                    ->orderBy('t.nombre')->orderByDesc('e.id')->get(['e.id','t.nombre','m.nombre as metodo','e.referencia','e.contenido_id']);
            }
            return response()->view('personas.docencia',compact('empresa','ficha','docente','revision','asignado','editar','titulos'))->header('Cache-Control','no-store');
        }
        $datos=$r->validate(['accion'=>'required|in:guardar,retirar','revision'=>'required|string|size:64',
            'codigo_instructor'=>'required_if:accion,guardar|nullable|string|max:100','observaciones_docentes'=>'nullable|string|max:4000']);
        try {
            DB::transaction(function () use ($fila,$datos,$actor,$persona,$empresa,$ficha) {
                $otros=DB::table('solicitudes_persona_local_53')->where('persona_id',$persona)->where('empresa_id','<>',
                    DB::table('empresas')->where('codigo',$empresa)->value('id'))->exists();
                abort_if($otros,409,'Esta ficha docente es compartida. Requiere revisión entre empresas.');
                $antes=$fila->lockForUpdate()->first();
                abort_unless(hash_equals(hash('sha256',json_encode($antes,JSON_THROW_ON_ERROR)),$datos['revision']),409,'Abre de nuevo la ficha.');
                abort_if($antes && $antes->deleted_at!==null,409);
                $valores=['activo'=>1,'codigo_instructor'=>$datos['codigo_instructor'] ?? null,'observaciones_docentes'=>$datos['observaciones_docentes'] ?? null];
                if ($datos['accion']==='retirar') {
                    abort_unless($antes && $antes->activo,409);
                    abort_if(DB::table('actas_instructores')->where('instructor_id',$persona)->where('activo',1)->whereNull('deleted_at')->exists(),409,'El instructor sigue asignado a un Acta.');
                    $fila->update(['activo'=>0]);
                } elseif ($antes) $fila->update($valores);
                else DB::table('instructores')->insert(['id'=>$persona]+$valores);
                $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                $tipo=fn ($codigo)=>DB::table('tipos')->where('codigo',$codigo)->where('activo',1)->whereNull('deleted_at')->value('id');
                DB::table('auditorias')->insert(['actor_id'=>$actor,'referencia_actor'=>$usuario,
                    'accion_auditoria_id'=>$tipo($antes?'0110000002':'0110000001'),'origen_auditoria_id'=>$tipo('0113000001'),
                    'resultado_auditoria_id'=>$tipo('0118000001'),'referencia_elemento'=>'instructor:'.$persona,
                    'contexto_actuacion'=>$datos['accion'].'_instructor','referencia_origen'=>'docencia.web.local','referencia_fuente'=>$usuario.' · '.$ficha->nombre.' '.$ficha->primer_apellido,
                    'referencia_correlacion'=>(string)Str::uuid(),'referencia_condiciones'=>$empresa,'fundamento_registro'=>'Mantenimiento de ficha docente','created_at'=>now('UTC')]);
            },3);
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['codigo_instructor'=>'Este código ya está en uso.']);
        }
        return redirect()->route('docencia.ficha',['empresa'=>$empresa,'persona'=>$persona]+$r->only('vista','buscar','page'))->with('estado','Ficha docente guardada.');
    }
}
