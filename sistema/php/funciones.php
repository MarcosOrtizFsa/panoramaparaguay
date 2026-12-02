<?php
// GENERAMOS UN NUMERO UNICO PARA IDENTIFICAR CUALQUIER DATO DE LA BD
date_default_timezone_set("America/Argentina/Buenos_Aires");
$system_fecha = 		date('Y-m-d');
$system_hora = 			date('H:i:s');
$system_checked = 		time();		
$modo_login =			"sistema";
$titulo_modulo =		'';
$cargar_inicial =		"";
$mod = 					isset($_GET['mod']) ? $_GET['mod'] : NULL;
$rec = 					isset($_GET['rec']) ? $_GET['rec'] : NULL;
$mas = 					isset($_POST['mas']) ? $_POST['mas'] : NULL;				
$id_system_01 = 		isset($_GET['id_system_01']) ? $_GET['id_system_01'] : NULL;
if ( (isset($_POST['id_system_01']) ? $_POST['id_system_01'] : NULL) != '' )
{
$id_system_01 = 		isset($_POST['id_system_01']) ? $_POST['id_system_01'] : NULL;
}
$id_system_03 =			isset($_POST['id_system_03']) ? $_POST['id_system_03'] : NULL;
if ( (isset($_GET['id_system_03']) ? $_GET['id_system_03'] : NULL) !='' )
{
$id_system_03 =			isset($_GET['id_system_03']) ? $_GET['id_system_03'] : NULL;
}
$system_01_modulo = 	isset($_GET['system_01_modulo']) ? $_GET['system_01_modulo'] : NULL;
$sesion_system_03 = 	isset($_SESSION['sesion_system_03']) ? $_SESSION['sesion_system_03'] : NULL;
$sesion_system_07 = 	isset($_SESSION['sesion_system_07']) ? $_SESSION['sesion_system_07'] : NULL;
$sesion_system_06 = 	isset($_SESSION['sesion_system_06']) ? $_SESSION['sesion_system_06'] : NULL;
$reset = 				isset($_POST['reset']) ? $_POST['reset'] : NULL;

$base = new Constructor_SQL(HOST,USU,CLA,BD);
$mysqli = new Abm($base);

$row = $mysqli -> system_08_configuracion();
if ($row == TRUE)
{
	$rela_system_06 = 					$row[0]['rela_system_06'];
	$system_08_dominio = 				$row[0]['system_08_dominio'];
	$system_08_titulo_site = 			$row[0]['system_08_titulo_site'];
	$system_08_descripcion_site = 		$row[0]['system_08_descripcion_site'];
	$system_08_titulo_siglas = 			$row[0]['system_08_titulo_siglas'];
	$system_08_keywords = 				$row[0]['system_08_keywords'];
	$system_08_direccion = 				$row[0]['system_08_direccion'];	
	$system_08_email = 					$row[0]['system_08_email'];	
	$system_08_telefono = 				$row[0]['system_08_telefono'];
	$system_08_celular = 				$row[0]['system_08_celular'];
	$system_08_whatsapp = 				$row[0]['system_08_whatsapp'];
	$system_08_facebook = 				$row[0]['system_08_facebook'];
	$system_08_twitter = 				$row[0]['system_08_twitter'];
	$system_08_youtube = 				$row[0]['system_08_youtube'];
	$system_08_instagram = 				$row[0]['system_08_instagram'];
	$system_08_tiktok = 				$row[0]['system_08_tiktok'];	
	$system_08_mapsgoogle = 			$row[0]['system_08_mapsgoogle'];	
	$system_08_path = 					$row[0]['system_08_path'];
	$system_08_email_alerta = 			$row[0]['system_08_email_alerta'];
	$system_08_alerta = 				$row[0]['system_08_alerta'];
	$system_08_dir_origen = 			$row[0]['system_08_dir_origen']; // NOMBRE DIRECTORIO ORIGEN DEL MODULO ARCHIVADOR
	$system_08_contactos_visibles = 	$row[0]['system_08_contactos_visibles'];
	
	$limite_size = 						$row[0]['system_08_limit_size_up']; // limite de peso imagen
	$limite_size_multimedia = 			$row[0]['system_08_limit_size_up_multimedia']; // limite de peso multimedia
	$system_08_limit_size_up_archivo = 	$row[0]['system_08_limit_size_up_archivo']; // limite de peso documentos
	
	//--ancho de las imagenes por subir
	$system_08_ancho_max = 				$row[0]['system_08_ancho_max']; // GRANDE
	$system_08_ancho_medio = 			$row[0]['system_08_ancho_medio'];	// MEDIANO	
	$system_08_ancho_chico = 			$row[0]['system_08_ancho_chico'];		// CHICO
	$system_08_ancho_minimo = 			$row[0]['system_08_ancho_minimo'];	 // PEQUENO
	
	$system_08_checked_1 = 				$row[0]['system_08_checked_1'];			
	$system_08_checked_2 = 				$row[0]['system_08_checked_2'];
	
	$system_08_contador_1 = 				$row[0]['system_08_contador_1'];			
	$system_08_contador_2 = 				$row[0]['system_08_contador_2'];
	$system_08_contador_3 = 				$row[0]['system_08_contador_3'];			
	$system_08_contador_4 = 				$row[0]['system_08_contador_4'];
	
	if ( $limite_size == 2 )
	{
	$limite_size="3903997"; // es igual a 4 MB
	}	
	else
	{		
	$limite_size="2200000"; // es igual a 2 MB
	}	
	
	if ( $system_08_limit_size_up_archivo == 12 )
	{
	$system_08_limit_size_up_archivo=("12288000"); // es igual a 12 MB
	}	
	else
	if ( $system_08_limit_size_up_archivo == 8 )
	{		
	$system_08_limit_size_up_archivo="8192000"; // es igual a 8 MB
	}
	else
	if ( $system_08_limit_size_up_archivo == 3 )
	{
	$system_08_limit_size_up_archivo="3072000"; // es igual a 3 MB
	}
	else
	{
	$system_08_limit_size_up_archivo="1024000"; // es igual a 1 MB
	}

}

$row = $mysqli -> system_07_privilegios($sesion_system_07);
if ($row == TRUE)
{
	$system_07_admin= 	$row[0]['system_07_admin'];
	$system_07_a= 		$row[0]['system_07_a'];
	$system_07_b= 		$row[0]['system_07_b'];
	$system_07_m= 		$row[0]['system_07_m'];
	$system_07_v= 		$row[0]['system_07_v'];
	$system_07_ad= 		$row[0]['system_07_ad'];
	$system_07_sis= 	$row[0]['system_07_sis'];
	$system_07_r = 		$row[0]['system_07_r'];				

	if ($sesion_system_07=='1')
	{
		$candado="on";
		$root_candado="on";
	}
	else
	if ($sesion_system_07=='2')
	{
		$candado="on";
		$root_candado="off";
	}
	else
	{
		$candado="off";
		$root_candado="off";			
	}		
}

/**
 * Convierte un título en un segmento de URL legible y seguro.
 */
function urls_amigables($texto)
{
	$texto = trim((string) $texto);
	$textoAscii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
	if ($textoAscii !== false) {
		$texto = $textoAscii;
	}
	$texto = strtolower($texto);
	$texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
	return trim((string) $texto, '-') ?: 'modulo';
}



?>
