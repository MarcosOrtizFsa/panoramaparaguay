<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../lib/app.php';
require_once __DIR__ . '/permisos.php';

app_session_start();
app_verify_csrf();

if (!home_puede_administrar()) {
    app_json(['ok' => false, 'message' => 'No tenés permisos para realizar esta acción.'], 403);
}

$id = filter_var(app_post('id_system_10'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$accion = app_post('accion');
if ($id === false || !in_array($accion, ['estado', 'eliminar'], true)) {
    app_json(['ok' => false, 'message' => 'La solicitud no es válida.'], 422);
}

$configuracion = app_db()->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1');
$idSala = (int) ($configuracion['rela_system_06'] ?? 0);
$noticia = app_db()->one(
    'SELECT id_system_10, system_10_estado FROM system_10_noticias
     WHERE id_system_10 = ? AND rela_system_06 = ? LIMIT 1',
    'ii',
    [(int) $id, $idSala]
);
if ($noticia === null) {
    app_json(['ok' => false, 'message' => 'La noticia no existe.'], 404);
}

if ($accion === 'eliminar') {
    app_db()->execute(
        'DELETE FROM system_10_noticias WHERE id_system_10 = ? AND rela_system_06 = ?',
        'ii',
        [(int) $id, $idSala]
    );
    app_log('ELIMINAR_NOTICIA', 'Noticia ' . (int) $id);
    app_json(['ok' => true, 'message' => 'Noticia eliminada.']);
}

$nuevoEstado = (int) $noticia['system_10_estado'] === 1 ? 0 : 1;
app_db()->execute(
    'UPDATE system_10_noticias SET system_10_estado = ? WHERE id_system_10 = ? AND rela_system_06 = ?',
    'iii',
    [$nuevoEstado, (int) $id, $idSala]
);
app_log($nuevoEstado === 1 ? 'HABILITAR_NOTICIA' : 'DESHABILITAR_NOTICIA', 'Noticia ' . (int) $id);
app_json(['ok' => true, 'message' => $nuevoEstado === 1 ? 'Noticia habilitada.' : 'Noticia deshabilitada.']);
