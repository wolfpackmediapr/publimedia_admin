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
<?php include ("anunciosinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("anuncios") : GetAnonymousPriv("anuncios");	
if (($ewCurSec & ewAllowDelete) != ewAllowDelete) {
	ob_end_clean();
	header("Location: anuncioslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_anuncio = NULL;
$ox_id_anuncio = NULL;
$z_id_anuncio = NULL;
$ar_x_id_anuncio = NULL;
$ari_x_id_anuncio = NULL;
$x_id_anuncioList = NULL;
$x_id_anuncioChk = NULL;
$cbo_x_id_anuncio_js = NULL;
$x_id_usuario = NULL;
$ox_id_usuario = NULL;
$z_id_usuario = NULL;
$ar_x_id_usuario = NULL;
$ari_x_id_usuario = NULL;
$x_id_usuarioList = NULL;
$x_id_usuarioChk = NULL;
$cbo_x_id_usuario_js = NULL;
$x_tipo_usuario = NULL;
$ox_tipo_usuario = NULL;
$z_tipo_usuario = NULL;
$ar_x_tipo_usuario = NULL;
$ari_x_tipo_usuario = NULL;
$x_tipo_usuarioList = NULL;
$x_tipo_usuarioChk = NULL;
$cbo_x_tipo_usuario_js = NULL;
$x_id_grupo = NULL;
$ox_id_grupo = NULL;
$z_id_grupo = NULL;
$ar_x_id_grupo = NULL;
$ari_x_id_grupo = NULL;
$x_id_grupoList = NULL;
$x_id_grupoChk = NULL;
$cbo_x_id_grupo_js = NULL;
$x_id_cliente = NULL;
$ox_id_cliente = NULL;
$z_id_cliente = NULL;
$ar_x_id_cliente = NULL;
$ari_x_id_cliente = NULL;
$x_id_clienteList = NULL;
$x_id_clienteChk = NULL;
$cbo_x_id_cliente_js = NULL;
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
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
$x_tema = NULL;
$ox_tema = NULL;
$z_tema = NULL;
$ar_x_tema = NULL;
$ari_x_tema = NULL;
$x_temaList = NULL;
$x_temaChk = NULL;
$cbo_x_tema_js = NULL;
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
$x_id_institucion_pro = NULL;
$ox_id_institucion_pro = NULL;
$z_id_institucion_pro = NULL;
$ar_x_id_institucion_pro = NULL;
$ari_x_id_institucion_pro = NULL;
$x_id_institucion_proList = NULL;
$x_id_institucion_proChk = NULL;
$cbo_x_id_institucion_pro_js = NULL;
$x_seccion = NULL;
$ox_seccion = NULL;
$z_seccion = NULL;
$ar_x_seccion = NULL;
$ari_x_seccion = NULL;
$x_seccionList = NULL;
$x_seccionChk = NULL;
$cbo_x_seccion_js = NULL;
$x_pagina = NULL;
$ox_pagina = NULL;
$z_pagina = NULL;
$ar_x_pagina = NULL;
$ari_x_pagina = NULL;
$x_paginaList = NULL;
$x_paginaChk = NULL;
$cbo_x_pagina_js = NULL;
$x_espacio_tipo = NULL;
$ox_espacio_tipo = NULL;
$z_espacio_tipo = NULL;
$ar_x_espacio_tipo = NULL;
$ari_x_espacio_tipo = NULL;
$x_espacio_tipoList = NULL;
$x_espacio_tipoChk = NULL;
$cbo_x_espacio_tipo_js = NULL;
$x_espacio = NULL;
$ox_espacio = NULL;
$z_espacio = NULL;
$ar_x_espacio = NULL;
$ari_x_espacio = NULL;
$x_espacioList = NULL;
$x_espacioChk = NULL;
$cbo_x_espacio_js = NULL;
$x_pulgadas = NULL;
$ox_pulgadas = NULL;
$z_pulgadas = NULL;
$ar_x_pulgadas = NULL;
$ari_x_pulgadas = NULL;
$x_pulgadasList = NULL;
$x_pulgadasChk = NULL;
$cbo_x_pulgadas_js = NULL;
$x_color = NULL;
$ox_color = NULL;
$z_color = NULL;
$ar_x_color = NULL;
$ari_x_color = NULL;
$x_colorList = NULL;
$x_colorChk = NULL;
$cbo_x_color_js = NULL;
$x_tarifa = NULL;
$ox_tarifa = NULL;
$z_tarifa = NULL;
$ar_x_tarifa = NULL;
$ari_x_tarifa = NULL;
$x_tarifaList = NULL;
$x_tarifaChk = NULL;
$cbo_x_tarifa_js = NULL;
$x_costo = NULL;
$ox_costo = NULL;
$z_costo = NULL;
$ar_x_costo = NULL;
$ari_x_costo = NULL;
$x_costoList = NULL;
$x_costoChk = NULL;
$cbo_x_costo_js = NULL;
$x_agregada = NULL;
$ox_agregada = NULL;
$z_agregada = NULL;
$ar_x_agregada = NULL;
$ari_x_agregada = NULL;
$x_agregadaList = NULL;
$x_agregadaChk = NULL;
$cbo_x_agregada_js = NULL;
?>
<?php
$arRecKey = NULL;

// Load key parameters
$sKey = "";
$bSingleDelete = true;
$x_id_anuncio = @$_GET["id_anuncio"];
if (($x_id_anuncio == "") || (is_null($x_id_anuncio))) {
	$bSingleDelete = false;
} else {
	if ($sKey != "") $sKey .= ",";
	$sKey .= $x_id_anuncio;
	if (!is_numeric($x_id_anuncio)) {
		ob_end_clean();
		header("Location: anuncioslist.php");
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
	header("Location: anuncioslist.php");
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
	$sDbWhere .= "`id_anuncio`=" . $sRecKey . " AND ";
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
			header("Location: anuncioslist.php");
			exit();
		}
		break;
	case "D": // Delete
		if (DeleteData($sDbWhere,$conn)) {
			$_SESSION[ewSessionMessage] = "Borrado Exitoso";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: anuncioslist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='anuncioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Prensa</td>
	</tr>
</table>
<form action="anunciosdelete.php" method="post">
<input type="hidden" name="a_delete" value="D">
<?php $sKey = (get_magic_quotes_gpc()) ? stripslashes($sKey) : $sKey; ?>
<input type="hidden" name="key_d" value="<?php echo htmlspecialchars($sKey); ?>">
<table class="ewTable">
	<tr class="ewTableHeader">
		<td valign="top"><span>Medio</span></td>
		<td valign="top"><span>Fecha</span></td>
		<td valign="top"><span>Institución</span></td>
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
	$x_id_anuncio = $sRecKey;
	if (!is_numeric($x_id_anuncio)) {
		ob_end_clean();
		header("Location: anuncioslist.php");
		exit();
	}
	if (LoadData($conn)) {
?>
	<tr<?php echo $sItemRowClass;?>>
		<td><span>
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
		<td><span>
<?php echo FormatDateTime($x_fecha,6); ?>
</span></td>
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
	global $x_id_anuncio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_anuncio)) return false;
	$x_id_anuncio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_anuncio) : $x_id_anuncio;
	$sFilter = str_replace("@id_anuncio", AdjustSql($x_id_anuncio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_anuncio"] = $row["id_anuncio"];
		$GLOBALS["x_id_usuario"] = $row["id_usuario"];
		$GLOBALS["x_tipo_usuario"] = $row["tipo_usuario"];
		$GLOBALS["x_id_grupo"] = $row["id_grupo"];
		$GLOBALS["x_id_cliente"] = $row["id_cliente"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_fecha"] = $row["fecha"];
		$GLOBALS["x_tema"] = $row["tema"];
		$GLOBALS["x_id_institucion_cat"] = $row["id_institucion_cat"];
		$GLOBALS["x_id_institucion"] = $row["id_institucion"];
		$GLOBALS["x_id_institucion_pro"] = $row["id_institucion_pro"];
		$GLOBALS["x_seccion"] = $row["seccion"];
		$GLOBALS["x_pagina"] = $row["pagina"];
		$GLOBALS["x_espacio_tipo"] = $row["espacio_tipo"];
		$GLOBALS["x_espacio"] = $row["espacio"];
		$GLOBALS["x_pulgadas"] = $row["pulgadas"];
		$GLOBALS["x_color"] = $row["color"];
		$GLOBALS["x_tarifa"] = $row["tarifa"];
		$GLOBALS["x_costo"] = $row["costo"];
		$GLOBALS["x_agregada"] = $row["agregada"];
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
	global $x_id_anuncio;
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
	global $x_id_anuncio;
	$sFilter = $sqlKey;

	// Backup the record before delete
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	while ($temp = phpmkr_fetch_array($query)) {
		$oldrs[] = $temp;
	}

	// Delete
	$sSql = "DELETE FROM `anuncios`";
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
	$table = "anuncios";
	$id = $oldrs[0]['id_anuncio'];
	unlink("../uploads/anuncios/$id.jpg"); 
	unlink("../uploads/anuncios/$id"."tn".".jpg"); 
}
?>
