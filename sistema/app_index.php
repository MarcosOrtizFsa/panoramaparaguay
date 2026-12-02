<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/app.php';
app_session_start();
$config = app_db()->one('SELECT system_08_titulo_site, system_08_descripcion_site FROM system_08_configuracion LIMIT 1')
    ?? ['system_08_titulo_site' => 'Panorama Paraguay', 'system_08_descripcion_site' => ''];
$mode = isset($_GET['mod']) && is_scalar($_GET['mod']) ? (string) $_GET['mod'] : 'home';
$csrf = app_csrf_token();
$basePath = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/sistema/app_index.php'))), '/') . '/';
?><!doctype html>
<html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<base href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>">
<meta name="description" content="<?= htmlspecialchars($config['system_08_descripcion_site'], ENT_QUOTES, 'UTF-8') ?>">
<title><?= htmlspecialchars($config['system_08_titulo_site'], ENT_QUOTES, 'UTF-8') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../css/estilos_codex.css" rel="stylesheet"><script src="../scripts/jquery-1.7.1.js"></script>
</head><body><main id="content_seccion">
<?php
if ($mode === 'login') {
    require __DIR__ . '/modulos/login/php/app_home.php';
} elseif ($mode === 'leer') {
    http_response_code(404);
    echo '<div class="container py-5"><div class="alert alert-info">La sección de noticias todavía no está habilitada.</div><a href="../" class="btn btn-primary">Volver al portal</a></div>';
} else {
    require __DIR__ . '/modulos/home/php/home.php';
}
?>
</main><script>
window.appCsrfToken = <?= json_encode($csrf) ?>;
function appAction(url, data, success) {
  var payload = data ? data + '&' : '';
  payload += 'csrf_token=' + encodeURIComponent(window.appCsrfToken);
  return $.ajax({url: url, type: 'POST', data: payload, dataType: 'json'}).done(success);
}
</script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
