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
<?php include ("categoriasinfo.php") ?>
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
$x_id_categoria = NULL;
$ox_id_categoria = NULL;
$z_id_categoria = NULL;
$ar_x_id_categoria = NULL;
$ari_x_id_categoria = NULL;
$x_id_categoriaList = NULL;
$x_id_categoriaChk = NULL;
$cbo_x_id_categoria_js = NULL;
$x_categoria = NULL;
$ox_categoria = NULL;
$z_categoria = NULL;
$ar_x_categoria = NULL;
$ari_x_categoria = NULL;
$x_categoriaList = NULL;
$x_categoriaChk = NULL;
$cbo_x_categoria_js = NULL;
$x_categoria_en = NULL;
$ox_categoria_en = NULL;
$z_categoria_en = NULL;
$ar_x_categoria_en = NULL;
$ari_x_categoria_en = NULL;
$x_categoria_enList = NULL;
$x_categoria_enChk = NULL;
$cbo_x_categoria_en_js = NULL;
?>
<?php

// Get key
$x_id_categoria = @$_GET["id_categoria"];
if (($x_id_categoria == "") || (is_null($x_id_categoria))) {
	ob_end_clean();
	header("Location: categoriaslist.php");
	exit();
}
if (!is_numeric($x_id_categoria)) {
	ob_end_clean();
	header("Location: categoriaslist.php");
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
			header("Location: categoriaslist.php");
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
    <td><button type="button" onclick="javascript:window.location='categoriaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_categoria != "") {echo "categoriasedit.php?id_categoria=" . urlencode($x_id_categoria); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_categoria != "") {echo "categoriasdelete.php?id_categoria=" . urlencode($x_id_categoria); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Categorias</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td class="ewTableHeader"><span>id categoria</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_id_categoria; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>categoria</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_categoria; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>categoria en</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_categoria_en; ?>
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
	global $x_id_categoria;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_categoria)) return false;
	$x_id_categoria =  (get_magic_quotes_gpc()) ? stripslashes($x_id_categoria) : $x_id_categoria;
	$sFilter = str_replace("@id_categoria", AdjustSql($x_id_categoria), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_categoria"] = $row["id_categoria"];
		$GLOBALS["x_categoria"] = $row["categoria"];
		$GLOBALS["x_categoria_en"] = $row["categoria_en"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
