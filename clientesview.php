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
<?php include ("clientesinfo.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php include ("ewupload.php") ?>
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("clientes") : GetAnonymousPriv("clientes");	
if (($ewCurSec & ewAllowView) != ewAllowView) {
	ob_end_clean();
	header("Location: clienteslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_cliente = NULL;
$ox_id_cliente = NULL;
$z_id_cliente = NULL;
$ar_x_id_cliente = NULL;
$ari_x_id_cliente = NULL;
$x_id_clienteList = NULL;
$x_id_clienteChk = NULL;
$cbo_x_id_cliente_js = NULL;
$x_tipo = NULL;
$ox_tipo = NULL;
$z_tipo = NULL;
$ar_x_tipo = NULL;
$ari_x_tipo = NULL;
$x_tipoList = NULL;
$x_tipoChk = NULL;
$cbo_x_tipo_js = NULL;
$x_organizacion = NULL;
$ox_organizacion = NULL;
$z_organizacion = NULL;
$ar_x_organizacion = NULL;
$ari_x_organizacion = NULL;
$x_organizacionList = NULL;
$x_organizacionChk = NULL;
$cbo_x_organizacion_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_direccion_1 = NULL;
$ox_direccion_1 = NULL;
$z_direccion_1 = NULL;
$ar_x_direccion_1 = NULL;
$ari_x_direccion_1 = NULL;
$x_direccion_1List = NULL;
$x_direccion_1Chk = NULL;
$cbo_x_direccion_1_js = NULL;
$x_direccion_2 = NULL;
$ox_direccion_2 = NULL;
$z_direccion_2 = NULL;
$ar_x_direccion_2 = NULL;
$ari_x_direccion_2 = NULL;
$x_direccion_2List = NULL;
$x_direccion_2Chk = NULL;
$cbo_x_direccion_2_js = NULL;
$x_pais = NULL;
$ox_pais = NULL;
$z_pais = NULL;
$ar_x_pais = NULL;
$ari_x_pais = NULL;
$x_paisList = NULL;
$x_paisChk = NULL;
$cbo_x_pais_js = NULL;
$x_estado = NULL;
$ox_estado = NULL;
$z_estado = NULL;
$ar_x_estado = NULL;
$ari_x_estado = NULL;
$x_estadoList = NULL;
$x_estadoChk = NULL;
$cbo_x_estado_js = NULL;
$x_ciudad = NULL;
$ox_ciudad = NULL;
$z_ciudad = NULL;
$ar_x_ciudad = NULL;
$ari_x_ciudad = NULL;
$x_ciudadList = NULL;
$x_ciudadChk = NULL;
$cbo_x_ciudad_js = NULL;
$x_tel = NULL;
$ox_tel = NULL;
$z_tel = NULL;
$ar_x_tel = NULL;
$ari_x_tel = NULL;
$x_telList = NULL;
$x_telChk = NULL;
$cbo_x_tel_js = NULL;
$x_fax = NULL;
$ox_fax = NULL;
$z_fax = NULL;
$ar_x_fax = NULL;
$ari_x_fax = NULL;
$x_faxList = NULL;
$x_faxChk = NULL;
$cbo_x_fax_js = NULL;
$x_email = NULL;
$ox_email = NULL;
$z_email = NULL;
$ar_x_email = NULL;
$ari_x_email = NULL;
$x_emailList = NULL;
$x_emailChk = NULL;
$cbo_x_email_js = NULL;
$x_estatus = NULL;
$ox_estatus = NULL;
$z_estatus = NULL;
$ar_x_estatus = NULL;
$ari_x_estatus = NULL;
$x_estatusList = NULL;
$x_estatusChk = NULL;
$cbo_x_estatus_js = NULL;
$x_url = NULL;
$ox_url = NULL;
$z_url = NULL;
$ar_x_url = NULL;
$ari_x_url = NULL;
$x_urlList = NULL;
$x_urlChk = NULL;
$cbo_x_url_js = NULL;
$x_ver_noticias = NULL;
$ox_ver_noticias = NULL;
$z_ver_noticias = NULL;
$ar_x_ver_noticias = NULL;
$ari_x_ver_noticias = NULL;
$x_ver_noticiasList = NULL;
$x_ver_noticiasChk = NULL;
$cbo_x_ver_noticias_js = NULL;
$x_ver_anuncios = NULL;
$ox_ver_anuncios = NULL;
$z_ver_anuncios = NULL;
$ar_x_ver_anuncios = NULL;
$ari_x_ver_anuncios = NULL;
$x_ver_anunciosList = NULL;
$x_ver_anunciosChk = NULL;
$cbo_x_ver_anuncios_js = NULL;
$x_db_imagenes = NULL;
$ox_db_imagenes = NULL;
$z_db_imagenes = NULL;
$ar_x_db_imagenes = NULL;
$ari_x_db_imagenes = NULL;
$x_db_imagenesList = NULL;
$x_db_imagenesChk = NULL;
$cbo_x_db_imagenes_js = NULL;
?>
<?php

// Get key
$x_id_cliente = @$_GET["id_cliente"];
if (($x_id_cliente == "") || (is_null($x_id_cliente))) {
	ob_end_clean();
	header("Location: clienteslist.php");
	exit();
}
if (!is_numeric($x_id_cliente)) {
	ob_end_clean();
	header("Location: clienteslist.php");
	exit();
}

// Get action
$sAction = @$_POST["a_view"];
if (($sAction == "") || ((is_null($sAction)))) {
	$sAction = "I";	// Display record
}

// Open connection to the database
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction)
{
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: clienteslist.php");
			exit();
		}
}
?>
<?php include ("header.php") ?>
<script language="JavaScript" type="text/javascript" src="lib/prototype.js"></script>
<script type="text/javascript">
<!--
EW_LookupFn = "ewlookup.php"; // ewlookup file name
EW_AddOptFn = "ewaddopt.php"; // ewaddopt.php file name

//-->
</script>
<script type="text/javascript" src="ewp.js"></script>
<div align="right">
<table border="0" cellpadding="3" cellspacing="0">
  <tr>
    <td><button type="button" onclick="javascript:window.location='clienteslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_cliente != "") {echo "clientesedit.php?id_cliente=" . urlencode($x_id_cliente); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_cliente != "") {echo "clientesdelete.php?id_cliente=" . urlencode($x_id_cliente); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
<?php } ?>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Clientes</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td width="10%" class="ewTableHeader"><span>Organizacion</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_organizacion; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Nombre</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_nombre; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Dirección 1</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_direccion_1; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Dirección 2</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_direccion_2; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Pais</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_pais; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Estado</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_estado; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Ciudad</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_ciudad; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Teléfono</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_tel; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Fax</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_fax; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Email</span></td>
		<td class="ewTableAltRow"><span>
<?php $sTmp = $x_email; ?><?php if ((!is_null($sTmp)) && $sTmp != "") { ?><a href="mailto:<?php echo $sTmp; ?>"><?php echo $x_email; ?></a><?php } else { ?><?php echo $x_email; ?><?php } ?>
</span></td>
	</tr>
</table>
</form>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
  <tr>
    <td><img src="../images/ico_usuario.gif" width="22" height="22" class="icon" /> Usuarios </td>
    <td align="right">
	<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<button type="button" onclick="userAdd();"><img src="images/add.gif" class="icon" /> Agregar</button>
	<?php } ?>
	</td>
  </tr>
</table>
<div id="listausuario"></div>
<script language="JavaScript" type="text/javascript">

function userList(){
new Ajax.Updater('listausuario', 'clientes_usuarios.php?id_ma=<?= $x_id_cliente ?>');
}

function userAdd(){
new Ajax.Updater('listausuario', 'clientes_usuarios.php?rsac=add&id_ma=<?= $x_id_cliente ?>');
}

function userAdded(){
var params = Form.serialize('formuser');
new Ajax.Request('clientes_usuarios.php?rsac=added', { parameters: params, onComplete:userList });
}

function userEdit(id,id_ma){
new Ajax.Updater('listausuario', 'clientes_usuarios.php?id_ma=<?= $x_id_cliente ?>', { parameters: 'id='+id } );
}

function userEdited(){
var params = Form.serialize('formuser');
new Ajax.Request('clientes_usuarios.php?rsac=edited', { parameters: params, onComplete:userList });
}

function userDelete(id){
new Ajax.Request('clientes_usuarios.php?rsac=deleted', { parameters: 'id='+id , onComplete:userList });
}

userList();

</script>
<?php include ("footer.php") ?>
<?php
phpmkr_db_close($conn);
?>
<?php

//-------------------------------------------------------------------------------
// Function LoadData
// - Variables setup: field variables

function LoadData($conn)
{
	global $x_id_cliente;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_cliente)) return false;
	$x_id_cliente =  (get_magic_quotes_gpc()) ? stripslashes($x_id_cliente) : $x_id_cliente;
	$sFilter = str_replace("@id_cliente", AdjustSql($x_id_cliente), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_cliente"] = $row["id_cliente"];
		$GLOBALS["x_tipo"] = $row["tipo"];
		$GLOBALS["x_organizacion"] = $row["organizacion"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_direccion_1"] = $row["direccion_1"];
		$GLOBALS["x_direccion_2"] = $row["direccion_2"];
		$GLOBALS["x_pais"] = $row["pais"];
		$GLOBALS["x_estado"] = $row["estado"];
		$GLOBALS["x_ciudad"] = $row["ciudad"];
		$GLOBALS["x_tel"] = $row["tel"];
		$GLOBALS["x_fax"] = $row["fax"];
		$GLOBALS["x_email"] = $row["email"];
		$GLOBALS["x_estatus"] = $row["estatus"];
		$GLOBALS["x_url"] = $row["url"];
		$GLOBALS["x_ver_noticias"] = $row["ver_noticias"];
		$GLOBALS["x_ver_anuncios"] = $row["ver_anuncios"];
		$GLOBALS["x_db_imagenes"] = $row["db_imagenes"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
