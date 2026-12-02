<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../lib/app.php';

const USUARIOS_MODULO_ID = 2;

/** Valida una acción ABM sobre el módulo Usuarios. */
function usuarios_puede(string $accion): bool
{
    $usuario = app_user();
    if ($usuario === null) return false;
    if ((int) $usuario['id'] === 1 || (int) $usuario['role_id'] === 1) return true;

    $columnas = [
        'ver' => 'system_02_acceso', 'agregar' => 'system_02_A',
        'borrar' => 'system_02_B', 'modificar' => 'system_02_M',
        'estado' => 'system_02_E', 'permisos' => 'system_02_M'
    ];
    $columna = $columnas[$accion] ?? null;
    if ($columna === null) return false;

    $permiso = app_db()->one(
        "SELECT $columna AS permitido FROM system_02_permisos
         WHERE rela_system_03 = ? AND rela_system_01 = ? AND system_02_acceso = 1 LIMIT 1",
        'ii',
        [(int) $usuario['id'], USUARIOS_MODULO_ID]
    );
    return (int) ($permiso['permitido'] ?? 0) === 1;
}

function usuarios_exigir(string $accion): void
{
    if (!usuarios_puede($accion)) app_json(['ok' => false, 'message' => 'No tenés permisos para esta acción.'], 403);
}
