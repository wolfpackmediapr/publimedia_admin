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
<?php include ("generosinfo.php") ?>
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
$x_id_genero = NULL;
$ox_id_genero = NULL;
$z_id_genero = NULL;
$ar_x_id_genero = NULL;
$ari_x_id_genero = NULL;
$x_id_generoList = NULL;
$x_id_generoChk = NULL;
$cbo_x_id_genero_js = NULL;
$x_genero = NULL;
$ox_genero = NULL;
$z_genero = NULL;
$ar_x_genero = NULL;
$ari_x_genero = NULL;
$x_generoList = NULL;
$x_generoChk = NULL;
$cbo_x_genero_js = NULL;
$x_genero_en = NULL;
$ox_genero_en = NULL;
$z_genero_en = NULL;
$ar_x_genero_en = NULL;
$ari_x_genero_en = NULL;
$x_genero_enList = NULL;
$x_genero_enChk = NULL;
$cbo_x_genero_en_js = NULL;
?>
<?php

// Load key from QueryString
$x_id_genero = @$_GET["id_genero"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_genero = @$_POST["x_id_genero"];
	$x_genero = @$_POST["x_genero"];
	$x_genero_en = @$_POST["x_genero_en"];
}
if (($x_id_genero == "") || (is_null($x_id_genero))) {
	ob_end_clean();
	header("Location: generoslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: generoslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: generoslist.php");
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
<button type="button" onclick="javascript:window.location='generoslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Generos</td>
	</tr>
</table>
<form name="fgenerosedit" id="fgenerosedit" action="generosedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
			<td class="ewTableHeader"><span>id genero</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_genero">
<?php echo $x_id_genero; ?><input type="hidden" id="x_id_genero" name="x_id_genero" value="<?php echo @$x_id_genero; ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>genero</span></td>
			<td class="ewTableAltRow"><span id="cb_x_genero">
<input type="text" name="x_genero" id="x_genero" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_genero) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>genero en</span></td>
			<td class="ewTableAltRow"><span id="cb_x_genero_en">
<input type="text" name="x_genero_en" id="x_genero_en" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_genero_en) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='generoslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_genero;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_genero)) return false;
	$x_id_genero =  (get_magic_quotes_gpc()) ? stripslashes($x_id_genero) : $x_id_genero;
	$sFilter = str_replace("@id_genero", AdjustSql($x_id_genero), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_genero"] = $row["id_genero"];
		$GLOBALS["x_genero"] = $row["genero"];
		$GLOBALS["x_genero_en"] = $row["genero_en"];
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
	global $x_id_genero;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_genero)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_genero) : $x_id_genero;
	$sFilter = str_replace("@id_genero", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_genero = @$_POST["x_id_genero"];
		$x_genero = @$_POST["x_genero"];
		$x_genero_en = @$_POST["x_genero_en"];
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_genero"]) : $GLOBALS["x_genero"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`genero`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_genero_en"]) : $GLOBALS["x_genero_en"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`genero_en`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `generos` SET ";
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
	$table = "generos";
}
?>
