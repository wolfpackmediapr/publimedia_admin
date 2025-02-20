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

// Get key
$x_id_autoridad = @$_GET["id_autoridad"];
if (($x_id_autoridad == "") || (is_null($x_id_autoridad))) {
	ob_end_clean();
	header("Location: autoridadeslist.php");
	exit();
}
if (!is_numeric($x_id_autoridad)) {
	ob_end_clean();
	header("Location: autoridadeslist.php");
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
			header("Location: autoridadeslist.php");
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
    <td><button type="button" onclick="javascript:window.location='autoridadeslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_autoridad != "") {echo "autoridadesedit.php?id_autoridad=" . urlencode($x_id_autoridad); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_autoridad != "") {echo "autoridadesdelete.php?id_autoridad=" . urlencode($x_id_autoridad); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Participantes</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>id autoridad</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_autoridad; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>id autoridad cat</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_autoridad_cat; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>nombre</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_nombre; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>cargo</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_cargo; ?>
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
