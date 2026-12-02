<?php
class Abm
{

	private $bd;	

	function __construct($base)
	{
		$this -> bd = $base;
	}

	public function consulta_SQL($vars)
	{
		$respuesta = $this -> bd -> EnviarQuery($vars);
		return $respuesta;
	}
	
	
	public function login_validar($usu,$cla)
	{
		$respuesta = $this -> bd -> EnviarQuery("SELECT * FROM system_03_usuarios 
				WHERE 
				system_03_usuario='$usu' 
				AND 
				system_03_clave='$cla'
				");
		return $respuesta;
	}

	public function login_pasaport($rr,$cc)
	{
		$respuesta = $this -> bd -> EnviarQuery("SELECT * FROM system_03_usuarios 
				WHERE 
				system_03_cuir='$rr'
				AND 
				system_03_clave='$cc' 				
				");
		return $respuesta;
	}
		
	public function system_07_privilegios($rela_system_07)
	{
		$respuesta = $this -> bd -> EnviarQuery("SELECT * FROM system_07_privilegios WHERE id_system_07='$rela_system_07'");
		return $respuesta;
	}
				
	public function system_01_modulos()
	{
	
		$id_system_03 = isset($_SESSION['sesion_system_03']) ? $_SESSION['sesion_system_03'] : NULL;
		$id_system_07= isset($_SESSION['sesion_system_07']) ? $_SESSION['sesion_system_07'] : NULL;
		$rela_system_06= isset($_SESSION['sesion_system_06']) ? $_SESSION['sesion_system_06'] : NULL;
		$system_03_modo = isset($_SESSION['sesion_system_03_modo']) ? $_SESSION['sesion_system_03_modo'] : NULL; // 0=root / 1=gerente | 2=socio vendedor | 3 cliente 															
		// 0=root, 1=gerente, 2=administracion, 3=publico
		if ( $system_03_modo=='0' ) // EXCLUSIVO PARA ROOT.
		{	
			$where_select="Select system_01_modulos.* from system_01_modulos   order by system_01_orden asc";	
		}
		else
		if ( $system_03_modo=='1' )   // TECNICO
		{		
			$where_select="Select system_01_modulos.* from system_01_modulos 
			where 
			system_01_modulos.system_01_onoff='on' 
			and 
			system_01_modulos.system_01_estado='1' 
			and 
			system_01_modulos.system_01_tipo IN ('abm','sys','acces','public') 
			
			order by system_01_modulos.system_01_orden asc
			";
		}
		else 
		if ( $system_03_modo=='2' )   // ADMINISTRADORES
		{		
			$where_select="Select system_01_modulos.* from system_01_modulos 
			where 
			system_01_modulos.system_01_onoff='on' 
			and 
			system_01_modulos.system_01_estado='1' 
			and 
			system_01_modulos.system_01_tipo IN ('acces','public') 
			
			order by system_01_modulos.system_01_orden asc
			";
		}
		else
		{	
			$where_select="Select system_01_modulos.* from system_01_modulos 
			where 
			system_01_modulos.system_01_onoff='on'
			and 
			system_01_modulos.system_01_tipo IN ('public') 
			and 
			system_01_modulos.system_01_estado='1' 
			
			order by system_01_modulos.system_01_orden asc
			";
		}
		
		$respuesta = $this -> bd -> EnviarQuery($where_select);
		return $respuesta;
	}
	
	public function system_08_configuracion()
	{
		$respuesta = $this -> bd -> EnviarQuery("SELECT * FROM system_08_configuracion ");
		return $respuesta;
	}

	public function permiso_modulo($rela_system_01,$rela_system_03)
	{
		$respuesta = $this -> bd -> EnviarQuery("Select * from system_02_permisos where rela_system_01='$rela_system_01' and rela_system_03='$rela_system_03' ");
		if ($rela_system_03 == 1)
		{
		return true;
		}
		else
		{
		return $respuesta;
		}
		
	}
	


	public function open_modulo($id_system_01,$public)
	{
		$and="";
		if ($public == '1')
		{
		$and=" and system_01_tipo='public' ";
		}
		$respuesta = $this -> bd -> EnviarQuery("Select * from system_01_modulos where id_system_01='$id_system_01' $and ");
		return $respuesta;
	}
	
	public function system_03_usuarios($sesion_system_03)
	{
		$respuesta = $this -> bd -> EnviarQuery(" Select * from system_03_usuarios where id_system_03='$sesion_system_03' ");
		return $respuesta;
	}
	
	public function system_06_sala($id_system_06)
	{
		$respuesta = $this -> bd -> EnviarQuery(" Select * from system_06_sala where id_system_06='$id_system_06' ");
		return $respuesta;
	}
	
	public function system_04_perfil($id_system_03)
	{
		$respuesta = $this -> bd -> EnviarQuery("Select * from system_04_perfil where rela_system_03='$id_system_03' ");
		return $respuesta;
	}
	
	public function reporte_error($error,$notif,$url_error,$system_08_titulo_site,$system_08_email_alerta)
	{
		$system_00_fecha = date('Y-m-d');
		$system_00_hora = date('H:i:s');
		
		if ($notif=='1')
		{			
			$asuntomail="Reporte ERROR $error ";
			$bodymail="Reporte ERROR $error -<br>";
			$bodymail.="$system_08_titulo_site <br>";
			$bodymail.="$url_error <br>";
			$bodymail.="$system_00_fecha - $system_00_hora ";

			
			$headder="MIME-Version: 1.0\nContent-type: text/html; charset=iso-8859-1 \n";
			$headder.="FROM: $system_08_titulo_site <NORESPODER@mail.com>\n";
			$headder.="Reply-To: $system_08_email_alerta\n";
			
			if (mail("$system_08_email_alerta","$asuntomail","$bodymail","$headder"))
			{	
				$system_00_notif= "1";	
			}
			else
			{
				$system_00_notif= "0";	
			}

		}
		else
		{
		$system_00_notif= "0";	
		}
			
			
		$respuesta = $this -> bd -> EnviarQuery("INSERT INTO system_00_errores 
		VALUES 
		(
		DEFAULT, 
		'$system_00_fecha',
		'$system_00_hora',
		'$error',
		'$url_error',
		'$system_00_notif'
		) ");

		return $system_00_notif;		
		
	}
	
	public function guardar_archivo_down(
		$sesion_system_03,
		$sesion_system_06,
		$rela_system_04,
		$rela_system_10,
		$system_09_tipo,
		$system_09_album,
		$system_09_epigrafe,
		$archivo_name,
		$ext,
		$archivo_size,
		$system_08_path,
		$system_checked
	)
	{
		$system_09_posicion = time();

		try {
			app_db()->insert(
				'INSERT INTO system_09_archivero
				(rela_system_06, rela_system_03, rela_system_04, rela_system_10,
				 system_09_tipo, system_09_album,
				 system_09_epigrafe, system_09_volanta, system_09_bajada,
				 system_09_path, system_09_archivo, system_09_url, system_09_type,
				 system_09_size, system_09_destacado, system_09_descargado,
				 system_09_html, system_09_posicion, system_09_estado, system_09_checked)
				 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
				'iiiiissssssssiiisiii',
				[(int) $sesion_system_06, (int) $sesion_system_03,
				 $rela_system_04 !== null && $rela_system_04 !== '' ? (int) $rela_system_04 : null,
				 $rela_system_10 !== null && $rela_system_10 !== '' ? (int) $rela_system_10 : null,
				 (int) $system_09_tipo,
				 (string) $system_09_album, (string) $system_09_epigrafe, '', '',
				 (string) $system_08_path, (string) $archivo_name, '', (string) $ext,
				 (int) $archivo_size, 0, 0, '', $system_09_posicion, 1, (int) $system_checked]
			);
			return false;
		} catch (Throwable $error) {
			error_log('No se pudo registrar el archivo: ' . $error->getMessage());
			return 'Fatal';
		}
		
	}
	
	public function system_09_archivero($id_system_09)
	{
		$fila = app_db()->one(
			'SELECT * FROM system_09_archivero WHERE id_system_09 = ?',
			'i',
			[(int) $id_system_09]
		);
		return $fila === null ? false : [$fila];
	}
	
	public function guardar_descarga_archivo($id_system_09,$system_09_descargado)
	{
		app_db()->execute(
			'UPDATE system_09_archivero SET system_09_descargado = ? WHERE id_system_09 = ?',
			'ii',
			[(int) $system_09_descargado, (int) $id_system_09]
		);
		return false;
	}
	
	
}

//---------------------------------------------


	
// FUNCION LOGISTICA PARA TODOS LOS MODULOES
function guardar_logistica($rela_system_03,$rela_system_07,$rela_system_06,$rela_system_01,$system_05_accion,$system_05_detalles,$system_05_mensaje,$mysqli)
{
	$system_05_fecha = date('Y-m-d');
	$system_05_hora = date('H:i:s');

	$mysqli -> consulta_SQL("INSERT INTO system_05_logistica 
	VALUES 
	(
	DEFAULT, 
	'$rela_system_03',
	'$rela_system_07',
	'$rela_system_06',
	'$rela_system_01',
	'$system_05_fecha',
	'$system_05_hora',
	'$system_05_accion',
	'$system_05_detalles',
	'$system_05_mensaje'
	) ");

}

function optener_permisos($acceso,$rela_system_01,$sesion_system_03,$mysqli)
{
    // Compatibilidad: usa la identidad autenticada y la autorizacion central.
    require_once __DIR__.'/../../lib/app.php';
    $usuario=app_user();
    if (!$usuario || $usuario['id']!==(int)$sesion_system_03) return '0';
    $modulo=app_db()->one('SELECT system_01_path_home FROM system_01_modulos WHERE id_system_01=?','i',[(int)$rela_system_01]);
    return $modulo && app_can($modulo['system_01_path_home'],strtoupper((string)$acceso)) ? '1' : '0';
}


?>
