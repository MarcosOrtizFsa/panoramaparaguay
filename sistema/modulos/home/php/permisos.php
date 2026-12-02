<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../lib/app.php';

/** Indica si la sesión puede administrar contenido de la portada. */
function home_puede_administrar(): bool
{
    $usuario = app_user();
    if ($usuario === null) return false;
    if ((int) $usuario['role_id'] === 1) return true;

    $permiso = app_db()->one(
        'SELECT system_07_admin, system_07_a, system_07_m
         FROM system_07_privilegios WHERE id_system_07 = ? LIMIT 1',
        'i',
        [(int) $usuario['role_id']]
    );

    return $permiso !== null
        && ((int) $permiso['system_07_admin'] === 1
            || (int) $permiso['system_07_a'] === 1
            || (int) $permiso['system_07_m'] === 1);
}
