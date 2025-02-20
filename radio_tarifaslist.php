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
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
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
<script type="text/javascript">
<!--
EW_dateSep = "/"; // set date separator
EW_UploadAllowedFileExt = "gif,jpg,jpeg,bmp,png,doc,xls,pdf,zip"; // allowed upload file extension

//-->
</script>
<script type="text/javascript">
<!--
function EW_checkMyForm2(EW_this) {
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
<form id="fradio_tarifaslistsrch" name="fradio_tarifaslistsrch" action="radio_tarifaslist.php"  onSubmit="return EW_checkMyForm2(this);" >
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
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Programa</span><input type="hidden" name="z_programa" value="LIKE,'%,%'"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<input type="text" name="x_programa" id="x_programa" size="100" maxlength="200" value="<?php echo htmlspecialchars(@$x_programa) ?>">
</span></td>
			</tr></table>
			</td>
		</tr>
</table>
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<button type="Submit" value="Buscar"><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar </button>&nbsp;
			<button type="button" onclick="javascript:window.location='radio_tarifaslist.php?cmd=reset';" name="mostrar"><img src="images/list_all.gif" width="16" height="16" border="0" class="icon" /> Mostrar todo</button>&nbsp;
		</span></td>
	</tr>
</table>
</form>
<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
<div align="right">
<table class="ewListAdd">
	<tr>
		<td>
		<button type="button" onclick="javascript:window.location='radio_tarifasadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td>
	</tr>
</table>
</div>
<?php } ?>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Tarifas Radio</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form method="post">
<table id="ewlistmain" class="ewTable">
	<!-- Table header -->
	<tr class="ewTableHeader">
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("id_medio"); ?>">
	Medio<?php if (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("programa"); ?>">
	Programa<?php if (@$_SESSION[ewSessionTblSort . "_x_programa"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_programa"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("d1"); ?>">
	L<?php if (@$_SESSION[ewSessionTblSort . "_x_d1"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_d1"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("d2"); ?>">
	K<?php if (@$_SESSION[ewSessionTblSort . "_x_d2"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_d2"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("d3"); ?>">
	M<?php if (@$_SESSION[ewSessionTblSort . "_x_d3"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_d3"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("d4"); ?>">
	J<?php if (@$_SESSION[ewSessionTblSort . "_x_d4"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_d4"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("d5"); ?>">
	V<?php if (@$_SESSION[ewSessionTblSort . "_x_d5"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_d5"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("d6"); ?>">
	S<?php if (@$_SESSION[ewSessionTblSort . "_x_d6"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_d6"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("d7"); ?>">
	D<?php if (@$_SESSION[ewSessionTblSort . "_x_d7"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_d7"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("hora_ini"); ?>">
	Hora ini<?php if (@$_SESSION[ewSessionTblSort . "_x_hora_ini"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_hora_ini"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("hora_fin"); ?>">
	Hora fin<?php if (@$_SESSION[ewSessionTblSort . "_x_hora_fin"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_hora_fin"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("15s"); ?>">
	15s<?php if (@$_SESSION[ewSessionTblSort . "_x_x15s"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_x15s"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("30s"); ?>">
	30s<?php if (@$_SESSION[ewSessionTblSort . "_x_x30s"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_x30s"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("45s"); ?>">
	45s<?php if (@$_SESSION[ewSessionTblSort . "_x_x45s"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_x45s"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_tarifaslist.php?order=<?php echo urlencode("60s"); ?>">
	60s<?php if (@$_SESSION[ewSessionTblSort . "_x_x60s"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_x60s"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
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
		$x_id_radio_tarifa = $row["id_radio_tarifa"];
		$x_id_medio = $row["id_medio"];
		$x_programa = $row["programa"];
		$x_d1 = $row["d1"];
		$x_d2 = $row["d2"];
		$x_d3 = $row["d3"];
		$x_d4 = $row["d4"];
		$x_d5 = $row["d5"];
		$x_d6 = $row["d6"];
		$x_d7 = $row["d7"];
		$x_hora_ini = $row["hora_ini"];
		$x_hora_fin = $row["hora_fin"];
		$x_x15s = $row["15s"];
		$x_x30s = $row["30s"];
		$x_x45s = $row["45s"];
		$x_x60s = $row["60s"];
?>
	<!-- Table body -->
	<tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
		<!-- id_medio -->
		<td><span>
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
		<!-- programa -->
		<td><span>
<?php echo $x_programa; ?>
</span></td>
		<!-- d1 -->
		<td><span>
<?php
$ar_x_d1 = explode(",", @$x_d1);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d1 as $cnt_x_d1) {
	switch (trim($cnt_x_d1)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d1 = $x_d1; // Backup original value
$x_d1 = $sTmp;
?>
<?php echo $x_d1; ?>
<?php $x_d1 = $ox_d1; // Restore original value ?>
</span></td>
		<!-- d2 -->
		<td><span>
<?php
$ar_x_d2 = explode(",", @$x_d2);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d2 as $cnt_x_d2) {
	switch (trim($cnt_x_d2)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d2 = $x_d2; // Backup original value
$x_d2 = $sTmp;
?>
<?php echo $x_d2; ?>
<?php $x_d2 = $ox_d2; // Restore original value ?>
</span></td>
		<!-- d3 -->
		<td><span>
<?php
$ar_x_d3 = explode(",", @$x_d3);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d3 as $cnt_x_d3) {
	switch (trim($cnt_x_d3)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d3 = $x_d3; // Backup original value
$x_d3 = $sTmp;
?>
<?php echo $x_d3; ?>
<?php $x_d3 = $ox_d3; // Restore original value ?>
</span></td>
		<!-- d4 -->
		<td><span>
<?php
$ar_x_d4 = explode(",", @$x_d4);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d4 as $cnt_x_d4) {
	switch (trim($cnt_x_d4)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d4 = $x_d4; // Backup original value
$x_d4 = $sTmp;
?>
<?php echo $x_d4; ?>
<?php $x_d4 = $ox_d4; // Restore original value ?>
</span></td>
		<!-- d5 -->
		<td><span>
<?php
$ar_x_d5 = explode(",", @$x_d5);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d5 as $cnt_x_d5) {
	switch (trim($cnt_x_d5)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d5 = $x_d5; // Backup original value
$x_d5 = $sTmp;
?>
<?php echo $x_d5; ?>
<?php $x_d5 = $ox_d5; // Restore original value ?>
</span></td>
		<!-- d6 -->
		<td><span>
<?php
$ar_x_d6 = explode(",", @$x_d6);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d6 as $cnt_x_d6) {
	switch (trim($cnt_x_d6)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d6 = $x_d6; // Backup original value
$x_d6 = $sTmp;
?>
<?php echo $x_d6; ?>
<?php $x_d6 = $ox_d6; // Restore original value ?>
</span></td>
		<!-- d7 -->
		<td><span>
<?php
$ar_x_d7 = explode(",", @$x_d7);
$sTmp = "";
$rowcntwrk = 0;
foreach($ar_x_d7 as $cnt_x_d7) {
	switch (trim($cnt_x_d7)) {
		case "1":
			$sTmp .= "si";
			$sTmp1 = ViewOptionSeparator($rowcntwrk);
			$sTmp .= $sTmp1;
			break;
	}
	$rowcntwrk++;
}
if (strlen($sTmp) > 0) { $sTmp = substr($sTmp, 0, strlen($sTmp)-strlen($sTmp1)); }
?>
<?php
$ox_d7 = $x_d7; // Backup original value
$x_d7 = $sTmp;
?>
<?php echo $x_d7; ?>
<?php $x_d7 = $ox_d7; // Restore original value ?>
</span></td>
		<!-- hora_ini -->
		<td><span>
<?php echo FormatDateTime($x_hora_ini,3); ?>
</span></td>
		<!-- hora_fin -->
		<td><span>
<?php echo FormatDateTime($x_hora_fin,3); ?>
</span></td>
		<!-- 15s -->
		<td><span>
<?php echo (is_numeric($x_x15s)) ? FormatCurrency($x_x15s,0,-2,-2,-2) : $x_x15s; ?>
</span></td>
		<!-- 30s -->
		<td><span>
<?php echo (is_numeric($x_x30s)) ? FormatCurrency($x_x30s,0,-2,-2,-2) : $x_x30s; ?>
</span></td>
		<!-- 45s -->
		<td><span>
<?php echo (is_numeric($x_x45s)) ? FormatCurrency($x_x45s,0,-2,-2,-2) : $x_x45s; ?>
</span></td>
		<!-- 60s -->
		<td><span>
<?php echo (is_numeric($x_x60s)) ? FormatCurrency($x_x60s,0,-2,-2,-2) : $x_x60s; ?>
</span></td>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_radio_tarifa != "") {echo "radio_tarifasedit.php?id_radio_tarifa=" . urlencode($x_id_radio_tarifa); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/edit.gif" class="icon"/></a></span></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_radio_tarifa != "") {echo "radio_tarifasdelete.php?id_radio_tarifa=" . urlencode($x_id_radio_tarifa); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/delete.gif" class="icon"/></a></span></td>
<?php } ?>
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
<form action="radio_tarifaslist.php" name="ewpagerform" id="ewpagerform">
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
	<td><a href="radio_tarifaslist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="radio_tarifaslist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="radio_tarifaslist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="radio_tarifaslist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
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

	// Field id_radio_tarifa
	$sSrchStr = "";
		$GLOBALS["x_id_radio_tarifa"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_radio_tarifa"]) : @$_GET["x_id_radio_tarifa"];
	$GLOBALS["z_id_radio_tarifa"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_radio_tarifa"]) : @$_GET["z_id_radio_tarifa"];
	$arrFldOpr = split(",", $GLOBALS["z_id_radio_tarifa"]);
	if ($GLOBALS["x_id_radio_tarifa"] != "" And is_numeric($GLOBALS["x_id_radio_tarifa"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_radio_tarifa` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_radio_tarifa"]) . @$arrFldOpr[2] . " ";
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

	// Field d1
	$sSrchStr = "";
	if (@$_GET["a_search"] == "E") {
		$GLOBALS["x_d1"] = @implode(",", @$_GET["x_d1"]);	
	} else {
		$GLOBALS["x_d1"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_d1"]) : @$_GET["x_d1"];
	}
	$GLOBALS["z_d1"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_d1"]) : @$_GET["z_d1"];
	$arrFldOpr = split(",", $GLOBALS["z_d1"]);
	if ($GLOBALS["x_d1"] != "" And is_numeric($GLOBALS["x_d1"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`d1` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_d1"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field d2
	$sSrchStr = "";
	if (@$_GET["a_search"] == "E") {
		$GLOBALS["x_d2"] = @implode(",", @$_GET["x_d2"]);	
	} else {
		$GLOBALS["x_d2"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_d2"]) : @$_GET["x_d2"];
	}
	$GLOBALS["z_d2"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_d2"]) : @$_GET["z_d2"];
	$arrFldOpr = split(",", $GLOBALS["z_d2"]);
	if ($GLOBALS["x_d2"] != "" And is_numeric($GLOBALS["x_d2"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`d2` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_d2"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field d3
	$sSrchStr = "";
	if (@$_GET["a_search"] == "E") {
		$GLOBALS["x_d3"] = @implode(",", @$_GET["x_d3"]);	
	} else {
		$GLOBALS["x_d3"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_d3"]) : @$_GET["x_d3"];
	}
	$GLOBALS["z_d3"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_d3"]) : @$_GET["z_d3"];
	$arrFldOpr = split(",", $GLOBALS["z_d3"]);
	if ($GLOBALS["x_d3"] != "" And is_numeric($GLOBALS["x_d3"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`d3` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_d3"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field d4
	$sSrchStr = "";
	if (@$_GET["a_search"] == "E") {
		$GLOBALS["x_d4"] = @implode(",", @$_GET["x_d4"]);	
	} else {
		$GLOBALS["x_d4"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_d4"]) : @$_GET["x_d4"];
	}
	$GLOBALS["z_d4"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_d4"]) : @$_GET["z_d4"];
	$arrFldOpr = split(",", $GLOBALS["z_d4"]);
	if ($GLOBALS["x_d4"] != "" And is_numeric($GLOBALS["x_d4"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`d4` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_d4"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field d5
	$sSrchStr = "";
	if (@$_GET["a_search"] == "E") {
		$GLOBALS["x_d5"] = @implode(",", @$_GET["x_d5"]);	
	} else {
		$GLOBALS["x_d5"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_d5"]) : @$_GET["x_d5"];
	}
	$GLOBALS["z_d5"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_d5"]) : @$_GET["z_d5"];
	$arrFldOpr = split(",", $GLOBALS["z_d5"]);
	if ($GLOBALS["x_d5"] != "" And is_numeric($GLOBALS["x_d5"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`d5` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_d5"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field d6
	$sSrchStr = "";
	if (@$_GET["a_search"] == "E") {
		$GLOBALS["x_d6"] = @implode(",", @$_GET["x_d6"]);	
	} else {
		$GLOBALS["x_d6"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_d6"]) : @$_GET["x_d6"];
	}
	$GLOBALS["z_d6"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_d6"]) : @$_GET["z_d6"];
	$arrFldOpr = split(",", $GLOBALS["z_d6"]);
	if ($GLOBALS["x_d6"] != "" And is_numeric($GLOBALS["x_d6"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`d6` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_d6"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field d7
	$sSrchStr = "";
	if (@$_GET["a_search"] == "E") {
		$GLOBALS["x_d7"] = @implode(",", @$_GET["x_d7"]);	
	} else {
		$GLOBALS["x_d7"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_d7"]) : @$_GET["x_d7"];
	}
	$GLOBALS["z_d7"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_d7"]) : @$_GET["z_d7"];
	$arrFldOpr = split(",", $GLOBALS["z_d7"]);
	if ($GLOBALS["x_d7"] != "" And is_numeric($GLOBALS["x_d7"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`d7` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_d7"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field hora_ini
	$sSrchStr = "";
		$GLOBALS["x_hora_ini"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_hora_ini"]) : @$_GET["x_hora_ini"];
	$GLOBALS["z_hora_ini"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_hora_ini"]) : @$_GET["z_hora_ini"];
	$arrFldOpr = split(",", $GLOBALS["z_hora_ini"]);
	if ($GLOBALS["x_hora_ini"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`hora_ini` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql(ConvertDateToMysqlFormat($GLOBALS["x_hora_ini"])) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field hora_fin
	$sSrchStr = "";
		$GLOBALS["x_hora_fin"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_hora_fin"]) : @$_GET["x_hora_fin"];
	$GLOBALS["z_hora_fin"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_hora_fin"]) : @$_GET["z_hora_fin"];
	$arrFldOpr = split(",", $GLOBALS["z_hora_fin"]);
	if ($GLOBALS["x_hora_fin"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`hora_fin` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql(ConvertDateToMysqlFormat($GLOBALS["x_hora_fin"])) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field 15s
	$sSrchStr = "";
		$GLOBALS["x_x15s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_x15s"]) : @$_GET["x_x15s"];
	$GLOBALS["z_x15s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_x15s"]) : @$_GET["z_x15s"];
	$arrFldOpr = split(",", $GLOBALS["z_x15s"]);
	if ($GLOBALS["x_x15s"] != "" And is_numeric($GLOBALS["x_x15s"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`15s` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_x15s"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field 30s
	$sSrchStr = "";
		$GLOBALS["x_x30s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_x30s"]) : @$_GET["x_x30s"];
	$GLOBALS["z_x30s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_x30s"]) : @$_GET["z_x30s"];
	$arrFldOpr = split(",", $GLOBALS["z_x30s"]);
	if ($GLOBALS["x_x30s"] != "" And is_numeric($GLOBALS["x_x30s"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`30s` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_x30s"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field 45s
	$sSrchStr = "";
		$GLOBALS["x_x45s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_x45s"]) : @$_GET["x_x45s"];
	$GLOBALS["z_x45s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_x45s"]) : @$_GET["z_x45s"];
	$arrFldOpr = split(",", $GLOBALS["z_x45s"]);
	if ($GLOBALS["x_x45s"] != "" And is_numeric($GLOBALS["x_x45s"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`45s` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_x45s"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field 60s
	$sSrchStr = "";
		$GLOBALS["x_x60s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_x60s"]) : @$_GET["x_x60s"];
	$GLOBALS["z_x60s"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_x60s"]) : @$_GET["z_x60s"];
	$arrFldOpr = split(",", $GLOBALS["z_x60s"]);
	if ($GLOBALS["x_x60s"] != "" And is_numeric($GLOBALS["x_x60s"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`60s` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_x60s"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}
	if ($sSrchAdvanced != "") { // Save settings
		$_SESSION[ewSessionTblAdvSrch . "_x_id_radio_tarifa"] = $GLOBALS["x_id_radio_tarifa"];
		$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"] = $GLOBALS["x_id_medio"];
		$_SESSION[ewSessionTblAdvSrch . "_x_programa"] = $GLOBALS["x_programa"];
		$_SESSION[ewSessionTblAdvSrch . "_x_d1"] = $GLOBALS["x_d1"];
		$_SESSION[ewSessionTblAdvSrch . "_x_d2"] = $GLOBALS["x_d2"];
		$_SESSION[ewSessionTblAdvSrch . "_x_d3"] = $GLOBALS["x_d3"];
		$_SESSION[ewSessionTblAdvSrch . "_x_d4"] = $GLOBALS["x_d4"];
		$_SESSION[ewSessionTblAdvSrch . "_x_d5"] = $GLOBALS["x_d5"];
		$_SESSION[ewSessionTblAdvSrch . "_x_d6"] = $GLOBALS["x_d6"];
		$_SESSION[ewSessionTblAdvSrch . "_x_d7"] = $GLOBALS["x_d7"];
		$_SESSION[ewSessionTblAdvSrch . "_x_hora_ini"] = $GLOBALS["x_hora_ini"];
		$_SESSION[ewSessionTblAdvSrch . "_x_hora_fin"] = $GLOBALS["x_hora_fin"];
		$_SESSION[ewSessionTblAdvSrch . "_x_x15s"] = $GLOBALS["x_x15s"];
		$_SESSION[ewSessionTblAdvSrch . "_x_x30s"] = $GLOBALS["x_x30s"];
		$_SESSION[ewSessionTblAdvSrch . "_x_x45s"] = $GLOBALS["x_x45s"];
		$_SESSION[ewSessionTblAdvSrch . "_x_x60s"] = $GLOBALS["x_x60s"];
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
	$_SESSION[ewSessionTblAdvSrch . "_x_id_radio_tarifa"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_programa"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_d1"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_d2"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_d3"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_d4"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_d5"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_d6"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_d7"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_hora_ini"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_hora_fin"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_x15s"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_x30s"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_x45s"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_x60s"] = "";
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
	$GLOBALS["x_id_radio_tarifa"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_radio_tarifa"];
	$GLOBALS["x_id_medio"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"];
	$GLOBALS["x_programa"] = @$_SESSION[ewSessionTblAdvSrch . "_x_programa"];
	$GLOBALS["x_d1"] = @$_SESSION[ewSessionTblAdvSrch . "_x_d1"];
	$GLOBALS["x_d2"] = @$_SESSION[ewSessionTblAdvSrch . "_x_d2"];
	$GLOBALS["x_d3"] = @$_SESSION[ewSessionTblAdvSrch . "_x_d3"];
	$GLOBALS["x_d4"] = @$_SESSION[ewSessionTblAdvSrch . "_x_d4"];
	$GLOBALS["x_d5"] = @$_SESSION[ewSessionTblAdvSrch . "_x_d5"];
	$GLOBALS["x_d6"] = @$_SESSION[ewSessionTblAdvSrch . "_x_d6"];
	$GLOBALS["x_d7"] = @$_SESSION[ewSessionTblAdvSrch . "_x_d7"];
	$GLOBALS["x_hora_ini"] = @$_SESSION[ewSessionTblAdvSrch . "_x_hora_ini"];
	$GLOBALS["x_hora_fin"] = @$_SESSION[ewSessionTblAdvSrch . "_x_hora_fin"];
	$GLOBALS["x_x15s"] = @$_SESSION[ewSessionTblAdvSrch . "_x_x15s"];
	$GLOBALS["x_x30s"] = @$_SESSION[ewSessionTblAdvSrch . "_x_x30s"];
	$GLOBALS["x_x45s"] = @$_SESSION[ewSessionTblAdvSrch . "_x_x45s"];
	$GLOBALS["x_x60s"] = @$_SESSION[ewSessionTblAdvSrch . "_x_x60s"];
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

		// Field `programa`
		if ($sOrder == "programa") {
			$sSortField = "`programa`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_programa"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_programa"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_programa"] != "") { @$_SESSION[ewSessionTblSort . "_x_programa"] = ""; }
		}

		// Field `d1`
		if ($sOrder == "d1") {
			$sSortField = "`d1`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_d1"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_d1"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_d1"] != "") { @$_SESSION[ewSessionTblSort . "_x_d1"] = ""; }
		}

		// Field `d2`
		if ($sOrder == "d2") {
			$sSortField = "`d2`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_d2"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_d2"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_d2"] != "") { @$_SESSION[ewSessionTblSort . "_x_d2"] = ""; }
		}

		// Field `d3`
		if ($sOrder == "d3") {
			$sSortField = "`d3`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_d3"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_d3"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_d3"] != "") { @$_SESSION[ewSessionTblSort . "_x_d3"] = ""; }
		}

		// Field `d4`
		if ($sOrder == "d4") {
			$sSortField = "`d4`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_d4"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_d4"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_d4"] != "") { @$_SESSION[ewSessionTblSort . "_x_d4"] = ""; }
		}

		// Field `d5`
		if ($sOrder == "d5") {
			$sSortField = "`d5`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_d5"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_d5"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_d5"] != "") { @$_SESSION[ewSessionTblSort . "_x_d5"] = ""; }
		}

		// Field `d6`
		if ($sOrder == "d6") {
			$sSortField = "`d6`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_d6"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_d6"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_d6"] != "") { @$_SESSION[ewSessionTblSort . "_x_d6"] = ""; }
		}

		// Field `d7`
		if ($sOrder == "d7") {
			$sSortField = "`d7`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_d7"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_d7"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_d7"] != "") { @$_SESSION[ewSessionTblSort . "_x_d7"] = ""; }
		}

		// Field `hora_ini`
		if ($sOrder == "hora_ini") {
			$sSortField = "`hora_ini`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_hora_ini"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_hora_ini"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_hora_ini"] != "") { @$_SESSION[ewSessionTblSort . "_x_hora_ini"] = ""; }
		}

		// Field `hora_fin`
		if ($sOrder == "hora_fin") {
			$sSortField = "`hora_fin`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_hora_fin"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_hora_fin"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_hora_fin"] != "") { @$_SESSION[ewSessionTblSort . "_x_hora_fin"] = ""; }
		}

		// Field `15s`
		if ($sOrder == "15s") {
			$sSortField = "`15s`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_x15s"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_x15s"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_x15s"] != "") { @$_SESSION[ewSessionTblSort . "_x_x15s"] = ""; }
		}

		// Field `30s`
		if ($sOrder == "30s") {
			$sSortField = "`30s`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_x30s"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_x30s"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_x30s"] != "") { @$_SESSION[ewSessionTblSort . "_x_x30s"] = ""; }
		}

		// Field `45s`
		if ($sOrder == "45s") {
			$sSortField = "`45s`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_x45s"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_x45s"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_x45s"] != "") { @$_SESSION[ewSessionTblSort . "_x_x45s"] = ""; }
		}

		// Field `60s`
		if ($sOrder == "60s") {
			$sSortField = "`60s`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_x60s"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_x60s"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_x60s"] != "") { @$_SESSION[ewSessionTblSort . "_x_x60s"] = ""; }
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
			if (@$_SESSION[ewSessionTblSort . "_x_programa"] != "") { $_SESSION[ewSessionTblSort . "_x_programa"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_d1"] != "") { $_SESSION[ewSessionTblSort . "_x_d1"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_d2"] != "") { $_SESSION[ewSessionTblSort . "_x_d2"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_d3"] != "") { $_SESSION[ewSessionTblSort . "_x_d3"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_d4"] != "") { $_SESSION[ewSessionTblSort . "_x_d4"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_d5"] != "") { $_SESSION[ewSessionTblSort . "_x_d5"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_d6"] != "") { $_SESSION[ewSessionTblSort . "_x_d6"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_d7"] != "") { $_SESSION[ewSessionTblSort . "_x_d7"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_hora_ini"] != "") { $_SESSION[ewSessionTblSort . "_x_hora_ini"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_hora_fin"] != "") { $_SESSION[ewSessionTblSort . "_x_hora_fin"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_x15s"] != "") { $_SESSION[ewSessionTblSort . "_x_x15s"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_x30s"] != "") { $_SESSION[ewSessionTblSort . "_x_x30s"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_x45s"] != "") { $_SESSION[ewSessionTblSort . "_x_x45s"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_x60s"] != "") { $_SESSION[ewSessionTblSort . "_x_x60s"] = ""; }
		}

		// Reset start position (Reset command)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}
?>
