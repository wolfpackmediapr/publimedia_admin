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
<?php include ("cliente_radioinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("cliente_radio") : GetAnonymousPriv("cliente_radio");	
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_radio = NULL;
$ox_id_radio = NULL;
$z_id_radio = NULL;
$ar_x_id_radio = NULL;
$ari_x_id_radio = NULL;
$x_id_radioList = NULL;
$x_id_radioChk = NULL;
$cbo_x_id_radio_js = NULL;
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
$x_programa = NULL;
$ox_programa = NULL;
$z_programa = NULL;
$ar_x_programa = NULL;
$ari_x_programa = NULL;
$x_programaList = NULL;
$x_programaChk = NULL;
$cbo_x_programa_js = NULL;
$x_resumen = NULL;
$ox_resumen = NULL;
$z_resumen = NULL;
$ar_x_resumen = NULL;
$ari_x_resumen = NULL;
$x_resumenList = NULL;
$x_resumenChk = NULL;
$cbo_x_resumen_js = NULL;
$x_id_cliente = NULL;
$ox_id_cliente = NULL;
$z_id_cliente = NULL;
$ar_x_id_cliente = NULL;
$ari_x_id_cliente = NULL;
$x_id_clienteList = NULL;
$x_id_clienteChk = NULL;
$cbo_x_id_cliente_js = NULL;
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
$nDisplayRecs = "20";
$nRecRange = 10;

// Open connection to the database
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);

// Handle reset command
ResetCmd();

// Get search criteria for Advanced Search
SetUpAdvancedSearch();

// Build search criteria
if ($sSrchAdvanced != "") {
	if ($sSrchWhere != "") $sSrchWhere .= " AND ";
	$sSrchWhere .= "(" . $sSrchAdvanced . ")"; // Advanced Search
	$sLimit = "";
}
if ($sSrchBasic != "") {
	if ($sSrchWhere != "") $sSrchWhere .= " AND ";
	$sSrchWhere .= "(" . $sSrchBasic . ")"; // Basic Search
}

// Save search criteria
if ($sSrchWhere != "") {
	$_SESSION[ewSessionTblSearchWhere] = $sSrchWhere;

	// Reset start record counter (new search)
	$nStartRec = 1;
	$_SESSION[ewSessionTblStartRec] = $nStartRec;
} else {
	$sSrchWhere = @$_SESSION[ewSessionTblSearchWhere];
	RestoreSearch();
}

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
?>
<?php include ("header.php") ?>
<script type="text/javascript">
<!--
EW_LookupFn = "ewlookup.php"; // ewlookup file name
EW_AddOptFn = "ewaddopt.php"; // ewaddopt.php file name

//-->
</script>
<script type="text/javascript" src="ewp.js"></script>
<script type ="text/javascript" src="ewast.js"></script>
<script type="text/javascript">
<!--
EW_dateSep = "/"; // set date separator
EW_UploadAllowedFileExt = "gif,jpg,jpeg,bmp,png,doc,xls,pdf,zip"; // allowed upload file extension

//-->
</script>
<script type="text/javascript">
<!--
function EW_checkMyForm2(EW_this) {
if (!EW_checkusdate(EW_this.x_fecha.value)) {
	if (!EW_onError(EW_this, EW_this.x_fecha, "TEXT", "Fecha incorrecta, formato = mm/dd/yyyy - Fecha"))
		return false; 
}
	for (var i=0;i<EW_this.elements.length;i++) {
		var elem = EW_this.elements[i];
		if (elem.name.substring(0,2) == "s_" || elem.name.substring(0,3) == "sv_")
			elem.value = "";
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
<link rel="stylesheet" type="text/css" media="all" href="calendar/calendar-win2k-1.css" title="win2k-1" />
<script type="text/javascript" src="calendar/calendar.js"></script>
<script type="text/javascript" src="calendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="calendar/calendar-setup.js"></script>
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
<form id="fcliente_radiolistsrch" name="fcliente_radiolistsrch" action="cliente_radiolist.php"  onSubmit="return EW_checkMyForm2(this);" >
<input type="hidden" name="a_search" value="E">
<table class="ewBasicSearch" width="100%">
	<tr>
	  <td colspan="2" class="ewTableHeader">Busqueda R&aacute;pida </td>
    </tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Medio</span><input type="hidden" name="z_id_medio" value="=,,"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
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
</span></td>
			</tr></table>
			</td>
		</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Fecha</span><input type="hidden" name="z_fecha" value="BETWEEN,','"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<input type="text" name="x_fecha" id="x_fecha" size="8" value="<?php echo FormatDateTime(@$x_fecha,6); ?>">
&nbsp;<img src="images/ew_calendar.gif" id="cx_fecha" alt="Seleccione una fecha" style="cursor:pointer;cursor:hand;">
<script type="text/javascript">
Calendar.setup(
{
inputField : "x_fecha", // ID of the input field
ifFormat : "%m/%d/%Y", // the date format
button : "cx_fecha" // ID of the button
}
);
</script>
</span></td>
				<td><span class="ewSearchOpr"><input type="hidden" name="w_fecha" value="AND,','"></span></td>
				<td><span class="phpmaker">
<input type="text" name="y_fecha" id="y_fecha" size="8" value="<?php echo FormatDateTime(@$y_fecha,6); ?>">
&nbsp;<img src="images/ew_calendar.gif" id="cy_fecha" alt="Seleccione una fecha" style="cursor:pointer;cursor:hand;">
<script type="text/javascript">
Calendar.setup(
{
inputField : "y_fecha", // ID of the input field
ifFormat : "%m/%d/%Y", // the date format
button : "cy_fecha" // ID of the button
}
);
</script>
</span></td>
			</tr></table>
			</td>
		</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Programa</span><input type="hidden" name="z_programa" value="LIKE,'%,%'"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<div><input type="text" name="x_programa" id="x_programa" size="30" value="<?php echo @$x_programa;?>" onblur="EW_astHideDiv('as_x_programa');" onkeydown="EW_astOnKeyDown('x_programa', 'as_x_programa', event);" onkeypress="return EW_astOnKeyPress(event);" onkeyup="EW_astOnKeyUp('x_programa', 'as_x_programa', event);" autocomplete="off"></div>
<div class='ewAstList' style='visibility:hidden' id='as_x_programa'></div>
<input type="hidden" id="sv_x_programa" name="sv_x_programa" value="">
<?php
	$sSqlWrk = "SELECT DISTINCT `programa`, '' FROM `radio_programas` WHERE (`programa` LIKE '@FILTER_VALUE%')";
	$sSqlWrk .= " ORDER BY `programa` ";
	$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_programa" value="<?php echo $sSqlWrk; ?>">
</span></td>
			</tr></table>
			</td>
		</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Cliente</span><input type="hidden" name="z_id_cliente" value="=,,"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<?php
$x_id_clienteList = "<select id='x_id_cliente' name='x_id_cliente'>";
$x_id_clienteList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_cliente`, `organizacion` FROM `clientes`";
$sSqlWrk .= " ORDER BY `organizacion` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_clienteList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_cliente"] == @$x_id_cliente) {
			$x_id_clienteList .= " selected";
		}
		$x_id_clienteList .= ">" . $datawrk["organizacion"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_clienteList .= "</select>";
echo $x_id_clienteList;
?>
</span></td>
			</tr></table>
			</td>
		</tr>
</table>
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<button type="Submit" value="Buscar"><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar </button>&nbsp;
			<button type="button" onclick="javascript:window.location='cliente_radiolist.php?cmd=reset';" name="mostrar"><img src="images/list_all.gif" width="16" height="16" border="0" class="icon" /> Mostrar todo</button>&nbsp;
		</span></td>
	</tr>
</table>
</form>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Reporte radio / Cliente</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form method="post">
<table id="ewlistmain" class="ewTable">
	<!-- Table header -->
	<tr class="ewTableHeader">
		<td valign="top" style="white-space: nowrap;"><span>
	<a href="cliente_radiolist.php?order=<?php echo urlencode("id_medio"); ?>">
	Medio<?php if (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="cliente_radiolist.php?order=<?php echo urlencode("fecha"); ?>">
	Fecha<?php if (@$_SESSION[ewSessionTblSort . "_x_fecha"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_fecha"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top" style="white-space: nowrap;"><span>
	<a href="cliente_radiolist.php?order=<?php echo urlencode("programa"); ?>">
	Programa<?php if (@$_SESSION[ewSessionTblSort . "_x_programa"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_programa"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="cliente_radiolist.php?order=<?php echo urlencode("resumen"); ?>">
	Resumen<?php if (@$_SESSION[ewSessionTblSort . "_x_resumen"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_resumen"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
	</tr>
<?php

// Set the last record to display
$nStopRec = $nStartRec + $nDisplayRecs - 1;

// Move to the first record
$nRecCount = $nStartRec - 1;
if (phpmkr_num_rows($rs) > 0) {
	phpmkr_data_seek($rs, $nStartRec -1);
}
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
		$x_id_radio = $row["id_radio"];
		$x_id_medio = $row["id_medio"];
		$x_fecha = $row["fecha"];
		$x_programa = $row["programa"];
		$x_resumen = $row["resumen"];
		$x_id_cliente = $row["id_cliente"];
?>
	<!-- Table body -->
	<tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
		<!-- id_medio -->
		<td style="white-space: nowrap;"><span>
<?php
if ((!is_null($x_id_medio)) && ($x_id_medio != "")) {
	$sSqlWrk = "SELECT `nombre` FROM `medios`";
	$sTmp = $x_id_medio;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_medio` = " . $sTmp . "";
	$sSqlWrk .= " AND (" . "`medio` = '2'" . ")"; // Selection list filter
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
		<!-- fecha -->
		<td><span>
<?php echo FormatDateTime($x_fecha,6); ?>
</span></td>
		<!-- programa -->
		<td style="white-space: nowrap;"><span>
<?php $sTmp = $x_id_radio; ?><?php if ((!is_null($sTmp)) && $sTmp != "") { ?><a href="radioview.php?id_radio=<?php echo $sTmp; ?>" target="_blank"><?php echo $x_programa; ?></a><?php } else { ?><?php echo $x_programa; ?><?php } ?>
</span></td>
		<!-- resumen -->
		<td><span>
<?php echo str_replace(chr(10), "<br>", $x_resumen); ?>
</span></td>
	</tr>
<?php
	}
}
?>
</table>
</form>
<?php
}

// Close recordset and connection
phpmkr_free_result($rs);
phpmkr_db_close($conn);
?>
<form action="cliente_radiolist.php" name="ewpagerform" id="ewpagerform">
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
	<td><a href="cliente_radiolist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="cliente_radiolist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="cliente_radiolist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="cliente_radiolist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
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
// Function SetUpAdvancedSearch
// - Set up Advanced Search parameter based on querystring parameters from Advanced Search Page
// - Variables setup: sSrchAdvanced

function SetUpAdvancedSearch()
{
	global $sSrchAdvanced;

	// Field id_radio
	$sSrchStr = "";
		$GLOBALS["x_id_radio"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_radio"]) : @$_GET["x_id_radio"];
	$GLOBALS["z_id_radio"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_radio"]) : @$_GET["z_id_radio"];
	$arrFldOpr = split(",", $GLOBALS["z_id_radio"]);
	if ($GLOBALS["x_id_radio"] != "" And is_numeric($GLOBALS["x_id_radio"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_radio` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_radio"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field id_medio
	$sSrchStr = "";
		$GLOBALS["x_id_medio"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_medio"]) : @$_GET["x_id_medio"];
	$GLOBALS["z_id_medio"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_medio"]) : @$_GET["z_id_medio"];
	$arrFldOpr = split(",", $GLOBALS["z_id_medio"]);
	if ($GLOBALS["x_id_medio"] != "" And is_numeric($GLOBALS["x_id_medio"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_medio` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_medio"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field fecha
	$sSrchStr = "";
		$GLOBALS["x_fecha"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_fecha"]) : @$_GET["x_fecha"];
	$GLOBALS["z_fecha"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_fecha"]) : @$_GET["z_fecha"];
		$GLOBALS["y_fecha"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["y_fecha"]) : @$_GET["y_fecha"];
	$GLOBALS["w_fecha"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["w_fecha"]) : @$_GET["w_fecha"];
	$arrFldOpr = split(",", $GLOBALS["z_fecha"]);
	if ($GLOBALS["x_fecha"] != "" And $GLOBALS["y_fecha"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`fecha` BETWEEN " . @$arrFldOpr[1] . AdjustSql(ConvertDateToMysqlFormat($GLOBALS["x_fecha"])) . @$arrFldOpr[2] . " AND " . @$arrFldOpr[1] . AdjustSql(ConvertDateToMysqlFormat($GLOBALS["y_fecha"])) . @$arrFldOpr[2] ;
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field programa
	$sSrchStr = "";
		$GLOBALS["x_programa"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_programa"]) : @$_GET["x_programa"];
	$GLOBALS["z_programa"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_programa"]) : @$_GET["z_programa"];
	$arrFldOpr = split(",", $GLOBALS["z_programa"]);
	if ($GLOBALS["x_programa"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`programa` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_programa"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field resumen
	$sSrchStr = "";
		$GLOBALS["x_resumen"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_resumen"]) : @$_GET["x_resumen"];
	$GLOBALS["z_resumen"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_resumen"]) : @$_GET["z_resumen"];
	$arrFldOpr = split(",", $GLOBALS["z_resumen"]);
	if ($GLOBALS["x_resumen"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`resumen` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_resumen"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field id_cliente
	$sSrchStr = "";
		$GLOBALS["x_id_cliente"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_cliente"]) : @$_GET["x_id_cliente"];
	$GLOBALS["z_id_cliente"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_cliente"]) : @$_GET["z_id_cliente"];
	$arrFldOpr = split(",", $GLOBALS["z_id_cliente"]);
	if ($GLOBALS["x_id_cliente"] != "" And is_numeric($GLOBALS["x_id_cliente"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_cliente` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_cliente"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}
	if ($sSrchAdvanced != "") { // Save settings
		$_SESSION[ewSessionTblAdvSrch . "_x_id_radio"] = $GLOBALS["x_id_radio"];
		$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"] = $GLOBALS["x_id_medio"];
		$_SESSION[ewSessionTblAdvSrch . "_x_fecha"] = $GLOBALS["x_fecha"];
		$_SESSION[ewSessionTblAdvSrch . "_v_fecha"] = $GLOBALS["v_fecha"];
		$_SESSION[ewSessionTblAdvSrch . "_y_fecha"] = $GLOBALS["y_fecha"];
		$_SESSION[ewSessionTblAdvSrch . "_x_programa"] = $GLOBALS["x_programa"];
		$_SESSION[ewSessionTblAdvSrch . "_x_resumen"] = $GLOBALS["x_resumen"];
		$_SESSION[ewSessionTblAdvSrch . "_x_id_cliente"] = $GLOBALS["x_id_cliente"];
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
	$_SESSION[ewSessionTblAdvSrch . "_x_id_radio"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_fecha"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_y_fecha"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_programa"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_resumen"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_cliente"] = "";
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
	$GLOBALS["x_id_radio"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_radio"];
	$GLOBALS["x_id_medio"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"];
	$GLOBALS["x_fecha"] = @$_SESSION[ewSessionTblAdvSrch . "_x_fecha"];
	$GLOBALS["y_fecha"] = @$_SESSION[ewSessionTblAdvSrch . "_y_fecha"];
	$GLOBALS["x_programa"] = @$_SESSION[ewSessionTblAdvSrch . "_x_programa"];
	$GLOBALS["x_resumen"] = @$_SESSION[ewSessionTblAdvSrch . "_x_resumen"];
	$GLOBALS["x_id_cliente"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_cliente"];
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

		// Field `id_medio`
		if ($sOrder == "id_medio") {
			$sSortField = "`id_medio`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_id_medio"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_id_medio"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_id_medio"] != "") { @$_SESSION[ewSessionTblSort . "_x_id_medio"] = ""; }
		}

		// Field `fecha`
		if ($sOrder == "fecha") {
			$sSortField = "`fecha`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_fecha"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_fecha"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_fecha"] != "") { @$_SESSION[ewSessionTblSort . "_x_fecha"] = ""; }
		}

		// Field `programa`
		if ($sOrder == "programa") {
			$sSortField = "`programa`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_programa"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_programa"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_programa"] != "") { @$_SESSION[ewSessionTblSort . "_x_programa"] = ""; }
		}

		// Field `resumen`
		if ($sOrder == "resumen") {
			$sSortField = "`resumen`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_resumen"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_resumen"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_resumen"] != "") { @$_SESSION[ewSessionTblSort . "_x_resumen"] = ""; }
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
		} elseif (strtolower($sCmd) == "resetsort") { // Reset sort criteria
			$sOrderBy = "";
			$_SESSION[ewSessionTblOrderBy] = $sOrderBy;
			if (@$_SESSION[ewSessionTblSort . "_x_id_medio"] != "") { $_SESSION[ewSessionTblSort . "_x_id_medio"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_fecha"] != "") { $_SESSION[ewSessionTblSort . "_x_fecha"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_programa"] != "") { $_SESSION[ewSessionTblSort . "_x_programa"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_resumen"] != "") { $_SESSION[ewSessionTblSort . "_x_resumen"] = ""; }
		}

		// Reset start position (Reset command)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}
?>
