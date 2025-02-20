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
<?php include ("mediosinfo.php") ?>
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
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_medio = NULL;
$ox_medio = NULL;
$z_medio = NULL;
$ar_x_medio = NULL;
$ari_x_medio = NULL;
$x_medioList = NULL;
$x_medioChk = NULL;
$cbo_x_medio_js = NULL;
$x_cobertura = NULL;
$ox_cobertura = NULL;
$z_cobertura = NULL;
$ar_x_cobertura = NULL;
$ari_x_cobertura = NULL;
$x_coberturaList = NULL;
$x_coberturaChk = NULL;
$cbo_x_cobertura_js = NULL;
$x_zona = NULL;
$ox_zona = NULL;
$z_zona = NULL;
$ar_x_zona = NULL;
$ari_x_zona = NULL;
$x_zonaList = NULL;
$x_zonaChk = NULL;
$cbo_x_zona_js = NULL;
$x_orden = NULL;
$ox_orden = NULL;
$z_orden = NULL;
$ar_x_orden = NULL;
$ari_x_orden = NULL;
$x_ordenList = NULL;
$x_ordenChk = NULL;
$cbo_x_orden_js = NULL;
$x_frecuencia = NULL;
$ox_frecuencia = NULL;
$z_frecuencia = NULL;
$ar_x_frecuencia = NULL;
$ari_x_frecuencia = NULL;
$x_frecuenciaList = NULL;
$x_frecuenciaChk = NULL;
$cbo_x_frecuencia_js = NULL;
?>
<?php

// Get key
$x_id_medio = @$_GET["id_medio"];
if (($x_id_medio == "") || (is_null($x_id_medio))) {
	ob_end_clean();
	header("Location: medioslist.php");
	exit();
}
if (!is_numeric($x_id_medio)) {
	ob_end_clean();
	header("Location: medioslist.php");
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
			header("Location: medioslist.php");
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
    <td><button type="button" onclick="javascript:window.location='medioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_medio != "") {echo "mediosedit.php?id_medio=" . urlencode($x_id_medio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_medio != "") {echo "mediosdelete.php?id_medio=" . urlencode($x_id_medio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Medios</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>Nombre</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_nombre; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Tipo</span></td>
		<td class="ewTableAltRow"><span>
<?php
switch ($x_medio) {
	case "1":
		$sTmp = "Prensa";
		break;
	case "2":
		$sTmp = "Radio";
		break;
	case "3":
		$sTmp = "TV";
		break;
	default:
		$sTmp = "";
}
$ox_medio = $x_medio; // Backup original value
$x_medio = $sTmp;
?>
<?php echo $x_medio; ?>
<?php $x_medio = $ox_medio; // Restore original value ?>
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
	global $x_id_medio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_medio)) return false;
	$x_id_medio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_medio) : $x_id_medio;
	$sFilter = str_replace("@id_medio", AdjustSql($x_id_medio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_medio"] = $row["medio"];
		$GLOBALS["x_cobertura"] = $row["cobertura"];
		$GLOBALS["x_zona"] = $row["zona"];
		$GLOBALS["x_orden"] = $row["orden"];
		$GLOBALS["x_frecuencia"] = $row["frecuencia"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
