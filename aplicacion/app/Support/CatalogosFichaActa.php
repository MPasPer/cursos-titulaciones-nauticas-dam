<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CatalogosFichaActa
{
    public const CAMPOS = [
        'practica'=>['nombre'=>'Nombre de la práctica'],
        'convocatoria'=>['nombre'=>'Nombre de la convocatoria','organismo_competente'=>'Organismo competente','ambito_aplicacion'=>'Ámbito','contexto_condiciones'=>'Condiciones','referencia_fuente_oficial'=>'Fuente oficial','fundamento_registro'=>'Fundamento del registro'],
        'lugar'=>['nombre'=>'Nombre del lugar','contexto_localizacion'=>'Localización','referencia_condiciones'=>'Condiciones de utilización','referencia_fuente'=>'Fuente','fundamento_registro'=>'Fundamento del registro'],
        'normativa'=>['denominacion'=>'Denominación','referencia_oficial'=>'Referencia oficial'],
    ];
    private const TABLAS = ['practica'=>'practicas','convocatoria'=>'titulos_convocatorias_examen','lugar'=>'lugares_examen','normativa'=>'normativas'];

    public static function disponibles(string $clave, ?int $titulo)
    {
        $consulta=DB::table(self::TABLAS[$clave])->where('activo',1)->whereNull('deleted_at');
        if($clave==='practica'){
            $consulta->where(function($q){
                $q->whereNull('tipo_practica_id')->orWhereIn('tipo_practica_id',self::tiposDelGrupo('211300')->select('t.id'));
            });
        }
        if($clave==='convocatoria')$consulta->where('titulo_id',$titulo);
        return $consulta;
    }

    public static function listas(?int $titulo): array
    {
        $listas=[];
        foreach(array_keys(self::TABLAS) as $clave){
            $nombre=$clave==='normativa'?'denominacion':'nombre';
            if($clave==='practica'){
                $listas[$clave]=self::disponibles($clave,$titulo)->orderBy('nombre')->orderBy('id')
                    ->get(['id','nombre','tipo_practica_id']);
                continue;
            }
            $listas[$clave]=self::disponibles($clave,$titulo)->orderBy($nombre)->orderBy('id')->get(['id',$nombre.' as nombre']);
        }
        return $listas;
    }

    public static function tiposDelGrupo(string $codigo)
    {
        return DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('g.codigo',$codigo)
            ->where('g.activo',1)->whereNull('g.deleted_at')->where('t.activo',1)->whereNull('t.deleted_at');
    }

    public static function crear(Request $r,string $clave,?int $titulo): int
    {
        $reglas=[];
        foreach(self::CAMPOS[$clave] as $campo=>$etiqueta){
            $reglas[$campo]=in_array($campo,['nombre','denominacion','organismo_competente'],true)?'required|string|max:255':'required|string|max:6000';
        }
        $datos=$r->validate($reglas);
        if($clave==='practica'){
            $tipo=$r->validate(['tipo_practica_id'=>'required|integer'])['tipo_practica_id'];
            abort_unless(self::tiposDelGrupo('211300')->where('t.id',$tipo)->select('t.id')->exists(),422);
            $datos['tipo_practica_id']=$tipo;
        }
        if($clave==='convocatoria'){
            abort_unless($titulo,422);
            $datos['titulo_id']=$titulo;
        }
        if(self::disponibles($clave,$titulo)->where($datos)->select('id')->exists()){
            throw ValidationException::withMessages(['catalogo'=>'Este registro ya existe. Selecciónalo en el catálogo.']);
        }
        return DB::table(self::TABLAS[$clave])->insertGetId($datos);
    }
}
