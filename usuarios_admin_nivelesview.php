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
<?php include ("usuarios_admin_nivelesinfo.php") ?>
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
$ewCurSec = CurrentUserLevelPriv("usuarios_admin_niveles");
if (($ewCurSec & ewAllowAdmin) != ewAllowAdmin) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_usuario_admin_nivel = NULL;
$ox_id_usuario_admin_nivel = NULL;
$z_id_usuario_admin_nivel = NULL;
$ar_x_id_usuario_admin_nivel = NULL;
$ari_x_id_usuario_admin_nivel = NULL;
$x_id_usuario_admin_nivelList = NULL;
$x_id_usuario_admin_nivelChk = NULL;
$cbo_x_id_usuario_admin_nivel_js = NULL;
$x_nivel = NULL;
$ox_nivel = NULL;
$z_nivel = NULL;
$ar_x_nivel = NULL;
$ari_x_nivel = NULL;
$x_nivelList = NULL;
$x_nivelChk = NULL;
$cbo_x_nivel_js = NULL;
?>
<?php

// Get key
$x_id_usuario_admin_nivel = @$_GET["id_usuario_admin_nivel"];
if (($x_id_usuario_admin_nivel == "") || (is_null($x_id_usuario_admin_nivel))) {
	ob_end_clean();
	header("Location: usuarios_admin_niveleslist.php");
	exit();
}
if (!is_numeric($x_id_usuario_admin_nivel)) {
	ob_end_clean();
	header("Location: usuarios_admin_niveleslist.php");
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
			header("Location: usuarios_admin_niveleslist.php");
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
    <td><button type="button" onclick="javascript:window.location='usuarios_admin_niveleslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_usuario_admin_nivel != "") {echo "usuarios_admin_nivelesedit.php?id_usuario_admin_nivel=" . urlencode($x_id_usuario_admin_nivel); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_usuario_admin_nivel != "") {echo "usuarios_admin_nivelesdelete.php?id_usuario_admin_nivel=" . urlencode($x_id_usuario_admin_nivel); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
<?php } ?>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>usuarios admin niveles</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>ID Nivel de usuario</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_usuario_admin_nivel; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Nivel</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_nivel; ?>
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
	global $x_id_usuario_admin_nivel;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_usuario_admin_nivel)) return false;
	$x_id_usuario_admin_nivel =  (get_magic_quotes_gpc()) ? stripslashes($x_id_usuario_admin_nivel) : $x_id_usuario_admin_nivel;
	$sFilter = str_replace("@id_usuario_admin_nivel", AdjustSql($x_id_usuario_admin_nivel), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_usuario_admin_nivel"] = $row["id_usuario_admin_nivel"];
		$GLOBALS["x_nivel"] = $row["nivel"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
