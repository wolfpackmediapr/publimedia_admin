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
<?php include ("autoridadesinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("autoridades") : GetAnonymousPriv("autoridades");	
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_autoridad = NULL;
$ox_id_autoridad = NULL;
$z_id_autoridad = NULL;
$ar_x_id_autoridad = NULL;
$ari_x_id_autoridad = NULL;
$x_id_autoridadList = NULL;
$x_id_autoridadChk = NULL;
$cbo_x_id_autoridad_js = NULL;
$x_id_autoridad_cat = NULL;
$ox_id_autoridad_cat = NULL;
$z_id_autoridad_cat = NULL;
$ar_x_id_autoridad_cat = NULL;
$ari_x_id_autoridad_cat = NULL;
$x_id_autoridad_catList = NULL;
$x_id_autoridad_catChk = NULL;
$cbo_x_id_autoridad_cat_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_cargo = NULL;
$ox_cargo = NULL;
$z_cargo = NULL;
$ar_x_cargo = NULL;
$ari_x_cargo = NULL;
$x_cargoList = NULL;
$x_cargoChk = NULL;
$cbo_x_cargo_js = NULL;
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

// Set up inline edit parameters
$sAction = "";
SetUpInlineEdit($conn);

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
function EW_checkMyForm(EW_this) {
return true;
}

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
<form id="fautoridadeslistsrch" name="fautoridadeslistsrch" action="autoridadeslist.php"  onSubmit="return EW_checkMyForm2(this);" >
<input type="hidden" name="a_search" value="E">
<table class="ewBasicSearch" width="100%">
	<tr>
	  <td colspan="2" class="ewTableHeader">Busqueda R&aacute;pida </td>
    </tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Categoria</span><input type="hidden" name="z_id_autoridad_cat" value="=,,"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<?php
$x_id_autoridad_catList = "<select id='x_id_autoridad_cat' name='x_id_autoridad_cat'>";
$x_id_autoridad_catList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_autoridad_cat`, `categoria` FROM `autoridades_cat`";
$sSqlWrk .= " ORDER BY `categoria` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_autoridad_catList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_autoridad_cat"] == @$x_id_autoridad_cat) {
			$x_id_autoridad_catList .= " selected";
		}
		$x_id_autoridad_catList .= ">" . $datawrk["categoria"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_autoridad_catList .= "</select>";
echo $x_id_autoridad_catList;
?>
</span></td>
			</tr></table>
			</td>
		</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Nombre</span><input type="hidden" name="z_nombre" value="LIKE,'%,%'"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<input type="text" name="x_nombre" id="x_nombre" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_nombre) ?>">
</span></td>
			</tr></table>
			</td>
		</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Cargo</span><input type="hidden" name="z_cargo" value="LIKE,'%,%'"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<input type="text" name="x_cargo" id="x_cargo" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_cargo) ?>">
</span></td>
			</tr></table>
			</td>
		</tr>
</table>
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<button type="Submit" value="Buscar"><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar </button>&nbsp;
			<button type="button" onclick="javascript:window.location='autoridadeslist.php?cmd=reset';" name="mostrar"><img src="images/list_all.gif" width="16" height="16" border="0" class="icon" /> Mostrar todo</button>&nbsp;
		</span></td>
	</tr>
</table>
</form>
<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
<div align="right">
<table class="ewListAdd">
	<tr>
		<td>
		<button type="button" onclick="javascript:window.location='autoridadesadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td>
	</tr>
</table>
</div>
<?php } ?>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Participantes</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form name="fautoridadeslist" id="fautoridadeslist" action="autoridadeslist.php" method="post">
<table id="ewlistmain" class="ewTable">
	<!-- Table header -->
	<tr class="ewTableHeader">
		<td valign="top"><span>
	<a href="autoridadeslist.php?order=<?php echo urlencode("id_autoridad_cat"); ?>">
	Categoria<?php if (@$_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="autoridadeslist.php?order=<?php echo urlencode("nombre"); ?>">
	Nombre<?php if (@$_SESSION[ewSessionTblSort . "_x_nombre"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_nombre"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="autoridadeslist.php?order=<?php echo urlencode("cargo"); ?>">
	Cargo<?php if (@$_SESSION[ewSessionTblSort . "_x_cargo"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_cargo"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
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
		$x_id_autoridad = $row["id_autoridad"];
		$x_id_autoridad_cat = $row["id_autoridad_cat"];
		$x_nombre = $row["nombre"];
		$x_cargo = $row["cargo"];
	$bEditRow = (($_SESSION[ewSessionTblKey ."_id_autoridad"] == ((get_magic_quotes_gpc())? stripslashes($x_id_autoridad) : $x_id_autoridad)) && ($nEditRowCnt == 0));
	if ($bEditRow) {
		$nEditRowCnt++;
		$sItemRowClass = " class=\"ewTableEditRow\"";
		$sListTrJs = " onmouseover='this.edit=true;ew_mouseover(this);' onmouseout='ew_mouseout(this);' onclick='ew_click(this);'";
	}
?>
	<!-- Table body -->
	<tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
<?php if ($bEditRow) { ?>
<input type="hidden" id="x_id_autoridad" name="x_id_autoridad" value="<?php echo @$x_id_autoridad; ?>">
<?php } ?>
		<!-- id_autoridad_cat -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<?php
$x_id_autoridad_catList = "<select id='x_id_autoridad_cat' name='x_id_autoridad_cat'>";
$x_id_autoridad_catList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_autoridad_cat`, `categoria` FROM `autoridades_cat`";
$sSqlWrk .= " ORDER BY `categoria` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_autoridad_catList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_autoridad_cat"] == @$x_id_autoridad_cat) {
			$x_id_autoridad_catList .= " selected";
		}
		$x_id_autoridad_catList .= ">" . $datawrk["categoria"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_autoridad_catList .= "</select>";
echo $x_id_autoridad_catList;
?>
<?php }else{ ?>
<?php
if ((!is_null($x_id_autoridad_cat)) && ($x_id_autoridad_cat != "")) {
	$sSqlWrk = "SELECT `categoria` FROM `autoridades_cat`";
	$sTmp = $x_id_autoridad_cat;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_autoridad_cat` = " . $sTmp . "";
	$sSqlWrk .= " ORDER BY `categoria` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
	if ($rswrk && $rowwrk = phpmkr_fetch_array($rswrk)) {
		$sTmp = $rowwrk["categoria"];
	}
	@phpmkr_free_result($rswrk);
} else {
	$sTmp = "";
}
$ox_id_autoridad_cat = $x_id_autoridad_cat; // Backup original value
$x_id_autoridad_cat = $sTmp;
?>
<?php echo $x_id_autoridad_cat; ?>
<?php $x_id_autoridad_cat = $ox_id_autoridad_cat; // Restore original value ?>
<?php } ?>
</span></td>
		<!-- nombre -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<input type="text" name="x_nombre" id="x_nombre" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_nombre) ?>">
<?php }else{ ?>
<?php echo $x_nombre; ?>
<?php } ?>
</span></td>
		<!-- cargo -->
		<td><span>
<?php if ($bEditRow) { // Edit record ?>
<input type="text" name="x_cargo" id="x_cargo" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_cargo) ?>">
<?php }else{ ?>
<?php echo $x_cargo; ?>
<?php } ?>
</span></td>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
<td nowarp="nowarp" width="16"><span class="phpmaker">
<?php if ($_SESSION[ewSessionTblKey ."_id_autoridad"] == ((get_magic_quotes_gpc())? stripslashes($x_id_autoridad) : $x_id_autoridad)) { ?>
	<div style="width:40px;"><a href="" onClick="if (EW_checkMyForm(document.fautoridadeslist)) document.fautoridadeslist.submit();return false;"><img src="images/ok.gif" class="icon"/></a> <a href="autoridadeslist.php?a=cancel"><img src="images/cancel.gif" class="icon"/></a></div>
	<input type="hidden" name="a_list" value="update">
<?php } else { ?>
	<a href="<?php if ($x_id_autoridad != "") {echo "autoridadeslist.php?a=edit&id_autoridad=" . urlencode($x_id_autoridad); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/edit.gif" class="icon"/></a>
<?php } ?>
</span></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_autoridad != "") {echo "autoridadesdelete.php?id_autoridad=" . urlencode($x_id_autoridad); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/delete.gif" class="icon"/></a></span></td>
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
<form action="autoridadeslist.php" name="ewpagerform" id="ewpagerform">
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
	<td><a href="autoridadeslist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="autoridadeslist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="autoridadeslist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="autoridadeslist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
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
// Function SetUpInlineEdit
// - Set up Inline Edit parameters based on querystring parameters a & key
// - Variables setup: sAction, sKey, Session(TblKeyName)

function SetUpInlineEdit($conn)
{
	global $x_id_autoridad;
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
			if (strlen(@$_GET["id_autoridad"]) > 0) {
				$x_id_autoridad = $_GET["id_autoridad"];
			} else {
				$bInlineEdit = false;
			}
			if ($bInlineEdit) {
				if (LoadData($conn)) {
					$_SESSION[ewSessionTblKey . "_id_autoridad"] = $x_id_autoridad; // Set up Inline Edit key
				}
			}
		} elseif (strtolower($sAction) == "cancel") { // Switch out of Inline Edit Mode
			$_SESSION[ewSessionTblKey . "_id_autoridad"] = ""; // Clear Inline Edit key
		}
	} else {
		$sAction = @$_POST["a_list"];
		if (strtolower($sAction) == "update") { // Update Record

			// Get fields from form
			$GLOBALS["x_id_autoridad"] = @$_POST["x_id_autoridad"];
			$GLOBALS["x_id_autoridad_cat"] = @$_POST["x_id_autoridad_cat"];
			$GLOBALS["x_nombre"] = @$_POST["x_nombre"];
			$GLOBALS["x_cargo"] = @$_POST["x_cargo"];
			if ($_SESSION[ewSessionTblKey ."_id_autoridad"] == ((get_magic_quotes_gpc())? stripslashes($x_id_autoridad) : $x_id_autoridad)) {
				if (InlineEditData($conn)) {
					$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
				}
			}
		}
		$_SESSION[ewSessionTblKey . "_id_autoridad"] = ""; // Clear Inline Edit key
	}
}

//-------------------------------------------------------------------------------
// Function SetUpAdvancedSearch
// - Set up Advanced Search parameter based on querystring parameters from Advanced Search Page
// - Variables setup: sSrchAdvanced

function SetUpAdvancedSearch()
{
	global $sSrchAdvanced;

	// Field id_autoridad_cat
	$sSrchStr = "";
		$GLOBALS["x_id_autoridad_cat"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_autoridad_cat"]) : @$_GET["x_id_autoridad_cat"];
	$GLOBALS["z_id_autoridad_cat"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_autoridad_cat"]) : @$_GET["z_id_autoridad_cat"];
	$arrFldOpr = split(",", $GLOBALS["z_id_autoridad_cat"]);
	if ($GLOBALS["x_id_autoridad_cat"] != "" And is_numeric($GLOBALS["x_id_autoridad_cat"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_autoridad_cat` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_autoridad_cat"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field nombre
	$sSrchStr = "";
		$GLOBALS["x_nombre"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_nombre"]) : @$_GET["x_nombre"];
	$GLOBALS["z_nombre"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_nombre"]) : @$_GET["z_nombre"];
	$arrFldOpr = split(",", $GLOBALS["z_nombre"]);
	if ($GLOBALS["x_nombre"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`nombre` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_nombre"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field cargo
	$sSrchStr = "";
		$GLOBALS["x_cargo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_cargo"]) : @$_GET["x_cargo"];
	$GLOBALS["z_cargo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_cargo"]) : @$_GET["z_cargo"];
	$arrFldOpr = split(",", $GLOBALS["z_cargo"]);
	if ($GLOBALS["x_cargo"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`cargo` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_cargo"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}
	if ($sSrchAdvanced != "") { // Save settings
		$_SESSION[ewSessionTblAdvSrch . "_x_id_autoridad_cat"] = $GLOBALS["x_id_autoridad_cat"];
		$_SESSION[ewSessionTblAdvSrch . "_x_nombre"] = $GLOBALS["x_nombre"];
		$_SESSION[ewSessionTblAdvSrch . "_x_cargo"] = $GLOBALS["x_cargo"];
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
	$_SESSION[ewSessionTblAdvSrch . "_x_id_autoridad_cat"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_nombre"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_cargo"] = "";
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
	$GLOBALS["x_id_autoridad_cat"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_autoridad_cat"];
	$GLOBALS["x_nombre"] = @$_SESSION[ewSessionTblAdvSrch . "_x_nombre"];
	$GLOBALS["x_cargo"] = @$_SESSION[ewSessionTblAdvSrch . "_x_cargo"];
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

		// Field `id_autoridad_cat`
		if ($sOrder == "id_autoridad_cat") {
			$sSortField = "`id_autoridad_cat`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"] != "") { @$_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"] = ""; }
		}

		// Field `nombre`
		if ($sOrder == "nombre") {
			$sSortField = "`nombre`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_nombre"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_nombre"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_nombre"] != "") { @$_SESSION[ewSessionTblSort . "_x_nombre"] = ""; }
		}

		// Field `cargo`
		if ($sOrder == "cargo") {
			$sSortField = "`cargo`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_cargo"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_cargo"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_cargo"] != "") { @$_SESSION[ewSessionTblSort . "_x_cargo"] = ""; }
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
			if (@$_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"] != "") { $_SESSION[ewSessionTblSort . "_x_id_autoridad_cat"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_nombre"] != "") { $_SESSION[ewSessionTblSort . "_x_nombre"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_cargo"] != "") { $_SESSION[ewSessionTblSort . "_x_cargo"] = ""; }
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
	global $x_id_autoridad;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_autoridad)) return false;
	$x_id_autoridad =  (get_magic_quotes_gpc()) ? stripslashes($x_id_autoridad) : $x_id_autoridad;
	$sFilter = str_replace("@id_autoridad", AdjustSql($x_id_autoridad), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_autoridad"] = $row["id_autoridad"];
		$GLOBALS["x_id_autoridad_cat"] = $row["id_autoridad_cat"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_cargo"] = $row["cargo"];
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
	global $x_id_autoridad;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_autoridad)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_autoridad) : $x_id_autoridad;
	$sFilter = str_replace("@id_autoridad", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_autoridad_cat = @$_POST["x_id_autoridad_cat"];
		$x_nombre = @$_POST["x_nombre"];
		$x_cargo = @$_POST["x_cargo"];
		$theValue = ($GLOBALS["x_id_autoridad_cat"] != "") ? intval($GLOBALS["x_id_autoridad_cat"]) : "NULL";
		$fieldList["`id_autoridad_cat`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nombre"]) : $GLOBALS["x_nombre"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`nombre`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_cargo"]) : $GLOBALS["x_cargo"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`cargo`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `autoridades` SET ";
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
	$table = "autoridades";
}
?>
