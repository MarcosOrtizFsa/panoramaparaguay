<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../lib/app.php';
require_once __DIR__ . '/permisos.php';

app_session_start(); app_verify_csrf();
$id = filter_var(app_post('id_system_03'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
usuarios_exigir($id ? 'modificar' : 'agregar');

$nombre = mb_substr(app_post('system_04_nombre'), 0, 240);
$apellido = mb_substr(app_post('system_04_apellido'), 0, 240);
$email = mb_substr(app_post('system_04_email'), 0, 60);
$login = preg_replace('/[^0-9A-Za-z._-]/', '', app_post('system_03_usuario'));
$clave = app_post('system_03_clave');
$rol = filter_var(app_post('rela_system_07'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($nombre === '' || $apellido === '' || $login === '' || $rol === false || (!$id && $clave === '')) app_json(['ok'=>false,'message'=>'Completá los campos obligatorios.'],422);
if (strlen($login) > 11) app_json(['ok'=>false,'message'=>'El usuario admite hasta 11 caracteres.'],422);
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) app_json(['ok'=>false,'message'=>'El correo no es válido.'],422);
if ($clave !== '' && strlen($clave) < 8) app_json(['ok'=>false,'message'=>'La clave debe tener al menos 8 caracteres.'],422);

$actual = app_user();
if ((int) $rol === 1 && (int) $actual['role_id'] !== 1) app_json(['ok'=>false,'message'=>'Solo root puede asignar el tipo ROOT.'],403);
if ((int) $id === 1 && (int) $actual['role_id'] !== 1) app_json(['ok'=>false,'message'=>'El usuario root está protegido.'],403);
$db = app_db();
$config = $db->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1'); $sala=(int)($config['rela_system_06']??0);
$duplicado = $db->one('SELECT id_system_03 FROM system_03_usuarios WHERE system_03_usuario=? AND id_system_03<>?', 'si', [$login,(int)($id?:0)]);
if ($duplicado) app_json(['ok'=>false,'message'=>'Ese nombre de usuario ya está registrado.'],409);
$modo = (int)$rol===1?0:((int)$rol===2?1:2);

$db->begin();
try {
    if ($id) {
        $existe=$db->one('SELECT id_system_03 FROM system_03_usuarios WHERE id_system_03=? AND rela_system_06=?','ii',[(int)$id,$sala]);
        if(!$existe) throw new RuntimeException('Usuario inexistente.');
        $db->execute('UPDATE system_03_usuarios SET rela_system_07=?,system_03_usuario=?,system_03_modo=? WHERE id_system_03=?','isii',[(int)$rol,$login,$modo,(int)$id]);
        if($clave!=='') $db->execute('UPDATE system_03_usuarios SET system_03_clave=? WHERE id_system_03=?','si',[password_hash($clave,PASSWORD_DEFAULT),(int)$id]);
        $perfil=$db->one('SELECT id_system_04 FROM system_04_perfil WHERE rela_system_03=?','i',[(int)$id]);
        if($perfil) $db->execute('UPDATE system_04_perfil SET system_04_nombre=?,system_04_apellido=?,system_04_email=? WHERE rela_system_03=?','sssi',[$nombre,$apellido,$email,(int)$id]);
        else $db->insert('INSERT INTO system_04_perfil (rela_system_03,system_04_nombre,system_04_apellido,system_04_dni,system_04_cuil,system_04_provincia,system_04_localidad,system_04_barrio,system_04_direccion,system_04_maps,system_04_email,system_04_telefono,system_04_celular,system_04_detalles) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)','isssisssssssss',[(int)$id,$nombre,$apellido,'',0,'','','','','',$email,'','','']);
    } else {
        $id=$db->insert('INSERT INTO system_03_usuarios (rela_system_07,rela_system_06,system_03_usuario,system_03_clave,system_03_cuir,system_03_modo,system_03_estado,system_03_fecha,system_03_hora) VALUES (?,?,?,?,?,?,1,CURDATE(),CURTIME())','iissii',[(int)$rol,$sala,$login,password_hash($clave,PASSWORD_DEFAULT),random_int(100000000,2147483647),$modo]);
        $db->insert('INSERT INTO system_04_perfil (rela_system_03,system_04_nombre,system_04_apellido,system_04_dni,system_04_cuil,system_04_provincia,system_04_localidad,system_04_barrio,system_04_direccion,system_04_maps,system_04_email,system_04_telefono,system_04_celular,system_04_detalles) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)','isssisssssssss',[(int)$id,$nombre,$apellido,'',0,'','','','','',$email,'','','']);
    }
    $db->commit();
} catch(Throwable $error) { $db->rollback(); error_log($error->getMessage()); app_json(['ok'=>false,'message'=>'No se pudo guardar el usuario.'],500); }
app_log('GUARDAR_USUARIO','Usuario '.(int)$id); app_json(['ok'=>true,'message'=>'Usuario guardado.']);
