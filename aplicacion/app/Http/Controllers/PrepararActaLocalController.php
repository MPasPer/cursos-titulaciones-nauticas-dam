<?php

namespace App\Http\Controllers;

use App\Support\PlantillaActaLocal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\FechasPreparacionActa;

final class PrepararActaLocalController extends Controller
{
    public function __invoke(Request $request, string $empresa)
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);
        $usuario = $request->session()->get('acceso.usuario');
        if (!$usuario) {
            return redirect()->route('acceso.formulario');
        }

        $admitido = DB::table('v_preparacion_acta_local_39')
            ->where('usuario_id', $usuario)->where('empresa', $empresa)->exists();
        abort_unless($admitido, 403);

        if ($request->isMethod('get') && $request->query('modo') === 'plantillas') {
            $opciones = PlantillaActaLocal::consulta($empresa)->orderBy('nombre')->orderBy('id')->get(['id','nombre']);
            return response()->view('actas.elegir-plantilla-local', compact('opciones','empresa'))
                ->header('Cache-Control','private, no-store');
        }
        $titulos = DB::table('titulos')->where('activo', 1)->whereNull('deleted_at')
            ->orderBy('nombre')->orderBy('id')->get()->mapWithKeys(fn ($t) => [$t->id=>implode(' · ',array_filter([$t->nombre,$t->abreviatura ?? null]))]);

        $campos = [];
        foreach (['motivo','titulo_id','ejercicio','referencia','nombre'] as $campo) {
            $valor = $request->isMethod('post') ? $request->input($campo) : $request->old($campo);
            $campos[$campo] = is_scalar($valor) ? (string) $valor : '';
        }
        if (!$request->exists('ejercicio') && !$request->session()->hasOldInput('ejercicio')) {
            $campos['ejercicio'] = now('Europe/Madrid')->format('Y');
        }
        $plantilla = null;
        $cargar = $request->isMethod('post') && $request->input('paso') === 'cargar_plantilla';
        $plantillaId = $request->input('plantilla_id', $request->old('plantilla_id'));
        if ($cargar || $plantillaId !== null) {
            $id = filter_var($plantillaId, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
            $plantilla = $id ? PlantillaActaLocal::consulta($empresa)->where('id',$id)->first() : null;
            $huella = $request->input('huella', $request->old('huella'));
            if (!$plantilla || (!$cargar && (!is_string($huella) || !hash_equals(PlantillaActaLocal::huella($plantilla),$huella)))) {
                return redirect()->route('actas.preparar.local',['empresa'=>$empresa,'modo'=>'plantillas'])
                    ->withErrors(['plantilla_id'=>'Selecciona de nuevo una plantilla disponible para revisar su propuesta actual.']);
            }
            if ($cargar) $campos['titulo_id'] = (string) $plantilla->titulo_id;
            if ($cargar) {
                $campos['nombre'] = $plantilla->nombre;
            }
        }
        $docentes=DB::table('v_instructores_empresa_local_60')->where('empresa',$empresa)->orderBy('nombre')->get(['id','nombre']);
        $tiposActa = DB::table('v_tipos_alta_acta')->orderBy('orden')->orderBy('id')->get();
        $fechas = FechasPreparacionActa::opciones();
        return response()->view('actas.preparar-local', compact('empresa','titulos','campos','plantilla','fechas','tiposActa','docentes'))
            ->header('Cache-Control', 'private, no-store');
    }
}
