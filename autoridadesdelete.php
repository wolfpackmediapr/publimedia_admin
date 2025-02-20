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
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("autoridades") : GetAnonymousPriv("autoridades");	
if (($ewCurSec & ewAllowDelete) != ewAllowDelete) {
	ob_end_clean();
	header("Location: autoridadeslist.php");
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
$arRecKey = NULL;

// Load key parameters
$sKey = "";
$bSingleDelete = true;
$x_id_autoridad = @$_GET["id_autoridad"];
if (($x_id_autoridad == "") || (is_null($x_id_autoridad))) {
	$bSingleDelete = false;
} else {
	if ($sKey != "") $sKey .= ",";
	$sKey .= $x_id_autoridad;
	if (!is_numeric($x_id_autoridad)) {
		ob_end_clean();
		header("Location: autoridadeslist.php");
		exit();
	}
}
if (!$bSingleDelete) $sKey = @$_POST["key_d"];
if (!is_array($sKey)) {
 if (strlen($sKey) > 0) $arRecKey = split(",", $sKey);
} else {
 $sKey = implode(",", $sKey);
 $arRecKey = split(",", $sKey);
}
if (count($arRecKey) <= 0) {
	ob_end_clean();
	header("Location: autoridadeslist.php");
	exit();
}
$sKey = implode(",", $arRecKey);
$i = 0;
$sDbWhere = "";
while ($i < count($arRecKey)) {
	$sDbWhere .= "(";

	// Remove spaces
	$sRecKey = trim($arRecKey[$i+0]);
	$sRecKey = (!get_magic_quotes_gpc()) ? addslashes($sRecKey) : $sRecKey ;

	// Build the SQL
	$sDbWhere .= "`id_autoridad`=" . $sRecKey . " AND ";
	if (substr($sDbWhere, -5) == " AND ") { $sDbWhere = substr($sDbWhere, 0, strlen($sDbWhere)-5) . ") OR "; }
	$i += 1;
}
if (substr($sDbWhere, -4) == " OR ") { $sDbWhere = substr($sDbWhere, 0 , strlen($sDbWhere)-4); }

// Get action
$sAction = @$_POST["a_delete"];
if (($sAction == "") || ((is_null($sAction)))) {
	$sAction = "I";	// Display record
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display
		if (LoadRecordCount($sDbWhere,$conn) <= 0) {
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: autoridadeslist.php");
			exit();
		}
		break;
	case "D": // Delete
		if (DeleteData($sDbWhere,$conn)) {
			$_SESSION[ewSessionMessage] = "Borrado Exitoso";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: autoridadeslist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='autoridadeslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Participantes</td>
	</tr>
</table>
<form action="autoridadesdelete.php" method="post">
<input type="hidden" name="a_delete" value="D">
<?php $sKey = (get_magic_quotes_gpc()) ? stripslashes($sKey) : $sKey; ?>
<input type="hidden" name="key_d" value="<?php echo htmlspecialchars($sKey); ?>">
<table class="ewTable">
	<tr class="ewTableHeader">
		<td valign="top"><span>Categoria</span></td>
		<td valign="top"><span>Nombre</span></td>
		<td valign="top"><span>Cargo</span></td>
	</tr>
<?php
$nRecCount = 0;
$i = 0;
while ($i < count($arRecKey)) {
	$nRecCount++;

	// Set row color
	$sItemRowClass = " class=\"ewTableRow\"";

	// Display alternate color for rows
	if ($nRecCount % 2 != 0) {
		$sItemRowClass = " class=\"ewTableAltRow\"";
	}
	$sRecKey = trim($arRecKey[$i+0]);
	$sRecKey = (get_magic_quotes_gpc()) ? stripslashes($sRecKey) : $sRecKey;
	$x_id_autoridad = $sRecKey;
	if (!is_numeric($x_id_autoridad)) {
		ob_end_clean();
		header("Location: autoridadeslist.php");
		exit();
	}
	if (LoadData($conn)) {
?>
	<tr<?php echo $sItemRowClass;?>>
		<td><span>
<?php
if ((!is_null($x_id_autoridad_cat)) && ($x_id_autoridad_cat != "")) {
	$sSqlWrk = "SELECT `categoria` FROM `autoridades_cat`";
	$sTmp = $x_id_autoridad_cat;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_autoridad_cat` = " . $sTmp . "";
	$sSqlWrk .= " ORDER BY `categoria` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
	if ($rswrk && $rowwrk = phpmkr_fetch_array($rswrk)) {
		$sTmp = $rowwrk["categoria"];
	}
	@phpmkr_free_result($rswrk);
} else {
	$sTmp = "";
}
$ox_id_autoridad_cat = $x_id_autoridad_cat; // Backup original value
$x_id_autoridad_cat = $sTmp;
?>
<?php echo $x_id_autoridad_cat; ?>
<?php $x_id_autoridad_cat = $ox_id_autoridad_cat; // Restore original value ?>
</span></td>
		<td><span>
<?php echo $x_nombre; ?>
</span></td>
		<td><span>
<?php echo $x_cargo; ?>
</span></td>
	</tr>
<?php
	}
	$i += 1;
}
?>
</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="Action" id="Action" value="CONFIRMAR BORRADO"><img src="images/delete.gif" border="0" class="icon" />Borrar</button></td>
      </tr>
    </table></td>
  </tr>
</table>
</form>
<?php include ("footer.php") ?>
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
// Function LoadRecordCount
// - Load Record Count based on input sql criteria sqlKey

function LoadRecordCount($sqlKey, $conn)
{
	global $x_id_autoridad;
	$sFilter = $sqlKey;
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");	
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	return phpmkr_num_rows($rs);
	phpmkr_free_result($rs);
}

//-------------------------------------------------------------------------------
// Function DeleteData
// - Delete Records based on input sql criteria sqlKey

function DeleteData($sqlKey, $conn)
{
	global $x_id_autoridad;
	$sFilter = $sqlKey;

	// Backup the record before delete
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	while ($temp = phpmkr_fetch_array($query)) {
		$oldrs[] = $temp;
	}

	// Delete
	$sSql = "DELETE FROM `autoridades`";
	$sWhere = "";
	if ($sFilter != "") {
		if ($sWhere != "") $sWhere .= " AND ";
		$sWhere .= $sFilter;
	}
	if ($sWhere != "") {
		$sSql .= " WHERE " . $sWhere;
	}

	// Deleting event
	if (Recordset_Deleting($oldrs)) {
		phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		$result = (phpmkr_affected_rows($conn) > 0);

		// Deleted event
		if ($result) Recordset_Deleted($oldrs);
	} else {
		$result = false;
	}
	return $result;
}

// Deleting event
function Recordset_Deleting($oldrs)
{

	// Enter your customized codes here
	return true;
}

// Deleted event
function Recordset_Deleted($oldrs)
{
	$table = "autoridades";
}
?>
