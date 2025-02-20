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
<?php include ("generosinfo.php") ?>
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
$x_id_genero = NULL;
$ox_id_genero = NULL;
$z_id_genero = NULL;
$ar_x_id_genero = NULL;
$ari_x_id_genero = NULL;
$x_id_generoList = NULL;
$x_id_generoChk = NULL;
$cbo_x_id_genero_js = NULL;
$x_genero = NULL;
$ox_genero = NULL;
$z_genero = NULL;
$ar_x_genero = NULL;
$ari_x_genero = NULL;
$x_generoList = NULL;
$x_generoChk = NULL;
$cbo_x_genero_js = NULL;
$x_genero_en = NULL;
$ox_genero_en = NULL;
$z_genero_en = NULL;
$ar_x_genero_en = NULL;
$ari_x_genero_en = NULL;
$x_genero_enList = NULL;
$x_genero_enChk = NULL;
$cbo_x_genero_en_js = NULL;
?>
<?php

// Get key
$x_id_genero = @$_GET["id_genero"];
if (($x_id_genero == "") || (is_null($x_id_genero))) {
	ob_end_clean();
	header("Location: generoslist.php");
	exit();
}
if (!is_numeric($x_id_genero)) {
	ob_end_clean();
	header("Location: generoslist.php");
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
			header("Location: generoslist.php");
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
    <td><button type="button" onclick="javascript:window.location='generoslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_genero != "") {echo "generosedit.php?id_genero=" . urlencode($x_id_genero); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_genero != "") {echo "generosdelete.php?id_genero=" . urlencode($x_id_genero); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Generos</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>id genero</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_genero; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>genero</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_genero; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>genero en</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_genero_en; ?>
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
	global $x_id_genero;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_genero)) return false;
	$x_id_genero =  (get_magic_quotes_gpc()) ? stripslashes($x_id_genero) : $x_id_genero;
	$sFilter = str_replace("@id_genero", AdjustSql($x_id_genero), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_genero"] = $row["id_genero"];
		$GLOBALS["x_genero"] = $row["genero"];
		$GLOBALS["x_genero_en"] = $row["genero_en"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
