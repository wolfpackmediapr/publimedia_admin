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
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("usuarios_admin") : GetAnonymousPriv("usuarios_admin");	
if (($ewCurSec & ewAllowAdd) != ewAllowAdd) {
	ob_end_clean();
	header("Location: usuarios_adminlist.php");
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
$x_id_usuario_admin_nivel = NULL;
$ox_id_usuario_admin_nivel = NULL;
$z_id_usuario_admin_nivel = NULL;
$ar_x_id_usuario_admin_nivel = NULL;
$ari_x_id_usuario_admin_nivel = NULL;
$x_id_usuario_admin_nivelList = NULL;
$x_id_usuario_admin_nivelChk = NULL;
$cbo_x_id_usuario_admin_nivel_js = NULL;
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
$x_email = NULL;
$ox_email = NULL;
$z_email = NULL;
$ar_x_email = NULL;
$ari_x_email = NULL;
$x_emailList = NULL;
$x_emailChk = NULL;
$cbo_x_email_js = NULL;
?>
<?php

// Load key from QueryString
$bCopy = true;
$x_id_usuario_admin = @$_GET["id_usuario_admin"];
if (($x_id_usuario_admin == "") || (is_null($x_id_usuario_admin))) $bCopy = false;

// Get action
$sAction = @$_POST["a_add"];
if (($sAction == "") || ((is_null($sAction)))) {
	if ($bCopy) {
		$sAction = "C"; // Copy record
	} else {
		$sAction = "I"; // Display blank record
	}
} else {

	// Get fields from form
	$x_id_usuario_admin = @$_POST["x_id_usuario_admin"];
	$x_id_usuario_admin_nivel = @$_POST["x_id_usuario_admin_nivel"];
	$x_usuario = @$_POST["x_usuario"];
	$x_clave = @$_POST["x_clave"];
	$x_email = @$_POST["x_email"];
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "C": // Copy record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: usuarios_adminlist.php");
			exit();
		}
		break;
	case "A": // Add
		if (AddData($conn)) { // Add new record
			$_SESSION[ewSessionMessage] = "Registro agregado satisfactoriamente";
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
<form name="fusuarios_adminadd" id="fusuarios_adminadd" action="usuarios_adminadd.php" method="post" onSubmit="return EW_checkMyForm(this);">
<input type="hidden" name="a_add" value="A">
<?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
<p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage] ?></span></p>
<?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>Nivel de usuario</span></td>
		<td class="ewTableAltRow"><span id="cb_x_id_usuario_admin_nivel">
<?php if (($ewCurSec & ewAllowAdmin) == ewAllowAdmin) { // System admin ?>
<?php
$x_id_usuario_admin_nivelList = "<select id='x_id_usuario_admin_nivel' name='x_id_usuario_admin_nivel'>";
$x_id_usuario_admin_nivelList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_usuario_admin_nivel`, `nivel` FROM `usuarios_admin_niveles`";
$sSqlWrk .= " ORDER BY `nivel` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_usuario_admin_nivelList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_usuario_admin_nivel"] == @$x_id_usuario_admin_nivel) {
			$x_id_usuario_admin_nivelList .= " selected";
		}
		$x_id_usuario_admin_nivelList .= ">" . $datawrk["nivel"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_usuario_admin_nivelList .= "</select>";
echo $x_id_usuario_admin_nivelList;
?>
<?php } else { ?>
********
<?php } ?>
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
	<tr>
		<td class="ewTableHeader"><span>Email</span></td>
		<td class="ewTableAltRow"><span id="cb_x_email">
<input type="text" name="x_email" id="x_email" size="30" maxlength="80" value="<?php echo htmlspecialchars(@$x_email) ?>">
</span></td>
	</tr>
</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="Agregar" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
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
		$GLOBALS["x_id_usuario_admin_nivel"] = $row["id_usuario_admin_nivel"];
		$GLOBALS["x_usuario"] = $row["usuario"];
		$GLOBALS["x_clave"] = $row["clave"];
		$GLOBALS["x_email"] = $row["email"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function AddData
// - Add Data
// - Variables used: field variables

function AddData($conn)
{
	global $x_id_usuario_admin;
	$sFilter = ewSqlKeyWhere;

	// Check for duplicate key
	$bCheckKey = true;
	if ((@$x_id_usuario_admin == "") || (is_null(@$x_id_usuario_admin))) {
		$bCheckKey = false;
	} else {
		$sFilter = str_replace("@id_usuario_admin", AdjustSql($x_id_usuario_admin), $sFilter); // Replace key value
	}
	if ($bCheckKey) {
		$sSqlChk = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "");
		$rsChk = phpmkr_query($sSqlChk, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSqlChk);
		if (phpmkr_num_rows($rsChk) > 0) {
			$_SESSION[ewSessionMessage] = "Valor Duplicado para la Clave Primaria";
			phpmkr_free_result($rsChk);
			return false;
		}
		phpmkr_free_result($rsChk);
	}

	// Field id_usuario_admin_nivel
	global $ewCurSec;
if (($ewCurSec & ewAllowAdmin) == ewAllowAdmin) { // System admin
	$theValue = ($GLOBALS["x_id_usuario_admin_nivel"] != "") ? intval($GLOBALS["x_id_usuario_admin_nivel"]) : "NULL";
	$fieldList["`id_usuario_admin_nivel`"] = $theValue;
	}

	// Field usuario
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_usuario"]) : $GLOBALS["x_usuario"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`usuario`"] = $theValue;

	// Field clave
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_clave"]) : $GLOBALS["x_clave"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`clave`"] = $theValue;

	// Field email
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_email"]) : $GLOBALS["x_email"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`email`"] = $theValue;

	// Inserting event
	if (Recordset_Inserting($fieldList)) {

		// Insert
		$sSql = "INSERT INTO `usuarios_admin` (";
		$sSql .= implode(",", array_keys($fieldList));
		$sSql .= ") VALUES (";
		$sSql .= implode(",", array_values($fieldList));
		$sSql .= ")";	
		phpmkr_query($sSql, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		$fieldList["`id_usuario_admin`"] = phpmkr_insert_id($conn);
		$result = (phpmkr_affected_rows($conn) > 0);

		// Inserted event
		if ($result) Recordset_Inserted($fieldList);
	} else {
		$result = false;
	}
	return $result;
}

// Inserting event
function Recordset_Inserting(&$newrs)
{

	// Enter your customized codes here
	return true;
}

// Inserted event
function Recordset_Inserted($newrs)
{
	$table = "usuarios_admin";
}
?>
