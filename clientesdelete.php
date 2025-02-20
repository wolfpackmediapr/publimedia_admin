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
<?php include ("clientesinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("clientes") : GetAnonymousPriv("clientes");	
if (($ewCurSec & ewAllowDelete) != ewAllowDelete) {
	ob_end_clean();
	header("Location: clienteslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_cliente = NULL;
$ox_id_cliente = NULL;
$z_id_cliente = NULL;
$ar_x_id_cliente = NULL;
$ari_x_id_cliente = NULL;
$x_id_clienteList = NULL;
$x_id_clienteChk = NULL;
$cbo_x_id_cliente_js = NULL;
$x_tipo = NULL;
$ox_tipo = NULL;
$z_tipo = NULL;
$ar_x_tipo = NULL;
$ari_x_tipo = NULL;
$x_tipoList = NULL;
$x_tipoChk = NULL;
$cbo_x_tipo_js = NULL;
$x_organizacion = NULL;
$ox_organizacion = NULL;
$z_organizacion = NULL;
$ar_x_organizacion = NULL;
$ari_x_organizacion = NULL;
$x_organizacionList = NULL;
$x_organizacionChk = NULL;
$cbo_x_organizacion_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_direccion_1 = NULL;
$ox_direccion_1 = NULL;
$z_direccion_1 = NULL;
$ar_x_direccion_1 = NULL;
$ari_x_direccion_1 = NULL;
$x_direccion_1List = NULL;
$x_direccion_1Chk = NULL;
$cbo_x_direccion_1_js = NULL;
$x_direccion_2 = NULL;
$ox_direccion_2 = NULL;
$z_direccion_2 = NULL;
$ar_x_direccion_2 = NULL;
$ari_x_direccion_2 = NULL;
$x_direccion_2List = NULL;
$x_direccion_2Chk = NULL;
$cbo_x_direccion_2_js = NULL;
$x_pais = NULL;
$ox_pais = NULL;
$z_pais = NULL;
$ar_x_pais = NULL;
$ari_x_pais = NULL;
$x_paisList = NULL;
$x_paisChk = NULL;
$cbo_x_pais_js = NULL;
$x_estado = NULL;
$ox_estado = NULL;
$z_estado = NULL;
$ar_x_estado = NULL;
$ari_x_estado = NULL;
$x_estadoList = NULL;
$x_estadoChk = NULL;
$cbo_x_estado_js = NULL;
$x_ciudad = NULL;
$ox_ciudad = NULL;
$z_ciudad = NULL;
$ar_x_ciudad = NULL;
$ari_x_ciudad = NULL;
$x_ciudadList = NULL;
$x_ciudadChk = NULL;
$cbo_x_ciudad_js = NULL;
$x_tel = NULL;
$ox_tel = NULL;
$z_tel = NULL;
$ar_x_tel = NULL;
$ari_x_tel = NULL;
$x_telList = NULL;
$x_telChk = NULL;
$cbo_x_tel_js = NULL;
$x_fax = NULL;
$ox_fax = NULL;
$z_fax = NULL;
$ar_x_fax = NULL;
$ari_x_fax = NULL;
$x_faxList = NULL;
$x_faxChk = NULL;
$cbo_x_fax_js = NULL;
$x_email = NULL;
$ox_email = NULL;
$z_email = NULL;
$ar_x_email = NULL;
$ari_x_email = NULL;
$x_emailList = NULL;
$x_emailChk = NULL;
$cbo_x_email_js = NULL;
$x_estatus = NULL;
$ox_estatus = NULL;
$z_estatus = NULL;
$ar_x_estatus = NULL;
$ari_x_estatus = NULL;
$x_estatusList = NULL;
$x_estatusChk = NULL;
$cbo_x_estatus_js = NULL;
$x_url = NULL;
$ox_url = NULL;
$z_url = NULL;
$ar_x_url = NULL;
$ari_x_url = NULL;
$x_urlList = NULL;
$x_urlChk = NULL;
$cbo_x_url_js = NULL;
$x_ver_noticias = NULL;
$ox_ver_noticias = NULL;
$z_ver_noticias = NULL;
$ar_x_ver_noticias = NULL;
$ari_x_ver_noticias = NULL;
$x_ver_noticiasList = NULL;
$x_ver_noticiasChk = NULL;
$cbo_x_ver_noticias_js = NULL;
$x_ver_anuncios = NULL;
$ox_ver_anuncios = NULL;
$z_ver_anuncios = NULL;
$ar_x_ver_anuncios = NULL;
$ari_x_ver_anuncios = NULL;
$x_ver_anunciosList = NULL;
$x_ver_anunciosChk = NULL;
$cbo_x_ver_anuncios_js = NULL;
$x_db_imagenes = NULL;
$ox_db_imagenes = NULL;
$z_db_imagenes = NULL;
$ar_x_db_imagenes = NULL;
$ari_x_db_imagenes = NULL;
$x_db_imagenesList = NULL;
$x_db_imagenesChk = NULL;
$cbo_x_db_imagenes_js = NULL;
?>
<?php
$arRecKey = NULL;

// Load key parameters
$sKey = "";
$bSingleDelete = true;
$x_id_cliente = @$_GET["id_cliente"];
if (($x_id_cliente == "") || (is_null($x_id_cliente))) {
	$bSingleDelete = false;
} else {
	if ($sKey != "") $sKey .= ",";
	$sKey .= $x_id_cliente;
	if (!is_numeric($x_id_cliente)) {
		ob_end_clean();
		header("Location: clienteslist.php");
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
	header("Location: clienteslist.php");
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
	$sDbWhere .= "`id_cliente`=" . $sRecKey . " AND ";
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
			header("Location: clienteslist.php");
			exit();
		}
		break;
	case "D": // Delete
		if (DeleteData($sDbWhere,$conn)) {
			$_SESSION[ewSessionMessage] = "Borrado Exitoso";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: clienteslist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='clienteslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Clientes</td>
	</tr>
</table>
<form action="clientesdelete.php" method="post">
<input type="hidden" name="a_delete" value="D">
<?php $sKey = (get_magic_quotes_gpc()) ? stripslashes($sKey) : $sKey; ?>
<input type="hidden" name="key_d" value="<?php echo htmlspecialchars($sKey); ?>">
<table class="ewTable">
	<tr class="ewTableHeader">
		<td valign="top"><span>Organizacion</span></td>
		<td valign="top"><span>Nombre</span></td>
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
	$x_id_cliente = $sRecKey;
	if (!is_numeric($x_id_cliente)) {
		ob_end_clean();
		header("Location: clienteslist.php");
		exit();
	}
	if (LoadData($conn)) {
?>
	<tr<?php echo $sItemRowClass;?>>
		<td><span>
<?php echo $x_organizacion; ?>
</span></td>
		<td><span>
<?php echo $x_nombre; ?>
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
	global $x_id_cliente;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_cliente)) return false;
	$x_id_cliente =  (get_magic_quotes_gpc()) ? stripslashes($x_id_cliente) : $x_id_cliente;
	$sFilter = str_replace("@id_cliente", AdjustSql($x_id_cliente), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_cliente"] = $row["id_cliente"];
		$GLOBALS["x_tipo"] = $row["tipo"];
		$GLOBALS["x_organizacion"] = $row["organizacion"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_direccion_1"] = $row["direccion_1"];
		$GLOBALS["x_direccion_2"] = $row["direccion_2"];
		$GLOBALS["x_pais"] = $row["pais"];
		$GLOBALS["x_estado"] = $row["estado"];
		$GLOBALS["x_ciudad"] = $row["ciudad"];
		$GLOBALS["x_tel"] = $row["tel"];
		$GLOBALS["x_fax"] = $row["fax"];
		$GLOBALS["x_email"] = $row["email"];
		$GLOBALS["x_estatus"] = $row["estatus"];
		$GLOBALS["x_url"] = $row["url"];
		$GLOBALS["x_ver_noticias"] = $row["ver_noticias"];
		$GLOBALS["x_ver_anuncios"] = $row["ver_anuncios"];
		$GLOBALS["x_db_imagenes"] = $row["db_imagenes"];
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
	global $x_id_cliente;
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
	global $x_id_cliente;
	$sFilter = $sqlKey;

	// Backup the record before delete
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	while ($temp = phpmkr_fetch_array($query)) {
		$oldrs[] = $temp;
	}

	// Delete
	$sSql = "DELETE FROM `clientes`";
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
	$table = "clientes";
}
?>
