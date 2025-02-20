<?php 
session_start();
ob_start();
?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include ("ewconfig.php") ?>
<?php include ("db.php") ?>
<?php include ("advsecu.php") ?>
<?php 
ob_start();
	LoadUserLevel();
if (AllowList("agencias")) {
	ob_end_clean();
	header("Location: agenciaslist.php");
	exit();
}
if (AllowList("anuncios")) {
	ob_end_clean();
	header("Location: anuncioslist.php");
	exit();
}
if (AllowList("anuncios_analisis")) {
	ob_end_clean();
	header("Location: anuncios_analisislist.php");
	exit();
}
if (AllowList("autoridades")) {
	ob_end_clean();
	header("Location: autoridadeslist.php");
	exit();
}
if (AllowList("autoridades_cat")) {
	ob_end_clean();
	header("Location: autoridades_catlist.php");
	exit();
}
if (AllowList("categorias")) {
	ob_end_clean();
	header("Location: categoriaslist.php");
	exit();
}
if (AllowList("clientes")) {
	ob_end_clean();
	header("Location: clienteslist.php");
	exit();
}
if (AllowList("clientes_instituciones")) {
	ob_end_clean();
	header("Location: clientes_institucioneslist.php");
	exit();
}
if (AllowList("envios")) {
	ob_end_clean();
	header("Location: envioslist.php");
	exit();
}
if (AllowList("envios_emails")) {
	ob_end_clean();
	header("Location: envios_emailslist.php");
	exit();
}
if (AllowList("envios_noticias")) {
	ob_end_clean();
	header("Location: envios_noticiaslist.php");
	exit();
}
if (AllowList("envios_radio")) {
	ob_end_clean();
	header("Location: envios_radiolist.php");
	exit();
}
if (AllowList("fuentes")) {
	ob_end_clean();
	header("Location: fuenteslist.php");
	exit();
}
if (AllowList("generos")) {
	ob_end_clean();
	header("Location: generoslist.php");
	exit();
}
if (AllowList("imagenes")) {
	ob_end_clean();
	header("Location: imageneslist.php");
	exit();
}
if (AllowList("instituciones")) {
	ob_end_clean();
	header("Location: institucioneslist.php");
	exit();
}
if (AllowList("instituciones_cat")) {
	ob_end_clean();
	header("Location: instituciones_catlist.php");
	exit();
}
if (AllowList("instituciones_pro")) {
	ob_end_clean();
	header("Location: instituciones_prolist.php");
	exit();
}
if (AllowList("medios")) {
	ob_end_clean();
	header("Location: medioslist.php");
	exit();
}
if (AllowList("modulos")) {
	ob_end_clean();
	header("Location: moduloslist.php");
	exit();
}
if (AllowList("noticias")) {
	ob_end_clean();
	header("Location: noticiaslist.php");
	exit();
}
if (AllowList("noticias_analisis")) {
	ob_end_clean();
	header("Location: noticias_analisislist.php");
	exit();
}
if (AllowList("noticias_autoridades")) {
	ob_end_clean();
	header("Location: noticias_autoridadeslist.php");
	exit();
}
if (AllowList("noticias_categorias")) {
	ob_end_clean();
	header("Location: noticias_categoriaslist.php");
	exit();
}
if (AllowList("noticias_instituciones")) {
	ob_end_clean();
	header("Location: noticias_institucioneslist.php");
	exit();
}
if (AllowList("noticias_paginas")) {
	ob_end_clean();
	header("Location: noticias_paginaslist.php");
	exit();
}
if (AllowList("radio")) {
	ob_end_clean();
	header("Location: radiolist.php");
	exit();
}
if (AllowList("radio_anuncios")) {
	ob_end_clean();
	header("Location: radio_anuncioslist.php");
	exit();
}
if (AllowList("radio_anuncios_pautas")) {
	ob_end_clean();
	header("Location: radio_anuncios_pautaslist.php");
	exit();
}
if (AllowList("radio_autoridades")) {
	ob_end_clean();
	header("Location: radio_autoridadeslist.php");
	exit();
}
if (AllowList("radio_categorias")) {
	ob_end_clean();
	header("Location: radio_categoriaslist.php");
	exit();
}
if (AllowList("radio_instituciones")) {
	ob_end_clean();
	header("Location: radio_institucioneslist.php");
	exit();
}
if (AllowList("radio_programas")) {
	ob_end_clean();
	header("Location: radio_programaslist.php");
	exit();
}
if (AllowList("radio_tarifas")) {
	ob_end_clean();
	header("Location: radio_tarifaslist.php");
	exit();
}
if (AllowList("secciones")) {
	ob_end_clean();
	header("Location: seccioneslist.php");
	exit();
}
if (AllowList("shoppers")) {
	ob_end_clean();
	header("Location: shopperslist.php");
	exit();
}
if (AllowList("shoppers_pub")) {
	ob_end_clean();
	header("Location: shoppers_publist.php");
	exit();
}
if (AllowList("tarifas")) {
	ob_end_clean();
	header("Location: tarifaslist.php");
	exit();
}
if (AllowList("tarifas_det")) {
	ob_end_clean();
	header("Location: tarifas_detlist.php");
	exit();
}
if (AllowList("tv")) {
	ob_end_clean();
	header("Location: tvlist.php");
	exit();
}
if (AllowList("tv_anuncios")) {
	ob_end_clean();
	header("Location: tv_anuncioslist.php");
	exit();
}
if (AllowList("tv_anuncios_pautas")) {
	ob_end_clean();
	header("Location: tv_anuncios_pautaslist.php");
	exit();
}
if (AllowList("tv_autoridades")) {
	ob_end_clean();
	header("Location: tv_autoridadeslist.php");
	exit();
}
if (AllowList("tv_categorias")) {
	ob_end_clean();
	header("Location: tv_categoriaslist.php");
	exit();
}
if (AllowList("tv_instituciones")) {
	ob_end_clean();
	header("Location: tv_institucioneslist.php");
	exit();
}
if (AllowList("tv_programas")) {
	ob_end_clean();
	header("Location: tv_programaslist.php");
	exit();
}
if (AllowList("tv_tarifas")) {
	ob_end_clean();
	header("Location: tv_tarifaslist.php");
	exit();
}
if (AllowList("usuarios")) {
	ob_end_clean();
	header("Location: usuarioslist.php");
	exit();
}
if (AllowList("usuarios_admin")) {
	ob_end_clean();
	header("Location: usuarios_adminlist.php");
	exit();
}
if (AllowList("usuarios_grupos")) {
	ob_end_clean();
	header("Location: usuarios_gruposlist.php");
	exit();
}
if (AllowList("usuarios_log")) {
	ob_end_clean();
	header("Location: usuarios_loglist.php");
	exit();
}
if (AllowList("usuarios_niveles")) {
	ob_end_clean();
	header("Location: usuarios_niveleslist.php");
	exit();
}
if (AllowList("usuarios_permisos")) {
	ob_end_clean();
	header("Location: usuarios_permisoslist.php");
	exit();
}
if (AllowList("envios_tv")) {
	ob_end_clean();
	header("Location: envios_tvlist.php");
	exit();
}
if (AllowList("usuarios_admin_niveles")) {
	ob_end_clean();
	header("Location: usuarios_admin_niveleslist.php");
	exit();
}
if (AllowList("usuarios_admin_permisos")) {
	ob_end_clean();
	header("Location: usuarios_admin_permisoslist.php");
	exit();
}
if (AllowList("tablas_admin")) {
	ob_end_clean();
	header("Location: tablas_adminlist.php");
	exit();
}
if (IsLoggedIn()) {
	echo "No tiene permisos para consultar esta página";
?>
<br>
<a href="logout.php">Volver a la página de acceso</a>
<?php
} else {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
