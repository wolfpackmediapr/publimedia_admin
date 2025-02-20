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
<?php include ("tarifas_detinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("tarifas_det") : GetAnonymousPriv("tarifas_det");	
if (($ewCurSec & ewAllowDelete) != ewAllowDelete) {
	ob_end_clean();
	header("Location: tarifas_detlist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_tarifa_det = NULL;
$ox_id_tarifa_det = NULL;
$z_id_tarifa_det = NULL;
$ar_x_id_tarifa_det = NULL;
$ari_x_id_tarifa_det = NULL;
$x_id_tarifa_detList = NULL;
$x_id_tarifa_detChk = NULL;
$cbo_x_id_tarifa_det_js = NULL;
$x_id_tarifa = NULL;
$ox_id_tarifa = NULL;
$z_id_tarifa = NULL;
$ar_x_id_tarifa = NULL;
$ari_x_id_tarifa = NULL;
$x_id_tarifaList = NULL;
$x_id_tarifaChk = NULL;
$cbo_x_id_tarifa_js = NULL;
$x_pag_desde = NULL;
$ox_pag_desde = NULL;
$z_pag_desde = NULL;
$ar_x_pag_desde = NULL;
$ari_x_pag_desde = NULL;
$x_pag_desdeList = NULL;
$x_pag_desdeChk = NULL;
$cbo_x_pag_desde_js = NULL;
$x_pag_hasta = NULL;
$ox_pag_hasta = NULL;
$z_pag_hasta = NULL;
$ar_x_pag_hasta = NULL;
$ari_x_pag_hasta = NULL;
$x_pag_hastaList = NULL;
$x_pag_hastaChk = NULL;
$cbo_x_pag_hasta_js = NULL;
$x_seccion = NULL;
$ox_seccion = NULL;
$z_seccion = NULL;
$ar_x_seccion = NULL;
$ari_x_seccion = NULL;
$x_seccionList = NULL;
$x_seccionChk = NULL;
$cbo_x_seccion_js = NULL;
$x_espacio = NULL;
$ox_espacio = NULL;
$z_espacio = NULL;
$ar_x_espacio = NULL;
$ari_x_espacio = NULL;
$x_espacioList = NULL;
$x_espacioChk = NULL;
$cbo_x_espacio_js = NULL;
$x_dias = NULL;
$ox_dias = NULL;
$z_dias = NULL;
$ar_x_dias = NULL;
$ari_x_dias = NULL;
$x_diasList = NULL;
$x_diasChk = NULL;
$cbo_x_dias_js = NULL;
$x_tarifa = NULL;
$ox_tarifa = NULL;
$z_tarifa = NULL;
$ar_x_tarifa = NULL;
$ari_x_tarifa = NULL;
$x_tarifaList = NULL;
$x_tarifaChk = NULL;
$cbo_x_tarifa_js = NULL;
$x_total = NULL;
$ox_total = NULL;
$z_total = NULL;
$ar_x_total = NULL;
$ari_x_total = NULL;
$x_totalList = NULL;
$x_totalChk = NULL;
$cbo_x_total_js = NULL;
?>
<?php
$arRecKey = NULL;

// Load key parameters
$sKey = "";
$bSingleDelete = true;
$x_id_tarifa_det = @$_GET["id_tarifa_det"];
if (($x_id_tarifa_det == "") || (is_null($x_id_tarifa_det))) {
	$bSingleDelete = false;
} else {
	if ($sKey != "") $sKey .= ",";
	$sKey .= $x_id_tarifa_det;
	if (!is_numeric($x_id_tarifa_det)) {
		ob_end_clean();
		header("Location: tarifas_detlist.php");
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
	header("Location: tarifas_detlist.php");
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
	$sDbWhere .= "`id_tarifa_det`=" . $sRecKey . " AND ";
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
			header("Location: tarifas_detlist.php");
			exit();
		}
		break;
	case "D": // Delete
		if (DeleteData($sDbWhere,$conn)) {
			$_SESSION[ewSessionMessage] = "Borrado Exitoso";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: tarifas_detlist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='tarifas_detlist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Detalles</td>
	</tr>
</table>
<form action="tarifas_detdelete.php" method="post">
<input type="hidden" name="a_delete" value="D">
<?php $sKey = (get_magic_quotes_gpc()) ? stripslashes($sKey) : $sKey; ?>
<input type="hidden" name="key_d" value="<?php echo htmlspecialchars($sKey); ?>">
<table class="ewTable">
	<tr class="ewTableHeader">
		<td valign="top"><span>Pagina desde</span></td>
		<td valign="top"><span>Pagina hasta</span></td>
		<td valign="top"><span>Seccion</span></td>
		<td valign="top"><span>Espacio</span></td>
		<td valign="top"><span>Dias</span></td>
		<td valign="top"><span>Tarifa</span></td>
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
	$x_id_tarifa_det = $sRecKey;
	if (!is_numeric($x_id_tarifa_det)) {
		ob_end_clean();
		header("Location: tarifas_detlist.php");
		exit();
	}
	if (LoadData($conn)) {
?>
	<tr<?php echo $sItemRowClass;?>>
		<td><span>
<?php echo $x_pag_desde; ?>
</span></td>
		<td><span>
<?php echo $x_pag_hasta; ?>
</span></td>
		<td><span>
<?php echo $x_seccion; ?>
</span></td>
		<td><span>
<?php
switch ($x_espacio) {
	case "1":
		$sTmp = "Página Completa";
		break;
	case "2":
		$sTmp = "1/2 Página";
		break;
	case "3":
		$sTmp = "1/4 Página";
		break;
	case "4":
		$sTmp = "Cintillo 1\"/6Col";
		break;
	case "5":
		$sTmp = "Cintillo 2\"/6Col";
		break;
	case "6":
		$sTmp = "Cintillo 3\"/6Col";
		break;
	case "7":
		$sTmp = "Cintillo 4\"/6Col";
		break;
	case "8":
		$sTmp = "Cintillo 5\"/6Col";
		break;
	default:
		$sTmp = "";
}
$ox_espacio = $x_espacio; // Backup original value
$x_espacio = $sTmp;
?>
<?php echo $x_espacio; ?>
<?php $x_espacio = $ox_espacio; // Restore original value ?>
</span></td>
		<td><span>
<?php
switch ($x_dias) {
	case "1":
		$sTmp = "Todos los dias";
		break;
	case "2":
		$sTmp = "Lunes a Sabado";
		break;
	case "3":
		$sTmp = "Domingos";
		break;
	default:
		$sTmp = "";
}
$ox_dias = $x_dias; // Backup original value
$x_dias = $sTmp;
?>
<?php echo $x_dias; ?>
<?php $x_dias = $ox_dias; // Restore original value ?>
</span></td>
		<td><span>
<?php echo $x_tarifa; ?>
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
	global $x_id_tarifa_det;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa_det)) return false;
	$x_id_tarifa_det =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det;
	$sFilter = str_replace("@id_tarifa_det", AdjustSql($x_id_tarifa_det), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_tarifa_det"] = $row["id_tarifa_det"];
		$GLOBALS["x_id_tarifa"] = $row["id_tarifa"];
		$GLOBALS["x_pag_desde"] = $row["pag_desde"];
		$GLOBALS["x_pag_hasta"] = $row["pag_hasta"];
		$GLOBALS["x_seccion"] = $row["seccion"];
		$GLOBALS["x_espacio"] = $row["espacio"];
		$GLOBALS["x_dias"] = $row["dias"];
		$GLOBALS["x_tarifa"] = $row["tarifa"];
		$GLOBALS["x_total"] = $row["total"];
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
	global $x_id_tarifa_det;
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
	global $x_id_tarifa_det;
	$sFilter = $sqlKey;

	// Backup the record before delete
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	while ($temp = phpmkr_fetch_array($query)) {
		$oldrs[] = $temp;
	}

	// Delete
	$sSql = "DELETE FROM `tarifas_det`";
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
	$table = "tarifas_det";
}
?>
