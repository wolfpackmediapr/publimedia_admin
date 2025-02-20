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
<?php include ("institucionesinfo.php") ?>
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
$x_id_institucion = NULL;
$ox_id_institucion = NULL;
$z_id_institucion = NULL;
$ar_x_id_institucion = NULL;
$ari_x_id_institucion = NULL;
$x_id_institucionList = NULL;
$x_id_institucionChk = NULL;
$cbo_x_id_institucion_js = NULL;
$x_id_institucion_cat = NULL;
$ox_id_institucion_cat = NULL;
$z_id_institucion_cat = NULL;
$ar_x_id_institucion_cat = NULL;
$ari_x_id_institucion_cat = NULL;
$x_id_institucion_catList = NULL;
$x_id_institucion_catChk = NULL;
$cbo_x_id_institucion_cat_js = NULL;
$x_institucion = NULL;
$ox_institucion = NULL;
$z_institucion = NULL;
$ar_x_institucion = NULL;
$ari_x_institucion = NULL;
$x_institucionList = NULL;
$x_institucionChk = NULL;
$cbo_x_institucion_js = NULL;
$x_nom_corto = NULL;
$ox_nom_corto = NULL;
$z_nom_corto = NULL;
$ar_x_nom_corto = NULL;
$ari_x_nom_corto = NULL;
$x_nom_cortoList = NULL;
$x_nom_cortoChk = NULL;
$cbo_x_nom_corto_js = NULL;
?>
<?php

// Load key from QueryString
$x_id_institucion = @$_GET["id_institucion"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_institucion = @$_POST["x_id_institucion"];
	$x_id_institucion_cat = @$_POST["x_id_institucion_cat"];
	$x_institucion = @$_POST["x_institucion"];
	$x_nom_corto = @$_POST["x_nom_corto"];
}
if (($x_id_institucion == "") || (is_null($x_id_institucion))) {
	ob_end_clean();
	header("Location: institucioneslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: institucioneslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: institucioneslist.php");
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
if (EW_this.x_id_institucion_cat && !EW_checkinteger(EW_this.x_id_institucion_cat.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_institucion_cat, "TEXT", "Entero Incorrecto - id institucion cat"))
		return false; 
}
if (EW_this.x_institucion && !EW_hasValue(EW_this.x_institucion, "TEXT")) {
	if (!EW_onError(EW_this, EW_this.x_institucion, "TEXT", "Por favor ingrese los campos requeridos - institucion"))
		return false;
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
<button type="button" onclick="javascript:window.location='institucioneslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Instituciones</td>
	</tr>
</table>
<form name="finstitucionesedit" id="finstitucionesedit" action="institucionesedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
			<td class="ewTableHeader"><span>id institucion</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_institucion">
<?php echo $x_id_institucion; ?><input type="hidden" id="x_id_institucion" name="x_id_institucion" value="<?php echo @$x_id_institucion; ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>id institucion cat</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_institucion_cat">
<input type="text" name="x_id_institucion_cat" id="x_id_institucion_cat" size="30" value="<?php echo htmlspecialchars(@$x_id_institucion_cat) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>institucion<span class='ewmsg'>&nbsp;*</span></span></td>
			<td class="ewTableAltRow"><span id="cb_x_institucion">
<input type="text" name="x_institucion" id="x_institucion" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_institucion) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>nom corto</span></td>
			<td class="ewTableAltRow"><span id="cb_x_nom_corto">
<input type="text" name="x_nom_corto" id="x_nom_corto" size="30" maxlength="10" value="<?php echo htmlspecialchars(@$x_nom_corto) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='institucioneslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_institucion;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_institucion)) return false;
	$x_id_institucion =  (get_magic_quotes_gpc()) ? stripslashes($x_id_institucion) : $x_id_institucion;
	$sFilter = str_replace("@id_institucion", AdjustSql($x_id_institucion), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_institucion"] = $row["id_institucion"];
		$GLOBALS["x_id_institucion_cat"] = $row["id_institucion_cat"];
		$GLOBALS["x_institucion"] = $row["institucion"];
		$GLOBALS["x_nom_corto"] = $row["nom_corto"];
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
	global $x_id_institucion;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_institucion)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_institucion) : $x_id_institucion;
	$sFilter = str_replace("@id_institucion", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_institucion = @$_POST["x_id_institucion"];
		$x_id_institucion_cat = @$_POST["x_id_institucion_cat"];
		$x_institucion = @$_POST["x_institucion"];
		$x_nom_corto = @$_POST["x_nom_corto"];
		$theValue = ($GLOBALS["x_id_institucion_cat"] != "") ? intval($GLOBALS["x_id_institucion_cat"]) : "NULL";
		$fieldList["`id_institucion_cat`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_institucion"]) : $GLOBALS["x_institucion"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`institucion`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nom_corto"]) : $GLOBALS["x_nom_corto"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`nom_corto`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `instituciones` SET ";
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
	$table = "instituciones";
}
?>
