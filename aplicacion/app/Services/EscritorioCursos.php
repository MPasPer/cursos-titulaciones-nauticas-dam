<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

final class EscritorioCursos
{
    public const EMPRESAS = ['prueba_ambito_a' => 'Empresa A', 'prueba_ambito_b' => 'Empresa B'];
    public const PERFILES = ['administrador_sistema' => 'Administrador del Sistema', 'gestor' => 'Gestor', 'usuario_basico' => 'Usuario básico'];
    public const ACCESOS = ['personas' => 'Personas', 'preparar' => 'Preparar un Acta', 'borradores' => 'Abrir borradores', 'recursos' => 'Recursos', 'auditoria' => 'Consultar auditoría'];

    public function perfiles(int $usuario, string $empresa): array
    {
        return DB::table('v_perfiles_escritorio_local_52')->where('usuario_id', $usuario)
            ->where('empresa', $empresa)->pluck('perfil')->all();
    }

    public function admitePersonas(array $roles, string $empresa): bool
    {
        $habilitados = config('personas_local.gestionar_ficha', []);
        return (bool) array_intersect($roles, $habilitados[$empresa] ?? []);
    }

    public function admiteRecursos(array $roles, string $empresa): bool
    {
        return $empresa === 'prueba_ambito_a' && (bool) array_intersect(['gestor','administrador_sistema'], $roles);
    }

    public function preferencias(string $empresa, string $perfil): array
    {
        $fila = DB::table('presentacion_escritorio_local_52')->where('empresa', $empresa)
            ->where('perfil', $perfil)->orderByDesc('revision')->first();
        return $fila ? ['revision' => (int) $fila->revision, 'accesos' => json_decode($fila->accesos, true, 512, JSON_THROW_ON_ERROR)]
            : ['revision' => 0, 'accesos' => array_keys(self::ACCESOS)];
    }

    public function panel(int $usuario, string $empresa, string $objetivo): array
    {
        $roles = $this->perfiles($usuario, $empresa);
        $perfil = array_key_first(array_intersect_key(self::PERFILES, array_flip($roles)));
        $admin = in_array('administrador_sistema', $roles, true);
        $permitidos = [];
        if (DB::table('v_preparacion_acta_local_39')->where('usuario_id', $usuario)->where('empresa', $empresa)->exists()) {
            $permitidos = ['preparar', 'borradores'];
        }
        if ($this->admitePersonas($roles, $empresa)) {
            $permitidos[] = 'personas';
        }
        if ($this->admiteRecursos($roles,$empresa)) {
            $permitidos[] = 'recursos';
        }
        if ($admin && DB::table('v_auditoria_local_38')->where('usuario_id', $usuario)->exists()) {
            $permitidos[] = 'auditoria';
        }
        $preferidos = $perfil ? $this->preferencias($empresa, $perfil)['accesos'] : [];
        return [
            'empresa' => $empresa, 'perfil' => self::PERFILES[$perfil] ?? 'Cuenta personal',
            'admin' => $admin, 'objetivo' => $objetivo,
            'edicion' => $admin ? $this->preferencias($empresa, $objetivo) : null,
            'visibles' => array_values(array_intersect($preferidos, $permitidos)),
        ];
    }
}
