<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../lib/app.php';
require_once __DIR__ . '/permisos.php';

app_session_start();
app_verify_csrf();
if (!home_puede_administrar()) app_json(['ok' => false, 'message' => 'No tenés permisos.'], 403);

$id = filter_var(app_post('id_system_10'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$titulo = mb_substr(app_post('system_10_titulo'), 0, 240);
$volanta = mb_substr(app_post('system_10_volanta'), 0, 120);
$bajada = app_post('system_10_bajada');
$texto = app_post('system_10_texto');
$seccion = mb_substr(app_post('system_10_seccion'), 0, 120);
if ($id === false || $titulo === '' || $bajada === '' || $texto === '') {
    app_json(['ok' => false, 'message' => 'Completá título, bajada y texto.'], 422);
}

$config = app_db()->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1');
app_db()->execute(
    'UPDATE system_10_noticias SET system_10_volanta = ?, system_10_titulo = ?,
     system_10_bajada = ?, system_10_texto = ?, system_10_seccion = ?
     WHERE id_system_10 = ? AND rela_system_06 = ?',
    'sssssii',
    [$volanta, $titulo, $bajada, $texto, $seccion, (int) $id, (int) ($config['rela_system_06'] ?? 0)]
);
app_log('EDITAR_NOTICIA', 'Noticia ' . (int) $id);
app_json(['ok' => true, 'message' => 'Noticia actualizada.']);
