<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AlumnadoActaLocalController extends Controller
{
    public function __invoke(Request $request, string $empresa, string $acta)
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file',503);
        $actor = $request->session()->get('acceso.usuario');
        if (!$actor) return redirect()->route('acceso.formulario');
        $ruta = compact('empresa','acta');

        return DB::transaction(function () use ($request,$empresa,$acta,$actor,$ruta) {
            $alcance = DB::table('v_actas_alumnado_local_61')->where('usuario_id',$actor)
                ->where('empresa',$empresa)->where('acta_id',$acta);
            if ($request->isMethod('post')) {
                abort_unless(DB::table('actas')->where('id',$acta)->whereIn('id',(clone $alcance)->select('acta_id'))
                    ->lockForUpdate()->first(['id']),404);
            }
            $ficha = $alcance->first();
            abort_unless($ficha,404);
            $personas = DB::table('v_personas_alumnado_local_61')->where('empresa',$empresa);
            $participaciones = DB::table('alumnos_acta')->where('acta_id',$acta)->where('activo',1)->whereNull('deleted_at');
            $lista = (clone $participaciones)->select(['id','alumno_id','observaciones','updated_at'])->orderBy('id')->get();
            $ultimaAlta = DB::table('alumnos_acta')->where('acta_id',$acta)->max('id');
            $sello = hash('sha256',json_encode([$ficha,$ultimaAlta,$lista],JSON_THROW_ON_ERROR));
            if ($request->isMethod('get')) {
                $nombres = DB::table('v_alumnado_acta_local_60')->where('acta_id',$acta)->pluck('nombre','id');
                $opciones = $personas->whereNotIn('id',$lista->pluck('alumno_id'))->orderBy('nombre')->orderBy('id')->get(['id','nombre']);
                $documentos=DB::table('personas')->whereIn('id',$lista->pluck('alumno_id')->merge($opciones->pluck('id')))
                    ->pluck('numero_documento','id');
                foreach ($opciones as $opcion) {
                    if ($numero=$documentos->get($opcion->id)) $opcion->nombre.=' · '.$numero;
                }
                return response()->view('actas.alumnado-local',compact('ficha','lista','nombres','opciones','documentos','sello','ruta'))
                    ->header('Cache-Control','private, no-store');
            }
            $datos = $request->validate(['accion'=>'required|in:incorporar,editar,retirar','sello'=>'required|string|size:64',
                'persona'=>'required_if:accion,incorporar|nullable|integer|min:1','participacion'=>'required_unless:accion,incorporar|nullable|integer|min:1',
                'observaciones'=>'nullable|string|max:3000','confirmar'=>'exclude_unless:accion,retirar|required|accepted']);
            abort_unless(hash_equals($sello,$datos['sello']),409,'La lista ha cambiado. Vuelve a abrir el alumnado.');
            $accion = $datos['accion'];
            $notas = $datos['observaciones'] ?? null;
            if ($accion === 'incorporar') {
                $persona = $datos['persona'];
                abort_unless($personas->where('id',$persona)->exists(),404);
                if ($lista->contains('alumno_id',$persona)) {
                    throw ValidationException::withMessages(['persona'=>'Esta persona ya está incorporada.']);
                }
                abort_unless(DB::table('personas')->where('id',$persona)->lockForUpdate()->first(['id']),404);
                DB::table('alumnos')->insertOrIgnore(['id'=>$persona]);
                abort_unless(DB::table('alumnos')->where('id',$persona)->where('activo',1)->whereNull('deleted_at')->exists(),409,
                    'La ficha académica del alumno requiere revisión.');
                \App\Services\DatosPersonaLocal::aplicarAlIncorporar($persona);
                $id = DB::table('alumnos_acta')->insertGetId(['acta_id'=>$acta,'alumno_id'=>$persona,
                    'estado_participacion_id'=>$this->tipo('2000030001'),'observaciones'=>$notas,
                    'contexto_incorporacion'=>'Incorporación expresa en '.$ficha->estado.' · '.$ficha->referencia,
                    'referencia_condiciones'=>'Perfil local de ensayo CU-008-61, sin prerrequisitos individuales de ensayo']);
            } else {
                $id = $datos['participacion'];
                $previa = $lista->firstWhere('id',$id);
                abort_unless($previa,404);
                $participaciones->where('id',$id)->update($accion === 'retirar' ? ['activo'=>0] : ['observaciones'=>$notas]);
            }
            $usuario = DB::table('usuarios')->where('id',$actor)->value('username');
            DB::table('auditorias')->insert(['actor_id'=>$actor,'referencia_actor'=>$usuario,
                'accion_auditoria_id'=>$this->tipo($accion === 'incorporar' ? '0110000001':'0110000002'),
                'origen_auditoria_id'=>$this->tipo('0113000001'),'resultado_auditoria_id'=>$this->tipo('0118000001'),
                'referencia_elemento'=>'alumno_acta:'.$id,'contexto_actuacion'=>$accion.'_alumno_acta',
                'referencia_origen'=>'actas.web.local','referencia_fuente'=>$usuario.' · '.$ficha->referencia,
                'referencia_correlacion'=>(string)Str::uuid(),'referencia_condiciones'=>$empresa,
                'fundamento_registro'=>'Gestión del alumnado de ensayo','created_at'=>now('UTC')]);
            return redirect()->route('actas.alumnado.local',$ruta)->with('estado',
                ['incorporar'=>'Alumno incorporado.','editar'=>'Observaciones guardadas.','retirar'=>'Participación dada de baja.'][$accion]);
        },3);
    }

    private function tipo(string $codigo)
    {
        $id = DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('t.codigo',$codigo)
            ->where('g.codigo',substr($codigo,0,6))->where('t.activo',1)->where('g.activo',1)
            ->whereNull('t.deleted_at')->whereNull('g.deleted_at')->value('t.id');
        abort_unless($id,409,'Revisa el catálogo de participación y auditoría.');
        return $id;
    }
}
