<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../../lib/app.php'; require_once __DIR__ . '/permisos.php';
app_session_start(); app_verify_csrf(); usuarios_exigir('permisos');
$id=filter_var(app_post('id_system_03'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); if($id===false) app_json(['ok'=>false,'message'=>'Usuario inválido.'],422);
$db=app_db(); $config=$db->one('SELECT rela_system_06 FROM system_08_configuracion LIMIT 1'); $sala=(int)($config['rela_system_06']??0);
$usuario=$db->one('SELECT id_system_03 FROM system_03_usuarios WHERE id_system_03=? AND rela_system_06=?','ii',[(int)$id,$sala]); if(!$usuario) app_json(['ok'=>false,'message'=>'Usuario inexistente.'],404);
$enviados=isset($_POST['permiso'])&&is_array($_POST['permiso'])?$_POST['permiso']:[];
$modulos=$db->all("SELECT id_system_01 FROM system_01_modulos WHERE system_01_onoff='on' AND system_01_estado=1");
$db->begin();
try {
    $db->execute('DELETE FROM system_02_permisos WHERE rela_system_03=?','i',[(int)$id]);
    foreach($modulos as $modulo){$mid=(int)$modulo['id_system_01'];$p=isset($enviados[$mid])&&is_array($enviados[$mid])?$enviados[$mid]:[];
        $v=fn($k)=>isset($p[$k])?1:0;
        if(!$v('acceso')&&!$v('A')&&!$v('B')&&!$v('M')&&!$v('E')&&!$v('V')&&!$v('S')&&!$v('D')&&!$v('I'))continue;
        $db->insert('INSERT INTO system_02_permisos (rela_system_03,rela_system_01,system_02_A,system_02_B,system_02_M,system_02_E,system_02_V,system_02_S,system_02_D,system_02_I,system_02_C,system_02_acceso) VALUES (?,?,?,?,?,?,?,?,?,?,0,?)','iiiiiiiiiii',[(int)$id,$mid,$v('A'),$v('B'),$v('M'),$v('E'),$v('V'),$v('S'),$v('D'),$v('I'),$v('acceso')]);
    }
    $db->commit();
}catch(Throwable $error){$db->rollback();error_log($error->getMessage());app_json(['ok'=>false,'message'=>'No se pudieron guardar los permisos.'],500);}
app_log('PERMISOS_USUARIO','Usuario '.(int)$id);app_json(['ok'=>true,'message'=>'Permisos actualizados.']);
