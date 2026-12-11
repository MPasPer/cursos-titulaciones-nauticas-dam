<?php
namespace App\Services;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class MantenimientoTipos
{
    private const CAMPOS=['id','codigo','padre_id','nombre','descripcion','orden','politica_id','activo'];
    private const EDICION=['nombre'=>'editar_nombre','descripcion'=>'editar_descripcion','orden'=>'reordenar','activo'=>'cambiar_vigencia'];

    private function catalogo()
    {
        return DB::table('tipos')->whereNull('deleted_at');
    }

    private function revision(object $fila): string
    {
        return hash('sha256',json_encode($fila,JSON_THROW_ON_ERROR));
    }

    public function pantalla(int $id): array
    {
        $grupo=$this->catalogo()->where('id',$id)->first(self::CAMPOS);
        abort_unless($grupo,404);
        $hijos=$this->catalogo()->where('padre_id',$id)->orderBy('orden')->orderBy('id')->get(self::CAMPOS);
        $ops=DB::table('v_operaciones_admin_tipo_68')->whereIn('tipo_id',$hijos->pluck('id')->push($id))->get()->groupBy('tipo_id');
        foreach ($hijos->concat([$grupo]) as $fila) {
            $fila->revision=$this->revision($fila);
            $fila->operaciones=$ops->get($fila->id,collect())->pluck('operacion')->all();
        }
        return compact('grupo','hijos');
    }

    private function siguienteCodigo(object $grupo): string
    {
        // Convención del catálogo de arranque. La relación la establece padre_id.
        $codigos=DB::table('tipos')->where('codigo','like',$grupo->codigo.'%')->pluck('codigo')->flip();
        for ($i=1;$i<=9999;$i++) {
            $candidato=$grupo->codigo.str_pad((string)$i,4,'0',STR_PAD_LEFT);
            if (!$codigos->has($candidato)) return $candidato;
        }
        throw ValidationException::withMessages(['nombre'=>'El intervalo de códigos de este grupo está completo.']);
    }

    public function guardar(int $grupoId,int $actor,array $datos): void
    {
        try {
            DB::transaction(function () use ($grupoId,$actor,$datos) {
                $grupo=$this->catalogo()->where('id',$grupoId)->lockForUpdate()->first(self::CAMPOS);
                abort_unless($grupo,404);
                $id=isset($datos['tipo']) ? (int)$datos['tipo'] : null;
                $antes=$id ? $this->catalogo()->where('id',$id)->lockForUpdate()->first(self::CAMPOS) : null;
                abort_if($id && (!$antes || ((int)$antes->padre_id!==$grupoId && !($antes->padre_id===null && $id===$grupoId))),404);
                if ($antes) abort_unless(hash_equals($this->revision($antes),$datos['revision']),409,'La opción ha cambiado. Vuelve a abrir la ficha.');
                $valores=['nombre'=>$datos['nombre'],'descripcion'=>$datos['descripcion'] ?? null,'orden'=>(int)$datos['orden']];
                if ($antes) $valores['activo']=(int)($datos['activo'] ?? $antes->activo);
                $ops=DB::table('v_operaciones_admin_tipo_68')->where('tipo_id',$id ?? $grupoId)->pluck('operacion')->all();
                if ($antes) {
                    $cambios=[];
                    foreach (self::EDICION as $campo=>$op) {
                        $valorAnterior=in_array($campo,['orden','activo'],true) ? (int)$antes->$campo : $antes->$campo;
                        if ($valorAnterior === $valores[$campo]) continue;
                        abort_unless(in_array($op,$ops,true),403);
                        $cambios[$campo]=$valores[$campo];
                    }
                    if (!$cambios) return;
                } else {
                    abort_unless(in_array('crear_hijo',$ops,true),403);
                }
                $padre=$antes ? $antes->padre_id : $grupoId;
                $duplicado=DB::table('tipos')->where('padre_id',$padre)->where('nombre',$valores['nombre']);
                if ($id) $duplicado->where('id','<>',$id);
                if ($duplicado->exists()) throw ValidationException::withMessages(['nombre'=>'Ya existe esta denominación en el grupo.']);
                if ($antes) {
                    DB::table('tipos')->where('id',$id)->update($cambios);
                    $codigo=$antes->codigo;
                } else {
                    $politica=DB::table('politicas_tipo')->where('clave','local_67_opcion')->where('activo',1)->whereNull('deleted_at')->value('id');
                    abort_unless($politica,409,'Revisa la política de las opciones nuevas.');
                    $codigo=$this->siguienteCodigo($grupo);
                    $id=DB::table('tipos')->insertGetId($valores+['codigo'=>$codigo,'padre_id'=>$grupoId,'politica_id'=>$politica]);
                    DB::table('procedencias_tipo')->insert(['tipo_id'=>$id,'autor_id'=>$actor,'modalidad_incorporacion'=>'extension',
                        'referencia_fuente'=>'CU-022 · Mantenimiento del catálogo','codigo_en_fuente'=>$codigo,'fundamento'=>$datos['fundamento']]);
                }
                $accion=$antes?'editar_tipo':'crear_tipo';
                if (isset($cambios['activo'])) $accion=$cambios['activo'] ? 'activar_tipo' : 'desactivar_tipo';
                DB::table('historial_config_local_64')->insert(['actor_id'=>$actor,'destino_id'=>$actor,'accion'=>$accion,
                    'detalle'=>json_encode(['codigo'=>$codigo,'padre_id'=>$padre,'antes'=>$antes,'despues'=>$valores,'fundamento'=>$datos['fundamento']],JSON_THROW_ON_ERROR)]);
                $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                $aud=function ($codigo) {
                    $id=$this->catalogo()->where('codigo',$codigo)->value('id');
                    abort_unless($id,409,'Revisa el catálogo de auditoría.');
                    return $id;
                };
                DB::table('auditorias')->insert(['actor_id'=>$actor,'referencia_actor'=>$usuario,'referencia_elemento'=>'tipo:'.$codigo,
                    'contexto_actuacion'=>$accion,'referencia_origen'=>'catalogo.web.local','referencia_fuente'=>$usuario.' · '.$valores['nombre'],
                    'referencia_correlacion'=>(string)Str::uuid(),'referencia_condiciones'=>'CU-022 · política del nodo',
                    'fundamento_registro'=>$datos['fundamento'],'created_at'=>now('UTC'),'accion_auditoria_id'=>$aud($antes?'0110000002':'0110000001'),
                    'origen_auditoria_id'=>$aud('0113000001'),'resultado_auditoria_id'=>$aud('0118000001')]);
            },3);
        } catch (UniqueConstraintViolationException $error) {
            throw ValidationException::withMessages(['nombre'=>'Ya existe la referencia. Vuelve a abrir el grupo.']);
        }
    }
}
