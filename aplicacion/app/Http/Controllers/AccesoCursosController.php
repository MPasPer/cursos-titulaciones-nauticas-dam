<?php

namespace App\Http\Controllers;

use App\Services\AccesoCursos;
use App\Services\EscritorioCursos;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final class AccesoCursosController extends Controller
{
    private function entorno(): void
    {
        $valido = app()->environment('local') && config('session.driver') === 'file';
        abort_unless($valido || app()->environment('testing'),503);
    }

    private function empresasDisponibles()
    {
        return DB::table('empresas')->whereIn('codigo',array_keys(EscritorioCursos::EMPRESAS))
            ->where('activo',1)->whereNull('deleted_at');
    }

    public function comprobarRecursos()
    {
        $this->entorno();
        try {
            $listo=\Illuminate\Support\Facades\Artisan::call('cursos:comprobar-entorno',[
                '--base'=>'cursos_nauticos_pruebas','--puerto'=>'3316','--tipos-minimos'=>1099,
            ])===0;
        } catch (Throwable $error) {
            $listo=false;
        }
        return response()->json(['disponible'=>$listo],$listo ? 200 : 503)
            ->header('Cache-Control','no-store');
    }

    public function titulosPortada()
    {
        $this->entorno();
        try {
            $titulos=DB::table('titulos')->where('activo',1)->whereNull('deleted_at')
            ->whereIn('abreviatura',config('catalogos_escritorio.portada'))->orderBy('nombre')
            ->get(['nombre','abreviatura']);
        } catch (Throwable $error) {
            return response()->json([],503)->header('Cache-Control','no-store');
        }
        return response()->json($titulos)->header('Cache-Control','no-store');
    }

    public function empresasPublicas(Request $request)
    {
        $this->entorno();
        try {
            $empresas=$this->empresasDisponibles()->select('codigo')
            ->selectRaw("COALESCE(NULLIF(nombre_comercial,''),razon_social) AS nombre")
            ->orderBy('nombre')->get();
        } catch (Throwable $error) {
            if ($request->expectsJson()) return response()->json([],503)->header('Cache-Control','no-store');
            return response()->view('inicio',['falloLista'=>true],503)->header('Cache-Control','no-store');
        }
        if ($request->expectsJson()) return response()->json($empresas)->header('Cache-Control','no-store');
        return response()->view('inicio',compact('empresas'))->header('Cache-Control','no-store');
    }

    public function formulario(Request $request)
    {
        $this->entorno();
        if ($request->session()->has('acceso.usuario')) return redirect()->route('acceso.panel');
        $codigo=$request->query('empresa');
        if (!is_string($codigo) || $codigo==='') return redirect('/');
        try {
            $fila=$this->empresasDisponibles()->where('codigo',$codigo)->first(['codigo','nombre_comercial','razon_social','logotipo']);
        } catch (Throwable $error) {
            return redirect('/')->withErrors(['empresa'=>'La empresa no está disponible. Comprueba el estado del sistema.']);
        }
        if (!$fila) return redirect('/')->withErrors(['empresa'=>'Elige una empresa disponible.']);
        $marcaAcceso=['nombre'=>$fila->nombre_comercial ?: $fila->razon_social,'logotipo'=>$fila->logotipo];
        return response()->view('acceso.formulario',['marcaAcceso'=>$marcaAcceso,'empresa'=>$codigo])->header('Cache-Control','no-store, private');
    }

    public function iniciar(Request $request, AccesoCursos $acceso)
    {
        $this->entorno();
        if ($request->session()->has('acceso.usuario')) return redirect()->route('acceso.panel');
        $empresa=$request->input('empresa');
        if (!is_string($empresa) || !array_key_exists($empresa,EscritorioCursos::EMPRESAS)) return redirect('/')->withErrors(['empresa'=>'Selecciona la empresa para iniciar sesión.']);
        $nombre = $request->input('username');
        $clave = $request->input('password');
        try {
            $id = $acceso->autenticar(is_string($nombre) && mb_strlen($nombre)<=100 ? $nombre : '',
                is_string($clave) && strlen($clave)<=4096 ? $clave : '', $empresa);
            if ($id !== null) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                $request->session()->put('acceso.usuario',$id);
                $request->session()->put('escritorio.empresa',$empresa);
                return redirect()->route('acceso.panel')
                    ->withCookie(cookie('formacion_empresa',$empresa,60*24*180,'/',null,$request->isSecure(),true,false,'lax'));
            }
        } catch (Throwable $error) {
            Log::channel('single')->error('Incidencia de acceso CU-001',['clase'=>get_class($error)]);
        }
        return redirect()->route('acceso.formulario',['empresa'=>$empresa])->withErrors(['acceso'=>'No se ha podido iniciar sesión.']);
    }

    public function panel(Request $request, EscritorioCursos $escritorio)
    {
        $this->entorno();
        $id = $request->session()->get('acceso.usuario');
        if (!$id) return redirect()->route('acceso.formulario');
        try {
            $cuenta = DB::table('usuarios')->select('id','username')->where('id',$id)->where('activo',1)->whereNull('deleted_at')
                ->whereNull('situacion_acceso_id')->where(function ($q) {
                    $q->whereNull('bloqueado_hasta')->orWhere('bloqueado_hasta','<=',\Carbon\CarbonImmutable::now('UTC')->format('Y-m-d H:i:s.u'));
                })->first();
        } catch (Throwable $error) {
            Log::channel('single')->error('Incidencia al revalidar sesión',['clase'=>get_class($error)]);
            $cuenta = null;
        }
        if (!$cuenta) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('acceso.formulario');
        }
        $datos = $request->validate([
            'empresa' => 'sometimes|in:prueba_ambito_a,prueba_ambito_b',
            'objetivo' => 'sometimes|in:usuario_basico,gestor,administrador_sistema',
        ]);
        $empresas = DB::table('v_empresas_usuario_64')->where('usuario_id',$id)
            ->orderByDesc('principal')->get()->keyBy('codigo');
        abort_if($empresas->isEmpty(),403,'Solicita al Administrador que te asigne una empresa.');
        if (isset($datos['empresa'])) abort_unless($empresas->has($datos['empresa']),403);
        $anterior = $request->session()->get('escritorio.empresa');
        $empresa = $datos['empresa'] ?? ($anterior !== null && $empresas->has($anterior) ? $anterior : $empresas->keys()->first());
        if ($request->boolean('solo_menu')) {
            return response()->view('acceso.menu-principal', [
                'empresas'=>$empresas,'nivelPreferencias'=>$empresas[$empresa]->preferencias,
            ]+$escritorio->panel((int)$id,$empresa,'gestor'))->header('Cache-Control','private, no-store');
        }
        $marcas = $empresas->map(fn ($fila) => ['nombre'=>$fila->nombre,'logotipo'=>$fila->logotipo])->all();
        $request->session()->put('escritorio.marcas',$marcas);
        $request->session()->put('escritorio.empresa', $empresa);
        $panel = $escritorio->panel((int) $id, $empresa, $datos['objetivo'] ?? 'gestor');
        $roles=$escritorio->perfiles((int)$id,$empresa);
        $panel['consultasPendientes']=in_array('gestor',$roles,true) && $escritorio->admitePersonas($roles,$empresa)
            ? \App\Services\ConsultasInformacion::enEmpresa($empresa)->where('c.estado','pendiente')->count()
            : null;
        return response()->view('acceso.panel', ['usuario' => $cuenta->username,'empresas'=>$empresas,'nivelPreferencias'=>$empresas[$empresa]->preferencias] + $panel)
            ->header('Cache-Control', 'no-store, private');
    }

    public function configurarEscritorio(Request $request, EscritorioCursos $escritorio)
    {
        $this->entorno();
        $usuario = $request->session()->get('acceso.usuario');
        if (!$usuario) return redirect()->route('acceso.formulario');
        $datos = $request->validate([
            'empresa' => 'required|in:prueba_ambito_a,prueba_ambito_b',
            'objetivo' => 'required|in:usuario_basico,gestor,administrador_sistema',
            'revision' => 'required|integer|min:0|max:2147483646',
            'accesos' => 'sometimes|array|max:'.count(EscritorioCursos::ACCESOS),
            'accesos.*' => 'required|string|distinct|in:'.implode(',',array_keys(EscritorioCursos::ACCESOS)),
        ]);
        $empresa = $datos['empresa'];
        $perfil = $datos['objetivo'];
        abort_unless(in_array('administrador_sistema', $escritorio->perfiles((int) $usuario, $empresa), true), 403);
        $actual = $escritorio->preferencias($empresa, $perfil);
        abort_if((int) $datos['revision'] !== $actual['revision'], 409, 'El escritorio ha cambiado. Vuelve a abrir su configuración.');
        try {
            DB::table('presentacion_escritorio_local_52')->insert([
                'empresa' => $empresa, 'perfil' => $perfil, 'revision' => $actual['revision'] + 1,
                'accesos' => json_encode(array_values($datos['accesos'] ?? []), JSON_THROW_ON_ERROR), 'actor_id' => $usuario,
            ]);
        } catch (UniqueConstraintViolationException $error) {
            abort(409, 'Otra sesión ha guardado cambios. Vuelve a abrir la configuración.');
        }
        return redirect()->route('acceso.panel', ['empresa' => $empresa, 'objetivo' => $perfil])
            ->with('estado', 'Configuración del escritorio guardada.');
    }

    public function cerrar(Request $request, AccesoCursos $acceso)
    {
        $this->entorno();
        $id = $request->session()->get('acceso.usuario');
        $empresa = $request->session()->get('escritorio.empresa', $request->cookie('formacion_empresa'));
        $destino = is_string($empresa) ? ['empresa'=>$empresa] : [];
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($id) {
            try {
                $acceso->auditar('logout',(int)$id,true);
            } catch (Throwable $error) {
                Log::channel('single')->error('Sesión finalizada con incidencia de auditoría CU-002',['clase'=>get_class($error)]);
                return redirect()->route('acceso.formulario', $destino)->withErrors(['acceso'=>'Sesión finalizada. Se ha producido una incidencia al registrar el cierre.']);
            }
        }
        return redirect()->route('acceso.formulario', $destino)->with('estado','Sesión finalizada.');
    }
}
