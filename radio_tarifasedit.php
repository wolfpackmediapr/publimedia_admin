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
<?php include ("radio_tarifasinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio_tarifas") : GetAnonymousPriv("radio_tarifas");	
if (($ewCurSec & ewAllowEdit) != ewAllowEdit) {
	ob_end_clean();
	header("Location: radio_tarifaslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_radio_tarifa = NULL;
$ox_id_radio_tarifa = NULL;
$z_id_radio_tarifa = NULL;
$ar_x_id_radio_tarifa = NULL;
$ari_x_id_radio_tarifa = NULL;
$x_id_radio_tarifaList = NULL;
$x_id_radio_tarifaChk = NULL;
$cbo_x_id_radio_tarifa_js = NULL;
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_programa = NULL;
$ox_programa = NULL;
$z_programa = NULL;
$ar_x_programa = NULL;
$ari_x_programa = NULL;
$x_programaList = NULL;
$x_programaChk = NULL;
$cbo_x_programa_js = NULL;
$x_d1 = NULL;
$ox_d1 = NULL;
$z_d1 = NULL;
$ar_x_d1 = NULL;
$ari_x_d1 = NULL;
$x_d1List = NULL;
$x_d1Chk = NULL;
$cbo_x_d1_js = NULL;
$x_d2 = NULL;
$ox_d2 = NULL;
$z_d2 = NULL;
$ar_x_d2 = NULL;
$ari_x_d2 = NULL;
$x_d2List = NULL;
$x_d2Chk = NULL;
$cbo_x_d2_js = NULL;
$x_d3 = NULL;
$ox_d3 = NULL;
$z_d3 = NULL;
$ar_x_d3 = NULL;
$ari_x_d3 = NULL;
$x_d3List = NULL;
$x_d3Chk = NULL;
$cbo_x_d3_js = NULL;
$x_d4 = NULL;
$ox_d4 = NULL;
$z_d4 = NULL;
$ar_x_d4 = NULL;
$ari_x_d4 = NULL;
$x_d4List = NULL;
$x_d4Chk = NULL;
$cbo_x_d4_js = NULL;
$x_d5 = NULL;
$ox_d5 = NULL;
$z_d5 = NULL;
$ar_x_d5 = NULL;
$ari_x_d5 = NULL;
$x_d5List = NULL;
$x_d5Chk = NULL;
$cbo_x_d5_js = NULL;
$x_d6 = NULL;
$ox_d6 = NULL;
$z_d6 = NULL;
$ar_x_d6 = NULL;
$ari_x_d6 = NULL;
$x_d6List = NULL;
$x_d6Chk = NULL;
$cbo_x_d6_js = NULL;
$x_d7 = NULL;
$ox_d7 = NULL;
$z_d7 = NULL;
$ar_x_d7 = NULL;
$ari_x_d7 = NULL;
$x_d7List = NULL;
$x_d7Chk = NULL;
$cbo_x_d7_js = NULL;
$x_hora_ini = NULL;
$ox_hora_ini = NULL;
$z_hora_ini = NULL;
$ar_x_hora_ini = NULL;
$ari_x_hora_ini = NULL;
$x_hora_iniList = NULL;
$x_hora_iniChk = NULL;
$cbo_x_hora_ini_js = NULL;
$x_hora_fin = NULL;
$ox_hora_fin = NULL;
$z_hora_fin = NULL;
$ar_x_hora_fin = NULL;
$ari_x_hora_fin = NULL;
$x_hora_finList = NULL;
$x_hora_finChk = NULL;
$cbo_x_hora_fin_js = NULL;
$x_x15s = NULL;
$ox_x15s = NULL;
$z_x15s = NULL;
$ar_x_x15s = NULL;
$ari_x_x15s = NULL;
$x_x15sList = NULL;
$x_x15sChk = NULL;
$cbo_x_x15s_js = NULL;
$x_x30s = NULL;
$ox_x30s = NULL;
$z_x30s = NULL;
$ar_x_x30s = NULL;
$ari_x_x30s = NULL;
$x_x30sList = NULL;
$x_x30sChk = NULL;
$cbo_x_x30s_js = NULL;
$x_x45s = NULL;
$ox_x45s = NULL;
$z_x45s = NULL;
$ar_x_x45s = NULL;
$ari_x_x45s = NULL;
$x_x45sList = NULL;
$x_x45sChk = NULL;
$cbo_x_x45s_js = NULL;
$x_x60s = NULL;
$ox_x60s = NULL;
$z_x60s = NULL;
$ar_x_x60s = NULL;
$ari_x_x60s = NULL;
$x_x60sList = NULL;
$x_x60sChk = NULL;
$cbo_x_x60s_js = NULL;
?>
<?php

// Load key from QueryString
$x_id_radio_tarifa = @$_GET["id_radio_tarifa"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_radio_tarifa = @$_POST["x_id_radio_tarifa"];
	$x_id_medio = @$_POST["x_id_medio"];
	$x_programa = @$_POST["x_programa"];
	$x_d1 = @$_POST["x_d1"];
	$x_d2 = @$_POST["x_d2"];
	$x_d3 = @$_POST["x_d3"];
	$x_d4 = @$_POST["x_d4"];
	$x_d5 = @$_POST["x_d5"];
	$x_d6 = @$_POST["x_d6"];
	$x_d7 = @$_POST["x_d7"];
	$x_hora_ini = @$_POST["x_hora_ini"];
	$x_hora_fin = @$_POST["x_hora_fin"];
	$x_x15s = @$_POST["x_x15s"];
	$x_x30s = @$_POST["x_x30s"];
	$x_x45s = @$_POST["x_x45s"];
	$x_x60s = @$_POST["x_x60s"];
}
if (($x_id_radio_tarifa == "") || (is_null($x_id_radio_tarifa))) {
	ob_end_clean();
	header("Location: radio_tarifaslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radio_tarifaslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radio_tarifaslist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<script src="lib/yui/yahoo.js"></script>
<script src="lib/yui/dom.js"></script>
<script src="lib/yui/event.js"></script>
<script src="lib/yui/connection.js"></script>
<script src="lib/yui/animation.js"></script>
<script src="lib/yui/autocomplete.js"></script>

<script>
    function autoCompInit() {
        proData = new YAHOO.widget.DS_XHR("data_radiop.php", ["\n", "\t"]);
        proData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        proData.maxCacheEntries = 0;
        proData.queryMatchSubset = true;
        proAuto = new YAHOO.widget.AutoComplete('x_programa','programa_cont',proData);
		proAuto.forceSelection = false;
        proAuto.queryDelay = 0;

    }
   YAHOO.util.Event.addListener(this,'load',autoCompInit);
</script>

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
if (EW_this.x_hora_ini && !EW_checktime(EW_this.x_hora_ini.value)) {
	if (!EW_onError(EW_this, EW_this.x_hora_ini, "TEXT", "Hora Incorrecta (hh:mm:ss) - Hora ini"))
		return false; 
}
if (EW_this.x_hora_fin && !EW_checktime(EW_this.x_hora_fin.value)) {
	if (!EW_onError(EW_this, EW_this.x_hora_fin, "TEXT", "Hora Incorrecta (hh:mm:ss) - Hora fin"))
		return false; 
}
if (EW_this.x_x15s && !EW_checknumber(EW_this.x_x15s.value)) {
	if (!EW_onError(EW_this, EW_this.x_x15s, "TEXT", "Número de Punto Flotante Incorrecto - 15s"))
		return false; 
}
if (EW_this.x_x30s && !EW_checknumber(EW_this.x_x30s.value)) {
	if (!EW_onError(EW_this, EW_this.x_x30s, "TEXT", "Número de Punto Flotante Incorrecto - 30s"))
		return false; 
}
if (EW_this.x_x45s && !EW_checknumber(EW_this.x_x45s.value)) {
	if (!EW_onError(EW_this, EW_this.x_x45s, "TEXT", "Número de Punto Flotante Incorrecto - 45s"))
		return false; 
}
if (EW_this.x_x60s && !EW_checknumber(EW_this.x_x60s.value)) {
	if (!EW_onError(EW_this, EW_this.x_x60s, "TEXT", "Número de Punto Flotante Incorrecto - 60s"))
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
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='radio_tarifaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Radio</td>
	</tr>
</table>
<form name="fradio_tarifasedit" id="fradio_tarifasedit" action="radio_tarifasedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
		<tr>
			<td width="10%" class="ewTableHeader"><span>Medio</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_medio">
<?php
$x_id_medioList = "<select id='x_id_medio' name='x_id_medio'>";
$x_id_medioList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_medio`, `nombre` FROM `medios`";
$sSqlWrk .= " WHERE (" . "`medio` = '2'" . ")";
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
<span id="cb_x_id_radio_tarifa">
<input type="hidden" id="x_id_radio_tarifa" name="x_id_radio_tarifa" value="<?php echo @$x_id_radio_tarifa; ?>" />
</span></span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Programa</span></td>
			<td class="ewTableAltRow"><span id="cb_x_programa">
<input type="text" name="x_programa" id="x_programa" size="100" maxlength="200" value="<?php echo htmlspecialchars(@$x_programa) ?>">
<div class="autoc_bg" id="pro_bg"><div class="autoc_cont" id="programa_cont"></div></div>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>L</span></td>
			<td class="ewTableAltRow"><span id="cb_x_d1">
<?php 
$ar_x_d1 = explode(",",@$x_d1);
$x_d1Chk = "";
$x_d1Chk .=  RenderControl(0, 0, 5, 1) .  "<input type=\"checkbox\" name=\"x_d1[]\" value=\"1\"";
foreach ($ar_x_d1 as $cnt_x_d1) {
	if (trim($cnt_x_d1) == "1") {
		$x_d1Chk .= " checked";
		break;
	}
}
	$x_d1Chk .= ">" . "si" . RenderControl(0, 0, 5, 2);
echo $x_d1Chk;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>K</span></td>
			<td class="ewTableAltRow"><span id="cb_x_d2">
<?php 
$ar_x_d2 = explode(",",@$x_d2);
$x_d2Chk = "";
$x_d2Chk .=  RenderControl(0, 0, 5, 1) .  "<input type=\"checkbox\" name=\"x_d2[]\" value=\"1\"";
foreach ($ar_x_d2 as $cnt_x_d2) {
	if (trim($cnt_x_d2) == "1") {
		$x_d2Chk .= " checked";
		break;
	}
}
	$x_d2Chk .= ">" . "si" . RenderControl(0, 0, 5, 2);
echo $x_d2Chk;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>M</span></td>
			<td class="ewTableAltRow"><span id="cb_x_d3">
<?php 
$ar_x_d3 = explode(",",@$x_d3);
$x_d3Chk = "";
$x_d3Chk .=  RenderControl(0, 0, 5, 1) .  "<input type=\"checkbox\" name=\"x_d3[]\" value=\"1\"";
foreach ($ar_x_d3 as $cnt_x_d3) {
	if (trim($cnt_x_d3) == "1") {
		$x_d3Chk .= " checked";
		break;
	}
}
	$x_d3Chk .= ">" . "si" . RenderControl(0, 0, 5, 2);
echo $x_d3Chk;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>J</span></td>
			<td class="ewTableAltRow"><span id="cb_x_d4">
<?php 
$ar_x_d4 = explode(",",@$x_d4);
$x_d4Chk = "";
$x_d4Chk .=  RenderControl(0, 0, 5, 1) .  "<input type=\"checkbox\" name=\"x_d4[]\" value=\"1\"";
foreach ($ar_x_d4 as $cnt_x_d4) {
	if (trim($cnt_x_d4) == "1") {
		$x_d4Chk .= " checked";
		break;
	}
}
	$x_d4Chk .= ">" . "si" . RenderControl(0, 0, 5, 2);
echo $x_d4Chk;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>V</span></td>
			<td class="ewTableAltRow"><span id="cb_x_d5">
<?php 
$ar_x_d5 = explode(",",@$x_d5);
$x_d5Chk = "";
$x_d5Chk .=  RenderControl(0, 0, 5, 1) .  "<input type=\"checkbox\" name=\"x_d5[]\" value=\"1\"";
foreach ($ar_x_d5 as $cnt_x_d5) {
	if (trim($cnt_x_d5) == "1") {
		$x_d5Chk .= " checked";
		break;
	}
}
	$x_d5Chk .= ">" . "si" . RenderControl(0, 0, 5, 2);
echo $x_d5Chk;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>S</span></td>
			<td class="ewTableAltRow"><span id="cb_x_d6">
<?php 
$ar_x_d6 = explode(",",@$x_d6);
$x_d6Chk = "";
$x_d6Chk .=  RenderControl(0, 0, 5, 1) .  "<input type=\"checkbox\" name=\"x_d6[]\" value=\"1\"";
foreach ($ar_x_d6 as $cnt_x_d6) {
	if (trim($cnt_x_d6) == "1") {
		$x_d6Chk .= " checked";
		break;
	}
}
	$x_d6Chk .= ">" . "si" . RenderControl(0, 0, 5, 2);
echo $x_d6Chk;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>D</span></td>
			<td class="ewTableAltRow"><span id="cb_x_d7">
<?php 
$ar_x_d7 = explode(",",@$x_d7);
$x_d7Chk = "";
$x_d7Chk .=  RenderControl(0, 0, 5, 1) .  "<input type=\"checkbox\" name=\"x_d7[]\" value=\"1\"";
foreach ($ar_x_d7 as $cnt_x_d7) {
	if (trim($cnt_x_d7) == "1") {
		$x_d7Chk .= " checked";
		break;
	}
}
	$x_d7Chk .= ">" . "si" . RenderControl(0, 0, 5, 2);
echo $x_d7Chk;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Hora ini</span></td>
			<td class="ewTableAltRow"><span id="cb_x_hora_ini">
<input type="text" name="x_hora_ini" id="x_hora_ini" size="8" value="<?php echo FormatDateTime(@$x_hora_ini,4); ?>">
(formato HH:MM:SS 24Horas) </span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Hora fin</span></td>
			<td class="ewTableAltRow"><span id="cb_x_hora_fin">
<input type="text" name="x_hora_fin" id="x_hora_fin" size="8" value="<?php echo FormatDateTime(@$x_hora_fin,4); ?>">
(formato HH:MM:SS 24Horas) </span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>15s</span></td>
			<td class="ewTableAltRow"><span id="cb_x_x15s">
<input type="text" name="x_x15s" id="x_x15s" size="8" value="<?php echo htmlspecialchars(@$x_x15s) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>30s</span></td>
			<td class="ewTableAltRow"><span id="cb_x_x30s">
<input type="text" name="x_x30s" id="x_x30s" size="8" value="<?php echo htmlspecialchars(@$x_x30s) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>45s</span></td>
			<td class="ewTableAltRow"><span id="cb_x_x45s">
<input type="text" name="x_x45s" id="x_x45s" size="8" value="<?php echo htmlspecialchars(@$x_x45s) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>60s</span></td>
			<td class="ewTableAltRow"><span id="cb_x_x60s">
<input type="text" name="x_x60s" id="x_x60s" size="8" value="<?php echo htmlspecialchars(@$x_x60s) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='radio_tarifaslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_radio_tarifa;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio_tarifa)) return false;
	$x_id_radio_tarifa =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio_tarifa) : $x_id_radio_tarifa;
	$sFilter = str_replace("@id_radio_tarifa", AdjustSql($x_id_radio_tarifa), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_radio_tarifa"] = $row["id_radio_tarifa"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_programa"] = $row["programa"];
		$GLOBALS["x_d1"] = $row["d1"];
		$GLOBALS["x_d2"] = $row["d2"];
		$GLOBALS["x_d3"] = $row["d3"];
		$GLOBALS["x_d4"] = $row["d4"];
		$GLOBALS["x_d5"] = $row["d5"];
		$GLOBALS["x_d6"] = $row["d6"];
		$GLOBALS["x_d7"] = $row["d7"];
		$GLOBALS["x_hora_ini"] = $row["hora_ini"];
		$GLOBALS["x_hora_fin"] = $row["hora_fin"];
		$GLOBALS["x_x15s"] = $row["15s"];
		$GLOBALS["x_x30s"] = $row["30s"];
		$GLOBALS["x_x45s"] = $row["45s"];
		$GLOBALS["x_x60s"] = $row["60s"];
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
	global $x_id_radio_tarifa;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio_tarifa)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio_tarifa) : $x_id_radio_tarifa;
	$sFilter = str_replace("@id_radio_tarifa", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_radio_tarifa = @$_POST["x_id_radio_tarifa"];
		$x_id_medio = @$_POST["x_id_medio"];
		$x_programa = @$_POST["x_programa"];
		$x_d1 = @$_POST["x_d1"];
		$x_d2 = @$_POST["x_d2"];
		$x_d3 = @$_POST["x_d3"];
		$x_d4 = @$_POST["x_d4"];
		$x_d5 = @$_POST["x_d5"];
		$x_d6 = @$_POST["x_d6"];
		$x_d7 = @$_POST["x_d7"];
		$x_hora_ini = @$_POST["x_hora_ini"];
		$x_hora_fin = @$_POST["x_hora_fin"];
		$x_x15s = @$_POST["x_x15s"];
		$x_x30s = @$_POST["x_x30s"];
		$x_x45s = @$_POST["x_x45s"];
		$x_x60s = @$_POST["x_x60s"];
		$theValue = ($GLOBALS["x_id_medio"] != "") ? intval($GLOBALS["x_id_medio"]) : "NULL";
		$fieldList["`id_medio`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_programa"]) : $GLOBALS["x_programa"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`programa`"] = $theValue;
		$theValue = $GLOBALS["x_d1"][0];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$fieldList["`d1`"] = $theValue;
		$theValue = $GLOBALS["x_d2"][0];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$fieldList["`d2`"] = $theValue;
		$theValue = $GLOBALS["x_d3"][0];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$fieldList["`d3`"] = $theValue;
		$theValue = $GLOBALS["x_d4"][0];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$fieldList["`d4`"] = $theValue;
		$theValue = $GLOBALS["x_d5"][0];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$fieldList["`d5`"] = $theValue;
		$theValue = $GLOBALS["x_d6"][0];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$fieldList["`d6`"] = $theValue;
		$theValue = $GLOBALS["x_d7"][0];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$fieldList["`d7`"] = $theValue;
		$theValue = ($GLOBALS["x_hora_ini"] != "") ? " '" . $GLOBALS["x_hora_ini"] . "'" : "Null";
		$fieldList["`hora_ini`"] = $theValue;
		$theValue = ($GLOBALS["x_hora_fin"] != "") ? " '" . $GLOBALS["x_hora_fin"] . "'" : "Null";
		$fieldList["`hora_fin`"] = $theValue;
		$theValue = ($GLOBALS["x_x15s"] != "") ? doubleval($GLOBALS["x_x15s"]) : "NULL";
		$fieldList["`15s`"] = $theValue;
		$theValue = ($GLOBALS["x_x30s"] != "") ? doubleval($GLOBALS["x_x30s"]) : "NULL";
		$fieldList["`30s`"] = $theValue;
		$theValue = ($GLOBALS["x_x45s"] != "") ? doubleval($GLOBALS["x_x45s"]) : "NULL";
		$fieldList["`45s`"] = $theValue;
		$theValue = ($GLOBALS["x_x60s"] != "") ? doubleval($GLOBALS["x_x60s"]) : "NULL";
		$fieldList["`60s`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `radio_tarifas` SET ";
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
	$table = "radio_tarifas";
}
?>
