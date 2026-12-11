<?php

namespace App\Http\Controllers;

use App\Services\AccesoCursos;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class CatalogoPlantillasController extends Controller
{
    public const CAMPOS=[
        'contexto_reutilizacion'=>'Cuándo utilizar la plantilla',
        'referencia_condiciones'=>'Referencia de las condiciones',
        'referencia_fuente'=>'Procedencia de la plantilla',
        'condiciones_materializacion'=>'Condiciones que se propondrán en el Acta',
        'descripcion'=>'Descripción','contexto_planificacion'=>'Planificación prevista',
        'condiciones_adaptacion'=>'Adaptaciones permitidas','observaciones'=>'Observaciones',
    ];
    public const OBLIGATORIOS=['contexto_reutilizacion','referencia_condiciones','referencia_fuente','condiciones_materializacion'];

    private function acceso(Request $r,string $empresa): int
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver')==='file',503);
        $actor=$r->session()->get('acceso.usuario');
        if (!$actor) abort(redirect()->route('acceso.formulario'));
        abort_unless(DB::table('v_preparacion_acta_local_39')->where('usuario_id',$actor)->where('empresa',$empresa)->exists(),403);
        return (int)$actor;
    }

    private function catalogo(string $empresa)
    {
        return DB::table('v_plantillas_empresa_77')->where('empresa',$empresa);
    }

    private function revision(object $p): string
    {
        return hash('sha256',json_encode($p,JSON_THROW_ON_ERROR));
    }

    public function __invoke(Request $r,string $empresa)
    {
        $this->acceso($r,$empresa);
        $datos=$r->validate(['buscar'=>'nullable|string|max:100','vista'=>'nullable|in:activas,retiradas']);
        $vista=$datos['vista'] ?? 'activas';
        $q=$this->catalogo($empresa)->where('activo',$vista==='activas'?1:0);
        foreach (preg_split('/\s+/u',trim($datos['buscar'] ?? ''),-1,PREG_SPLIT_NO_EMPTY) as $termino) {
            $like='%'.strtr($termino,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $q->where(fn($sub)=>$sub->whereRaw("nombre LIKE ? ESCAPE '!'",[$like])->orWhereRaw("titulo LIKE ? ESCAPE '!'",[$like]));
        }
        $plantillas=$q->orderBy('nombre')->orderBy('id')->simplePaginate(10)->withQueryString();
        return response()->view('actas.catalogo-plantillas',compact('empresa','vista','plantillas'))->header('Cache-Control','private, no-store');
    }

    public function ficha(Request $r,string $empresa,?int $id=null)
    {
        $actor=$this->acceso($r,$empresa);
        $p=$id ? $this->catalogo($empresa)->where('id',$id)->first() : null;
        abort_if($id && !$p,404);
        $revision=$p ? $this->revision($p) : null;
        $origen=null;
        if (!$id && $r->filled('acta')) {
            $acta=$r->validate(['acta'=>'required|integer|min:1'])['acta'];
            $origen=DB::table('v_origen_plantilla_77')->where('usuario_id',$actor)->where('empresa',$empresa)->where('acta_id',$acta)->first();
            abort_unless($origen,404);
        }
        $admin=DB::table('v_perfiles_escritorio_local_52')->where('usuario_id',$actor)->where('empresa',$empresa)->where('perfil','administrador_sistema')->exists();
        $titulos=DB::table('titulos')->where('activo',1)->whereNull('deleted_at')->orderBy('nombre')->get(['id','nombre','abreviatura'])
            ->each(function ($t){$t->nombre=implode(' · ',array_filter([$t->nombre,$t->abreviatura]));});
        return response()->view('actas.plantilla-edicion',compact('empresa','p','revision','origen','admin','titulos'))->header('Cache-Control','private, no-store');
    }

    public function guardar(Request $r,string $empresa,?int $id=null)
    {
        $actor=$this->acceso($r,$empresa);
        if ($id) abort_unless($this->catalogo($empresa)->where('id',$id)->exists(),404);
        $reglas=['accion'=>'required|in:guardar,retirar,reactivar','token'=>$id?'nullable':'required|uuid',
            'revision'=>$id?'required|string|size:64':'nullable'];
        if ($r->input('accion')==='guardar') {
            $reglas+=['nombre'=>'required|string|max:255','titulo_id'=>'nullable|integer|min:1'];
            foreach (self::CAMPOS as $campo=>$texto) $reglas[$campo]=(in_array($campo,self::OBLIGATORIOS,true)?'required':'nullable').'|string|max:6000';
        }
        $d=$r->validate($reglas);
        abort_if(!$id && $d['accion']!=='guardar',422);
        $admin=DB::table('v_perfiles_escritorio_local_52')->where('usuario_id',$actor)->where('empresa',$empresa)->where('perfil','administrador_sistema')->exists();
        $autoriza=$actor;
        if (!$admin) {
            $cred=$r->validate(['usuario_admin'=>'required|string|max:255','password'=>'required|string|max:1024']);
            $autoriza=app(AccesoCursos::class)->confirmarPlantilla($cred['usuario_admin'],$cred['password'],$empresa);
            if (!$autoriza) throw ValidationException::withMessages(['usuario_admin'=>'No se ha confirmado la autorización administrativa en esta empresa.']);
        }
        $empresaId=DB::table('empresas')->where('codigo',$empresa)->where('activo',1)->whereNull('deleted_at')->value('id');
        abort_unless($empresaId,404);
        $clave=['empresa_id'=>$empresaId,'token'=>$d['token'] ?? null];
        try {
            $destino=DB::transaction(function () use ($id,$actor,$autoriza,$empresa,$d,$clave) {
                if ($id) {
                    $bloqueada=DB::table('plantillas_acta')->where('id',$id)->lockForUpdate()->first(['id']);
                    $p=$this->catalogo($empresa)->where('id',$id)->first();
                    abort_unless($bloqueada && $p,404);
                    abort_unless(hash_equals($this->revision($p),$d['revision']),409,'La plantilla ha cambiado. Ábrela de nuevo.');
                } else {
                    $previa=DB::table('ambitos_plantilla_local_77')->where($clave)->value('plantilla_id');
                    if ($previa) return $previa;
                }
                if ($d['accion']!=='retirar') {
                    $titulo=$d['accion']==='guardar'?($d['titulo_id'] ?? null):$p->titulo_id;
                    if ($titulo !== null && !DB::table('titulos')->where('id',$titulo)->where('activo',1)->whereNull('deleted_at')->exists())
                        throw ValidationException::withMessages(['titulo_id'=>'Elige un título vigente antes de activar la plantilla.']);
                }
                $valores= $d['accion']==='guardar' ? array_intersect_key($d,self::CAMPOS+['nombre'=>1,'titulo_id'=>1])
                    : ['activo'=>(int)($d['accion']==='reactivar')];
                if ($id) DB::table('plantillas_acta')->where('id',$id)->update($valores);
                else {
                    $id=DB::table('plantillas_acta')->insertGetId($valores);
                    DB::table('ambitos_plantilla_local_77')->insert($clave+['plantilla_id'=>$id]);
                }
                $tipos=[];
                foreach (['accion_auditoria_id'=>isset($p)?'0110000002':'0110000001','origen_auditoria_id'=>'0113000001','resultado_auditoria_id'=>'0118000001'] as $campo=>$codigo) {
                    $tipos[$campo]=DB::table('tipos')->where('codigo',$codigo)->where('activo',1)->whereNull('deleted_at')->value('id');
                    abort_unless($tipos[$campo],409,'Revisa el catálogo de auditoría.');
                }
                $nombre=$d['nombre'] ?? $p->nombre;
                $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                $administrador=DB::table('usuarios')->where('id',$autoriza)->value('username');
                DB::table('auditorias')->insert($tipos+['actor_id'=>$actor,'referencia_actor'=>$usuario,'referencia_elemento'=>'plantilla_acta:'.$id,
                    'contexto_actuacion'=>$d['accion'].'_plantilla','referencia_origen'=>'plantillas.web.local','referencia_fuente'=>$usuario.' · '.$nombre,
                    'referencia_correlacion'=>(string)Str::uuid(),'referencia_condiciones'=>$empresa,'fundamento_registro'=>'Autorizado por '.$administrador,'created_at'=>now('UTC')]);
                return $id;
            },3);
        } catch (UniqueConstraintViolationException $ex) {
            $destino=$id?null:DB::table('ambitos_plantilla_local_77')->where($clave)->value('plantilla_id');
            if (!$destino) throw $ex;
        }
        return redirect()->route('plantillas.ficha',['empresa'=>$empresa,'id'=>$destino]+$r->only('buscar','vista','page'))->with('estado','Plantilla guardada.');
    }
}
