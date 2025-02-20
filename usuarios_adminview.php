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
<?php include ("usuarios_admininfo.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php include ("ewupload.php") ?>
<?php
if (!IsLoggedIn()) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_usuario_admin = NULL;
$ox_id_usuario_admin = NULL;
$z_id_usuario_admin = NULL;
$ar_x_id_usuario_admin = NULL;
$ari_x_id_usuario_admin = NULL;
$x_id_usuario_adminList = NULL;
$x_id_usuario_adminChk = NULL;
$cbo_x_id_usuario_admin_js = NULL;
$x_usuario = NULL;
$ox_usuario = NULL;
$z_usuario = NULL;
$ar_x_usuario = NULL;
$ari_x_usuario = NULL;
$x_usuarioList = NULL;
$x_usuarioChk = NULL;
$cbo_x_usuario_js = NULL;
$x_clave = NULL;
$ox_clave = NULL;
$z_clave = NULL;
$ar_x_clave = NULL;
$ari_x_clave = NULL;
$x_claveList = NULL;
$x_claveChk = NULL;
$cbo_x_clave_js = NULL;
$x_tipo = NULL;
$ox_tipo = NULL;
$z_tipo = NULL;
$ar_x_tipo = NULL;
$ari_x_tipo = NULL;
$x_tipoList = NULL;
$x_tipoChk = NULL;
$cbo_x_tipo_js = NULL;
?>
<?php

// Get key
$x_id_usuario_admin = @$_GET["id_usuario_admin"];
if (($x_id_usuario_admin == "") || (is_null($x_id_usuario_admin))) {
	ob_end_clean();
	header("Location: usuarios_adminlist.php");
	exit();
}
if (!is_numeric($x_id_usuario_admin)) {
	ob_end_clean();
	header("Location: usuarios_adminlist.php");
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
			header("Location: usuarios_adminlist.php");
			exit();
		}
}
?>
<?php include ("header.php") ?>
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
    <td><button type="button" onclick="javascript:window.location='usuarios_adminlist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_usuario_admin != "") {echo "usuarios_adminedit.php?id_usuario_admin=" . urlencode($x_id_usuario_admin); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_usuario_admin != "") {echo "usuarios_admindelete.php?id_usuario_admin=" . urlencode($x_id_usuario_admin); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Usuarios</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>Usuario</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_usuario; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Contarseña</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_clave; ?>
</span></td>
	</tr>
</table>
</form>
<p>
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
	global $x_id_usuario_admin;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_usuario_admin)) return false;
	$x_id_usuario_admin =  (get_magic_quotes_gpc()) ? stripslashes($x_id_usuario_admin) : $x_id_usuario_admin;
	$sFilter = str_replace("@id_usuario_admin", AdjustSql($x_id_usuario_admin), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_usuario_admin"] = $row["id_usuario_admin"];
		$GLOBALS["x_usuario"] = $row["usuario"];
		$GLOBALS["x_clave"] = $row["clave"];
		$GLOBALS["x_tipo"] = $row["tipo"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
