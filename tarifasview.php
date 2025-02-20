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
<?php include ("tarifasinfo.php") ?>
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
$x_id_tarifa = NULL;
$ox_id_tarifa = NULL;
$z_id_tarifa = NULL;
$ar_x_id_tarifa = NULL;
$ari_x_id_tarifa = NULL;
$x_id_tarifaList = NULL;
$x_id_tarifaChk = NULL;
$cbo_x_id_tarifa_js = NULL;
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_fecha_tarifas = NULL;
$ox_fecha_tarifas = NULL;
$z_fecha_tarifas = NULL;
$ar_x_fecha_tarifas = NULL;
$ari_x_fecha_tarifas = NULL;
$x_fecha_tarifasList = NULL;
$x_fecha_tarifasChk = NULL;
$cbo_x_fecha_tarifas_js = NULL;
$x_un_color = NULL;
$ox_un_color = NULL;
$z_un_color = NULL;
$ar_x_un_color = NULL;
$ari_x_un_color = NULL;
$x_un_colorList = NULL;
$x_un_colorChk = NULL;
$cbo_x_un_color_js = NULL;
$x_dos_colores = NULL;
$ox_dos_colores = NULL;
$z_dos_colores = NULL;
$ar_x_dos_colores = NULL;
$ari_x_dos_colores = NULL;
$x_dos_coloresList = NULL;
$x_dos_coloresChk = NULL;
$cbo_x_dos_colores_js = NULL;
$x_full_color = NULL;
$ox_full_color = NULL;
$z_full_color = NULL;
$ar_x_full_color = NULL;
$ari_x_full_color = NULL;
$x_full_colorList = NULL;
$x_full_colorChk = NULL;
$cbo_x_full_color_js = NULL;
?>
<?php

// Get key
$x_id_tarifa = @$_GET["id_tarifa"];
if (($x_id_tarifa == "") || (is_null($x_id_tarifa))) {
	ob_end_clean();
	header("Location: tarifaslist.php");
	exit();
}
if (!is_numeric($x_id_tarifa)) {
	ob_end_clean();
	header("Location: tarifaslist.php");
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
			header("Location: tarifaslist.php");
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
    <td><button type="button" onclick="javascript:window.location='tarifaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_tarifa != "") {echo "tarifasedit.php?id_tarifa=" . urlencode($x_id_tarifa); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_tarifa != "") {echo "tarifasdelete.php?id_tarifa=" . urlencode($x_id_tarifa); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
<td><a href="tarifas_detlist.php?showmaster=1&id_tarifa=<?php echo urlencode($x_id_tarifa); ?>">tarifas det Detalles</a></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Prensa</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td width="200" class="ewTableHeader"><span>Medio</span></td>
		<td class="ewTableAltRow"><span>
<?php
if ((!is_null($x_id_medio)) && ($x_id_medio != "")) {
	$sSqlWrk = "SELECT `nombre` FROM `medios`";
	$sTmp = $x_id_medio;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_medio` = " . $sTmp . "";
	$sSqlWrk .= " AND (" . "`medio` = '1'" . ")"; // Selection list filter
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
		<td class="ewTableHeader"><span>Ultima Actualizacion</span></td>
		<td class="ewTableAltRow"><span>
<?php echo FormatDateTime($x_fecha_tarifas,6); ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Un Color</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_un_color)) ? FormatCurrency($x_un_color,0,-2,-2,-2) : $x_un_color; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Dos Colores</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_dos_colores)) ? FormatCurrency($x_dos_colores,0,-2,-2,-2) : $x_dos_colores; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Full color</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_full_color)) ? FormatCurrency($x_full_color,0,-2,-2,-2) : $x_full_color; ?>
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
	global $x_id_tarifa;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa)) return false;
	$x_id_tarifa =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa) : $x_id_tarifa;
	$sFilter = str_replace("@id_tarifa", AdjustSql($x_id_tarifa), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_tarifa"] = $row["id_tarifa"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_fecha_tarifas"] = $row["fecha_tarifas"];
		$GLOBALS["x_un_color"] = $row["un_color"];
		$GLOBALS["x_dos_colores"] = $row["dos_colores"];
		$GLOBALS["x_full_color"] = $row["full_color"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
