<?php

namespace App\Services;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class DatosPersonaLocal
{
    private function fechas($persona)
    {
        return DB::table('v_fechas_persona_local_62')->where('entidad_id',$persona)->where('v_fechas_persona_local_62.activo',1)->whereNull('v_fechas_persona_local_62.deleted_at');
    }

    public function consultar($persona, $empresa): array
    {
        $fechas = $persona ? $this->fechas($persona)->join('tipos','tipos.id','=','tipo_fecha_id')
            ->orderBy('anio')->orderBy('mes')->orderBy('dia')->get(['tipo_fecha_id','tipos.nombre','anio','mes','dia']) : collect();
        $alumno = $persona ? DB::table('alumnos')->where('id',$persona)->first(['codigo_alumno','observaciones_academicas']) : null;
        return [
            'fechasPersona'=>$fechas,
            'academico'=>$alumno ?? ($persona ? DB::table('datos_previos_alumno_local_62')->where('persona_id',$persona)->first() : null),
            'prioridad'=>$persona ? DB::table('prioridades_persona_local_62')->where('persona_id',$persona)->where('empresa_id',$empresa)->value('prioridad_id') : null,
        ];
    }

    private function tipo($id, string $grupo)
    {
        return DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('g.codigo',$grupo)
            ->where('g.activo',1)->whereNull('g.deleted_at')->where('t.activo',1)->whereNull('t.deleted_at')->where('t.id',$id)->value('t.codigo');
    }

    public function guardar($persona, $empresa, array $datos): void
    {
        if (array_key_exists('prioridad_id',$datos)) {
            $clave = ['persona_id'=>$persona,'empresa_id'=>$empresa];
            $tabla = DB::table('prioridades_persona_local_62');
            if ($datos['prioridad_id'] === null) {
                $tabla->where($clave)->delete();
            } elseif ($this->tipo($datos['prioridad_id'],'511200')) {
                $tabla->updateOrInsert($clave,['prioridad_id'=>$datos['prioridad_id']]);
            } else {
                throw ValidationException::withMessages(['prioridad_id'=>'Selecciona una prioridad de comunicación vigente.']);
            }
        }

        foreach ($datos['fechas_personales'] ?? [] as $id=>$fecha) {
            if ($fecha === null) continue;
            $codigo = $this->tipo($id,'222200');
            if (!$codigo) throw ValidationException::withMessages(['fechas_personales'=>'Selecciona una clase de fecha personal vigente.']);
            $nacimiento = $codigo === '2222000001';
            if ($nacimiento && $fecha > now('Europe/Madrid')->toDateString()) {
                throw ValidationException::withMessages(['fechas_personales'=>'El nacimiento no puede ser posterior a hoy.']);
            }
            [$anio,$mes,$dia] = array_map('intval',explode('-',$fecha));
            $valores = compact('anio','mes','dia');
            $existentes = $this->fechas($persona)->where('tipo_fecha_id',$id);
            if ((clone $existentes)->where($valores)->exists()) continue;
            $previa = null;
            if ($nacimiento) {
                $filas = $existentes->get(['id','referencia_contexto']);
                if ($filas->count()>1) throw ValidationException::withMessages(['fechas_personales'=>'Hay varios nacimientos activos. Revisa el histórico.']);
                $previa = $filas->first();
                if ($previa) $existentes->where('id',$previa->id)->update(['activo'=>0]);
            }
            DB::table('v_fechas_persona_local_62')->insert($valores + ['entidad_type'=>'persona','entidad_id'=>$persona,
                'tipo_fecha_id'=>$id,'rectificada_id'=>$previa?->id,'referencia_contexto'=>$previa?->referencia_contexto]);
        }
        $academicos = array_intersect_key($datos,array_flip(['codigo_alumno','observaciones_academicas']));
        if (!$academicos) return;
        $alumno = DB::table('alumnos')->where('id',$persona);
        if ((clone $alumno)->exists()) {
            try {
                $alumno->update($academicos);
            } catch (UniqueConstraintViolationException $e) {
                throw ValidationException::withMessages(['codigo_alumno'=>'El código académico ya está asignado.']);
            }
        } elseif (array_filter($academicos,static fn($v)=>$v !== null)) {
            DB::table('datos_previos_alumno_local_62')->updateOrInsert(['persona_id'=>$persona],$academicos);
        } else {
            DB::table('datos_previos_alumno_local_62')->where('persona_id',$persona)->delete();
        }
    }

    public static function aplicarAlIncorporar($persona): void
    {
        $tabla = DB::table('datos_previos_alumno_local_62')->where('persona_id',$persona);
        $previos = (clone $tabla)->first(['codigo_alumno','observaciones_academicas']);
        if (!$previos) return;
        try {
            DB::table('alumnos')->where('id',$persona)->update((array)$previos);
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['persona'=>'El código académico ya está asignado. Corrígelo en la ficha de Persona.']);
        }
        $tabla->delete();
    }
}
