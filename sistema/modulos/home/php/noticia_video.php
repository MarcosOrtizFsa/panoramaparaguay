<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../lib/app.php';
require_once __DIR__ . '/permisos.php';

app_session_start();
app_verify_csrf();
if (!home_puede_administrar()) app_json(['ok' => false, 'message' => 'No tenés permisos.'], 403);

$id = filter_var(app_post('id_system_10'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$url = app_post('system_09_url');
if ($id === false || !preg_match('~(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $video)) {
    app_json(['ok' => false, 'message' => 'Ingresá una URL válida de YouTube.'], 422);
}
$url = 'https://www.youtube.com/watch?v=' . $video[1];
$config = app_db()->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1');
$idSala = (int) ($config['rela_system_06'] ?? 0);
$noticia = app_db()->one('SELECT id_system_10 FROM system_10_noticias WHERE id_system_10 = ? AND rela_system_06 = ?', 'ii', [(int) $id, $idSala]);
if ($noticia === null) app_json(['ok' => false, 'message' => 'La noticia no existe.'], 404);

$usuario = app_user();
app_db()->insert(
    'INSERT INTO system_09_archivero
     (rela_system_06, rela_system_03, rela_system_10, system_09_tipo, system_09_album,
      system_09_epigrafe, system_09_path, system_09_archivo, system_09_url, system_09_type,
      system_09_size, system_09_destacado, system_09_descargado, system_09_html,
      system_09_posicion, system_09_estado, system_09_checked)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    'iiiissssssiiisiii',
    [$idSala, (int) $usuario['id'], (int) $id, 4, 'Video', 'Video de YouTube', '', '', $url, 'url', 0, 0, 0, '', time(), 1, time()]
);
app_log('AGREGAR_VIDEO_NOTICIA', 'Noticia ' . (int) $id);
app_json(['ok' => true, 'message' => 'Video agregado.']);
