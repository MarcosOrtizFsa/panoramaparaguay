<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../../lib/app.php'; require_once __DIR__ . '/permisos.php';
app_session_start(); app_verify_csrf();
$id=filter_var(app_post('id_system_03'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); $accion=app_post('accion');
if($id===false||!in_array($accion,['estado','eliminar'],true)) app_json(['ok'=>false,'message'=>'Solicitud inválida.'],422);
usuarios_exigir($accion==='eliminar'?'borrar':'estado');
$actual=app_user(); if((int)$id===1||(int)$id===(int)$actual['id']) app_json(['ok'=>false,'message'=>'Este usuario está protegido.'],403);
$db=app_db(); $config=$db->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1'); $sala=(int)($config['rela_system_06']??0);
$usuario=$db->one('SELECT system_03_estado FROM system_03_usuarios WHERE id_system_03=? AND rela_system_06=?','ii',[(int)$id,$sala]);
if(!$usuario) app_json(['ok'=>false,'message'=>'Usuario inexistente.'],404);
if($accion==='estado'){
    $estado=(int)$usuario['system_03_estado']===1?2:1;
    $db->execute('UPDATE system_03_usuarios SET system_03_estado=? WHERE id_system_03=?','ii',[$estado,(int)$id]);
    app_log('ESTADO_USUARIO','Usuario '.(int)$id); app_json(['ok'=>true,'message'=>$estado===1?'Usuario activado.':'Usuario desactivado.']);
}
$db->begin();
try { $db->execute('DELETE FROM system_02_permisos WHERE rela_system_03=?','i',[(int)$id]); $db->execute('DELETE FROM system_04_perfil WHERE rela_system_03=?','i',[(int)$id]); $db->execute('DELETE FROM system_03_usuarios WHERE id_system_03=? AND rela_system_06=?','ii',[(int)$id,$sala]); $db->commit(); }
catch(Throwable $error){$db->rollback();error_log($error->getMessage());app_json(['ok'=>false,'message'=>'No se pudo eliminar el usuario.'],500);}
app_log('ELIMINAR_USUARIO','Usuario '.(int)$id); app_json(['ok'=>true,'message'=>'Usuario eliminado.']);
