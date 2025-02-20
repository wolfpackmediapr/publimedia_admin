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
<?php include ("tarifas_radiotvinfo.php") ?>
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
$x_id_tarifa_radiotv = NULL;
$ox_id_tarifa_radiotv = NULL;
$z_id_tarifa_radiotv = NULL;
$ar_x_id_tarifa_radiotv = NULL;
$ari_x_id_tarifa_radiotv = NULL;
$x_id_tarifa_radiotvList = NULL;
$x_id_tarifa_radiotvChk = NULL;
$cbo_x_id_tarifa_radiotv_js = NULL;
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

// Get key
$x_id_tarifa_radiotv = @$_GET["id_tarifa_radiotv"];
if (($x_id_tarifa_radiotv == "") || (is_null($x_id_tarifa_radiotv))) {
	ob_end_clean();
	header("Location: tarifas_radiotvlist.php");
	exit();
}
if (!is_numeric($x_id_tarifa_radiotv)) {
	ob_end_clean();
	header("Location: tarifas_radiotvlist.php");
	exit();
}

// Get action
$sAction = @$_POST["a_view"];
if (($sAction == "") || ((is_null($sAction)))) {
	$sAction = "I";	// Display record
}

// Open connection to the database
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction)
{
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: tarifas_radiotvlist.php");
			exit();
		}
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
<div align="right">
<table border="0" cellpadding="3" cellspacing="0">
  <tr>
    <td><button type="button" onclick="javascript:window.location='tarifas_radiotvlist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_tarifa_radiotv != "") {echo "tarifas_radiotvedit.php?id_tarifa_radiotv=" . urlencode($x_id_tarifa_radiotv); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_tarifa_radiotv != "") {echo "tarifas_radiotvdelete.php?id_tarifa_radiotv=" . urlencode($x_id_tarifa_radiotv); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Radio y TV</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>id medio</span></td>
		<td class="ewTableAltRow"><span>
<?php
if ((!is_null($x_id_medio)) && ($x_id_medio != "")) {
	$sSqlWrk = "SELECT `nombre` FROM `medios`";
	$sTmp = $x_id_medio;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_medio` = " . $sTmp . "";
	$sSqlWrk .= " AND (" . "`medio` = '2' OR `medio` = '3'" . ")"; // Selection list filter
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>programa</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_programa; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>L</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>K</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>M</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>J</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>V</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>S</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>D</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Hora ini</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_hora_ini; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Hora fin</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_hora_fin; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>15s</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_x15s)) ? FormatCurrency($x_x15s,0,-2,-2,-2) : $x_x15s; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>30s</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_x30s)) ? FormatCurrency($x_x30s,0,-2,-2,-2) : $x_x30s; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>45s</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_x45s)) ? FormatCurrency($x_x45s,0,-2,-2,-2) : $x_x45s; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>60s</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_x60s)) ? FormatCurrency($x_x60s,0,-2,-2,-2) : $x_x60s; ?>
</span></td>
	</tr>
</table>
</form>
<p>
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
	global $x_id_tarifa_radiotv;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa_radiotv)) return false;
	$x_id_tarifa_radiotv =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa_radiotv) : $x_id_tarifa_radiotv;
	$sFilter = str_replace("@id_tarifa_radiotv", AdjustSql($x_id_tarifa_radiotv), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_tarifa_radiotv"] = $row["id_tarifa_radiotv"];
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
