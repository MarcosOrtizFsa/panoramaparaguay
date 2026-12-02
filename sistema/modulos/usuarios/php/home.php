<?php
declare(strict_types=1);

include_once __DIR__ . '/../../../../lib/template.inc';
require_once __DIR__ . '/../../../../lib/app.php';
require_once __DIR__ . '/permisos.php';

app_session_start();
if (!usuarios_puede('ver')) { http_response_code(403); exit('No tenés acceso al módulo Usuarios.'); }

$db = app_db();
$usuarioActual = app_user();
$editarId = filter_var($_POST['editar_usuario'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$permisosId = filter_var($_POST['permisos_usuario'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$config = $db->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1');
$idSala = (int) ($config['rela_system_06'] ?? 0);

$usuarios = $db->all(
    'SELECT u.*, p.system_04_nombre, p.system_04_apellido, p.system_04_email, r.system_07_nombre
     FROM system_03_usuarios u
     LEFT JOIN system_04_perfil p ON p.rela_system_03 = u.id_system_03
     LEFT JOIN system_07_privilegios r ON r.id_system_07 = u.rela_system_07
     WHERE u.rela_system_06 = ? ORDER BY p.system_04_apellido, p.system_04_nombre, u.id_system_03',
    'i', [$idSala]
);
$roles = $db->all('SELECT id_system_07, system_07_nombre FROM system_07_privilegios ORDER BY id_system_07');
$seleccionado = $editarId ? $db->one(
    'SELECT u.*, p.system_04_nombre, p.system_04_apellido, p.system_04_email
     FROM system_03_usuarios u LEFT JOIN system_04_perfil p ON p.rela_system_03 = u.id_system_03
     WHERE u.id_system_03 = ? AND u.rela_system_06 = ? LIMIT 1', 'ii', [(int) $editarId, $idSala]
) : null;

$t = new _template(__DIR__ . '/../templates');
$t->set_file(['home' => 'home.html']);
$t->set_block('home', 'USUARIO', 'LISTADO_USUARIOS');
$t->set_block('home', 'ROL', 'LISTADO_ROLES');
$t->set_block('home', 'MODULO', 'LISTADO_MODULOS');
$t->set_var(['LISTADO_USUARIOS' => '', 'LISTADO_ROLES' => '', 'LISTADO_MODULOS' => '']);

$clases = [
    'PUEDE_AGREGAR_CLASE' => usuarios_puede('agregar') ? '' : 'is-hidden',
    'PUEDE_MODIFICAR_CLASE' => usuarios_puede('modificar') ? '' : 'is-hidden',
    'PUEDE_ESTADO_CLASE' => usuarios_puede('estado') ? '' : 'is-hidden',
    'PUEDE_PERMISOS_CLASE' => usuarios_puede('permisos') ? '' : 'is-hidden',
    'PUEDE_BORRAR_CLASE' => usuarios_puede('borrar') ? '' : 'is-hidden'
];

foreach ($usuarios as $usuario) {
    $activo = (int) $usuario['system_03_estado'] === 1;
    $t->set_var(array_merge($clases, [
        'USUARIO_ID' => (int) $usuario['id_system_03'],
        'USUARIO_NOMBRE' => usuarios_html(trim($usuario['system_04_nombre'] . ' ' . $usuario['system_04_apellido']) ?: $usuario['system_03_usuario']),
        'USUARIO_EMAIL' => usuarios_html($usuario['system_04_email']), 'USUARIO_LOGIN' => usuarios_html($usuario['system_03_usuario']),
        'USUARIO_TIPO' => usuarios_html($usuario['system_07_nombre']), 'USUARIO_ESTADO' => $activo ? 'Activo' : 'Inactivo',
        'USUARIO_ESTADO_CLASE' => $activo ? 'is-active' : 'is-inactive', 'USUARIO_FILA_CLASE' => $activo ? '' : 'is-disabled',
        'USUARIO_ESTADO_ACCION' => $activo ? 'Desactivar' : 'Activar',
        'USUARIO_PROTEGIDO_CLASE' => ((int) $usuario['id_system_03'] === 1 || (int) $usuario['id_system_03'] === (int) $usuarioActual['id']) ? 'is-hidden' : ''
    ]));
    $t->parse('LISTADO_USUARIOS', 'USUARIO', true);
}

foreach ($roles as $rol) {
    $t->set_var(['ROL_ID' => (int) $rol['id_system_07'], 'ROL_NOMBRE' => usuarios_html($rol['system_07_nombre']),
        'ROL_SELECCIONADO' => $seleccionado && (int) $seleccionado['rela_system_07'] === (int) $rol['id_system_07'] ? 'selected' : '']);
    $t->parse('LISTADO_ROLES', 'ROL', true);
}

$permisoUsuario = $permisosId ? $db->one(
    'SELECT u.id_system_03, p.system_04_nombre, p.system_04_apellido FROM system_03_usuarios u
     LEFT JOIN system_04_perfil p ON p.rela_system_03=u.id_system_03 WHERE u.id_system_03=? AND u.rela_system_06=?',
    'ii', [(int) $permisosId, $idSala]
) : null;
if ($permisoUsuario) {
    $existentes = $db->all('SELECT * FROM system_02_permisos WHERE rela_system_03 = ?', 'i', [(int) $permisosId]);
    $mapa = []; foreach ($existentes as $permiso) $mapa[(int) $permiso['rela_system_01']] = $permiso;
    foreach ($db->all("SELECT * FROM system_01_modulos WHERE system_01_onoff='on' AND system_01_estado=1 ORDER BY system_01_orden") as $modulo) {
        $p = $mapa[(int) $modulo['id_system_01']] ?? [];
        $variables = ['MODULO_ID' => (int) $modulo['id_system_01'], 'MODULO_NOMBRE' => usuarios_html($modulo['system_01_modulo'])];
        foreach (['acceso','A','B','M','E','V','S','D','I'] as $campo) $variables['CHECK_' . strtoupper($campo)] = (int) ($p['system_02_' . $campo] ?? 0) === 1 ? 'checked' : '';
        $t->set_var($variables); $t->parse('LISTADO_MODULOS', 'MODULO', true);
    }
}

$t->set_var(array_merge($clases, [
    'CSRF_TOKEN' => app_csrf_token(), 'FORM_CLASE' => $seleccionado || usuarios_puede('agregar') ? '' : 'is-hidden',
    'FORM_TITULO' => $seleccionado ? 'Editar usuario' : 'Nuevo usuario', 'FORM_ID' => (int) ($seleccionado['id_system_03'] ?? 0),
    'FORM_NOMBRE' => usuarios_html($seleccionado['system_04_nombre'] ?? ''), 'FORM_APELLIDO' => usuarios_html($seleccionado['system_04_apellido'] ?? ''),
    'FORM_EMAIL' => usuarios_html($seleccionado['system_04_email'] ?? ''), 'FORM_USUARIO' => usuarios_html($seleccionado['system_03_usuario'] ?? ''),
    'FORM_CLAVE_REQUERIDA' => $seleccionado ? '' : 'required', 'FORM_CLAVE_AYUDA' => $seleccionado ? 'Dejar vacía para conservar la clave.' : '',
    'PERMISOS_CLASE' => $permisoUsuario ? '' : 'is-hidden', 'PERMISOS_USUARIO_ID' => (int) ($permisoUsuario['id_system_03'] ?? 0),
    'PERMISOS_USUARIO' => usuarios_html(trim(($permisoUsuario['system_04_nombre'] ?? '') . ' ' . ($permisoUsuario['system_04_apellido'] ?? '')))
]));
$t->pparse('OUT', 'home');

function usuarios_html($valor): string { return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
