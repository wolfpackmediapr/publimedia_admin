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
<?php include ("institucionesinfo.php") ?>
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
$x_id_institucion = NULL;
$ox_id_institucion = NULL;
$z_id_institucion = NULL;
$ar_x_id_institucion = NULL;
$ari_x_id_institucion = NULL;
$x_id_institucionList = NULL;
$x_id_institucionChk = NULL;
$cbo_x_id_institucion_js = NULL;
$x_id_institucion_cat = NULL;
$ox_id_institucion_cat = NULL;
$z_id_institucion_cat = NULL;
$ar_x_id_institucion_cat = NULL;
$ari_x_id_institucion_cat = NULL;
$x_id_institucion_catList = NULL;
$x_id_institucion_catChk = NULL;
$cbo_x_id_institucion_cat_js = NULL;
$x_institucion = NULL;
$ox_institucion = NULL;
$z_institucion = NULL;
$ar_x_institucion = NULL;
$ari_x_institucion = NULL;
$x_institucionList = NULL;
$x_institucionChk = NULL;
$cbo_x_institucion_js = NULL;
$x_nom_corto = NULL;
$ox_nom_corto = NULL;
$z_nom_corto = NULL;
$ar_x_nom_corto = NULL;
$ari_x_nom_corto = NULL;
$x_nom_cortoList = NULL;
$x_nom_cortoChk = NULL;
$cbo_x_nom_corto_js = NULL;
?>
<?php

// Get key
$x_id_institucion = @$_GET["id_institucion"];
if (($x_id_institucion == "") || (is_null($x_id_institucion))) {
	ob_end_clean();
	header("Location: institucioneslist.php");
	exit();
}
if (!is_numeric($x_id_institucion)) {
	ob_end_clean();
	header("Location: institucioneslist.php");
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
			header("Location: institucioneslist.php");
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
    <td><button type="button" onclick="javascript:window.location='institucioneslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_institucion != "") {echo "institucionesedit.php?id_institucion=" . urlencode($x_id_institucion); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_institucion != "") {echo "institucionesdelete.php?id_institucion=" . urlencode($x_id_institucion); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Instituciones</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>id institucion</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_institucion; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>id institucion cat</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_institucion_cat; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>institucion</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_institucion; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>nom corto</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_nom_corto; ?>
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
	global $x_id_institucion;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_institucion)) return false;
	$x_id_institucion =  (get_magic_quotes_gpc()) ? stripslashes($x_id_institucion) : $x_id_institucion;
	$sFilter = str_replace("@id_institucion", AdjustSql($x_id_institucion), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_institucion"] = $row["id_institucion"];
		$GLOBALS["x_id_institucion_cat"] = $row["id_institucion_cat"];
		$GLOBALS["x_institucion"] = $row["institucion"];
		$GLOBALS["x_nom_corto"] = $row["nom_corto"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
