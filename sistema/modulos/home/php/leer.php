<?php
declare(strict_types=1);

include_once __DIR__ . '/../../../../lib/template.inc';
require_once __DIR__ . '/../../../../lib/app.php';
require_once __DIR__ . '/permisos.php';

app_session_start();

$id = $_POST['id_system_10'] ?? $_GET['id_system_10'] ?? null;
$id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$puedeAdministrar = home_puede_administrar();
$configuracion = app_db()->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1');
$idSala = (int) ($configuracion['rela_system_06'] ?? 0);

$noticia = null;
if ($id !== false && $id !== null) {
    $estado = $puedeAdministrar ? 'system_10_estado IN (0, 1)' : 'system_10_estado = 1';
    $noticia = app_db()->one(
        "SELECT n.*, m.system_11_modo, s.system_12_seccion
         FROM system_10_textos n
         JOIN system_11_modo_texto m ON m.id_system_11 = n.rela_system_11
         JOIN system_12_seccion_texto s ON s.id_system_12 = n.rela_system_12
         WHERE n.id_system_10 = ? AND n.rela_system_06 = ? AND n.$estado
           AND (n.system_10_publicacion IS NULL OR n.system_10_publicacion <= NOW())
         LIMIT 1",
        'ii',
        [(int) $id, $idSala]
    );
}

$t = new _template(__DIR__ . '/../templates');
$t->set_file(['leer' => 'leer.html']);
$t->set_block('leer', 'MODO', 'LISTADO_MODOS');
$t->set_block('leer', 'SECCION', 'LISTADO_SECCIONES');
$t->set_block('leer', 'IMAGEN', 'LISTADO_IMAGENES');
$t->set_block('leer', 'ARCHIVO', 'LISTADO_ARCHIVOS');
$t->set_block('leer', 'VIDEO', 'LISTADO_VIDEOS');
$t->set_var(['LISTADO_MODOS' => '', 'LISTADO_SECCIONES' => '', 'LISTADO_IMAGENES' => '', 'LISTADO_ARCHIVOS' => '', 'LISTADO_VIDEOS' => '']);

$modos = app_db()->all(
    'SELECT id_system_11, system_11_modo FROM system_11_modo_texto
     WHERE rela_system_06 = ? AND system_11_estado = 1 ORDER BY system_11_orden, system_11_modo',
    'i', [$idSala]
);
$secciones = app_db()->all(
    'SELECT s.id_system_12, s.rela_system_11, s.system_12_seccion
     FROM system_12_seccion_texto s JOIN system_11_modo_texto m ON m.id_system_11=s.rela_system_11
     WHERE m.rela_system_06 = ? AND s.system_12_estado = 1
     ORDER BY m.system_11_orden, s.system_12_orden, s.system_12_seccion',
    'i', [$idSala]
);
foreach ($modos as $modo) {
    $t->set_var(['MODO_ID'=>(int)$modo['id_system_11'], 'MODO_NOMBRE'=>nota_escapar($modo['system_11_modo']),
        'MODO_SELECCIONADO'=>$noticia && (int)$noticia['rela_system_11']===(int)$modo['id_system_11']?'selected':'']);
    $t->parse('LISTADO_MODOS', 'MODO', true);
}
foreach ($secciones as $seccion) {
    $t->set_var(['SECCION_ID'=>(int)$seccion['id_system_12'], 'SECCION_MODO_ID'=>(int)$seccion['rela_system_11'],
        'SECCION_NOMBRE'=>nota_escapar($seccion['system_12_seccion']),
        'SECCION_SELECCIONADA'=>$noticia && (int)$noticia['rela_system_12']===(int)$seccion['id_system_12']?'selected':'']);
    $t->parse('LISTADO_SECCIONES', 'SECCION', true);
}

$imagenes = [];
$archivos = [];
$videos = [];
if ($noticia !== null) {
    $recursos = app_db()->all(
        'SELECT * FROM system_09_archivero
         WHERE rela_system_10 = ? AND system_09_estado = 1
         ORDER BY system_09_destacado DESC, system_09_posicion ASC, id_system_09 ASC',
        'i',
        [(int) $noticia['id_system_10']]
    );
    foreach ($recursos as $recurso) {
        if ((int) $recurso['system_09_tipo'] === 1) $imagenes[] = $recurso;
        elseif ((int) $recurso['system_09_tipo'] === 4) $videos[] = $recurso;
        elseif (in_array((int) $recurso['system_09_tipo'], [2, 3], true)) $archivos[] = $recurso;
    }
}

foreach ($imagenes as $imagen) {
    $ruta = '../' . trim($imagen['system_09_path'], '/') . '/' . rawurlencode($imagen['system_09_archivo']);
    $t->set_var(['IMAGEN_URL' => nota_escapar($ruta), 'IMAGEN_ALT' => nota_escapar($imagen['system_09_epigrafe']), 'IMAGEN_EPIGRAFE' => nota_escapar($imagen['system_09_epigrafe'])]);
    $t->parse('LISTADO_IMAGENES', 'IMAGEN', true);
}
foreach ($archivos as $archivo) {
    $ruta = '../' . trim($archivo['system_09_path'], '/') . '/' . rawurlencode($archivo['system_09_archivo']);
    $t->set_var(['ARCHIVO_URL' => nota_escapar($ruta), 'ARCHIVO_NOMBRE' => nota_escapar($archivo['system_09_epigrafe'])]);
    $t->parse('LISTADO_ARCHIVOS', 'ARCHIVO', true);
}
foreach ($videos as $video) {
    $embed = nota_youtube_embed($video['system_09_url']);
    if ($embed === null) continue;
    $t->set_var('VIDEO_URL', nota_escapar($embed));
    $t->parse('LISTADO_VIDEOS', 'VIDEO', true);
}

if ($noticia === null) {
    $t->set_var([
        'ESTADO_CLASE' => '', 'ESTADO_MENSAJE' => 'La noticia solicitada no está disponible.',
        'NOTICIA_CLASE' => 'is-hidden', 'ADMIN_CLASE' => 'is-hidden', 'NOTICIA_ID' => '',
        'NOTICIA_VOLANTA' => '', 'NOTICIA_TITULO' => '', 'NOTICIA_BAJADA' => '', 'NOTICIA_MODO' => '', 'NOTICIA_SECCION' => '',
        'NOTICIA_FECHA' => '', 'NOTICIA_TEXTO' => '', 'GALERIA_CLASE' => 'is-hidden',
        'VIDEOS_CLASE' => 'is-hidden', 'ARCHIVOS_CLASE' => 'is-hidden', 'CSRF_TOKEN' => '',
        'FORM_VOLANTA' => '', 'FORM_TITULO' => '', 'FORM_BAJADA' => '', 'FORM_TEXTO' => ''
    ]);
} else {
    $textoPlano = trim(strip_tags((string) $noticia['system_10_texto']));
    $t->set_var([
        'ESTADO_CLASE' => 'is-hidden', 'ESTADO_MENSAJE' => '', 'NOTICIA_CLASE' => '',
        'ADMIN_CLASE' => $puedeAdministrar ? '' : 'is-hidden',
        'NOTICIA_ID' => (int) $noticia['id_system_10'], 'CSRF_TOKEN' => app_csrf_token(),
        'NOTICIA_VOLANTA' => nota_escapar($noticia['system_10_volanta']),
        'NOTICIA_TITULO' => nota_escapar($noticia['system_10_titulo']),
        'NOTICIA_BAJADA' => nota_escapar($noticia['system_10_bajada']),
        'NOTICIA_MODO' => nota_escapar($noticia['system_11_modo']),
        'NOTICIA_SECCION' => nota_escapar($noticia['system_12_seccion']),
        'NOTICIA_FECHA' => nota_escapar(date('d/m/Y', strtotime($noticia['system_10_publicacion'] ?: $noticia['system_10_fecha']))),
        'NOTICIA_TEXTO' => nl2br(nota_escapar($textoPlano)),
        'GALERIA_CLASE' => $imagenes === [] ? 'is-hidden' : '',
        'VIDEOS_CLASE' => $videos === [] ? 'is-hidden' : '',
        'ARCHIVOS_CLASE' => $archivos === [] ? 'is-hidden' : '',
        'FORM_VOLANTA' => nota_escapar($noticia['system_10_volanta']),
        'FORM_TITULO' => nota_escapar($noticia['system_10_titulo']),
        'FORM_BAJADA' => nota_escapar($noticia['system_10_bajada']),
        'FORM_TEXTO' => nota_escapar($textoPlano)
    ]);
}

$t->pparse('OUT', 'leer');

function nota_escapar($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function nota_youtube_embed($url): ?string
{
    $url = trim((string) $url);
    if (!preg_match('~(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $coincidencia)) return null;
    return 'https://www.youtube-nocookie.com/embed/' . $coincidencia[1];
}
