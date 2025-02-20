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
<?php include ("tarifas_detinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("tarifas_det") : GetAnonymousPriv("tarifas_det");	
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_tarifa_det = NULL;
$ox_id_tarifa_det = NULL;
$z_id_tarifa_det = NULL;
$ar_x_id_tarifa_det = NULL;
$ari_x_id_tarifa_det = NULL;
$x_id_tarifa_detList = NULL;
$x_id_tarifa_detChk = NULL;
$cbo_x_id_tarifa_det_js = NULL;
$x_id_tarifa = NULL;
$ox_id_tarifa = NULL;
$z_id_tarifa = NULL;
$ar_x_id_tarifa = NULL;
$ari_x_id_tarifa = NULL;
$x_id_tarifaList = NULL;
$x_id_tarifaChk = NULL;
$cbo_x_id_tarifa_js = NULL;
$x_pag_desde = NULL;
$ox_pag_desde = NULL;
$z_pag_desde = NULL;
$ar_x_pag_desde = NULL;
$ari_x_pag_desde = NULL;
$x_pag_desdeList = NULL;
$x_pag_desdeChk = NULL;
$cbo_x_pag_desde_js = NULL;
$x_pag_hasta = NULL;
$ox_pag_hasta = NULL;
$z_pag_hasta = NULL;
$ar_x_pag_hasta = NULL;
$ari_x_pag_hasta = NULL;
$x_pag_hastaList = NULL;
$x_pag_hastaChk = NULL;
$cbo_x_pag_hasta_js = NULL;
$x_seccion = NULL;
$ox_seccion = NULL;
$z_seccion = NULL;
$ar_x_seccion = NULL;
$ari_x_seccion = NULL;
$x_seccionList = NULL;
$x_seccionChk = NULL;
$cbo_x_seccion_js = NULL;
$x_espacio = NULL;
$ox_espacio = NULL;
$z_espacio = NULL;
$ar_x_espacio = NULL;
$ari_x_espacio = NULL;
$x_espacioList = NULL;
$x_espacioChk = NULL;
$cbo_x_espacio_js = NULL;
$x_dias = NULL;
$ox_dias = NULL;
$z_dias = NULL;
$ar_x_dias = NULL;
$ari_x_dias = NULL;
$x_diasList = NULL;
$x_diasChk = NULL;
$cbo_x_dias_js = NULL;
$x_tarifa = NULL;
$ox_tarifa = NULL;
$z_tarifa = NULL;
$ar_x_tarifa = NULL;
$ari_x_tarifa = NULL;
$x_tarifaList = NULL;
$x_tarifaChk = NULL;
$cbo_x_tarifa_js = NULL;
$x_total = NULL;
$ox_total = NULL;
$z_total = NULL;
$ar_x_total = NULL;
$ari_x_total = NULL;
$x_totalList = NULL;
$x_totalChk = NULL;
$cbo_x_total_js = NULL;
?>
<?php
$nStartRec = 0;
$nStopRec = 0;
$nTotalRecs = 0;
$nRecCount = 0;
$nRecActual = 0;
$sKeyMaster = "";
$sDbWhereMaster = "";
$sSrchAdvanced = "";
$psearch = "";
$psearchtype = "";
$sDbWhereDetail = "";
$sSrchBasic = "";
$sSrchWhere = "";
$sDbWhere = "";
$sOrderBy = "";
$sLimit = "";
$sSqlMaster = "";
$sListTrJs = "";
$bEditRow = "";
$nEditRowCnt = "";
$sDeleteConfirmMsg = "";
$bMasterRecordExist = false;
$x_id_medio = NULL;
$ox_id_medio = NULL;
$x_fecha_tarifas = NULL;
$ox_fecha_tarifas = NULL;
$x_un_color = NULL;
$ox_un_color = NULL;
$x_dos_colores = NULL;
$ox_dos_colores = NULL;
$x_full_color = NULL;
$ox_full_color = NULL;
$nDisplayRecs = "20";
$nRecRange = 10;

// Open connection to the database
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);

// Handle reset command
ResetCmd();

// Set up master detail parameters
SetUpMasterDetail();

// Set up inline edit parameters
$sAction = "";
SetUpInlineEdit($conn);

// Build filter condition
$sDbWhere = "";
if (($ewCurSec & ewAllowList) != ewAllowList) {
	$sDbWhere = "(0=1)";
}
if ($sDbWhereDetail != "") {
	if ($sDbWhere != "") $sDbWhere .= " AND ";
	$sDbWhere .= "(" . $sDbWhereDetail . ")";
}
if ($sSrchWhere != "") {
	if ($sDbWhere != "") $sDbWhere .= " AND ";
	$sDbWhere .= "(" . $sSrchWhere . ")";
}

// Set up sorting order
$sOrderBy = "";
SetUpSortOrder();
$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sDbWhere, $sOrderBy, $sLimit);

// echo $sSql . "<br>"; // Uncomment to show SQL for debugging
// Build master record SQL

if ($sDbWhereMaster != "") {
	$sSqlMaster = ewBuildSql(ewSqlMasterSelect, ewSqlMasterWhere, ewSqlMasterGroupBy, ewSqlMasterHaving, ewSqlMasterOrderBy, $sDbWhereMaster, "");
	$rs = phpmkr_query($sSqlMaster, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSqlMaster);
	$bMasterRecordExist = (phpmkr_num_rows($rs) > 0);
	if (!$bMasterRecordExist) {
		$_SESSION[ewSessionTblMasterWhere] = "";
		$_SESSION[ewSessionTblDetailWhere] = "";
		$_SESSION[ewSessionMessage] = "No se encontraron registros";
		phpmkr_free_result($rs);
		phpmkr_db_close($conn);
		header("Location: tarifaslist.php");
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
<script type="text/javascript">
<!--
EW_dateSep = "/"; // set date separator
EW_UploadAllowedFileExt = "gif,jpg,jpeg,bmp,png,doc,xls,pdf,zip"; // allowed upload file extension

//-->
</script>
<script type="text/javascript">
<!--
function EW_checkMyForm(EW_this) {
if (EW_this.x_pag_desde && !EW_checkinteger(EW_this.x_pag_desde.value)) {
	if (!EW_onError(EW_this, EW_this.x_pag_desde, "TEXT", "Entero Incorrecto - Pagina desde"))
		return false; 
}
if (EW_this.x_pag_hasta && !EW_checkinteger(EW_this.x_pag_hasta.value)) {
	if (!EW_onError(EW_this, EW_this.x_pag_hasta, "TEXT", "Entero Incorrecto - Pagina hasta"))
		return false; 
}
if (EW_this.x_tarifa && !EW_checknumber(EW_this.x_tarifa.value)) {
	if (!EW_onError(EW_this, EW_this.x_tarifa, "TEXT", "Número de Punto Flotante Incorrecto - Tarifa"))
		return false; 
}
return true;
}

//-->
</script>
<script type="text/javascript">
<!--
var firstrowoffset = 1; // first data row start at
var tablename = 'ewlistmain'; // table name
var lastrowoffset = 0; // footer row
var usecss = true; // use css
var rowclass = 'ewTableRow'; // row class
var rowaltclass = 'ewTableAltRow'; // row alternate class
var rowmoverclass = 'ewTableHighlightRow'; // row mouse over class
var rowselectedclass = 'ewTableSelectRow'; // row selected class
var roweditclass = 'ewTableEditRow'; // row edit class
var rowcolor = '#FFFFFF'; // row color
var rowaltcolor = '#F5F5F5'; // row alternate color
var rowmovercolor = '#DDEEFF'; // row mouse over color
var rowselectedcolor = '#DDEEFF'; // row selected color
var roweditcolor = '#DDEEFF'; // row edit color

//-->
</script>
<script type="text/javascript">
<!--
	var EW_DHTMLEditors = [];

//-->
</script>
<?php
if ($sDbWhereMaster != "") {
	if ($bMasterRecordExist) { ?>
<p><span class="phpmaker">Registro Maestro: Tarifas Prensa
<br><a href="tarifaslist.php">Volver a la página maestra</a></span>
</p>
<table class="ewTable">
	<tr class="ewTableHeader">
		<td valign="top"><span>Medio</span></td>
		<td valign="top"><span>Ultima Actualizacion</span></td>
		<td valign="top"><span>Un color</span></td>
		<td valign="top"><span>Dos colores</span></td>
		<td valign="top"><span>Full color</span></td>
	</tr>
	<tr class="ewTableSelectRow">
<?php
		$row = phpmkr_fetch_array($rs);
		$x_id_tarifa = $row["id_tarifa"];
		$x_id_medio = $row["id_medio"];
		$x_fecha_tarifas = $row["fecha_tarifas"];
		$x_un_color = $row["un_color"];
		$x_dos_colores = $row["dos_colores"];
		$x_full_color = $row["full_color"];
?>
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
<?php echo FormatDateTime($x_fecha_tarifas,6); ?>
</span></td>
		<td><span>
<?php echo $x_un_color; ?>
</span></td>
		<td><span>
<?php echo $x_dos_colores; ?>
</span></td>
		<td><span>
<?php echo $x_full_color; ?>
</span></td>
	</tr>
</table>
<br>
<?php
	}
	phpmkr_free_result($rs);
}
?>
<?php

// Set up recordset
$rs = phpmkr_query($sSql, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
$nTotalRecs = phpmkr_num_rows($rs);
if ($nDisplayRecs <= 0) { // Display all records
	$nDisplayRecs = $nTotalRecs;
}
$nStartRec = 1;
SetUpStartRec(); // Set up start record position
?>
<?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
<p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage]; ?></span></p>
<?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
<div align="right">
<table class="ewListAdd">
	<tr>
		<td>
		<button type="button" onclick="javascript:window.location='tarifas_detadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td>
	</tr>
</table>
</div>
<?php } ?>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Detalles</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form name="ftarifas_detlist" id="ftarifas_detlist" action="tarifas_detlist.php" method="post">
<table id="ewlistmain" class="ewTable">
	<!-- Table header -->
	<tr class="ewTableHeader">
		<td valign="top"><span>
	<a href="tarifas_detlist.php?order=<?php echo urlencode("pag_desde"); ?>">
	Pagina desde<?php if (@$_SESSION[ewSessionTblSort . "_x_pag_desde"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_pag_desde"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="tarifas_detlist.php?order=<?php echo urlencode("pag_hasta"); ?>">
	Pagina hasta<?php if (@$_SESSION[ewSessionTblSort . "_x_pag_hasta"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_pag_hasta"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="tarifas_detlist.php?order=<?php echo urlencode("seccion"); ?>">
	Seccion<?php if (@$_SESSION[ewSessionTblSort . "_x_seccion"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_seccion"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="tarifas_detlist.php?order=<?php echo urlencode("espacio"); ?>">
	Espacio<?php if (@$_SESSION[ewSessionTblSort . "_x_espacio"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_espacio"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="tarifas_detlist.php?order=<?php echo urlencode("dias"); ?>">
	Dias<?php if (@$_SESSION[ewSessionTblSort . "_x_dias"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_dias"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="tarifas_detlist.php?order=<?php echo urlencode("tarifa"); ?>">
	Tarifa<?php if (@$_SESSION[ewSessionTblSort . "_x_tarifa"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_tarifa"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
<td width="16">&nbsp;</td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td width="16">&nbsp;</td>
<?php } ?>
	</tr>
<?php

// Set the last record to display
$nStopRec = $nStartRec + $nDisplayRecs - 1;

// Move to the first record
$nRecCount = $nStartRec - 1;
if (phpmkr_num_rows($rs) > 0) {
	phpmkr_data_seek($rs, $nStartRec -1);
}
$nEditRowCnt = 0;
$nRecActual = 0;
while (($row = @phpmkr_fetch_array($rs)) && ($nRecCount < $nStopRec)) {
	$nRecCount = $nRecCount + 1;
	if ($nRecCount >= $nStartRec) {
		$nRecActual++;

		// Set row color
		$sItemRowClass = " class=\"ewTableRow\"";
		$sListTrJs = " onmouseover='ew_mouseover(this);' onmouseout='ew_mouseout(this);' onclick='ew_click(this);'";

		// Display alternate color for rows
		if ($nRecCount % 2 != 1) {
			$sItemRowClass = " class=\"ewTableAltRow\"";
		}
		$x_id_tarifa_det = $row["id_tarifa_det"];
		$x_id_tarifa = $row["id_tarifa"];
		$x_pag_desde = $row["pag_desde"];
		$x_pag_hasta = $row["pag_hasta"];
		$x_seccion = $row["seccion"];
		$x_espacio = $row["espacio"];
		$x_dias = $row["dias"];
		$x_tarifa = $row["tarifa"];
		$x_total = $row["total"];
	$bEditRow = (($_SESSION[ewSessionTblKey ."_id_tarifa_det"] == ((get_magic_quotes_gpc())? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det)) && ($nEditRowCnt == 0));
	if ($bEditRow) {
		$nEditRowCnt++;
		$sItemRowClass = " class=\"ewTableEditRow\"";
		$sListTrJs = " onmouseover='this.edit=true;ew_mouseover(this);' onmouseout='ew_mouseout(this);' onclick='ew_click(this);'";
	}
?>
	<!-- Table body -->
	<tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
<?php if ($bEditRow) { ?>
<input type="hidden" id="x_id_tarifa_det" name="x_id_tarifa_det" value="<?php echo @$x_id_tarifa_det; ?>">
<?php } ?>
		<!-- pag_desde -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<input type="text" name="x_pag_desde" id="x_pag_desde" size="4" value="<?php echo htmlspecialchars(@$x_pag_desde) ?>">
<?php }else{ ?>
<?php echo $x_pag_desde; ?>
<?php } ?>
</span></td>
		<!-- pag_hasta -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<input type="text" name="x_pag_hasta" id="x_pag_hasta" size="4" value="<?php echo htmlspecialchars(@$x_pag_hasta) ?>">
<?php }else{ ?>
<?php echo $x_pag_hasta; ?>
<?php } ?>
</span></td>
		<!-- seccion -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<input type="text" name="x_seccion" id="x_seccion" size="30" maxlength="250" value="<?php echo htmlspecialchars(@$x_seccion) ?>">
<?php }else{ ?>
<?php echo $x_seccion; ?>
<?php } ?>
</span></td>
		<!-- espacio -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<?php
$x_espacioList = "<select id='x_espacio' name='x_espacio'>";
$x_espacioList .= "<option value=''>Por favor Seleccione</option>";
	$x_espacioList .= "<option value=\"1\"";
	if (@$x_espacio == "1") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Página Completa" . "</option>";
	$x_espacioList .= "<option value=\"2\"";
	if (@$x_espacio == "2") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "1/2 Página" . "</option>";
	$x_espacioList .= "<option value=\"3\"";
	if (@$x_espacio == "3") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "1/4 Página" . "</option>";
	$x_espacioList .= "<option value=\"4\"";
	if (@$x_espacio == "4") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 1\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"5\"";
	if (@$x_espacio == "5") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 2\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"6\"";
	if (@$x_espacio == "6") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 3\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"7\"";
	if (@$x_espacio == "7") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 4\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"8\"";
	if (@$x_espacio == "8") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 5\"/6Col" . "</option>";
$x_espacioList .= "</select>";
echo $x_espacioList;
?>
<?php }else{ ?>
<?php
switch ($x_espacio) {
	case "1":
		$sTmp = "Página Completa";
		break;
	case "2":
		$sTmp = "1/2 Página";
		break;
	case "3":
		$sTmp = "1/4 Página";
		break;
	case "4":
		$sTmp = "Cintillo 1\"/6Col";
		break;
	case "5":
		$sTmp = "Cintillo 2\"/6Col";
		break;
	case "6":
		$sTmp = "Cintillo 3\"/6Col";
		break;
	case "7":
		$sTmp = "Cintillo 4\"/6Col";
		break;
	case "8":
		$sTmp = "Cintillo 5\"/6Col";
		break;
	default:
		$sTmp = "";
}
$ox_espacio = $x_espacio; // Backup original value
$x_espacio = $sTmp;
?>
<?php echo $x_espacio; ?>
<?php $x_espacio = $ox_espacio; // Restore original value ?>
<?php } ?>
</span></td>
		<!-- dias -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<?php
$x_diasList = "<select id='x_dias' name='x_dias'>";
$x_diasList .= "<option value=''>Por favor Seleccione</option>";
	$x_diasList .= "<option value=\"1\"";
	if (@$x_dias == "1") {
		$x_diasList .= " selected";
	}
	$x_diasList .= ">" . "Todos los dias" . "</option>";
	$x_diasList .= "<option value=\"2\"";
	if (@$x_dias == "2") {
		$x_diasList .= " selected";
	}
	$x_diasList .= ">" . "Lunes a Sabado" . "</option>";
	$x_diasList .= "<option value=\"3\"";
	if (@$x_dias == "3") {
		$x_diasList .= " selected";
	}
	$x_diasList .= ">" . "Domingos" . "</option>";
$x_diasList .= "</select>";
echo $x_diasList;
?>
<?php }else{ ?>
<?php
switch ($x_dias) {
	case "1":
		$sTmp = "Todos los dias";
		break;
	case "2":
		$sTmp = "Lunes a Sabado";
		break;
	case "3":
		$sTmp = "Domingos";
		break;
	default:
		$sTmp = "";
}
$ox_dias = $x_dias; // Backup original value
$x_dias = $sTmp;
?>
<?php echo $x_dias; ?>
<?php $x_dias = $ox_dias; // Restore original value ?>
<?php } ?>
</span></td>
		<!-- tarifa -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<input type="text" name="x_tarifa" id="x_tarifa" size="5" value="<?php echo htmlspecialchars(@$x_tarifa) ?>">
<?php }else{ ?>
<?php echo $x_tarifa; ?>
<?php } ?>
</span></td>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
<td nowarp="nowarp" width="16"><span class="phpmaker">
<?php if ($_SESSION[ewSessionTblKey ."_id_tarifa_det"] == ((get_magic_quotes_gpc())? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det)) { ?>
	<div style="width:40px;"><a href="" onClick="if (EW_checkMyForm(document.ftarifas_detlist)) document.ftarifas_detlist.submit();return false;"><img src="images/ok.gif" class="icon"/></a> <a href="tarifas_detlist.php?a=cancel"><img src="images/cancel.gif" class="icon"/></a></div>
	<input type="hidden" name="a_list" value="update">
<?php } else { ?>
	<a href="<?php if ($x_id_tarifa_det != "") {echo "tarifas_detlist.php?a=edit&id_tarifa_det=" . urlencode($x_id_tarifa_det); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/edit.gif" class="icon"/></a>
<?php } ?>
</span></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_tarifa_det != "") {echo "tarifas_detdelete.php?id_tarifa_det=" . urlencode($x_id_tarifa_det); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/delete.gif" class="icon"/></a></span></td>
<?php } ?>
	</tr>
<?php
	}
}
?>
</table>
</form>
<?php if (strtolower($sAction) == "edit") { ?>
<?php } ?>
<?php
}

// Close recordset and connection
phpmkr_free_result($rs);
phpmkr_db_close($conn);
?>
<form action="tarifas_detlist.php" name="ewpagerform" id="ewpagerform">
<table>
	<tr>
		<td nowrap>
<?php
if ($nTotalRecs > 0) {
	$rsEof = ($nTotalRecs < ($nStartRec + $nDisplayRecs));
	$PrevStart = $nStartRec - $nDisplayRecs;
	if ($PrevStart < 1) { $PrevStart = 1; }
	$NextStart = $nStartRec + $nDisplayRecs;
	if ($NextStart > $nTotalRecs) { $NextStart = $nStartRec ; }
	$LastStart = intval(($nTotalRecs-1)/$nDisplayRecs)*$nDisplayRecs+1;
	?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker">Página&nbsp;</span></td>
<!--first page button-->
	<?php if ($nStartRec == 1) { ?>
	<td><img src="images/firstdisab.gif" alt="Primera" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="tarifas_detlist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="tarifas_detlist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="tarifas_detlist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="tarifas_detlist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;de <?php echo intval(($nTotalRecs-1)/$nDisplayRecs+1);?></span></td>
	</tr></table>
	<?php if ($nStartRec > $nTotalRecs) { $nStartRec = $nTotalRecs; }
	$nStopRec = $nStartRec + $nDisplayRecs - 1;
	$nRecCount = $nTotalRecs - 1;
	if ($rsEof) { $nRecCount = $nTotalRecs; }
	if ($nStopRec > $nRecCount) { $nStopRec = $nRecCount; } ?>
	<span class="phpmaker">Registro <?php echo $nStartRec; ?> a <?php echo $nStopRec; ?> de <?php echo $nTotalRecs; ?></span>
<?php } else { ?>
	<?php if (($ewCurSec & ewAllowList) == ewAllowList) { ?>
	<?php if ($sSrchWhere == "0=101") { ?>
	<span class="phpmaker"></span>
	<?php } else { ?>
	<span class="phpmaker">No se encontraron registros</span>
	<?php } ?>
	<?php } else { ?>
	<span class="phpmaker">No tiene permisos para consultar esta página</span>
	<?php  } ?>
<?php } ?>
		</td>
	</tr>
</table>
</form>
<?php include ("footer.php") ?>
<?php

//-------------------------------------------------------------------------------
// Function SetUpMasterDetail
// - Set up Master Detail criteria based on querystring parameter key_m
// - Variables setup: sDbWhereMaster, Session("TblMasterkey"), sDbWhereDetail, Session(TblDetailWhere)

function SetUpMasterDetail()
{
	global $sDbWhereMaster;
	global $sDbWhereDetail;
	global $sKeyMaster;
	global $nStartRec;
	global $x_id_tarifa;

	// Get the keys for master table
	if (strlen(@$_GET[ewTblShowMaster]) > 0) {

		// Reset start record counter (new master key)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
		$sDbWhereMaster = ewSqlMasterFilter;
		$sDbWhereDetail = ewSqlDetailFilter;	
		$x_id_tarifa = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["id_tarifa"]) : @$_GET["id_tarifa"]; // Load parameter from QueryString
		if (is_numeric($x_id_tarifa)) { 
			$sDbWhereMaster = str_replace("@id_tarifa", AdjustSql($x_id_tarifa), $sDbWhereMaster); // Replace key value
			$sDbWhereDetail = str_replace("@id_tarifa", AdjustSql($x_id_tarifa), $sDbWhereDetail); // Replace key value
		$_SESSION[ewSessionTblMasterKey . "_id_tarifa"] = $x_id_tarifa; // Save master key Value
		} else {
			$sDbWhereMaster = "0=1";
			$sDbWhereDetail = "0=1";
		}
		$_SESSION[ewSessionTblMasterWhere] = $sDbWhereMaster;
		$_SESSION[ewSessionTblDetailWhere] = $sDbWhereDetail;
	} else {
		$sDbWhereMaster = @$_SESSION[ewSessionTblMasterWhere];
		$sDbWhereDetail = @$_SESSION[ewSessionTblDetailWhere];
	}
}

//-------------------------------------------------------------------------------
// Function SetUpInlineEdit
// - Set up Inline Edit parameters based on querystring parameters a & key
// - Variables setup: sAction, sKey, Session(TblKeyName)

function SetUpInlineEdit($conn)
{
	global $x_id_tarifa_det;
	global $bInlineEdit;
	global $sAction;
	global $ewCurSec;

	// Get the keys for master table
	if (strlen(@$_GET["a"]) > 0) {
		$sAction = @$_GET["a"];
		if (strtolower($sAction) == "edit") { // Change to Inline Edit Mode
			if(($ewCurSec & ewAllowEdit) != ewAllowEdit) {
			ob_end_clean();
			header("Location: login.php");
			exit();
			}
			$bInlineEdit = true;
			if (strlen(@$_GET["id_tarifa_det"]) > 0) {
				$x_id_tarifa_det = $_GET["id_tarifa_det"];
			} else {
				$bInlineEdit = false;
			}
			if ($bInlineEdit) {
				if (LoadData($conn)) {
					$_SESSION[ewSessionTblKey . "_id_tarifa_det"] = $x_id_tarifa_det; // Set up Inline Edit key
				}
			}
		} elseif (strtolower($sAction) == "cancel") { // Switch out of Inline Edit Mode
			$_SESSION[ewSessionTblKey . "_id_tarifa_det"] = ""; // Clear Inline Edit key
		}
	} else {
		$sAction = @$_POST["a_list"];
		if (strtolower($sAction) == "update") { // Update Record

			// Get fields from form
			$GLOBALS["x_id_tarifa_det"] = @$_POST["x_id_tarifa_det"];
			$GLOBALS["x_id_tarifa"] = @$_POST["x_id_tarifa"];
			$GLOBALS["x_pag_desde"] = @$_POST["x_pag_desde"];
			$GLOBALS["x_pag_hasta"] = @$_POST["x_pag_hasta"];
			$GLOBALS["x_seccion"] = @$_POST["x_seccion"];
			$GLOBALS["x_espacio"] = @$_POST["x_espacio"];
			$GLOBALS["x_dias"] = @$_POST["x_dias"];
			$GLOBALS["x_tarifa"] = @$_POST["x_tarifa"];
			$GLOBALS["x_total"] = @$_POST["x_total"];
			if ($_SESSION[ewSessionTblKey ."_id_tarifa_det"] == ((get_magic_quotes_gpc())? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det)) {
				if (InlineEditData($conn)) {
					$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
				}
			}
		}
		$_SESSION[ewSessionTblKey . "_id_tarifa_det"] = ""; // Clear Inline Edit key
	}
}

//-------------------------------------------------------------------------------
// Function ResetSearch
// - Clear all search parameters

function ResetSearch() 
{

	// Clear search where
	$sSrchWhere = "";
	$_SESSION[ewSessionTblSearchWhere] = $sSrchWhere;

	// Clear advanced search parameters
	$_SESSION[ewSessionTblAdvSrch . "_x_id_tarifa_det"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_tarifa"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_pag_desde"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_pag_hasta"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_seccion"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_espacio"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_dias"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_tarifa"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_total"] = "";
	$_SESSION[ewSessionTblBasicSrch] = "";
	$_SESSION[ewSessionTblBasicSrchType] = "";
}

//-------------------------------------------------------------------------------
// Function RestoreSearch
// - Restore all search parameters
//

function RestoreSearch()
{

	// Restore advanced search settings
	$GLOBALS["x_id_tarifa_det"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_tarifa_det"];
	$GLOBALS["x_id_tarifa"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_tarifa"];
	$GLOBALS["x_pag_desde"] = @$_SESSION[ewSessionTblAdvSrch . "_x_pag_desde"];
	$GLOBALS["x_pag_hasta"] = @$_SESSION[ewSessionTblAdvSrch . "_x_pag_hasta"];
	$GLOBALS["x_seccion"] = @$_SESSION[ewSessionTblAdvSrch . "_x_seccion"];
	$GLOBALS["x_espacio"] = @$_SESSION[ewSessionTblAdvSrch . "_x_espacio"];
	$GLOBALS["x_dias"] = @$_SESSION[ewSessionTblAdvSrch . "_x_dias"];
	$GLOBALS["x_tarifa"] = @$_SESSION[ewSessionTblAdvSrch . "_x_tarifa"];
	$GLOBALS["x_total"] = @$_SESSION[ewSessionTblAdvSrch . "_x_total"];
	$GLOBALS["psearch"] = @$_SESSION[ewSessionTblBasicSrch];
	$GLOBALS["psearchtype"] = @$_SESSION[ewSessionTblBasicSrchType];
}

//-------------------------------------------------------------------------------
// Function SetUpSortOrder
// - Set up Sort parameters based on Sort Links clicked
// - Variables setup: sOrderBy, Session(TblOrderBy), Session(Tbl_Field_Sort)

function SetUpSortOrder()
{
	global $sOrderBy;
	global $sDefaultOrderBy;

	// Check for an Order parameter
	if (strlen(@$_GET["order"]) > 0) {
		$sOrder = @$_GET["order"];

		// Field `pag_desde`
		if ($sOrder == "pag_desde") {
			$sSortField = "`pag_desde`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_pag_desde"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_pag_desde"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_pag_desde"] != "") { @$_SESSION[ewSessionTblSort . "_x_pag_desde"] = ""; }
		}

		// Field `pag_hasta`
		if ($sOrder == "pag_hasta") {
			$sSortField = "`pag_hasta`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_pag_hasta"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_pag_hasta"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_pag_hasta"] != "") { @$_SESSION[ewSessionTblSort . "_x_pag_hasta"] = ""; }
		}

		// Field `seccion`
		if ($sOrder == "seccion") {
			$sSortField = "`seccion`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_seccion"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_seccion"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_seccion"] != "") { @$_SESSION[ewSessionTblSort . "_x_seccion"] = ""; }
		}

		// Field `espacio`
		if ($sOrder == "espacio") {
			$sSortField = "`espacio`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_espacio"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_espacio"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_espacio"] != "") { @$_SESSION[ewSessionTblSort . "_x_espacio"] = ""; }
		}

		// Field `dias`
		if ($sOrder == "dias") {
			$sSortField = "`dias`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_dias"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_dias"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_dias"] != "") { @$_SESSION[ewSessionTblSort . "_x_dias"] = ""; }
		}

		// Field `tarifa`
		if ($sOrder == "tarifa") {
			$sSortField = "`tarifa`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_tarifa"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_tarifa"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_tarifa"] != "") { @$_SESSION[ewSessionTblSort . "_x_tarifa"] = ""; }
		}
		$_SESSION[ewSessionTblOrderBy] = $sSortField . " " . $sThisSort;
		$_SESSION[ewSessionTblStartRec] = 1;
	}
	$sOrderBy = @$_SESSION[ewSessionTblOrderBy];
	if ($sOrderBy == "") {
		if (ewSqlOrderBy != "" && ewSqlOrderBySessions != "") {
			$sOrderBy = ewSqlOrderBy;
			@$_SESSION[ewSessionTblOrderBy] = $sOrderBy;
			$arOrderBy = explode(",", ewSqlOrderBySessions);
			for($i=0; $i<count($arOrderBy); $i+=2) {
				@$_SESSION[ewSessionTblSort . "_" . $arOrderBy[$i]] = $arOrderBy[$i+1];
			}
		}
	}
}

//-------------------------------------------------------------------------------
// Function SetUpStartRec
//- Set up Starting Record parameters based on Pager Navigation
// - Variables setup: nStartRec

function SetUpStartRec()
{

	// Check for a START parameter
	global $nStartRec;
	global $nDisplayRecs;
	global $nTotalRecs;
	if (strlen(@$_GET[ewTblStartRec]) > 0) {
		$nStartRec = @$_GET[ewTblStartRec];
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	} elseif (strlen(@$_GET["pageno"]) > 0) {
		$nPageNo = @$_GET["pageno"];
		if (is_numeric($nPageNo)) {
			$nStartRec = ($nPageNo-1)*$nDisplayRecs+1;
			if ($nStartRec <= 0) {
				$nStartRec = 1;
			} elseif ($nStartRec >= intval(($nTotalRecs-1)/$nDisplayRecs)*$nDisplayRecs+1) {
				$nStartRec = intval(($nTotalRecs-1)/$nDisplayRecs)*$nDisplayRecs+1;
			}
			$_SESSION[ewSessionTblStartRec] = $nStartRec;
		} else {
			$nStartRec = @$_SESSION[ewSessionTblStartRec];
		}
	} else {
		$nStartRec = @$_SESSION[ewSessionTblStartRec];
	}

	// Check if correct start record counter
	if (!(is_numeric($nStartRec)) || ($nStartRec == "")) { // Avoid invalid start record counter
		$nStartRec = 1; // Reset start record counter
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	} elseif ($nStartRec > $nTotalRecs) { // Avoid starting record > total records
		$nStartRec = intval(($nTotalRecs-1)/$nDisplayRecs)*$nDisplayRecs+1; // Point to last page first record
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}

//-------------------------------------------------------------------------------
// Function ResetCmd
// - Clear list page parameters
// - RESET: reset search parameters
// - RESETALL: reset search & master/detail parameters
// - RESETSORT: reset sort parameters

function ResetCmd()
{

	// Get Reset command
	if (strlen(@$_GET["cmd"]) > 0) {
		$sCmd = @$_GET["cmd"];
		if (strtolower($sCmd) == "reset") { // Reset search criteria
			ResetSearch();
		} elseif (strtolower($sCmd) == "resetall") { // Reset search criteria and session vars
			ResetSearch();
			$_SESSION[ewSessionTblMasterWhere] = ""; // Clear master criteria
			$sDbWhereMaster = "";
			$_SESSION[ewSessionTblDetailWhere] = ""; // Clear detail criteria
			$sDbWhereDetail = "";
			$_SESSION[ewSessionTblMasterKey . "_id_tarifa"] = ""; // Clear master key value
		} elseif (strtolower($sCmd) == "resetsort") { // Reset sort criteria
			$sOrderBy = "";
			$_SESSION[ewSessionTblOrderBy] = $sOrderBy;
			if (@$_SESSION[ewSessionTblSort . "_x_pag_desde"] != "") { $_SESSION[ewSessionTblSort . "_x_pag_desde"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_pag_hasta"] != "") { $_SESSION[ewSessionTblSort . "_x_pag_hasta"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_seccion"] != "") { $_SESSION[ewSessionTblSort . "_x_seccion"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_espacio"] != "") { $_SESSION[ewSessionTblSort . "_x_espacio"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_dias"] != "") { $_SESSION[ewSessionTblSort . "_x_dias"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_tarifa"] != "") { $_SESSION[ewSessionTblSort . "_x_tarifa"] = ""; }
		}

		// Reset start position (Reset command)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}
?>
<?php

//-------------------------------------------------------------------------------
// Function LoadData
// - Variables setup: field variables

function LoadData($conn)
{
	global $x_id_tarifa_det;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa_det)) return false;
	$x_id_tarifa_det =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det;
	$sFilter = str_replace("@id_tarifa_det", AdjustSql($x_id_tarifa_det), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_tarifa_det"] = $row["id_tarifa_det"];
		$GLOBALS["x_id_tarifa"] = $row["id_tarifa"];
		$GLOBALS["x_pag_desde"] = $row["pag_desde"];
		$GLOBALS["x_pag_hasta"] = $row["pag_hasta"];
		$GLOBALS["x_seccion"] = $row["seccion"];
		$GLOBALS["x_espacio"] = $row["espacio"];
		$GLOBALS["x_dias"] = $row["dias"];
		$GLOBALS["x_tarifa"] = $row["tarifa"];
		$GLOBALS["x_total"] = $row["total"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function EditData
// - Variables used: field variables

function InlineEditData($conn)
{
	global $x_id_tarifa_det;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa_det)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det;
	$sFilter = str_replace("@id_tarifa_det", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_pag_desde = @$_POST["x_pag_desde"];
		$x_pag_hasta = @$_POST["x_pag_hasta"];
		$x_seccion = @$_POST["x_seccion"];
		$x_espacio = @$_POST["x_espacio"];
		$x_dias = @$_POST["x_dias"];
		$x_tarifa = @$_POST["x_tarifa"];
		$theValue = ($GLOBALS["x_pag_desde"] != "") ? intval($GLOBALS["x_pag_desde"]) : "NULL";
		$fieldList["`pag_desde`"] = $theValue;
		$theValue = ($GLOBALS["x_pag_hasta"] != "") ? intval($GLOBALS["x_pag_hasta"]) : "NULL";
		$fieldList["`pag_hasta`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_seccion"]) : $GLOBALS["x_seccion"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`seccion`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_espacio"]) : $GLOBALS["x_espacio"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`espacio`"] = $theValue;
		$theValue = ($GLOBALS["x_dias"] != "") ? intval($GLOBALS["x_dias"]) : "NULL";
		$fieldList["`dias`"] = $theValue;
		$theValue = ($GLOBALS["x_tarifa"] != "") ? doubleval($GLOBALS["x_tarifa"]) : "NULL";
		$fieldList["`tarifa`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `tarifas_det` SET ";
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
	$table = "tarifas_det";
}
?>
