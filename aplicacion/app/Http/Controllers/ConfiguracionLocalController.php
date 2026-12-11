<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ConfiguracionLocalController extends Controller
{
    private function contexto(Request $request): array
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver')==='file',503);
        $usuario=$request->session()->get('acceso.usuario');
        if (!$usuario) abort(redirect()->route('acceso.formulario'));
        $asignadas=DB::table('v_empresas_usuario_64')->where('usuario_id',$usuario)->orderByDesc('principal')->get();
        abort_if($asignadas->isEmpty(),403);
        $empresa=$asignadas->firstWhere('codigo',session('escritorio.empresa')) ?? $asignadas->first();
        return [$usuario,$empresa];
    }

    private function registrar(int $actor,int $destino,string $accion,array $detalle): void
    {
        DB::table('historial_config_local_64')->insert(['actor_id'=>$actor,'destino_id'=>$destino,
            'accion'=>$accion,'detalle'=>json_encode($detalle,JSON_THROW_ON_ERROR)]);
    }

    private function administrador(Request $request): int
    {
        [$usuario,$empresa]=$this->contexto($request);
        abort_unless(DB::table('v_perfiles_escritorio_local_52')->where('usuario_id',$usuario)
            ->where('empresa',$empresa->codigo)->where('perfil','administrador_sistema')->exists(),403);
        return (int)$usuario;
    }

    public function mantenerTipos(Request $request,int $grupo,\App\Services\MantenimientoTipos $catalogo)
    {
        $actor=$this->administrador($request);
        if ($request->isMethod('post')) {
            $datos=$request->validate([
                'activo'=>'sometimes|required_with:tipo|boolean','tipo'=>'nullable|integer|min:1','nombre'=>'required|string|max:255',
                'descripcion'=>'nullable|string|max:6000','orden'=>'required|integer|min:0|max:2147483647',
                'fundamento'=>'required|string|max:1000','revision'=>'required_with:tipo|nullable|string|size:64',
            ]);
            $catalogo->guardar($grupo,$actor,$datos);
            return redirect()->route('ajustes.tipos.mantener',$grupo)->with('estado','Catálogo actualizado.');
        }
        return response()->view('acceso.mantenimiento-tipos',$catalogo->pantalla($grupo))
            ->header('Cache-Control','private, no-store');
    }

    public function empresas(Request $request)
    {
        [$actor,$actual]=$this->contexto($request);
        abort_unless(DB::table('v_perfiles_escritorio_local_52')->where('usuario_id',$actor)
            ->where('empresa',$actual->codigo)->where('perfil','administrador_sistema')->exists(),403);
        $empresas=DB::table('empresas')->whereIn('codigo',['prueba_ambito_a','prueba_ambito_b'])
            ->where('activo',1)->whereNull('deleted_at')->get(['id','nombre_comercial','razon_social','logotipo'])->keyBy('id');
        $usuarios=DB::table('usuarios')->where('activo',1)->whereNull('deleted_at')->orderBy('username')->get(['id','username'])->keyBy('id');
        $seleccion=$request->validate(['usuario'=>'nullable|integer|min:1'])['usuario'] ?? $actor;
        abort_unless($usuarios->has($seleccion),404);
        $politica=DB::table('acceso_empresa_local_64')->where('usuario_id',$seleccion)->first();
        if ($request->isMethod('post')) {
            if ($request->input('accion')==='marca') {
                $datos=$request->validate(['empresa_id'=>'required|integer','nombre_comercial'=>'required|string|max:255',
                    'logotipo'=>['nullable','string','max:120','regex:/\A[a-zA-Z0-9_-]+\.(?:png|jpg|webp)\z/']]);
                abort_unless($empresas->has($datos['empresa_id']),422);
                abort_if(!empty($datos['logotipo']) && !is_file(public_path('imagenes/'.$datos['logotipo'])),422,'No existe la imagen en public/imagenes.');
                DB::transaction(function () use ($actor,$datos) {
                    DB::table('empresas')->where('id',$datos['empresa_id'])->update(['nombre_comercial'=>$datos['nombre_comercial'],'logotipo'=>$datos['logotipo'] ?? null]);
                    $this->registrar($actor,$actor,'identidad_empresa',$datos);
                });
                return redirect()->route('acceso.panel')->with('estado','Identidad de empresa actualizada.');
            }
            $datos=$request->validate(['principal_id'=>'required|integer','adicional_id'=>'nullable|integer|different:principal_id',
                'preferencias'=>'required|in:ninguno,lectura,modificacion']);
            abort_unless($empresas->has($datos['principal_id']) && (empty($datos['adicional_id']) || $empresas->has($datos['adicional_id'])),422);
            DB::transaction(function () use ($actor,$seleccion,$datos) {
                DB::table('acceso_empresa_local_64')->updateOrInsert(['usuario_id'=>$seleccion],$datos+['adicional_id'=>null]);
                $this->registrar($actor,$seleccion,'asignacion_empresa',$datos);
            });
            return redirect()->route('ajustes.empresas',['usuario'=>$seleccion])->with('estado','Asignación guardada.');
        }
        return response()->view('acceso.empresas',compact('usuarios','empresas','politica','seleccion'))->header('Cache-Control','no-store');
    }

    public function catalogos(Request $request,string $seccion)
    {
        [$usuario,$empresa]=$this->contexto($request);
        abort_unless(DB::table('v_perfiles_escritorio_local_52')->where('usuario_id',$usuario)
            ->where('empresa',$empresa->codigo)->where('perfil','administrador_sistema')->exists(),403);
        $tipos=DB::table('tipos')->whereNull('deleted_at')->orderBy('orden')->orderBy('codigo');
        $entrada=$request->validate(['grupo'=>'nullable|integer|min:1']);
        $grupo=null;
        if ($seccion==='calendario') {
            $anclas=config('catalogos_escritorio.calendario');
            $raices=(clone $tipos)->whereIn('codigo',$anclas)->get(['id','nombre','activo']);
        } else {
            $raices=(clone $tipos)->whereNull('padre_id')->get(['id','nombre','activo']);
        }
        $filas=collect();
        if (isset($entrada['grupo'])) {
            $grupo=(clone $tipos)->where('id',$entrada['grupo'])->first(['id','nombre','padre_id','activo']);
            abort_unless($grupo,404);
            $antepasado=$grupo;
            $vistos=[];
            while (!$raices->contains('id',$antepasado->id)) {
                abort_if(!$antepasado->padre_id || isset($vistos[$antepasado->id]),404);
                $vistos[$antepasado->id]=true;
                $antepasado=(clone $tipos)->where('id',$antepasado->padre_id)->first(['id','padre_id']);
                abort_unless($antepasado,404);
            }
            $filas=(clone $tipos)->where('padre_id',$grupo->id)->get(['id','nombre','activo']);
        }
        $visibles=$grupo ? $filas : $raices;
        $conHijos=DB::table('tipos')->whereIn('padre_id',$visibles->pluck('id'))
            ->whereNull('deleted_at')->distinct()->pluck('padre_id')->flip();
        return response()->view('acceso.catalogos',compact('seccion','grupo','raices','filas','conHijos'))->header('Cache-Control','private, no-store');
    }

    public function personal(Request $request)
    {
        [$actor,$empresa]=$this->contexto($request);
        abort_if($empresa->preferencias==='ninguno',403);
        if ($request->isMethod('post')) {
            abort_unless($empresa->preferencias==='modificacion',403);
            $datos=$request->validate(['tema'=>'required|in:mar,tierra,arena,contraste','orden'=>'required|in:grupo,nombre,codigo']);
            DB::transaction(function () use ($actor,$datos) {
                DB::table('ajustes_usuario_local_64')->updateOrInsert(['usuario_id'=>$actor],$datos);
                $this->registrar($actor,$actor,'preferencias',$datos);
            });
            return redirect()->route('ajustes.personal')->with('estado','Preferencias guardadas.');
        }
        $ajustes=DB::table('ajustes_usuario_local_64')->where('usuario_id',$actor)->first();
        return response()->view('acceso.preferencias',compact('empresa','ajustes'))->header('Cache-Control','no-store');
    }

    public function selector(Request $request)
    {
        [$actor,$empresa]=$this->contexto($request);
        $datos=$request->validate(['pantalla'=>['required','string','max:120','regex:/^[a-zA-Z0-9._-]+$/']]);
        $clave=['usuario_id'=>$actor,'pantalla'=>$datos['pantalla']];
        if ($request->isMethod('post')) {
            abort_unless($empresa->preferencias==='modificacion',403);
            $orden=$request->validate(['selector'=>'required|string|max:100','orden'=>'nullable|in:grupo,nombre,codigo']);
            $clave['selector']=$orden['selector'];
            if (empty($orden['orden'])) DB::table('orden_selector_local_64')->where($clave)->delete();
            else DB::table('orden_selector_local_64')->upsert([$clave+['orden'=>$orden['orden']]],array_keys($clave),['orden']);
            return response()->noContent();
        }
        $permitido=$empresa->preferencias!=='ninguno';
        $general=$permitido ? DB::table('ajustes_usuario_local_64')->where('usuario_id',$actor)->first() : null;
        return response()->json(['tema'=>$general->tema ?? 'mar','orden'=>$general->orden ?? null,
            'editable'=>$empresa->preferencias==='modificacion','selectores'=>$permitido ? DB::table('orden_selector_local_64')->where($clave)->pluck('orden','selector') : []])->header('Cache-Control','private, no-store');
    }

    private function tiposAgenda(int $usuario)
    {
        $personal = DB::table('colores_agenda_83')->where('usuario_id', $usuario)->pluck('color', 'tipo_id');
        $paleta = ['#17617d','#76508c','#1a704f','#934b21','#93486f','#405aa1','#635a25'];
        return DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')
            ->whereIn('g.codigo',['510000','510001'])->whereNull('t.deleted_at')
            ->orderBy('t.nombre')->get(['t.id','t.nombre','t.codigo','t.activo'])
            ->each(function ($tipo) use ($personal,$paleta) {
                $tipo->color = $personal[$tipo->id] ?? $paleta[abs(crc32($tipo->codigo)) % count($paleta)];
            });
    }

    public function agenda(Request $request)
    {
        [$usuario,$empresa] = $this->contexto($request);
        $rango = $request->validate(['desde'=>'required|date_format:Y-m-d','hasta'=>'required|date_format:Y-m-d|after_or_equal:desde']);
        abort_if((new \DateTimeImmutable($rango['desde']))->diff(new \DateTimeImmutable($rango['hasta']))->days > 100,422);
        $eventos = DB::table('v_agenda_asignada_83')->where('usuario_id',$usuario)->where('empresa_id',$empresa->id)
            ->where('inicio','<=',$rango['hasta'])->where('fin','>=',$rango['desde'])
            ->orderBy('inicio')->orderBy('hora_inicio')->orderBy('titulo')
            ->get(['titulo','tipo_id','inicio','fin','hora_inicio','hora_fin','todo_el_dia']);
        return response()->json(['tipos'=>$this->tiposAgenda($usuario),'eventos'=>$eventos])->header('Cache-Control','private, no-store');
    }

    public function coloresAgenda(Request $request)
    {
        [$usuario,$empresa] = $this->contexto($request);
        abort_if($empresa->preferencias === 'ninguno',403);
        $tipos = $this->tiposAgenda($usuario);
        if ($request->isMethod('post')) {
            abort_unless($empresa->preferencias === 'modificacion',403);
            $datos = $request->validate(['colores'=>'required|array','colores.*'=>['required','regex:/^#[0-9a-f]{6}$/i']]);
            $admitidos = $tipos->where('activo',1)->keyBy('id');
            DB::transaction(function () use ($datos,$admitidos,$usuario) {
                foreach ($datos['colores'] as $id=>$color) {
                    abort_unless($admitidos->has($id),422);
                    DB::table('colores_agenda_83')->upsert([['usuario_id'=>$usuario,'tipo_id'=>$id,'color'=>$color]],['usuario_id','tipo_id'],['color']);
                }
                $this->registrar($usuario,$usuario,'colores_calendario',$datos['colores']);
            });
            return redirect()->route('agenda.colores')->with('estado','Colores guardados.');
        }
        return response()->view('acceso.colores83',compact('empresa','tipos'))->header('Cache-Control','private, no-store');
    }
}
