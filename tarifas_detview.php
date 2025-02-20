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
if (!IsLoggedIn()) {
	ob_end_clean();
	header("Location: login.php");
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

// Get key
$x_id_tarifa_det = @$_GET["id_tarifa_det"];
if (($x_id_tarifa_det == "") || (is_null($x_id_tarifa_det))) {
	ob_end_clean();
	header("Location: tarifas_detlist.php");
	exit();
}
if (!is_numeric($x_id_tarifa_det)) {
	ob_end_clean();
	header("Location: tarifas_detlist.php");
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
			header("Location: tarifas_detlist.php");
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
    <td><button type="button" onclick="javascript:window.location='tarifas_detlist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_tarifa_det != "") {echo "tarifas_detedit.php?id_tarifa_det=" . urlencode($x_id_tarifa_det); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_tarifa_det != "") {echo "tarifas_detdelete.php?id_tarifa_det=" . urlencode($x_id_tarifa_det); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>tarifas det</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>id tarifa</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_tarifa; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Pagina desde</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_pag_desde; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Pagina hasta</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_pag_hasta; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Seccion</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_seccion; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Espacio</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Dias</span></td>
		<td class="ewTableAltRow"><span>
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
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Tarifa</span></td>
		<td class="ewTableAltRow"><span>
<?php echo (is_numeric($x_tarifa)) ? FormatCurrency($x_tarifa,0,-2,-2,-2) : $x_tarifa; ?>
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
