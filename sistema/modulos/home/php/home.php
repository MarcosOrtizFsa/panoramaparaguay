<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
include_once __DIR__ . "/../../../../lib/template.inc";
require_once __DIR__ . "/../../../../lib/app.php";
require_once __DIR__ . '/permisos.php';


$t = new _template(__DIR__ . '/../templates');
$t->set_file(array(
    'home' => 'home.html'
));
$t->set_block('home', 'NOTICIA', 'LISTADO_NOTICIAS');
$t->set_var('LISTADO_NOTICIAS', '');

$configuracion = app_db()->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1');
$idSala = (int) ($configuracion['rela_system_06'] ?? 0);
$puedeAdministrar = home_puede_administrar();

$consultaEstado = $puedeAdministrar
    ? 'n.system_10_estado IN (0, 1)'
    : 'n.system_10_estado = 1';

$noticias = app_db()->all(
    "SELECT n.id_system_10, n.system_10_volanta, n.system_10_titulo, n.system_10_bajada, n.system_10_estado,
            (SELECT CONCAT(a.system_09_path, '/', a.system_09_archivo)
             FROM system_09_archivero a
             WHERE a.rela_system_10 = n.id_system_10
               AND a.system_09_tipo = 1
               AND a.system_09_estado = 1
             ORDER BY a.system_09_destacado DESC, a.system_09_posicion ASC, a.id_system_09 ASC
             LIMIT 1) AS imagen
     FROM system_10_noticias n
     WHERE n.rela_system_06 = ?
       AND $consultaEstado
       AND (n.system_10_publicacion IS NULL OR n.system_10_publicacion <= NOW())
     ORDER BY n.system_10_destacada DESC, n.system_10_posicion ASC, n.system_10_publicacion DESC
     LIMIT 3",
    'i',
    [$idSala]
);

foreach ($noticias as $noticia) {
    $imagen = trim((string) ($noticia['imagen'] ?? ''));
    $imagen = $imagen !== '' ? '../' . ltrim($imagen, '/') : '../image/no-imagen.jpg';

    $t->set_var(array(
        'NOTICIA_VOLANTA' => home_escapar($noticia['system_10_volanta']),
        'NOTICIA_TITULO' => home_escapar($noticia['system_10_titulo']),
        'NOTICIA_BAJADA' => home_escapar($noticia['system_10_bajada']),
        'NOTICIA_IMAGEN' => home_escapar($imagen),
        'NOTICIA_IMAGEN_ALT' => home_escapar('Imagen de ' . $noticia['system_10_titulo']),
        'NOTICIA_URL' => '../nota/' . (int) $noticia['id_system_10'] . '/' . home_slug($noticia['system_10_titulo']),
        'NOTICIA_ID' => (int) $noticia['id_system_10'],
        'NOTICIA_ESTADO_CLASE' => (int) $noticia['system_10_estado'] === 1 ? '' : 'is-disabled',
        'NOTICIA_ESTADO_ACCION' => (int) $noticia['system_10_estado'] === 1 ? 'Deshabilitar noticia' : 'Habilitar noticia',
        'ADMIN_CONTROLES_CLASE' => $puedeAdministrar ? '' : 'is-hidden'
    ));
    $t->parse('LISTADO_NOTICIAS', 'NOTICIA', true);
}

$t->set_var('SIN_NOTICIAS_CLASE', $noticias === [] ? '' : 'is-hidden');
$t->set_var('CSRF_TOKEN', app_csrf_token());

$t->pparse('OUT', 'home');

function home_escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function home_slug($valor)
{
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string) $valor);
    $texto = strtolower($texto !== false ? $texto : (string) $valor);
    return trim((string) preg_replace('/[^a-z0-9]+/', '-', $texto), '-') ?: 'noticia';
}
?>
