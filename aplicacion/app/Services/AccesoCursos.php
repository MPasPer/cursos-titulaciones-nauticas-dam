<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

final class AccesoCursos
{
    public function autenticar(string $nombre, string $clave, ?string $empresa = null): ?int
    {
        return $this->verificar($nombre,$clave,$empresa,false);
    }

    public function confirmarAdministrador(string $nombre,string $clave,string $empresa): ?int
    {
        return $this->verificar($nombre,$clave,$empresa,true);
    }

    public function confirmarCatalogo(string $nombre,string $clave,string $empresa): ?int
    {
        return $this->verificar($nombre,$clave,$empresa,true,'autorizacion_catalogo_rechazada');
    }

    public function confirmarPlantilla(string $nombre,string $clave,string $empresa): ?int
    {
        return $this->verificar($nombre,$clave,$empresa,true,'autorizacion_plantilla_rechazada');
    }

    private function verificar(string $nombre,string $clave,?string $empresa,bool $confirmacion,string $rechazo='autorizacion_documental_rechazada'): ?int
    {
        return DB::transaction(function () use ($nombre, $clave, $empresa, $confirmacion,$rechazo) {
            $politica = $this->politica();
            $usuario = DB::table('usuarios')->select('id','password_hash','activo','deleted_at','situacion_acceso_id','bloqueado_hasta')
                ->where('username', $nombre)->lockForUpdate()->first();
            $ahora = CarbonImmutable::now('UTC');
            $id = $usuario ? (int) $usuario->id : null;
            $bloqueado = $usuario && $usuario->bloqueado_hasta !== null
                && CarbonImmutable::parse($usuario->bloqueado_hasta,'UTC')->greaterThan($ahora);
            $admisible = $usuario && $usuario->activo && $usuario->deleted_at === null
                && $usuario->situacion_acceso_id === null && !$bloqueado;
            $correcta = $usuario && $clave !== '' && Hash::check($clave, $usuario->password_hash);
            if (!$usuario) {
                // Trabajo de hash comparable sin atribuir el intento a una cuenta.
                Hash::make(Str::random(32));
            }
            if (!$admisible || !$correcta) {
                if ($admisible) {
                    $fallos = DB::table('fallos_acceso_ventana')->where('usuario_id',$id);
                    if ($usuario->bloqueado_hasta !== null) {
                        (clone $fallos)->delete();
                    } else {
                        (clone $fallos)->where('instante','<=',$ahora->subMinutes($politica['ventana_intentos_minutos'])->format('Y-m-d H:i:s.u'))->delete();
                    }
                    DB::table('fallos_acceso_ventana')->insert(['usuario_id'=>$id,'instante'=>$ahora->format('Y-m-d H:i:s.u')]);
                    $total = $fallos->count();
                    $hasta = $total >= $politica['intentos_fallidos_maximos']
                        ? $ahora->addMinutes($politica['duracion_bloqueo_minutos'])->format('Y-m-d H:i:s.u') : null;
                    DB::table('usuarios')->where('id',$id)->update(['intentos_fallidos'=>$total,'bloqueado_hasta'=>$hasta]);
                }
                $this->auditar($confirmacion ? $rechazo : 'failed_login', $id, false, $politica);
                return null;
            }
            if ($empresa !== null && !DB::table('v_empresas_usuario_64')->where('usuario_id',$id)->where('codigo',$empresa)->exists()) {
                $this->auditar($confirmacion ? $rechazo : 'failed_login',$id,false,$politica);
                return null;
            }
            if ($confirmacion) {
                $admin=DB::table('v_perfiles_escritorio_local_52')->where('usuario_id',$id)->where('empresa',$empresa)
                    ->where('perfil','administrador_sistema')->exists();
                if (!$admin) $this->auditar($rechazo,$id,false,$politica);
                return $admin ? $id : null;
            }
            DB::table('fallos_acceso_ventana')->where('usuario_id',$id)->delete();
            DB::table('usuarios')->where('id',$id)->update(['intentos_fallidos'=>0,'bloqueado_hasta'=>null,'ultimo_acceso_at'=>$ahora->format('Y-m-d H:i:s.u')]);
            $this->auditar('login',$id,true,$politica);
            return $id;
        },3);
    }

    public function auditar(string $accion, ?int $usuario, bool $realizado, array $politica = []): void
    {
        $acciones = ['login'=>'0110000005','logout'=>'0110000006','failed_login'=>'0110000007','autorizacion_documental_rechazada'=>'0110000007','autorizacion_plantilla_rechazada'=>'0110000007','autorizacion_catalogo_rechazada'=>'0110000007'];
        $resultado = $realizado ? '0118000001' : '0118000002';
        $ramas = [$acciones[$accion]=>'011000', '0113000001'=>'011300', $resultado=>'011800'];
        $tipos = DB::table('tipos as t')->join('tipos as p','p.id','=','t.padre_id')
            ->whereIn('t.codigo',array_keys($ramas))->where('t.activo',1)->whereNull('t.deleted_at')
            ->where('p.activo',1)->whereNull('p.deleted_at')->get(['t.codigo','t.id','p.codigo as padre']);
        $ids = [];
        foreach ($tipos as $tipo) {
            if ($ramas[$tipo->codigo] === $tipo->padre) $ids[$tipo->codigo] = $tipo->id;
        }
        if (count($ids) !== 3) throw new RuntimeException('Catálogo de acceso incompleto.');
        $evento = (string) Str::uuid();
        $actor = $realizado ? $usuario : null;
        DB::table('auditorias')->insert([
            'referencia_elemento'=>$usuario === null ? 'intento:'.$evento : 'usuario:'.$usuario,
            'contexto_actuacion'=>$accion,'referencia_origen'=>'acceso.web.local',
            'referencia_actor'=>$actor === null ? null : 'usuario:'.$actor,'actor_id'=>$actor,
            'referencia_correlacion'=>$evento,'referencia_condiciones'=>'acceso.web.v1',
            'referencia_fuente'=>$accion === 'logout' ? 'CU-002' : 'CU-001',
            'referencia_politica'=>$politica ? json_encode($politica,JSON_THROW_ON_ERROR) : null,
            'fundamento_registro'=>'Trazabilidad del acceso local',
            'created_at'=>CarbonImmutable::now('UTC')->format('Y-m-d H:i:s.u'),
            'accion_auditoria_id'=>$ids[$acciones[$accion]],'origen_auditoria_id'=>$ids['0113000001'],
            'resultado_auditoria_id'=>$ids[$resultado],
        ]);
    }

    private function politica(): array
    {
        $claves = ['intentos_fallidos_maximos','ventana_intentos_minutos','duracion_bloqueo_minutos'];
        $filas = DB::table('valores_configuracion as v')->join('configuraciones as c','c.id','=','v.configuracion_id')
            ->join('parametros_configuracion as p','p.id','=','v.parametro_id')->join('tipos as t','t.id','=','p.tipo_valor_id')
            ->where('c.codigo','1')->where('t.codigo','0114000010')
            ->whereIn('p.clave',array_map(fn ($k) => 'seguridad.'.$k,$claves));
        foreach (['v','c','p','t'] as $alias) $filas->where($alias.'.activo',1)->whereNull($alias.'.deleted_at');
        $valores = $filas->pluck('v.valor_entero','p.clave');
        $politica = [];
        foreach ($claves as $k) {
            $valor = (int) $valores->get('seguridad.'.$k);
            if ($valor < 1) throw new RuntimeException('Política general incompleta.');
            $politica[$k] = $valor;
        }
        return $politica;
    }
}
