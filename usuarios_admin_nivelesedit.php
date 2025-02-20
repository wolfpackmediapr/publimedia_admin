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

// Load key from QueryString
$x_id_usuario_admin_nivel = @$_GET["id_usuario_admin_nivel"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_usuario_admin_nivel = @$_POST["x_id_usuario_admin_nivel"];
	$x_nivel = @$_POST["x_nivel"];
}
if (($x_id_usuario_admin_nivel == "") || (is_null($x_id_usuario_admin_nivel))) {
	ob_end_clean();
	header("Location: usuarios_admin_niveleslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: usuarios_admin_niveleslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: usuarios_admin_niveleslist.php");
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
if (EW_this.x_id_usuario_admin_nivel && !EW_hasValue(EW_this.x_id_usuario_admin_nivel, "TEXT")) {
	if (!EW_onError(EW_this, EW_this.x_id_usuario_admin_nivel, "TEXT", "Por favor ingrese los campos requeridos - ID Nivel de usuario"))
		return false;
}
if (EW_this.x_id_usuario_admin_nivel && !EW_checkinteger(EW_this.x_id_usuario_admin_nivel.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_usuario_admin_nivel, "TEXT", "Entero Incorrecto - ID Nivel de usuario"))
		return false; 
}
if (EW_this.x_nivel && !EW_hasValue(EW_this.x_nivel, "TEXT")) {
	if (!EW_onError(EW_this, EW_this.x_nivel, "TEXT", "Por favor ingrese los campos requeridos - Nivel"))
		return false;
}
EW_this.x_id_usuario_admin_nivel.value = EW_this.x_id_usuario_admin_nivel.value.replace(/^\s+|\s+$/, '');
if (EW_this.x_id_usuario_admin_nivel && !EW_checkinteger(EW_this.x_id_usuario_admin_nivel.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_usuario_admin_nivel, "TEXT", "El Nivel de Usuario debe ser un Entero"))
		return false;
}
var level = parseInt(EW_this.x_id_usuario_admin_nivel.value);
if (level == 0) { 
	if (EW_this.x_nivel.value.toLowerCase() != "anonymous") {
		if (!EW_onError(EW_this, EW_this.x_nivel, "TEXT", "El nombre de usuario para el usuario nivel 0 debe ser 'Anonymous'"))
			return false;
	}
} else if (level == -1) { 
	if (EW_this.x_nivel.value.toLowerCase() != "administrator") {
		if (!EW_onError(EW_this, EW_this.x_nivel, "TEXT", "El nombre de usuario para el usuario nivel -1 debe ser 'Admninistrator'"))
			return false;
	}
} else if (level < -1) {
	if (!EW_onError(EW_this, EW_this.x_id_usuario_admin_nivel, "TEXT", "El valor para un nivel de Usuario debe ser más grande que 0"))
		return false;
} else if (level > 0) {
	EW_this.x_nivel.value = EW_this.x_nivel.value.replace(/^\s+|\s+$/, '');
	if (EW_this.x_nivel.value.toLowerCase() == "administrator" || EW_this.x_nivel.value.toLowerCase() == "anonymous") {
		if (!EW_onError(EW_this, EW_this.x_nivel, "TEXT", "El Nivel de usuario no puede llamarse 'Administrator' o 'Anonymous'"))
			return false;
	}
}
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
<button type="button" onclick="javascript:window.location='usuarios_admin_niveleslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>usuarios admin niveles</td>
	</tr>
</table>
<form name="fusuarios_admin_nivelesedit" id="fusuarios_admin_nivelesedit" action="usuarios_admin_nivelesedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
			<td class="ewTableHeader"><span>ID Nivel de usuario<span class='ewmsg'>&nbsp;*</span></span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_usuario_admin_nivel">
<?php echo $x_id_usuario_admin_nivel; ?><input type="hidden" id="x_id_usuario_admin_nivel" name="x_id_usuario_admin_nivel" value="<?php echo @$x_id_usuario_admin_nivel; ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Nivel<span class='ewmsg'>&nbsp;*</span></span></td>
			<td class="ewTableAltRow"><span id="cb_x_nivel">
<input type="text" name="x_nivel" id="x_nivel" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_nivel) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='usuarios_admin_niveleslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
<?php

//-------------------------------------------------------------------------------
// Function EditData
// - Variables used: field variables

function EditData($conn)
{
	global $x_id_usuario_admin_nivel;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_usuario_admin_nivel)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_usuario_admin_nivel) : $x_id_usuario_admin_nivel;
	$sFilter = str_replace("@id_usuario_admin_nivel", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_usuario_admin_nivel = @$_POST["x_id_usuario_admin_nivel"];
		$x_nivel = @$_POST["x_nivel"];
		$theValue = ($GLOBALS["x_id_usuario_admin_nivel"] != "") ? intval($GLOBALS["x_id_usuario_admin_nivel"]) : "NULL";
		$fieldList["`id_usuario_admin_nivel`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nivel"]) : $GLOBALS["x_nivel"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`nivel`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `usuarios_admin_niveles` SET ";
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
	$table = "usuarios_admin_niveles";
}
?>
