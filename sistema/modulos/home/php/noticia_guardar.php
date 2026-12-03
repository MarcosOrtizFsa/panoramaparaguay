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
$modo = filter_var(app_post('rela_system_11'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$seccion = filter_var(app_post('rela_system_12'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $titulo === '' || $bajada === '' || $texto === '' || $modo === false || $seccion === false) {
    app_json(['ok' => false, 'message' => 'Completá título, bajada y texto.'], 422);
}

$config = app_db()->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1');
$segmento = app_db()->one(
    'SELECT s.system_12_seccion FROM system_12_seccion_texto s
     JOIN system_11_modo_texto m ON m.id_system_11=s.rela_system_11
     WHERE s.id_system_12=? AND s.rela_system_11=? AND m.rela_system_06=?
       AND s.system_12_estado=1 AND m.system_11_estado=1 LIMIT 1',
    'iii', [(int)$seccion, (int)$modo, (int)($config['rela_system_06']??0)]
);
if ($segmento === null) app_json(['ok'=>false,'message'=>'La sección no corresponde al modo seleccionado.'],422);
app_db()->execute(
    'UPDATE system_10_textos SET system_10_volanta = ?, system_10_titulo = ?,
     system_10_bajada = ?, system_10_texto = ?, rela_system_11 = ?, rela_system_12 = ?, system_10_seccion = ?
     WHERE id_system_10 = ? AND rela_system_06 = ?',
    'ssssiisii',
    [$volanta, $titulo, $bajada, $texto, (int)$modo, (int)$seccion, $segmento['system_12_seccion'], (int) $id, (int) ($config['rela_system_06'] ?? 0)]
);
app_log('EDITAR_NOTICIA', 'Noticia ' . (int) $id);
app_json(['ok' => true, 'message' => 'Noticia actualizada.']);
