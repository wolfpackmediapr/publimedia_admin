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

<?php include ("tv_anunciosinfo.php") ?>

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

$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("tv_anuncios") : GetAnonymousPriv("tv_anuncios");	

if (($ewCurSec & ewAllowDelete) != ewAllowDelete) {

	ob_end_clean();

	header("Location: tv_anuncioslist.php");

	exit();

}

?>

<?php



// Initialize common variables

$x_id_tv_anuncio = NULL;

$ox_id_tv_anuncio = NULL;

$z_id_tv_anuncio = NULL;

$ar_x_id_tv_anuncio = NULL;

$ari_x_id_tv_anuncio = NULL;

$x_id_tv_anuncioList = NULL;

$x_id_tv_anuncioChk = NULL;

$cbo_x_id_tv_anuncio_js = NULL;

$x_id_agencia = NULL;

$ox_id_agencia = NULL;

$z_id_agencia = NULL;

$ar_x_id_agencia = NULL;

$ari_x_id_agencia = NULL;

$x_id_agenciaList = NULL;

$x_id_agenciaChk = NULL;

$cbo_x_id_agencia_js = NULL;

$x_id_institucion_cat = NULL;

$ox_id_institucion_cat = NULL;

$z_id_institucion_cat = NULL;

$ar_x_id_institucion_cat = NULL;

$ari_x_id_institucion_cat = NULL;

$x_id_institucion_catList = NULL;

$x_id_institucion_catChk = NULL;

$cbo_x_id_institucion_cat_js = NULL;

$x_id_institucion = NULL;

$ox_id_institucion = NULL;

$z_id_institucion = NULL;

$ar_x_id_institucion = NULL;

$ari_x_id_institucion = NULL;

$x_id_institucionList = NULL;

$x_id_institucionChk = NULL;

$cbo_x_id_institucion_js = NULL;

$x_producto = NULL;

$ox_producto = NULL;

$z_producto = NULL;

$ar_x_producto = NULL;

$ari_x_producto = NULL;

$x_productoList = NULL;

$x_productoChk = NULL;

$cbo_x_producto_js = NULL;

$x_marca = NULL;

$ox_marca = NULL;

$z_marca = NULL;

$ar_x_marca = NULL;

$ari_x_marca = NULL;

$x_marcaList = NULL;

$x_marcaChk = NULL;

$cbo_x_marca_js = NULL;

$x_titulo = NULL;

$ox_titulo = NULL;

$z_titulo = NULL;

$ar_x_titulo = NULL;

$ari_x_titulo = NULL;

$x_tituloList = NULL;

$x_tituloChk = NULL;

$cbo_x_titulo_js = NULL;

$x_version = NULL;

$ox_version = NULL;

$z_version = NULL;

$ar_x_version = NULL;

$ari_x_version = NULL;

$x_versionList = NULL;

$x_versionChk = NULL;

$cbo_x_version_js = NULL;

$x_tiempo = NULL;

$ox_tiempo = NULL;

$z_tiempo = NULL;

$ar_x_tiempo = NULL;

$ari_x_tiempo = NULL;

$x_tiempoList = NULL;

$x_tiempoChk = NULL;

$cbo_x_tiempo_js = NULL;

?>

<?php

$arRecKey = NULL;



// Load key parameters

$sKey = "";

$bSingleDelete = true;

$x_id_tv_anuncio = @$_GET["id_tv_anuncio"];

if (($x_id_tv_anuncio == "") || (is_null($x_id_tv_anuncio))) {

	$bSingleDelete = false;

} else {

	if ($sKey != "") $sKey .= ",";

	$sKey .= $x_id_tv_anuncio;

	if (!is_numeric($x_id_tv_anuncio)) {

		ob_end_clean();

		header("Location: tv_anuncioslist.php");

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

	header("Location: tv_anuncioslist.php");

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

	$sDbWhere .= "`id_tv_anuncio`=" . $sRecKey . " AND ";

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

			header("Location: tv_anuncioslist.php");

			exit();

		}

		break;

	case "D": // Delete

		if (DeleteData($sDbWhere,$conn)) {

			$_SESSION[ewSessionMessage] = "Borrado Exitoso";

			phpmkr_db_close($conn);

			ob_end_clean();

			header("Location: tv_anuncioslist.php");

			exit();

		}

		break;

}

?>

<?php include ("header.php") ?>

<div align="right" style="margin:3px;">

<button type="button" onclick="javascript:window.location='tv_anuncioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>

</div>

<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">

	<tr>

		<td>Anuncios de TV</td>

	</tr>

</table>

<form action="tv_anunciosdelete.php" method="post">

<input type="hidden" name="a_delete" value="D">

<?php $sKey = (get_magic_quotes_gpc()) ? stripslashes($sKey) : $sKey; ?>

<input type="hidden" name="key_d" value="<?php echo htmlspecialchars($sKey); ?>">

<table class="ewTable">

	<tr class="ewTableHeader">

		<td valign="top"><span>Institucion</span></td>

		<td valign="top"><span>Producto</span></td>

		<td valign="top"><span>Marca</span></td>

		<td valign="top"><span>Titulo</span></td>

		<td valign="top"><span>Version</span></td>

		<td valign="top"><span>Tiempo</span></td>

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

	$x_id_tv_anuncio = $sRecKey;

	if (!is_numeric($x_id_tv_anuncio)) {

		ob_end_clean();

		header("Location: tv_anuncioslist.php");

		exit();

	}

	if (LoadData($conn)) {

?>

	<tr<?php echo $sItemRowClass;?>>

		<td><span>

<?php

if ((!is_null($x_id_institucion)) && ($x_id_institucion != "")) {

	$sSqlWrk = "SELECT `institucion` FROM `instituciones`";

	$sTmp = $x_id_institucion;

	$sTmp = addslashes($sTmp);

	$sSqlWrk .= " WHERE `id_institucion` = " . $sTmp . "";

	$sSqlWrk .= " ORDER BY `institucion` ";

	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);

	if ($rswrk && $rowwrk = phpmkr_fetch_array($rswrk)) {

		$sTmp = $rowwrk["institucion"];

	}

	@phpmkr_free_result($rswrk);

} else {

	$sTmp = "";

}

$ox_id_institucion = $x_id_institucion; // Backup original value

$x_id_institucion = $sTmp;

?>

<?php echo $x_id_institucion; ?>

<?php $x_id_institucion = $ox_id_institucion; // Restore original value ?>

</span></td>

		<td><span>

<?php echo $x_producto; ?>

</span></td>

		<td><span>

<?php echo $x_marca; ?>

</span></td>

		<td><span>

<?php echo $x_titulo; ?>

</span></td>

		<td><span>

<?php echo $x_version; ?>

</span></td>

		<td><span>

<?php

switch ($x_tiempo) {

	case "10":

		$sTmp = "10s";

		break;

	case "15":

		$sTmp = "15s";

		break;

	case "30":

		$sTmp = "30s";

		break;

	case "45":

		$sTmp = "45s";

		break;

	case "60":

		$sTmp = "60s";

		break;

	default:

		$sTmp = "";

}

$ox_tiempo = $x_tiempo; // Backup original value

$x_tiempo = $sTmp;

?>

<?php echo $x_tiempo; ?>

<?php $x_tiempo = $ox_tiempo; // Restore original value ?>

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

	global $x_id_tv_anuncio;

	$sFilter = ewSqlKeyWhere;

	if (!is_numeric($x_id_tv_anuncio)) return false;

	$x_id_tv_anuncio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tv_anuncio) : $x_id_tv_anuncio;

	$sFilter = str_replace("@id_tv_anuncio", AdjustSql($x_id_tv_anuncio), $sFilter); // Replace key value

	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");

	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	if (phpmkr_num_rows($rs) == 0) {

		$bLoadData = false;

	} else {

		$bLoadData = true;

		$row = phpmkr_fetch_array($rs);



		// Get the field contents

		$GLOBALS["x_id_tv_anuncio"] = $row["id_tv_anuncio"];

		$GLOBALS["x_id_agencia"] = $row["id_agencia"];

		$GLOBALS["x_id_institucion_cat"] = $row["id_institucion_cat"];

		$GLOBALS["x_id_institucion"] = $row["id_institucion"];

		$GLOBALS["x_producto"] = $row["producto"];

		$GLOBALS["x_marca"] = $row["marca"];

		$GLOBALS["x_titulo"] = $row["titulo"];

		$GLOBALS["x_version"] = $row["version"];

		$GLOBALS["x_tiempo"] = $row["tiempo"];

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

	global $x_id_tv_anuncio;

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

	global $x_id_tv_anuncio;

	$sFilter = $sqlKey;



	// Backup the record before delete

	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");

	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	while ($temp = phpmkr_fetch_array($query)) {

		$oldrs[] = $temp;

	}



	// Delete

	$sSql = "DELETE FROM `tv_anuncios`";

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

	$table = "tv_anuncios";

	$id = $oldrs[0]['id_tv_anuncio'];

	unlink("../uploads/tv_anuncios/$id.wmv"); 

}

?>

