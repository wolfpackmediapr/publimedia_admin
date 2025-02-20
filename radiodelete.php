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

<?php include ("radioinfo.php") ?>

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

$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio") : GetAnonymousPriv("radio");	

if (($ewCurSec & ewAllowDelete) != ewAllowDelete) {

	ob_end_clean();

	header("Location: radiolist.php");

	exit();

}

?>

<?php



// Initialize common variables

$x_id_radio = NULL;

$ox_id_radio = NULL;

$z_id_radio = NULL;

$ar_x_id_radio = NULL;

$ari_x_id_radio = NULL;

$x_id_radioList = NULL;

$x_id_radioChk = NULL;

$cbo_x_id_radio_js = NULL;

$x_fecha = NULL;

$ox_fecha = NULL;

$z_fecha = NULL;

$y_fecha = NULL;

$w_fecha = NULL;

$ar_x_fecha = NULL;

$ari_x_fecha = NULL;

$x_fechaList = NULL;

$x_fechaChk = NULL;

$cbo_x_fecha_js = NULL;

$v_fecha = NULL;

$y_fecha = NULL;

$w_fecha = NULL;

$ar_y_fecha = NULL;

$ari_y_fecha = NULL;

$y_fechaList = NULL;

$y_fechaChk = NULL;

$cbo_y_fecha_js = NULL;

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

$x_tiempo_desde = NULL;

$ox_tiempo_desde = NULL;

$z_tiempo_desde = NULL;

$ar_x_tiempo_desde = NULL;

$ari_x_tiempo_desde = NULL;

$x_tiempo_desdeList = NULL;

$x_tiempo_desdeChk = NULL;

$cbo_x_tiempo_desde_js = NULL;

$x_tiempo_hasta = NULL;

$ox_tiempo_hasta = NULL;

$z_tiempo_hasta = NULL;

$ar_x_tiempo_hasta = NULL;

$ari_x_tiempo_hasta = NULL;

$x_tiempo_hastaList = NULL;

$x_tiempo_hastaChk = NULL;

$cbo_x_tiempo_hasta_js = NULL;

$x_tiempo_total = NULL;

$ox_tiempo_total = NULL;

$z_tiempo_total = NULL;

$ar_x_tiempo_total = NULL;

$ari_x_tiempo_total = NULL;

$x_tiempo_totalList = NULL;

$x_tiempo_totalChk = NULL;

$cbo_x_tiempo_total_js = NULL;

$x_resumen = NULL;

$ox_resumen = NULL;

$z_resumen = NULL;

$ar_x_resumen = NULL;

$ari_x_resumen = NULL;

$x_resumenList = NULL;

$x_resumenChk = NULL;

$cbo_x_resumen_js = NULL;

$x_id_radio_resumen = NULL;

$ox_id_radio_resumen = NULL;

$z_id_radio_resumen = NULL;

$ar_x_id_radio_resumen = NULL;

$ari_x_id_radio_resumen = NULL;

$x_id_radio_resumenList = NULL;

$x_id_radio_resumenChk = NULL;

$cbo_x_id_radio_resumen_js = NULL;

$x_costo = NULL;

$ox_costo = NULL;

$z_costo = NULL;

$ar_x_costo = NULL;

$ari_x_costo = NULL;

$x_costoList = NULL;

$x_costoChk = NULL;

$cbo_x_costo_js = NULL;

$x_tarifa = NULL;

$ox_tarifa = NULL;

$z_tarifa = NULL;

$ar_x_tarifa = NULL;

$ari_x_tarifa = NULL;

$x_tarifaList = NULL;

$x_tarifaChk = NULL;

$cbo_x_tarifa_js = NULL;

?>

<?php

$arRecKey = NULL;



// Load key parameters

$sKey = "";

$bSingleDelete = true;

$x_id_radio = @$_GET["id_radio"];

if (($x_id_radio == "") || (is_null($x_id_radio))) {

	$bSingleDelete = false;

} else {

	if ($sKey != "") $sKey .= ",";

	$sKey .= $x_id_radio;

	if (!is_numeric($x_id_radio)) {

		ob_end_clean();

		header("Location: radiolist.php");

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

	header("Location: radiolist.php");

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

	$sDbWhere .= "radio.id_radio =" . $sRecKey . " AND ";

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

			header("Location: radiolist.php");

			exit();

		}

		break;

	case "D": // Delete

		if (DeleteData($sDbWhere,$conn)) {

			$_SESSION[ewSessionMessage] = "Borrado Exitoso";

			phpmkr_db_close($conn);

			ob_end_clean();

			header("Location: radiolist.php");

			exit();

		}

		break;

}

?>

<?php include ("header.php") ?>

<div align="right" style="margin:3px;">

<button type="button" onclick="javascript:window.location='radiolist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>

</div>

<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">

	<tr>

		<td>Noticias de Radio</td>

	</tr>

</table>

<form action="radiodelete.php" method="post">

<input type="hidden" name="a_delete" value="D">

<?php $sKey = (get_magic_quotes_gpc()) ? stripslashes($sKey) : $sKey; ?>

<input type="hidden" name="key_d" value="<?php echo htmlspecialchars($sKey); ?>">

<table class="ewTable">

	<tr class="ewTableHeader">

		<td valign="top"><span>Fecha</span></td>

		<td valign="top"><span>Medio</span></td>

		<td valign="top"><span>Programa</span></td>

		<td valign="top"><span>Hora ini</span></td>

		<td valign="top"><span>Hora fin</span></td>

		<td valign="top"><span>Duración</span></td>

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

	$x_id_radio = $sRecKey;

	if (!is_numeric($x_id_radio)) {

		ob_end_clean();

		header("Location: radiolist.php");

		exit();

	}

	if (LoadData($conn)) {

?>

	<tr<?php echo $sItemRowClass;?>>

		<td><span>

<?php echo FormatDateTime($x_fecha,6); ?>

</span></td>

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

<?php echo FormatDateTime($x_tiempo_desde,4); ?>

</span></td>

		<td><span>

<?php echo FormatDateTime($x_tiempo_hasta,4); ?>

</span></td>

		<td><span>

<?php echo $x_tiempo_total; ?>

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

	global $x_id_radio;

	$sFilter = ewSqlKeyWhere;

	if (!is_numeric($x_id_radio)) return false;

	$x_id_radio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio) : $x_id_radio;

	$sFilter = str_replace("@id_radio", AdjustSql($x_id_radio), $sFilter); // Replace key value

	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");

	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	if (phpmkr_num_rows($rs) == 0) {

		$bLoadData = false;

	} else {

		$bLoadData = true;

		$row = phpmkr_fetch_array($rs);



		// Get the field contents

		$GLOBALS["x_id_radio"] = $row["id_radio"];

		$GLOBALS["x_fecha"] = $row["fecha"];

		$GLOBALS["x_id_medio"] = $row["id_medio"];

		$GLOBALS["x_programa"] = $row["programa"];

		$GLOBALS["x_tiempo_desde"] = $row["tiempo_desde"];

		$GLOBALS["x_tiempo_hasta"] = $row["tiempo_hasta"];

		$GLOBALS["x_tiempo_total"] = $row["tiempo_total"];

		$GLOBALS["x_resumen"] = $row["resumen"];

		$GLOBALS["x_id_radio_resumen"] = $row["id_radio_resumen"];

		$GLOBALS["x_costo"] = $row["costo"];

		$GLOBALS["x_tarifa"] = $row["tarifa"];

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

	global $x_id_radio;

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

	global $x_id_radio;

	$sFilter = $sqlKey;



	// Backup the record before delete

	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");

	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	while ($temp = phpmkr_fetch_array($query)) {

		$oldrs[] = $temp;

	}



	// Delete

	$sSql = "DELETE FROM `radio`";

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

	$table = "radio";

	$id = $oldrs[0]['id_radio'];

	unlink("../uploads/radio_noticias/$id.mp3");

}

?>

