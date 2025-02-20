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
<?php include ("radio_anunciosinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio_anuncios") : GetAnonymousPriv("radio_anuncios");	
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_radio_anuncio = NULL;
$ox_id_radio_anuncio = NULL;
$z_id_radio_anuncio = NULL;
$ar_x_id_radio_anuncio = NULL;
$ari_x_id_radio_anuncio = NULL;
$x_id_radio_anuncioList = NULL;
$x_id_radio_anuncioChk = NULL;
$cbo_x_id_radio_anuncio_js = NULL;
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

$sLimit = ewSqlLimit;

// Build search criteria
if ($sSrchAdvanced != "") {
	if ($sSrchWhere != "") $sSrchWhere .= " AND ";
	$sSrchWhere .= "(" . $sSrchAdvanced . ")"; // Advanced Search
	$sLimit = "";
}
if ($sSrchBasic != "") {
	if ($sSrchWhere != "") $sSrchWhere .= " AND ";
	$sSrchWhere .= "(" . $sSrchBasic . ")"; // Basic Search
	$sLimit = "";
}

// Save search criteria
if ($sSrchWhere != "") {
	$_SESSION[ewSessionTblSearchWhere] = $sSrchWhere;

	// Reset start record counter (new search)
	$nStartRec = 1;
	$_SESSION[ewSessionTblStartRec] = $nStartRec;
	$sLimit = "";
} else {
	$sSrchWhere = @$_SESSION[ewSessionTblSearchWhere];
	RestoreSearch();
	$sLimit = ewSqlLimit;
}

// Build filter condition
$sDbWhere = "";
if (($ewCurSec & ewAllowList) != ewAllowList) {
	$sDbWhere = "(0=1)";
}
if ($sDbWhereDetail != "") {
	if ($sDbWhere != "") $sDbWhere .= " AND ";
	$sDbWhere .= "(" . $sDbWhereDetail . ")";
	$sLimit = "";
}
if ($sSrchWhere != "") {
	if ($sDbWhere != "") $sDbWhere .= " AND ";
	$sDbWhere .= "(" . $sSrchWhere . ")";
	$sLimit = "";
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
<table width="100%" border="0" cellspacing="0" cellpadding="3">
<form id="fradio_anuncioslistsrch" name="fradio_anuncioslistsrch" action="radio_anuncioslist.php" >
	<tr>
		<td>
			<button type="button" onclick="javascript:window.location='radio_anuncioslist.php?cmd=reset';" name="mostrar"><img src="images/list_all.gif" width="16" height="16" border="0" class="icon" /> Mostrar todo</button>&nbsp;
			<button type="button" onclick="javascript:window.location='radio_anunciossrch.php';" name="cancel"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Búsqueda avanzada</button>
		</td>
		<td align="right">
			<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
			<button type="button" onclick="javascript:window.location='radio_anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
			<?php } ?>
	        </td>
	</tr>
</form>
</table>

<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Radio - Listado</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form method="post">
<table id="ewlistmain" class="ewTable">
	<!-- Table header -->
	<tr class="ewTableHeader">
		<td valign="top"><span>
	<a href="radio_anuncioslist.php?order=<?php echo urlencode("id_institucion"); ?>">
	Institucion<?php if (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_anuncioslist.php?order=<?php echo urlencode("producto"); ?>">
	Producto<?php if (@$_SESSION[ewSessionTblSort . "_x_producto"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_producto"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_anuncioslist.php?order=<?php echo urlencode("marca"); ?>">
	Marca<?php if (@$_SESSION[ewSessionTblSort . "_x_marca"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_marca"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_anuncioslist.php?order=<?php echo urlencode("titulo"); ?>">
	Titulo<?php if (@$_SESSION[ewSessionTblSort . "_x_titulo"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_titulo"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_anuncioslist.php?order=<?php echo urlencode("version"); ?>">
	Version<?php if (@$_SESSION[ewSessionTblSort . "_x_version"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_version"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="radio_anuncioslist.php?order=<?php echo urlencode("tiempo"); ?>">
	Tiempo<?php if (@$_SESSION[ewSessionTblSort . "_x_tiempo"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_tiempo"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
<?php if (($ewCurSec & ewAllowView) == ewAllowView) { ?>
<?php } ?>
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
		$x_id_radio_anuncio = $row["id_radio_anuncio"];
		$x_id_agencia = $row["id_agencia"];
		$x_id_institucion_cat = $row["id_institucion_cat"];
		$x_id_institucion = $row["id_institucion"];
		$x_producto = $row["producto"];
		$x_marca = $row["marca"];
		$x_titulo = $row["titulo"];
		$x_version = $row["version"];
		$x_tiempo = $row["tiempo"];
?>
	<!-- Table body -->
	<tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
		<!-- id_institucion -->
		<td onclick="window.location='radio_anunciosview.php?id_radio_anuncio=<?= $x_id_radio_anuncio ?>'"><span>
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
		<!-- producto -->
		<td onclick="window.location='radio_anunciosview.php?id_radio_anuncio=<?= $x_id_radio_anuncio ?>'"><span>
<?php echo $x_producto; ?>
</span></td>
		<!-- marca -->
		<td onclick="window.location='radio_anunciosview.php?id_radio_anuncio=<?= $x_id_radio_anuncio ?>'"><span>
<?php echo $x_marca; ?>
</span></td>
		<!-- titulo -->
		<td onclick="window.location='radio_anunciosview.php?id_radio_anuncio=<?= $x_id_radio_anuncio ?>'"><span>
<?php echo $x_titulo; ?>
</span></td>
		<!-- version -->
		<td onclick="window.location='radio_anunciosview.php?id_radio_anuncio=<?= $x_id_radio_anuncio ?>'"><span>
<?php echo $x_version; ?>
</span></td>
		<!-- tiempo -->
		<td onclick="window.location='radio_anunciosview.php?id_radio_anuncio=<?= $x_id_radio_anuncio ?>'"><span>
<?php
switch ($x_tiempo) {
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
<?php if (($ewCurSec & ewAllowView) == ewAllowView) { ?>
<?php } ?>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_radio_anuncio != "") {echo "radio_anunciosedit.php?id_radio_anuncio=" . urlencode($x_id_radio_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/edit.gif" class="icon"/></a></span></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_radio_anuncio != "") {echo "radio_anunciosdelete.php?id_radio_anuncio=" . urlencode($x_id_radio_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/delete.gif" class="icon"/></a></span></td>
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
<form action="radio_anuncioslist.php" name="ewpagerform" id="ewpagerform">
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
	<td><a href="radio_anuncioslist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="radio_anuncioslist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="radio_anuncioslist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="radio_anuncioslist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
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

	// Field id_agencia
	$sSrchStr = "";
		$GLOBALS["x_id_agencia"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_agencia"]) : @$_GET["x_id_agencia"];
	$GLOBALS["z_id_agencia"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_agencia"]) : @$_GET["z_id_agencia"];
	$arrFldOpr = split(",", $GLOBALS["z_id_agencia"]);
	if ($GLOBALS["x_id_agencia"] != "" And is_numeric($GLOBALS["x_id_agencia"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_agencia` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_agencia"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field id_institucion_cat
	$sSrchStr = "";
		$GLOBALS["x_id_institucion_cat"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_institucion_cat"]) : @$_GET["x_id_institucion_cat"];
	$GLOBALS["z_id_institucion_cat"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_institucion_cat"]) : @$_GET["z_id_institucion_cat"];
	$arrFldOpr = split(",", $GLOBALS["z_id_institucion_cat"]);
	if ($GLOBALS["x_id_institucion_cat"] != "" And is_numeric($GLOBALS["x_id_institucion_cat"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_institucion_cat` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_institucion_cat"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field id_institucion
	$sSrchStr = "";
		$GLOBALS["x_id_institucion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_id_institucion"]) : @$_GET["x_id_institucion"];
	$GLOBALS["z_id_institucion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_id_institucion"]) : @$_GET["z_id_institucion"];
	$arrFldOpr = split(",", $GLOBALS["z_id_institucion"]);
	if ($GLOBALS["x_id_institucion"] != "" And is_numeric($GLOBALS["x_id_institucion"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`id_institucion` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_id_institucion"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field producto
	$sSrchStr = "";
		$GLOBALS["x_producto"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_producto"]) : @$_GET["x_producto"];
	$GLOBALS["z_producto"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_producto"]) : @$_GET["z_producto"];
	$arrFldOpr = split(",", $GLOBALS["z_producto"]);
	if ($GLOBALS["x_producto"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`producto` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_producto"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field marca
	$sSrchStr = "";
		$GLOBALS["x_marca"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_marca"]) : @$_GET["x_marca"];
	$GLOBALS["z_marca"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_marca"]) : @$_GET["z_marca"];
	$arrFldOpr = split(",", $GLOBALS["z_marca"]);
	if ($GLOBALS["x_marca"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`marca` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_marca"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field titulo
	$sSrchStr = "";
		$GLOBALS["x_titulo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_titulo"]) : @$_GET["x_titulo"];
	$GLOBALS["z_titulo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_titulo"]) : @$_GET["z_titulo"];
	$arrFldOpr = split(",", $GLOBALS["z_titulo"]);
	if ($GLOBALS["x_titulo"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`titulo` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_titulo"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field version
	$sSrchStr = "";
		$GLOBALS["x_version"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_version"]) : @$_GET["x_version"];
	$GLOBALS["z_version"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_version"]) : @$_GET["z_version"];
	$arrFldOpr = split(",", $GLOBALS["z_version"]);
	if ($GLOBALS["x_version"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`version` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_version"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}
	if ($sSrchAdvanced != "") { // Save settings
		$_SESSION[ewSessionTblAdvSrch . "_x_id_agencia"] = $GLOBALS["x_id_agencia"];
		$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"] = $GLOBALS["x_id_institucion_cat"];
		$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"] = $GLOBALS["x_id_institucion"];
		$_SESSION[ewSessionTblAdvSrch . "_x_producto"] = $GLOBALS["x_producto"];
		$_SESSION[ewSessionTblAdvSrch . "_x_marca"] = $GLOBALS["x_marca"];
		$_SESSION[ewSessionTblAdvSrch . "_x_titulo"] = $GLOBALS["x_titulo"];
		$_SESSION[ewSessionTblAdvSrch . "_x_version"] = $GLOBALS["x_version"];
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
	$_SESSION[ewSessionTblAdvSrch . "_x_id_agencia"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_producto"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_marca"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_titulo"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_version"] = "";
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
	$GLOBALS["x_id_agencia"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_agencia"];
	$GLOBALS["x_id_institucion_cat"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"];
	$GLOBALS["x_id_institucion"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"];
	$GLOBALS["x_producto"] = @$_SESSION[ewSessionTblAdvSrch . "_x_producto"];
	$GLOBALS["x_marca"] = @$_SESSION[ewSessionTblAdvSrch . "_x_marca"];
	$GLOBALS["x_titulo"] = @$_SESSION[ewSessionTblAdvSrch . "_x_titulo"];
	$GLOBALS["x_version"] = @$_SESSION[ewSessionTblAdvSrch . "_x_version"];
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

		// Field `id_institucion`
		if ($sOrder == "id_institucion") {
			$sSortField = "`id_institucion`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_id_institucion"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_id_institucion"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] != "") { @$_SESSION[ewSessionTblSort . "_x_id_institucion"] = ""; }
		}

		// Field `producto`
		if ($sOrder == "producto") {
			$sSortField = "`producto`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_producto"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_producto"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_producto"] != "") { @$_SESSION[ewSessionTblSort . "_x_producto"] = ""; }
		}

		// Field `marca`
		if ($sOrder == "marca") {
			$sSortField = "`marca`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_marca"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_marca"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_marca"] != "") { @$_SESSION[ewSessionTblSort . "_x_marca"] = ""; }
		}

		// Field `titulo`
		if ($sOrder == "titulo") {
			$sSortField = "`titulo`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_titulo"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_titulo"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_titulo"] != "") { @$_SESSION[ewSessionTblSort . "_x_titulo"] = ""; }
		}

		// Field `version`
		if ($sOrder == "version") {
			$sSortField = "`version`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_version"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_version"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_version"] != "") { @$_SESSION[ewSessionTblSort . "_x_version"] = ""; }
		}

		// Field `tiempo`
		if ($sOrder == "tiempo") {
			$sSortField = "`tiempo`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_tiempo"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_tiempo"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_tiempo"] != "") { @$_SESSION[ewSessionTblSort . "_x_tiempo"] = ""; }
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
			if (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] != "") { $_SESSION[ewSessionTblSort . "_x_id_institucion"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_producto"] != "") { $_SESSION[ewSessionTblSort . "_x_producto"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_marca"] != "") { $_SESSION[ewSessionTblSort . "_x_marca"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_titulo"] != "") { $_SESSION[ewSessionTblSort . "_x_titulo"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_version"] != "") { $_SESSION[ewSessionTblSort . "_x_version"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_tiempo"] != "") { $_SESSION[ewSessionTblSort . "_x_tiempo"] = ""; }
		}

		// Reset start position (Reset command)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}
?>
