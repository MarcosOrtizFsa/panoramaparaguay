<?php
require_once __DIR__ . "/../lib/app.php";
app_session_start();
include __DIR__ . "/../lib/template.inc";
include __DIR__ . "/../lib/mysql_conect.php";
include __DIR__ . "/php/constructor_sql.php";
include __DIR__ . "/php/abm.php";
include __DIR__ . "/php/funciones.php";

$t = new _template(__DIR__ . '/templates/');
$t->set_file(array(
	'_INDEX'   	=> "index.html"
));
	

$print_menu='<li><a href="../">Portada</a></li>';


if ( $mod != 'leer' && ($sesion_system_03 !='' || $sesion_system_07 !='' || $sesion_system_06 !='') )
{		

	// CREO LOS BOTONES DEL MENU SISTEMA, PERFIL, SALIR Y PUBLICO)
	$row = $mysqli -> system_01_modulos();
	if ($row == TRUE)
	{
		for ( $i=0; $i < count($row); $i++)
		{	
			if (($mysqli -> permiso_modulo($row[$i]['id_system_01'],$sesion_system_03) == TRUE)  )
			{
			$print_menu.= 	'<li><a class="" href="'.$system_08_dominio.'/'.$modo_login.'/'.$row[$i]['id_system_01'].'/'.urls_amigables($row[$i]['system_01_modulo']).'">'.$row[$i]['system_01_modulo'].'</a></li>';
			}	
		}	
	}
	$print_menu.= 	'<li><a class=""  href="javascript:;" onclick="location.href=\'perfil\'"><i class="bi bi-person-fill"></i></a></li>';
	$print_menu.= 	'<li><a class="menu-logout" href="php/logout.php" title="Cerrar sesión" aria-label="Cerrar sesión"><span aria-hidden="true">Salir</span></a></li>';
	
	$row = $mysqli -> open_modulo($id_system_01,'0');
	if ($row == TRUE)
	{
		$url="modulos/".$row[0]['system_01_path_home']."/php/home.php?id_system_01=$id_system_01";		
		$cargar_inicial=" cargar_post('".$url."','content_seccion','reset=go'); ";	
	}
	else
	{				
		$system_08_titulo_site = "Panel de Administración";	
		$url="modulos/home/php/home.php";		
		$cargar_inicial=" cargar_post('".$url."','content_seccion','reset=go'); ";				
	}
				
}
else
if ($mod == 'leer')
{	
	if ($sesion_system_03 == '' && $sesion_system_07 == '' && $sesion_system_06 == '') {
		$print_menu.= '<li><a class="nav-login" href="../login">Ingresar</a></li>';
	}
	$id_system_10 = isset($_GET['id_system_10']) ? $_GET['id_system_10'] : NULL;	
	$cargar_inicial=" cargar_post('modulos/home/php/leer.php','content_seccion','reset=go&id_system_10=".$id_system_10."'); ";		
}
else
if ($mod == 'login')
{
	$t->set_var("TITULO_LOGIN",'Login');	
	$cargar_inicial=" cargar_post('modulos/login/php/home.php','content_seccion','reset=go'); ";
}
else
{
	$print_menu.= '<li><a class="nav-login" href="../login">Ingresar</a></li>';
	$cargar_inicial=" cargar_post('modulos/home/php/home.php','content_seccion',''); ";	
}





$t->set_var("cargar_inicial", $cargar_inicial);
$t->set_var("system_08_titulo_site", $system_08_titulo_site);
$t->set_var("system_08_keywords", $system_08_keywords);
$t->set_var("system_08_descripcion_site", $system_08_descripcion_site);
$t->set_var("print_menu", $print_menu);
$t->set_var("dir_base", rtrim($system_08_dominio, '/') . '/sistema/');
	
$og_image =  	"../image/izo-logo.png"; 
$og_dominio =  	rtrim($system_08_dominio, '/');
$script=	'';	 
$script.=	'<meta property="og:type" 			content="article" />';
$script.=	'<meta property="og:image" 			content="'.$og_image.'" />';
$script.=	'<meta property="og:title" 			content="'.$system_08_titulo_site.'" />';
$script.=	'<meta property="og:description" 	content="'.$system_08_descripcion_site.'" />';
$script.=	'<meta property="og:url" 			content="'.$og_dominio.'/" />';	

$t->set_var("script",$script);


$t->pparse("OUT", "_INDEX");
?>
