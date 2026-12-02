<?php
declare(strict_types=1);

/**
 * Cargador central de recursos para system_09_archivero.
 * Mantiene el archivo físico separado de sus metadatos en la base de datos.
 */

require_once __DIR__ . '/../../lib/app.php';
require_once __DIR__ . '/constructor_sql.php';
require_once __DIR__ . '/abm.php';

app_session_start();

$idUsuario = (int) ($_SESSION['user_id'] ?? $_SESSION['sesion_system_03'] ?? 0);
$idSala = (int) ($_SESSION['site_id'] ?? $_SESSION['sesion_system_06'] ?? 0);

if ($idUsuario < 1 || $idSala < 1) {
    http_response_code(401);
    exit('Error: Sesión no válida.');
}

app_verify_csrf();

$relaSystem04 = filter_input(INPUT_GET, 'rela_system_04', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$relaSystem10 = filter_input(INPUT_GET, 'id_system_10', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$tipoSolicitado = filter_input(INPUT_GET, 'system_09_tipo', FILTER_VALIDATE_INT);
$album = isset($_GET['system_09_album']) && is_scalar($_GET['system_09_album'])
    ? trim((string) $_GET['system_09_album'])
    : 'General';
$album = mb_substr(preg_replace('/[^\pL\pN _-]/u', '', $album) ?: 'General', 0, 120);

$tiposPermitidos = [
    'image/jpeg' => ['tipo' => 1, 'extension' => 'jpg', 'directorio' => 'image/uploads'],
    'image/png' => ['tipo' => 1, 'extension' => 'png', 'directorio' => 'image/uploads'],
    'image/gif' => ['tipo' => 1, 'extension' => 'gif', 'directorio' => 'image/uploads'],
    'image/webp' => ['tipo' => 1, 'extension' => 'webp', 'directorio' => 'image/uploads'],
    'application/pdf' => ['tipo' => 2, 'extension' => 'pdf', 'directorio' => 'archivos'],
    'text/plain' => ['tipo' => 2, 'extension' => 'txt', 'directorio' => 'archivos'],
    'text/csv' => ['tipo' => 3, 'extension' => 'csv', 'directorio' => 'archivos'],
    'application/zip' => ['tipo' => 2, 'extension' => 'zip', 'directorio' => 'archivos'],
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['tipo' => 2, 'extension' => 'docx', 'directorio' => 'archivos'],
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => ['tipo' => 2, 'extension' => 'xlsx', 'directorio' => 'archivos'],
];

$archivos = normalizar_archivos($_FILES);
if ($archivos === []) {
    http_response_code(422);
    exit('Error: No se recibió ningún archivo.');
}

$abm = new Abm(new Constructor_SQL(HOST, USU, CLA, BD));
$guardados = 0;

foreach ($archivos as $archivo) {
    if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        continue;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
    if (!isset($tiposPermitidos[$mime])) {
        continue;
    }

    $definicion = $tiposPermitidos[$mime];
    if ($tipoSolicitado && (int) $tipoSolicitado !== $definicion['tipo']) {
        continue;
    }

    $directorioRelativo = $definicion['directorio'];
    $directorioAbsoluto = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $directorioRelativo);
    if (!is_dir($directorioAbsoluto) && !mkdir($directorioAbsoluto, 0775, true) && !is_dir($directorioAbsoluto)) {
        continue;
    }

    $nombreSeguro = bin2hex(random_bytes(16)) . '.' . $definicion['extension'];
    $destino = $directorioAbsoluto . DIRECTORY_SEPARATOR . $nombreSeguro;
    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        continue;
    }

    $resultado = $abm->guardar_archivo_down(
        $idUsuario,
        $idSala,
        $relaSystem04 ?: null,
        $relaSystem10 ?: null,
        $definicion['tipo'],
        $album,
        mb_substr((string) $archivo['name'], 0, 500),
        $nombreSeguro,
        $definicion['extension'],
        (int) $archivo['size'],
        $directorioRelativo,
        time()
    );

    if ($resultado === 'Fatal') {
        @unlink($destino);
        continue;
    }

    $guardados++;
}

if ($guardados === 0) {
    http_response_code(422);
    exit('Error: Ningún archivo pudo guardarse.');
}

echo 'Éxito: ' . $guardados . ($guardados === 1 ? ' archivo guardado.' : ' archivos guardados.');

/** Convierte la estructura irregular de $_FILES en una lista uniforme. */
function normalizar_archivos(array $entrada): array
{
    $resultado = [];
    foreach ($entrada as $archivo) {
        if (!is_array($archivo) || !isset($archivo['name'], $archivo['tmp_name'], $archivo['error'], $archivo['size'])) {
            continue;
        }
        if (is_array($archivo['name'])) {
            foreach ($archivo['name'] as $indice => $nombre) {
                $resultado[] = [
                    'name' => $nombre,
                    'tmp_name' => $archivo['tmp_name'][$indice] ?? '',
                    'error' => $archivo['error'][$indice] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $archivo['size'][$indice] ?? 0,
                ];
            }
        } else {
            $resultado[] = $archivo;
        }
    }
    return $resultado;
}
