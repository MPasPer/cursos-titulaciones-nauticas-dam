<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ContactosPersonaLocal
{
    public const MEDIOS = [
        'telefono'=>['telefonos','numero','tipo_telefono_id','130100'],
        'correo'=>['emails','email','tipo_email_id','130000'],
        'direccion'=>['direcciones','via','tipo_direccion_id','140000'],
    ];

    public static function direccionesPersonales()
    {
        return DB::table('direcciones_persona_tipos_local_70')->select('tipo_id');
    }

    private function medios(string $tabla, int $persona)
    {
        return DB::table($tabla)->where('entidad_type','persona')->where('entidad_id',$persona)
            ->where('activo',1)->whereNull('deleted_at');
    }

    public function consultar(?int $persona, int $empresa): array
    {
        $destinos = [];
        $direcciones = [];
        $mediosEditables = [];
        if ($persona) {
            foreach (self::MEDIOS as $clase=>[$tabla,$campo]) {
                foreach ($this->medios($tabla,$persona)->orderBy('id')->get() as $fila) {
                    $mediosEditables[$clase][] = ['fila'=>$fila,'sello'=>hash('sha256',json_encode($fila,JSON_THROW_ON_ERROR))];
                    if ($clase === 'direccion') {
                        $direcciones[] = implode(', ',array_filter([$fila->via,$fila->numero,$fila->bloque,$fila->portal,$fila->piso,$fila->puerta,$fila->codigo_postal,$fila->localidad,$fila->provincia,$fila->pais,$fila->referencia_localizacion]));
                    } else {
                        $destinos[$clase.':'.$fila->id] = $clase==='telefono' ? TelefonoPresentacion::mostrar($fila->$campo) : $fila->$campo;
                    }
                }
            }
        }
        $perfil = [];
        if ($persona) {
            foreach (DB::table('destinos_persona_local_56')->where('persona_id',$persona)->where('empresa_id',$empresa)->get() as $fila) {
                $perfil[$fila->modalidad] = $fila->sin_opcionales ? 'sin_opcionales'
                    : ($fila->telefono_id ? 'telefono:'.$fila->telefono_id : 'correo:'.$fila->email_id);
            }
        }
        return [
            'destinos'=>$destinos,'direcciones'=>$direcciones,'mediosEditables'=>$mediosEditables,
            'perfilContacto'=>$perfil,
            'sinSegundo'=>$persona ? DB::table('personas')->where('id',$persona)->value('sin_segundo_apellido') : null,
            'notasPersona'=>$persona ? DB::table('personas')->where('id',$persona)->value('observaciones') : null,
        ];
    }

    private function fallo(string $campo, string $mensaje): never
    {
        throw ValidationException::withMessages([$campo=>$mensaje]);
    }

    public function guardar(int $persona, array $datos, array $ctx): void
    {
        foreach ($datos['guardados'] ?? [] as $clase=>$entradas) {
            [$tabla,$valor,$tipo,$grupo] = self::MEDIOS[$clase];
            foreach ($entradas as $id=>$entrada) {
                $consulta = $this->medios($tabla,$persona)->where('id',$id);
                $previo = (clone $consulta)->lockForUpdate()->first();
                abort_unless($previo && hash_equals(hash('sha256',json_encode($previo,JSON_THROW_ON_ERROR)),$entrada['sello']),409,
                    'El contacto ha cambiado. Abre de nuevo la ficha.');
                $cambios = $entrada;
                $retirar=!empty($entrada['retirar']);
                unset($cambios['sello'],$cambios['retirar'],$cambios['tipo']);
                if ($retirar) {
                    if ($clase!=='direccion' && DB::table('destinos_persona_local_56')->where('persona_id',$persona)
                        ->where('empresa_id','<>',$ctx['empresaId'])->where($clase==='correo'?'email_id':'telefono_id',$id)->exists()) {
                        $this->fallo('guardados','Este contacto se usa para avisos en otra empresa. Revisa primero su destino.');
                    }
                    $cambios=['activo'=>0];
                } elseif (isset($entrada['tipo']) && $entrada['tipo']!=$previo->$tipo) {
                    $vigente=DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('t.id',$entrada['tipo'])
                        ->when($clase==='direccion', fn ($q)=>$q->whereIn('t.id',self::direccionesPersonales()))
                    ->where('g.codigo',$grupo)->where('t.activo',1)->where('g.activo',1)->whereNull('t.deleted_at')->whereNull('g.deleted_at')->exists();
                    if (!$vigente) $this->fallo('guardados','Selecciona un tipo vigente para este contacto.');
                    $cambios[$tipo]=$entrada['tipo'];
                }
                if ($clase==='telefono' && isset($cambios['numero']) && $cambios['numero']===TelefonoPresentacion::mostrar($previo->numero)) {
                    $cambios['numero']=$previo->numero;
                }
                if ($clase==='telefono' && isset($cambios['numero']) && $cambios['numero']!==$previo->numero &&
                    !preg_match('/^\+[1-9][0-9]{0,2} [0-9]+$/D',TelefonoPresentacion::mostrar($cambios['numero']))) {
                    $this->fallo('guardados','Indica el prefijo y el número. Ejemplo: +34 600123456.');
                }
                if (!array_filter($cambios,static fn($v,$k)=>(string)$v !== (string)($previo->$k ?? null),ARRAY_FILTER_USE_BOTH)) continue;
                if (!$retirar && !filled($cambios[$valor] ?? null) && ($clase!=='direccion' || !filled($cambios['referencia_localizacion'] ?? null))) {
                    $this->fallo('guardados','Completa el valor del contacto que has modificado.');
                }
                $anterior = DB::table('versiones_'.$tabla)->where('registro_id',$id)->orderByDesc('numero_version')->first(['id','numero_version']);
                $captura=(array)$previo;
                unset($captura['id'],$captura['activo'],$captura['created_at'],$captura['updated_at'],$captura['deleted_at']);
                if (!$anterior) {
                    $anterior=(object)['id'=>$this->versionInicial($tabla,$id,$captura,$ctx,null,'Estado anterior a la edición'),'numero_version'=>1];
                }
                $consulta->update($cambios);
                unset($cambios['activo']);
                $this->versionInicial($tabla,$id,array_replace($captura,$cambios),$ctx,$anterior,
                    $retirar?'Retirada del medio de contacto':'Edición del medio de contacto',!$retirar);
            }
        }
        $antes = $this->consultar($persona,$ctx['empresaId']);
        $disponibles = $antes['destinos'];
        $nuevos = [];
        foreach (self::MEDIOS as $clase=>[$tabla,$campo,$tipo,$grupo]) {
            $primero=['valor'=>$datos[$clase] ?? null,'tipo'=>$datos[$tipo] ?? null];
            foreach (['numero', 'bloque', 'portal', 'piso', 'puerta', 'codigo_postal', 'localidad', 'provincia', 'pais', 'referencia_localizacion'] as $detalle) $primero[$detalle]=$datos['dir_'.$detalle] ?? null;
            if ($clase==='telefono') $primero['extension']=$datos['tel_extension'] ?? null;
            $entradas=['nuevo_'.$clase=>$primero];
            foreach ($datos['adicionales'][$clase] ?? [] as $indice=>$extra) {
                if (!is_array($extra) || !ctype_digit((string)$indice)) $this->fallo('adicionales','Revisa las filas adicionales.');
                $entradas['extra_'.$clase.'_'.$indice]=$extra;
            }
            foreach ($entradas as $claveNueva=>$entrada) {
                if (!filled($entrada['valor'] ?? null)) {
                    if ($clase==='direccion' && array_filter(array_intersect_key($entrada,array_flip(['numero', 'bloque', 'portal', 'piso', 'puerta', 'codigo_postal', 'localidad', 'provincia', 'pais', 'referencia_localizacion'])))) $this->fallo('direccion','Completa la vía de la dirección.');
                    continue;
                }

                $valido = DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')
                    ->when($clase==='direccion', fn ($q)=>$q->whereIn('t.id',self::direccionesPersonales()))
                    ->where('g.codigo',$grupo)->where('t.id',$entrada['tipo'] ?? 0)
                    ->where('t.activo',1)->where('g.activo',1)->whereNull('t.deleted_at')->whereNull('g.deleted_at')->exists();
                if (!$valido) $this->fallo($tipo,'Selecciona un tipo vigente para el dato de contacto.');
                if ($clase==='telefono' && !preg_match('/^\+[1-9][0-9]{0,2} [0-9]+$/D',TelefonoPresentacion::mostrar($entrada['valor'])))
                    $this->fallo('telefono','Indica el prefijo del país y el número. Ejemplos: +34 600123456 o +33 612345678.');
                $fila = ['entidad_type'=>'persona','entidad_id'=>$persona,$campo=>$entrada['valor'],$tipo=>$entrada['tipo']];
                if ($clase === 'direccion') {
                    foreach (['numero', 'bloque', 'portal', 'piso', 'puerta', 'codigo_postal', 'localidad', 'provincia', 'pais', 'referencia_localizacion'] as $detalle) $fila[$detalle] = $entrada[$detalle] ?? null;
                }
                if (filled($entrada['notas'] ?? null)) $fila['observaciones']=$entrada['notas'];
                if ($clase==='telefono' && filled($entrada['extension'] ?? null)) $fila['extension']=$entrada['extension'];
                $existente = $this->medios($tabla,$persona)->where($fila)->value('id');
                if (!$existente) {
                    $existente = DB::table($tabla)->insertGetId($fila);
                    $this->versionInicial($tabla,$existente,$fila,$ctx);
                }
                if ($clase !== 'direccion') {
                    $clave = $clase.':'.$existente;
                    $nuevos[$claveNueva] = $clave;
                    $disponibles[$clave] = $entrada['valor'];
                }
            }
        }
        if (!$disponibles) $this->fallo('telefono','Añade al menos un teléfono o un correo a la Persona.');

        foreach (['automatico','manual'] as $modo) {
            $valor = $datos[$modo];
            $valor = $nuevos[$valor] ?? $valor;
            if ($valor !== 'sin_opcionales' && !array_key_exists($valor,$disponibles)) {
                $this->fallo($modo,'Elige un destino activo de esta persona o indica que no desea avisos opcionales.');
            }
            $partes = explode(':',$valor,2);
            DB::table('destinos_persona_local_56')->updateOrInsert(['persona_id'=>$persona,'empresa_id'=>$ctx['empresaId'],'modalidad'=>$modo],[
                'sin_opcionales'=>$valor==='sin_opcionales','telefono_id'=>$partes[0]==='telefono' ? (int) $partes[1] : null,
                'email_id'=>$partes[0]==='correo' ? (int) $partes[1] : null,
            ]);
        }
        $existente = DB::table('preferencias_comunicacion')->where('persona_id',$persona)->first();
        if (!$existente) {
            DB::table('preferencias_comunicacion')->insert([
                'persona_id'=>$persona,'contexto_preferencias'=>'Atención de la Persona en formación',
                'reglas'=>json_encode(['version'=>1,'reglas'=>[]],JSON_THROW_ON_ERROR),
                'referencia_condiciones'=>'Configuración efectiva y reglas personales aplicables al envío',
                'referencia_fuente'=>'Ficha de Persona · '.$ctx['empresa'],
                'fundamento_registro'=>'Elección expresa de destinos para comunicaciones automáticas y manuales',
            ]);
        }

    }

    private function versionInicial(string $tabla,int $id,array $fila,array $ctx,?object $anterior=null,string $motivo='Alta del medio en la ficha de Persona',bool $activo=true): int
    {
        $ref = (string) Str::uuid();
        $contenido = json_encode(['uso'=>'contacto.contexto_version','empresa'=>$ctx['empresa'],'origen'=>'ficha_persona','registro'=>$id,'tabla'=>$tabla],JSON_THROW_ON_ERROR);
        $contexto = DB::table('contenidos_conservados')->insertGetId([
            'referencia'=>$ref,'tipo_medio'=>'application/json','codificacion'=>'UTF-8','contenido'=>$contenido,
            'longitud_bytes'=>strlen($contenido),'algoritmo_huella'=>'sha256','huella'=>hash('sha256',$contenido),
            'referencia_fuente'=>'Ficha de Persona','fundamento_conservacion'=>'Contexto del alta del medio de contacto',
        ]);
        return DB::table('versiones_'.$tabla)->insertGetId($fila + ($anterior ? ['version_anterior_id'=>$anterior->id] : []) + [
            'registro_id'=>$id,'numero_version'=>1+($anterior->numero_version ?? 0),'actor_usuario_id'=>$ctx['usuario'],'referencia_actuacion'=>$ref,
            'origen_actuacion'=>'ficha_persona','fundamento_actuacion'=>$motivo,
            'contenido_contexto_id'=>$contexto,'activo_registro'=>(int)$activo,
        ]);
    }
}
