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
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("tarifas") : GetAnonymousPriv("tarifas");	
if (($ewCurSec & ewAllowEdit) != ewAllowEdit) {
	ob_end_clean();
	header("Location: tarifaslist.php");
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

// Load key from QueryString
$x_id_tarifa = @$_GET["id_tarifa"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_tarifa = @$_POST["x_id_tarifa"];
	$x_id_medio = @$_POST["x_id_medio"];
	$x_fecha_tarifas = @$_POST["x_fecha_tarifas"];
	$x_un_color = @$_POST["x_un_color"];
	$x_dos_colores = @$_POST["x_dos_colores"];
	$x_full_color = @$_POST["x_full_color"];
}
if (($x_id_tarifa == "") || (is_null($x_id_tarifa))) {
	ob_end_clean();
	header("Location: tarifaslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: tarifaslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: tarifaslist.php");
			exit();
		}
		break;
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
<script type="text/javascript">
<!--
EW_dateSep = "/"; // set date separator
EW_UploadAllowedFileExt = "gif,jpg,jpeg,bmp,png,doc,xls,pdf,zip"; // allowed upload file extension

//-->
</script>
<script type="text/javascript">
<!--
function EW_checkMyForm(EW_this) {
if (!EW_checkusdate(EW_this.x_fecha_tarifas.value)) {
	if (!EW_onError(EW_this, EW_this.x_fecha_tarifas, "TEXT", "Fecha incorrecta, formato = mm/dd/yyyy - Ultima Actualizacion"))
		return false; 
}
if (EW_this.x_un_color && !EW_checknumber(EW_this.x_un_color.value)) {
	if (!EW_onError(EW_this, EW_this.x_un_color, "TEXT", "Número de Punto Flotante Incorrecto - Un color"))
		return false; 
}
if (EW_this.x_dos_colores && !EW_checknumber(EW_this.x_dos_colores.value)) {
	if (!EW_onError(EW_this, EW_this.x_dos_colores, "TEXT", "Número de Punto Flotante Incorrecto - Dos colores"))
		return false; 
}
if (EW_this.x_full_color && !EW_checknumber(EW_this.x_full_color.value)) {
	if (!EW_onError(EW_this, EW_this.x_full_color, "TEXT", "Número de Punto Flotante Incorrecto - Full color"))
		return false; 
}
return true;
}

//-->
</script>
<script type="text/javascript">
<!--
	var EW_DHTMLEditors = [];

//-->
</script>
<link rel="stylesheet" type="text/css" media="all" href="calendar/calendar-win2k-1.css" title="win2k-1" />
<script type="text/javascript" src="calendar/calendar.js"></script>
<script type="text/javascript" src="calendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="calendar/calendar-setup.js"></script>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='tarifaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Prensa</td>
	</tr>
</table>
<form name="ftarifasedit" id="ftarifasedit" action="tarifasedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
	<input type="hidden" name="a_edit" value="U">
<?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
	<p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage]; ?></span></p>
<?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
	<table class="ewTable">
		<input type="hidden" id="x_id_tarifa" name="x_id_tarifa" value="<?php echo @$x_id_tarifa; ?>">
		<tr>
			<td class="ewTableHeader"><span>Medio</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_medio">
<?php
$x_id_medioList = "<select id='x_id_medio' name='x_id_medio'>";
$x_id_medioList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_medio`, `nombre` FROM `medios`";
$sSqlWrk .= " WHERE (" . "`medio` = '1'" . ")";
$sSqlWrk .= " ORDER BY `nombre` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_medioList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_medio"] == @$x_id_medio) {
			$x_id_medioList .= " selected";
		}
		$x_id_medioList .= ">" . $datawrk["nombre"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_medioList .= "</select>";
echo $x_id_medioList;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Ultima Actualizacion</span></td>
			<td class="ewTableAltRow"><span id="cb_x_fecha_tarifas">
<input type="text" name="x_fecha_tarifas" id="x_fecha_tarifas" size="8" value="<?php echo FormatDateTime(@$x_fecha_tarifas,6); ?>">
&nbsp;<img src="images/ew_calendar.gif" id="cx_fecha_tarifas" alt="Seleccione una fecha" style="cursor:pointer;cursor:hand;">
<script type="text/javascript">
Calendar.setup(
{
inputField : "x_fecha_tarifas", // ID of the input field
ifFormat : "%m/%d/%Y", // the date format
button : "cx_fecha_tarifas" // ID of the button
}
);
</script>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Un color</span></td>
			<td class="ewTableAltRow"><span id="cb_x_un_color">
<input type="text" name="x_un_color" id="x_un_color" size="30" value="<?php echo htmlspecialchars(@$x_un_color) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Dos colores</span></td>
			<td class="ewTableAltRow"><span id="cb_x_dos_colores">
<input type="text" name="x_dos_colores" id="x_dos_colores" size="30" value="<?php echo htmlspecialchars(@$x_dos_colores) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Full color</span></td>
			<td class="ewTableAltRow"><span id="cb_x_full_color">
<input type="text" name="x_full_color" id="x_full_color" size="30" value="<?php echo htmlspecialchars(@$x_full_color) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='tarifaslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
      </tr>
    </table></td>
  </tr>
</table>
</form>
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
<?php

//-------------------------------------------------------------------------------
// Function EditData
// - Variables used: field variables

function EditData($conn)
{
	global $x_id_tarifa;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa) : $x_id_tarifa;
	$sFilter = str_replace("@id_tarifa", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_tarifa = @$_POST["x_id_tarifa"];
		$x_id_medio = @$_POST["x_id_medio"];
		$x_fecha_tarifas = @$_POST["x_fecha_tarifas"];
		$x_un_color = @$_POST["x_un_color"];
		$x_dos_colores = @$_POST["x_dos_colores"];
		$x_full_color = @$_POST["x_full_color"];
		$theValue = ($GLOBALS["x_id_medio"] != "") ? intval($GLOBALS["x_id_medio"]) : "NULL";
		$fieldList["`id_medio`"] = $theValue;
		$theValue = ($GLOBALS["x_fecha_tarifas"] != "") ? " '" . ConvertDateToMysqlFormat($GLOBALS["x_fecha_tarifas"]) . "'" : "Null";
		$fieldList["`fecha_tarifas`"] = $theValue;
		$theValue = ($GLOBALS["x_un_color"] != "") ? doubleval($GLOBALS["x_un_color"]) : "NULL";
		$fieldList["`un_color`"] = $theValue;
		$theValue = ($GLOBALS["x_dos_colores"] != "") ? doubleval($GLOBALS["x_dos_colores"]) : "NULL";
		$fieldList["`dos_colores`"] = $theValue;
		$theValue = ($GLOBALS["x_full_color"] != "") ? doubleval($GLOBALS["x_full_color"]) : "NULL";
		$fieldList["`full_color`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `tarifas` SET ";
			foreach ($fieldList as $key=>$temp) {
				$sSql .= "$key = $temp, ";
			}
			if (substr($sSql, -2) == ", ") {
				$sSql = substr($sSql, 0, strlen($sSql)-2);
			}
			$sSql .= " WHERE " . $sFilter;
			phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
			$result = (phpmkr_affected_rows($conn) >= 0);

			// Updated event
			if ($result) Recordset_Updated($fieldList, $oldrs);
		} else {
			$result = false; // Update Failed
		}
	}
	return $result;
}

// Updating Event
function Recordset_Updating(&$newrs, $oldrs)
{

	// Enter your customized codes here
	return true;
}

// Updated event
function Recordset_Updated($newrs, $oldrs)
{
	$table = "tarifas";
}
?>
