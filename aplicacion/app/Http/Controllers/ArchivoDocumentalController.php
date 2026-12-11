<?php

namespace App\Http\Controllers;

use App\Services\AccesoCursos;
use App\Services\ArchivoDocumental;
use App\Services\EscritorioCursos;
use App\Services\MantenimientoTipos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ArchivoDocumentalController extends Controller
{
    private function contexto(Request $r,string $empresa,string $entidad,int $registro): array
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver')==='file',503);
        $actor=$r->session()->get('acceso.usuario');
        if (!$actor) abort(redirect()->route('acceso.formulario'));
        $empresaId=DB::table('empresas')->where('codigo',$empresa)->where('activo',1)->whereNull('deleted_at')->value('id');
        abort_unless($empresaId,404);
        $s=app(EscritorioCursos::class);
        if ($entidad==='acta') {
            $fila=DB::table('v_borradores_actas_local_41')->where('usuario_id',$actor)->where('empresa',$empresa)->where('acta_id',$registro)->first();
            $volver=route('actas.fechas',[$empresa,$registro]).'#grupo-documentos';
            if (!$fila) {
                $fila=DB::table('v_actas_alumnado_local_61')->where('usuario_id',$actor)->where('empresa',$empresa)->where('acta_id',$registro)->first();
            }
            if (!$fila) {
                $consulta=DB::table('v_ficha_estado_93')->where('usuario_id',$actor)
                    ->where('empresa',$empresa)->where('acta_id',$registro);
                if ($r->isMethod('post')) $consulta->whereIn('estado_codigo',['2000000001','2000000002']);
                $fila=$consulta->first(['nombre','referencia']);
            }
            abort_unless($fila,404);
            $nombre=$fila->codigo ?? $fila->referencia ?? $fila->nombre ?? (string)$registro;
        } elseif (in_array($entidad,['centro','buque'],true)) {
            abort_unless($s->admiteRecursos($s->perfiles($actor,$empresa),$empresa),403);
            $fila=DB::table($entidad==='centro'?'v_recursos_centro_local_63':'v_recursos_buque_local_63')
                ->where('empresa',$empresa)->where('id',$registro)->first();
            abort_unless($fila,404);
            $nombre=$fila->nombre;
            $volver=route('recursos.ficha',[$empresa,$entidad==='centro'?'centros':'buques',$registro]);
        } else {
            abort_unless($s->admitePersonas($s->perfiles($actor,$empresa),$empresa),403);
            $fila=DB::table('v_fichas_persona_local_53')->where('empresa',$empresa)->where('persona_id',$registro)->first();
            abort_unless($fila,404);
            if ($entidad!=='persona') {
                $tabla=match($entidad){'instructor'=>'instructores','alumno'=>'alumnos',default=>abort(404)};
                abort_unless(DB::table($tabla)->where('id',$registro)->where('activo',1)->whereNull('deleted_at')->exists(),404);
            }
            $nombre=trim($fila->nombre.' '.$fila->primer_apellido.' '.$fila->segundo_apellido);
            $volver=match($entidad){
                'instructor'=>route('docencia.ficha',[$empresa,$registro]),
                'alumno'=>route('alumnos.ficha',['empresa'=>$empresa,'id'=>$fila->id]+$r->only('buscar','page','acta')),
                default=>route('personas.ficha',[$empresa,$fila->id]),
            };
        }
        return compact('empresa','empresaId','actor','entidad','registro','nombre','volver');
    }

    private function tipos()
    {
        return DB::table('tipos as t')->join('tipos as p','p.id','=','t.padre_id')->where('p.codigo','712100')
            ->where('p.activo',1)->whereNull('p.deleted_at')->where('t.activo',1)->whereNull('t.deleted_at');
    }

    private function documentos(array $ctx)
    {
        return DB::table('v_archivo_documental_71')->where('empresa_id',$ctx['empresaId'])
            ->where('entidad_type',$ctx['entidad'])->where('entidad_id',$ctx['registro']);
    }

    public function indice(Request $r,string $empresa,string $entidad,int $registro)
    {
        $ctx=$this->contexto($r,$empresa,$entidad,$registro);
        if ($r->boolean('clases')) return response()->json($this->tipos()->orderBy('t.orden')->orderBy('t.codigo')->get(['t.id','t.nombre']))->header('Cache-Control','private, no-store');
        $filas=$this->documentos($ctx)->orderByDesc('documento_id')->get(['documento_id','nombre','clase','ruta_relativa']);
        $tipos=$this->tipos()->orderBy('t.orden')->orderBy('t.codigo')->get(['t.id','t.nombre','t.orden','t.codigo']);
        return response()->view('documentos.archivo',$ctx+compact('tipos','filas'))->header('Cache-Control','private, no-store');
    }

    public function clase(Request $r,string $empresa,string $entidad,int $registro)
    {
        $ctx=$this->contexto($r,$empresa,$entidad,$registro);
        $d=$r->validate(['nombre'=>'required|string|max:255','usuario_admin'=>'required|string|max:255','password'=>'required|string|max:1024']);
        $admin=app(AccesoCursos::class)->confirmarAdministrador($d['usuario_admin'],$d['password'],$empresa);
        if (!$admin) throw ValidationException::withMessages(['usuario_admin'=>'La autorización administrativa no se ha confirmado.']);
        $grupo=DB::table('tipos')->where('codigo','712100')->where('activo',1)->whereNull('deleted_at')->value('id');
        abort_unless($grupo,409);
        app(MantenimientoTipos::class)->guardar($grupo,$ctx['actor'],['nombre'=>$d['nombre'],'orden'=>1+(int)$this->tipos()->max('t.orden'),
            'fundamento'=>'Alta de clase documental. Autorización puntual de '.$d['usuario_admin'].' en '.$empresa.'.']);
        return response()->json($this->tipos()->where('t.nombre',$d['nombre'])->first(['t.id','t.nombre','t.orden','t.codigo']));
    }

    public function guardar(Request $r,string $empresa,string $entidad,int $registro)
    {
        $ctx=$this->contexto($r,$empresa,$entidad,$registro);
        $d=$r->validate(['nombre'=>'required|string|max:255','clase'=>'required|integer','token'=>'required|uuid',
            'archivo'=>'required|file|mimetypes:application/pdf,image/jpeg,image/png|max:2048']);
        $bytes=$r->file('archivo')->getContent();
        $mime=$r->file('archivo')->getMimeType();
        $huella=hash('sha256',$bytes);
        $archivador=app(ArchivoDocumental::class);
        $guardar=function () use ($ctx,$d,$mime,$bytes,$huella,$archivador) {
            $clave=['empresa_id'=>$ctx['empresaId'],'entidad_type'=>$ctx['entidad'],'entidad_id'=>$ctx['registro'],'token'=>$d['token']];
            $clase=$this->tipos()->where('t.id',$d['clase'])->first(['t.id']);
            if (!$clase) throw ValidationException::withMessages(['clase'=>'Elige una clase documental vigente.']);

            $previo=$this->documentos($ctx)->where('token',$d['token'])->first(['nombre','tipo_documento_id','ruta_relativa']);
            $ruta=$archivador->ruta($ctx['empresaId'],$bytes,$mime);
            if ($previo) {
                abort_unless($previo->nombre===$d['nombre'] && (int)$previo->tipo_documento_id===(int)$d['clase'] && $previo->ruta_relativa===$ruta,409);
                return;
            }
            $doc=DB::table('documentos')->insertGetId(['nombre'=>$d['nombre'],'contexto_documental'=>$ctx['entidad'].' · '.$ctx['nombre'],
                'tipo_documento_id'=>$clase->id,'referencia_documental'=>$ruta]);
            $contenido=DB::table('contenidos_conservados')->insertGetId(['referencia'=>(string)Str::uuid(),'tipo_medio'=>$mime,'contenido'=>$bytes,
                'longitud_bytes'=>strlen($bytes),'algoritmo_huella'=>'sha256','huella'=>$huella,'referencia_fuente'=>$d['nombre'],
                'fundamento_conservacion'=>'Archivo aportado al registro']);
            DB::table('archivo_vinculos_local_71')->insert($clave+['documento_id'=>$doc,'contenido_id'=>$contenido,'actor_id'=>$ctx['actor']]);
            $clasificacion=[];
            foreach (['accion_auditoria_id'=>'0110000001','origen_auditoria_id'=>'0113000001','resultado_auditoria_id'=>'0118000001'] as $campo=>$codigo) {
                $clasificacion[$campo]=DB::table('tipos')->where('codigo',$codigo)->where('activo',1)->whereNull('deleted_at')->value('id');
                abort_unless($clasificacion[$campo],409);
            }
            $actor=DB::table('usuarios')->where('id',$ctx['actor'])->value('username');
            DB::table('auditorias')->insert($clasificacion+['actor_id'=>$ctx['actor'],'referencia_actor'=>$actor,'referencia_elemento'=>'documento:'.$doc,
                'contexto_actuacion'=>'adjuntar_documento','referencia_origen'=>'archivo.web.local','referencia_fuente'=>$actor.' · '.$ctx['nombre'],
                'referencia_correlacion'=>$d['token'],'referencia_condiciones'=>$ctx['empresa'],'fundamento_registro'=>$d['nombre'],'created_at'=>now('UTC')]);
        };
        try {
            DB::transaction($guardar,3);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $error) {
            $previo=$this->documentos($ctx)->where('token',$d['token'])->first(['nombre','tipo_documento_id','ruta_relativa']);
            if (!$previo) throw $error;
            abort_unless($previo->nombre===$d['nombre'] && (int)$previo->tipo_documento_id===(int)$d['clase']
                && $previo->ruta_relativa===$archivador->ruta($ctx['empresaId'],$bytes,$mime),409);
        }
        $archivador->conservar($ctx['empresaId'],$bytes,$mime);
        if ($r->header('X-FAVM-Adjunto')==='1' && $r->expectsJson()) {
            $fila=$this->documentos($ctx)->where('token',$d['token'])
                ->firstOrFail(['documento_id','nombre','clase','ruta_relativa']);
            return response()->json([
                'id'=>$fila->documento_id,
                'registro'=>view('documentos.registro-archivo',['fila'=>$fila,'ruta'=>[$empresa,$entidad,$registro]])->render(),
                'siguiente_token'=>(string)Str::uuid(),
            ]);
        }
        return redirect()->route('archivo.indice',array_merge([$empresa,$entidad,$registro],$r->only('buscar','page','acta')))->with('estado','Documento guardado.');
    }

    public function mostrar(Request $r,string $empresa,string $entidad,int $registro,int $documento)
    {
        $ctx=$this->contexto($r,$empresa,$entidad,$registro);
        $fila=$this->documentos($ctx)->where('documento_id',$documento)->first();
        abort_unless($fila,404);
        $archivo=app(ArchivoDocumental::class);
        abort_unless(hash_equals($fila->huella,hash('sha256',$fila->contenido)),409);
        $ruta=$archivo->conservar($ctx['empresaId'],$fila->contenido,$fila->tipo_medio);
        abort_unless($ruta===$fila->ruta_relativa,409);
        $modo=$r->boolean('descargar')?'attachment':'inline';
        return response($fila->contenido)->withHeaders(['Content-Type'=>$fila->tipo_medio,'Cache-Control'=>'private, no-store',
            'Content-Disposition'=>$modo.'; filename="documento-'.$documento.'.'.$archivo->extension($fila->tipo_medio).'"',
            'X-Content-Type-Options'=>'nosniff','Content-Security-Policy'=>"sandbox; default-src 'none'"]);
    }
}
