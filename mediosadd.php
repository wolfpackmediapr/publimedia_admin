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
<?php include ("mediosinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("medios") : GetAnonymousPriv("medios");	
if (($ewCurSec & ewAllowAdd) != ewAllowAdd) {
	ob_end_clean();
	header("Location: medioslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_medio = NULL;
$ox_medio = NULL;
$z_medio = NULL;
$ar_x_medio = NULL;
$ari_x_medio = NULL;
$x_medioList = NULL;
$x_medioChk = NULL;
$cbo_x_medio_js = NULL;
$x_nom_carpeta = NULL;
$ox_nom_carpeta = NULL;
$z_nom_carpeta = NULL;
$ar_x_nom_carpeta = NULL;
$ari_x_nom_carpeta = NULL;
$x_nom_carpetaList = NULL;
$x_nom_carpetaChk = NULL;
$cbo_x_nom_carpeta_js = NULL;
$x_orden = NULL;
$ox_orden = NULL;
$z_orden = NULL;
$ar_x_orden = NULL;
$ari_x_orden = NULL;
$x_ordenList = NULL;
$x_ordenChk = NULL;
$cbo_x_orden_js = NULL;
$x_frecuencia = NULL;
$ox_frecuencia = NULL;
$z_frecuencia = NULL;
$ar_x_frecuencia = NULL;
$ari_x_frecuencia = NULL;
$x_frecuenciaList = NULL;
$x_frecuenciaChk = NULL;
$cbo_x_frecuencia_js = NULL;
?>
<?php

// Load key from QueryString
$bCopy = true;
$x_id_medio = @$_GET["id_medio"];
if (($x_id_medio == "") || (is_null($x_id_medio))) $bCopy = false;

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
	$x_id_medio = @$_POST["x_id_medio"];
	$x_nombre = @$_POST["x_nombre"];
	$x_medio = @$_POST["x_medio"];
	$x_nom_carpeta = @$_POST["x_nom_carpeta"];
	$x_orden = @$_POST["x_orden"];
	$x_frecuencia = @$_POST["x_frecuencia"];
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "C": // Copy record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: medioslist.php");
			exit();
		}
		break;
	case "A": // Add
		if (AddData($conn)) { // Add new record
			$_SESSION[ewSessionMessage] = "Registro agregado satisfactoriamente";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: medioslist.php");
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
<button type="button" onclick="javascript:window.location='medioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Medios</td>
	</tr>
</table>
<form name="fmediosadd" id="fmediosadd" action="mediosadd.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
		<td class="ewTableHeader"><span>Nombre</span></td>
		<td class="ewTableAltRow"><span id="cb_x_nombre">
<input type="text" name="x_nombre" id="x_nombre" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_nombre) ?>">
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Tipo</span></td>
		<td class="ewTableAltRow"><span id="cb_x_medio">
<?php
$x_medioList = "<select id='x_medio' name='x_medio'>";
$x_medioList .= "<option value=''>Por favor Seleccione</option>";
	$x_medioList .= "<option value=\"1\"";
	if (@$x_medio == "1") {
		$x_medioList .= " selected";
	}
	$x_medioList .= ">" . "Prensa" . "</option>";
	$x_medioList .= "<option value=\"2\"";
	if (@$x_medio == "2") {
		$x_medioList .= " selected";
	}
	$x_medioList .= ">" . "Radio" . "</option>";
	$x_medioList .= "<option value=\"3\"";
	if (@$x_medio == "3") {
		$x_medioList .= " selected";
	}
	$x_medioList .= ">" . "TV" . "</option>";
$x_medioList .= "</select>";
echo $x_medioList;
?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Nombre carpeta</span></td>
		<td class="ewTableAltRow"><span id="cb_x_nom_carpeta">
<input type="text" name="x_nom_carpeta" id="x_nom_carpeta" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_nom_carpeta) ?>">
</span></td>
	</tr>
</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="Agregar" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='medioslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_medio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_medio)) return false;
	$x_id_medio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_medio) : $x_id_medio;
	$sFilter = str_replace("@id_medio", AdjustSql($x_id_medio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_medio"] = $row["medio"];
		$GLOBALS["x_nom_carpeta"] = $row["nom_carpeta"];
		$GLOBALS["x_orden"] = $row["orden"];
		$GLOBALS["x_frecuencia"] = $row["frecuencia"];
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
	global $x_id_medio;
	$sFilter = ewSqlKeyWhere;

	// Check for duplicate key
	$bCheckKey = true;
	if ((@$x_id_medio == "") || (is_null(@$x_id_medio))) {
		$bCheckKey = false;
	} else {
		$sFilter = str_replace("@id_medio", AdjustSql($x_id_medio), $sFilter); // Replace key value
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

	// Field nombre
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nombre"]) : $GLOBALS["x_nombre"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`nombre`"] = $theValue;

	// Field medio
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_medio"]) : $GLOBALS["x_medio"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`medio`"] = $theValue;

	// Field nom_carpeta
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nom_carpeta"]) : $GLOBALS["x_nom_carpeta"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`nom_carpeta`"] = $theValue;

	// Inserting event
	if (Recordset_Inserting($fieldList)) {

		// Insert
		$sSql = "INSERT INTO `medios` (";
		$sSql .= implode(",", array_keys($fieldList));
		$sSql .= ") VALUES (";
		$sSql .= implode(",", array_values($fieldList));
		$sSql .= ")";	
		phpmkr_query($sSql, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		$fieldList["`id_medio`"] = phpmkr_insert_id($conn);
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
	$table = "medios";
}
?>
