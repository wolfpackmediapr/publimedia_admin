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

// Load key from QueryString
$x_id_usuario_admin = @$_GET["id_usuario_admin"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_usuario_admin = @$_POST["x_id_usuario_admin"];
	$x_usuario = @$_POST["x_usuario"];
	$x_clave = @$_POST["x_clave"];
	$x_tipo = @$_POST["x_tipo"];
}
if (($x_id_usuario_admin == "") || (is_null($x_id_usuario_admin))) {
	ob_end_clean();
	header("Location: usuarios_adminlist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: usuarios_adminlist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: usuarios_adminlist.php");
			exit();
		}
		break;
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
<script type="text/javascript">
<!--
EW_dateSep = "/"; // set date separator
EW_UploadAllowedFileExt = "gif,jpg,jpeg,bmp,png,doc,xls,pdf,zip"; // allowed upload file extension

//-->
</script>
<script type="text/javascript">
<!--
function EW_checkMyForm(EW_this) {
return true;
}

//-->
</script>
<script type="text/javascript">
<!--
	var EW_DHTMLEditors = [];

//-->
</script>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='usuarios_adminlist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Usuarios</td>
	</tr>
</table>
<form name="fusuarios_adminedit" id="fusuarios_adminedit" action="usuarios_adminedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
	<input type="hidden" name="a_edit" value="U">
<?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
	<p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage]; ?></span></p>
<?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
	<table class="ewTable">
		<tr>
			<td class="ewTableHeader"><span>id usuario admin</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_usuario_admin">
<?php echo $x_id_usuario_admin; ?><input type="hidden" id="x_id_usuario_admin" name="x_id_usuario_admin" value="<?php echo @$x_id_usuario_admin; ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Usuario</span></td>
			<td class="ewTableAltRow"><span id="cb_x_usuario">
<input type="text" name="x_usuario" id="x_usuario" size="30" maxlength="30" value="<?php echo htmlspecialchars(@$x_usuario) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Contarseña</span></td>
			<td class="ewTableAltRow"><span id="cb_x_clave">
<input type="text" name="x_clave" id="x_clave" size="30" maxlength="30" value="<?php echo htmlspecialchars(@$x_clave) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='usuarios_adminlist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
      </tr>
    </table></td>
  </tr>
</table>
</form>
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
<?php

//-------------------------------------------------------------------------------
// Function EditData
// - Variables used: field variables

function EditData($conn)
{
	global $x_id_usuario_admin;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_usuario_admin)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_usuario_admin) : $x_id_usuario_admin;
	$sFilter = str_replace("@id_usuario_admin", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_usuario_admin = @$_POST["x_id_usuario_admin"];
		$x_usuario = @$_POST["x_usuario"];
		$x_clave = @$_POST["x_clave"];
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_usuario"]) : $GLOBALS["x_usuario"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`usuario`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_clave"]) : $GLOBALS["x_clave"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`clave`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `usuarios_admin` SET ";
			foreach ($fieldList as $key=>$temp) {
				$sSql .= "$key = $temp, ";
			}
			if (substr($sSql, -2) == ", ") {
				$sSql = substr($sSql, 0, strlen($sSql)-2);
			}
			$sSql .= " WHERE " . $sFilter;
			phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
			$result = (phpmkr_affected_rows($conn) >= 0);

			// Updated event
			if ($result) Recordset_Updated($fieldList, $oldrs);
		} else {
			$result = false; // Update Failed
		}
	}
	return $result;
}

// Updating Event
function Recordset_Updating(&$newrs, $oldrs)
{

	// Enter your customized codes here
	return true;
}

// Updated event
function Recordset_Updated($newrs, $oldrs)
{
	$table = "usuarios_admin";
}
?>
