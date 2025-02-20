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
<?php include ("radio_tarifasinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio_tarifas") : GetAnonymousPriv("radio_tarifas");	
if (($ewCurSec & ewAllowDelete) != ewAllowDelete) {
	ob_end_clean();
	header("Location: radio_tarifaslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_radio_tarifa = NULL;
$ox_id_radio_tarifa = NULL;
$z_id_radio_tarifa = NULL;
$ar_x_id_radio_tarifa = NULL;
$ari_x_id_radio_tarifa = NULL;
$x_id_radio_tarifaList = NULL;
$x_id_radio_tarifaChk = NULL;
$cbo_x_id_radio_tarifa_js = NULL;
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_programa = NULL;
$ox_programa = NULL;
$z_programa = NULL;
$ar_x_programa = NULL;
$ari_x_programa = NULL;
$x_programaList = NULL;
$x_programaChk = NULL;
$cbo_x_programa_js = NULL;
$x_d1 = NULL;
$ox_d1 = NULL;
$z_d1 = NULL;
$ar_x_d1 = NULL;
$ari_x_d1 = NULL;
$x_d1List = NULL;
$x_d1Chk = NULL;
$cbo_x_d1_js = NULL;
$x_d2 = NULL;
$ox_d2 = NULL;
$z_d2 = NULL;
$ar_x_d2 = NULL;
$ari_x_d2 = NULL;
$x_d2List = NULL;
$x_d2Chk = NULL;
$cbo_x_d2_js = NULL;
$x_d3 = NULL;
$ox_d3 = NULL;
$z_d3 = NULL;
$ar_x_d3 = NULL;
$ari_x_d3 = NULL;
$x_d3List = NULL;
$x_d3Chk = NULL;
$cbo_x_d3_js = NULL;
$x_d4 = NULL;
$ox_d4 = NULL;
$z_d4 = NULL;
$ar_x_d4 = NULL;
$ari_x_d4 = NULL;
$x_d4List = NULL;
$x_d4Chk = NULL;
$cbo_x_d4_js = NULL;
$x_d5 = NULL;
$ox_d5 = NULL;
$z_d5 = NULL;
$ar_x_d5 = NULL;
$ari_x_d5 = NULL;
$x_d5List = NULL;
$x_d5Chk = NULL;
$cbo_x_d5_js = NULL;
$x_d6 = NULL;
$ox_d6 = NULL;
$z_d6 = NULL;
$ar_x_d6 = NULL;
$ari_x_d6 = NULL;
$x_d6List = NULL;
$x_d6Chk = NULL;
$cbo_x_d6_js = NULL;
$x_d7 = NULL;
$ox_d7 = NULL;
$z_d7 = NULL;
$ar_x_d7 = NULL;
$ari_x_d7 = NULL;
$x_d7List = NULL;
$x_d7Chk = NULL;
$cbo_x_d7_js = NULL;
$x_hora_ini = NULL;
$ox_hora_ini = NULL;
$z_hora_ini = NULL;
$ar_x_hora_ini = NULL;
$ari_x_hora_ini = NULL;
$x_hora_iniList = NULL;
$x_hora_iniChk = NULL;
$cbo_x_hora_ini_js = NULL;
$x_hora_fin = NULL;
$ox_hora_fin = NULL;
$z_hora_fin = NULL;
$ar_x_hora_fin = NULL;
$ari_x_hora_fin = NULL;
$x_hora_finList = NULL;
$x_hora_finChk = NULL;
$cbo_x_hora_fin_js = NULL;
$x_x15s = NULL;
$ox_x15s = NULL;
$z_x15s = NULL;
$ar_x_x15s = NULL;
$ari_x_x15s = NULL;
$x_x15sList = NULL;
$x_x15sChk = NULL;
$cbo_x_x15s_js = NULL;
$x_x30s = NULL;
$ox_x30s = NULL;
$z_x30s = NULL;
$ar_x_x30s = NULL;
$ari_x_x30s = NULL;
$x_x30sList = NULL;
$x_x30sChk = NULL;
$cbo_x_x30s_js = NULL;
$x_x45s = NULL;
$ox_x45s = NULL;
$z_x45s = NULL;
$ar_x_x45s = NULL;
$ari_x_x45s = NULL;
$x_x45sList = NULL;
$x_x45sChk = NULL;
$cbo_x_x45s_js = NULL;
$x_x60s = NULL;
$ox_x60s = NULL;
$z_x60s = NULL;
$ar_x_x60s = NULL;
$ari_x_x60s = NULL;
$x_x60sList = NULL;
$x_x60sChk = NULL;
$cbo_x_x60s_js = NULL;
?>
<?php
$arRecKey = NULL;

// Load key parameters
$sKey = "";
$bSingleDelete = true;
$x_id_radio_tarifa = @$_GET["id_radio_tarifa"];
if (($x_id_radio_tarifa == "") || (is_null($x_id_radio_tarifa))) {
	$bSingleDelete = false;
} else {
	if ($sKey != "") $sKey .= ",";
	$sKey .= $x_id_radio_tarifa;
	if (!is_numeric($x_id_radio_tarifa)) {
		ob_end_clean();
		header("Location: radio_tarifaslist.php");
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
	header("Location: radio_tarifaslist.php");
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
	$sDbWhere .= "`id_radio_tarifa`=" . $sRecKey . " AND ";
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
			header("Location: radio_tarifaslist.php");
			exit();
		}
		break;
	case "D": // Delete
		if (DeleteData($sDbWhere,$conn)) {
			$_SESSION[ewSessionMessage] = "Borrado Exitoso";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radio_tarifaslist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='radio_tarifaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Radio</td>
	</tr>
</table>
<form action="radio_tarifasdelete.php" method="post">
<input type="hidden" name="a_delete" value="D">
<?php $sKey = (get_magic_quotes_gpc()) ? stripslashes($sKey) : $sKey; ?>
<input type="hidden" name="key_d" value="<?php echo htmlspecialchars($sKey); ?>">
<table class="ewTable">
	<tr class="ewTableHeader">
		<td valign="top"><span>Medio</span></td>
		<td valign="top"><span>Programa</span></td>
		<td valign="top"><span>L</span></td>
		<td valign="top"><span>K</span></td>
		<td valign="top"><span>M</span></td>
		<td valign="top"><span>J</span></td>
		<td valign="top"><span>V</span></td>
		<td valign="top"><span>S</span></td>
		<td valign="top"><span>D</span></td>
		<td valign="top"><span>Hora ini</span></td>
		<td valign="top"><span>Hora fin</span></td>
		<td valign="top"><span>15s</span></td>
		<td valign="top"><span>30s</span></td>
		<td valign="top"><span>45s</span></td>
		<td valign="top"><span>60s</span></td>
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
	$x_id_radio_tarifa = $sRecKey;
	if (!is_numeric($x_id_radio_tarifa)) {
		ob_end_clean();
		header("Location: radio_tarifaslist.php");
		exit();
	}
	if (LoadData($conn)) {
?>
	<tr<?php echo $sItemRowClass;?>>
		<td><span>
<?php
if ((!is_null($x_id_medio)) && ($x_id_medio != "")) {
	$sSqlWrk = "SELECT `nombre` FROM `medios`";
	$sTmp = $x_id_medio;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_medio` = " . $sTmp . "";
	$sSqlWrk .= " AND (" . "`medio` = '2'" . ")"; // Selection list filter
	$sSqlWrk .= " ORDER BY `nombre` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
	if ($rswrk && $rowwrk = phpmkr_fetch_array($rswrk)) {
		$sTmp = $rowwrk["nombre"];
	}
	@phpmkr_free_result($rswrk);
} else {
	$sTmp = "";
}
$ox_id_medio = $x_id_medio; // Backup original value
$x_id_medio = $sTmp;
?>
<?php echo $x_id_medio; ?>
<?php $x_id_medio = $ox_id_medio; // Restore original value ?>
</span></td>
		<td><span>
<?php echo $x_programa; ?>
</span></td>
		<td><span>
<?php
$ar_x_d1 = explode(",", @$x_d1);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d1 as $cnt_x_d1) {
	switch (trim($cnt_x_d1)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d1 = $x_d1; // Backup original value
$x_d1 = $sTmp;
?>
<?php echo $x_d1; ?>
<?php $x_d1 = $ox_d1; // Restore original value ?>
</span></td>
		<td><span>
<?php
$ar_x_d2 = explode(",", @$x_d2);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d2 as $cnt_x_d2) {
	switch (trim($cnt_x_d2)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d2 = $x_d2; // Backup original value
$x_d2 = $sTmp;
?>
<?php echo $x_d2; ?>
<?php $x_d2 = $ox_d2; // Restore original value ?>
</span></td>
		<td><span>
<?php
$ar_x_d3 = explode(",", @$x_d3);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d3 as $cnt_x_d3) {
	switch (trim($cnt_x_d3)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d3 = $x_d3; // Backup original value
$x_d3 = $sTmp;
?>
<?php echo $x_d3; ?>
<?php $x_d3 = $ox_d3; // Restore original value ?>
</span></td>
		<td><span>
<?php
$ar_x_d4 = explode(",", @$x_d4);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d4 as $cnt_x_d4) {
	switch (trim($cnt_x_d4)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d4 = $x_d4; // Backup original value
$x_d4 = $sTmp;
?>
<?php echo $x_d4; ?>
<?php $x_d4 = $ox_d4; // Restore original value ?>
</span></td>
		<td><span>
<?php
$ar_x_d5 = explode(",", @$x_d5);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d5 as $cnt_x_d5) {
	switch (trim($cnt_x_d5)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d5 = $x_d5; // Backup original value
$x_d5 = $sTmp;
?>
<?php echo $x_d5; ?>
<?php $x_d5 = $ox_d5; // Restore original value ?>
</span></td>
		<td><span>
<?php
$ar_x_d6 = explode(",", @$x_d6);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d6 as $cnt_x_d6) {
	switch (trim($cnt_x_d6)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d6 = $x_d6; // Backup original value
$x_d6 = $sTmp;
?>
<?php echo $x_d6; ?>
<?php $x_d6 = $ox_d6; // Restore original value ?>
</span></td>
		<td><span>
<?php
$ar_x_d7 = explode(",", @$x_d7);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d7 as $cnt_x_d7) {
	switch (trim($cnt_x_d7)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d7 = $x_d7; // Backup original value
$x_d7 = $sTmp;
?>
<?php echo $x_d7; ?>
<?php $x_d7 = $ox_d7; // Restore original value ?>
</span></td>
		<td><span>
<?php echo FormatDateTime($x_hora_ini,3); ?>
</span></td>
		<td><span>
<?php echo FormatDateTime($x_hora_fin,3); ?>
</span></td>
		<td><span>
<?php echo (is_numeric($x_x15s)) ? FormatCurrency($x_x15s,0,-2,-2,-2) : $x_x15s; ?>
</span></td>
		<td><span>
<?php echo (is_numeric($x_x30s)) ? FormatCurrency($x_x30s,0,-2,-2,-2) : $x_x30s; ?>
</span></td>
		<td><span>
<?php echo (is_numeric($x_x45s)) ? FormatCurrency($x_x45s,0,-2,-2,-2) : $x_x45s; ?>
</span></td>
		<td><span>
<?php echo (is_numeric($x_x60s)) ? FormatCurrency($x_x60s,0,-2,-2,-2) : $x_x60s; ?>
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
	global $x_id_radio_tarifa;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio_tarifa)) return false;
	$x_id_radio_tarifa =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio_tarifa) : $x_id_radio_tarifa;
	$sFilter = str_replace("@id_radio_tarifa", AdjustSql($x_id_radio_tarifa), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_radio_tarifa"] = $row["id_radio_tarifa"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_programa"] = $row["programa"];
		$GLOBALS["x_d1"] = $row["d1"];
		$GLOBALS["x_d2"] = $row["d2"];
		$GLOBALS["x_d3"] = $row["d3"];
		$GLOBALS["x_d4"] = $row["d4"];
		$GLOBALS["x_d5"] = $row["d5"];
		$GLOBALS["x_d6"] = $row["d6"];
		$GLOBALS["x_d7"] = $row["d7"];
		$GLOBALS["x_hora_ini"] = $row["hora_ini"];
		$GLOBALS["x_hora_fin"] = $row["hora_fin"];
		$GLOBALS["x_x15s"] = $row["15s"];
		$GLOBALS["x_x30s"] = $row["30s"];
		$GLOBALS["x_x45s"] = $row["45s"];
		$GLOBALS["x_x60s"] = $row["60s"];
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
	global $x_id_radio_tarifa;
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
	global $x_id_radio_tarifa;
	$sFilter = $sqlKey;

	// Backup the record before delete
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	while ($temp = phpmkr_fetch_array($query)) {
		$oldrs[] = $temp;
	}

	// Delete
	$sSql = "DELETE FROM `radio_tarifas`";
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
	$table = "radio_tarifas";
}
?>
