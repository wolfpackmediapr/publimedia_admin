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
<?php include ("autoridadesinfo.php") ?>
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
$x_id_autoridad = NULL;
$ox_id_autoridad = NULL;
$z_id_autoridad = NULL;
$ar_x_id_autoridad = NULL;
$ari_x_id_autoridad = NULL;
$x_id_autoridadList = NULL;
$x_id_autoridadChk = NULL;
$cbo_x_id_autoridad_js = NULL;
$x_id_autoridad_cat = NULL;
$ox_id_autoridad_cat = NULL;
$z_id_autoridad_cat = NULL;
$ar_x_id_autoridad_cat = NULL;
$ari_x_id_autoridad_cat = NULL;
$x_id_autoridad_catList = NULL;
$x_id_autoridad_catChk = NULL;
$cbo_x_id_autoridad_cat_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_cargo = NULL;
$ox_cargo = NULL;
$z_cargo = NULL;
$ar_x_cargo = NULL;
$ari_x_cargo = NULL;
$x_cargoList = NULL;
$x_cargoChk = NULL;
$cbo_x_cargo_js = NULL;
?>
<?php

// Load key from QueryString
$x_id_autoridad = @$_GET["id_autoridad"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_autoridad = @$_POST["x_id_autoridad"];
	$x_id_autoridad_cat = @$_POST["x_id_autoridad_cat"];
	$x_nombre = @$_POST["x_nombre"];
	$x_cargo = @$_POST["x_cargo"];
}
if (($x_id_autoridad == "") || (is_null($x_id_autoridad))) {
	ob_end_clean();
	header("Location: autoridadeslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: autoridadeslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: autoridadeslist.php");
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
if (EW_this.x_id_autoridad_cat && !EW_checkinteger(EW_this.x_id_autoridad_cat.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_autoridad_cat, "TEXT", "Entero Incorrecto - id autoridad cat"))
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
<button type="button" onclick="javascript:window.location='autoridadeslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Participantes</td>
	</tr>
</table>
<form name="fautoridadesedit" id="fautoridadesedit" action="autoridadesedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
			<td class="ewTableHeader"><span>id autoridad</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_autoridad">
<?php echo $x_id_autoridad; ?><input type="hidden" id="x_id_autoridad" name="x_id_autoridad" value="<?php echo @$x_id_autoridad; ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>id autoridad cat</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_autoridad_cat">
<input type="text" name="x_id_autoridad_cat" id="x_id_autoridad_cat" size="30" value="<?php echo htmlspecialchars(@$x_id_autoridad_cat) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>nombre</span></td>
			<td class="ewTableAltRow"><span id="cb_x_nombre">
<input type="text" name="x_nombre" id="x_nombre" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_nombre) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>cargo</span></td>
			<td class="ewTableAltRow"><span id="cb_x_cargo">
<input type="text" name="x_cargo" id="x_cargo" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_cargo) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='autoridadeslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_autoridad;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_autoridad)) return false;
	$x_id_autoridad =  (get_magic_quotes_gpc()) ? stripslashes($x_id_autoridad) : $x_id_autoridad;
	$sFilter = str_replace("@id_autoridad", AdjustSql($x_id_autoridad), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_autoridad"] = $row["id_autoridad"];
		$GLOBALS["x_id_autoridad_cat"] = $row["id_autoridad_cat"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_cargo"] = $row["cargo"];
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
	global $x_id_autoridad;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_autoridad)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_autoridad) : $x_id_autoridad;
	$sFilter = str_replace("@id_autoridad", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_autoridad = @$_POST["x_id_autoridad"];
		$x_id_autoridad_cat = @$_POST["x_id_autoridad_cat"];
		$x_nombre = @$_POST["x_nombre"];
		$x_cargo = @$_POST["x_cargo"];
		$theValue = ($GLOBALS["x_id_autoridad_cat"] != "") ? intval($GLOBALS["x_id_autoridad_cat"]) : "NULL";
		$fieldList["`id_autoridad_cat`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nombre"]) : $GLOBALS["x_nombre"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`nombre`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_cargo"]) : $GLOBALS["x_cargo"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`cargo`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `autoridades` SET ";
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
	$table = "autoridades";
}
?>
