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
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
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
<form id="fclienteslistsrch" name="fclienteslistsrch" action="clienteslist.php"  onSubmit="return EW_checkMyForm2(this);" >
<input type="hidden" name="a_search" value="E">
<table class="ewBasicSearch" width="100%">
	<tr>
	  <td colspan="2" class="ewTableHeader">Busqueda R&aacute;pida </td>
    </tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Organizacion</span><input type="hidden" name="z_organizacion" value="LIKE,'%,%'"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<input type="text" name="x_organizacion" id="x_organizacion" size="50" maxlength="100" value="<?php echo htmlspecialchars(@$x_organizacion) ?>">
</span></td>
			</tr></table>
			</td>
		</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span class="phpmaker">Nombre</span><input type="hidden" name="z_nombre" value="LIKE,'%,%'"></td>
		<td class="ewTableAltRow">
			<table border="0" cellspacing="0" cellpadding="0"><tr>
				<td><span class="phpmaker">
<input type="text" name="x_nombre" id="x_nombre" size="50" maxlength="100" value="<?php echo htmlspecialchars(@$x_nombre) ?>">
</span></td>
			</tr></table>
			</td>
		</tr>
</table>
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<button type="Submit" value="Buscar"><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar </button>&nbsp;
			<button type="button" onclick="javascript:window.location='clienteslist.php?cmd=reset';" name="mostrar"><img src="images/list_all.gif" width="16" height="16" border="0" class="icon" /> Mostrar todo</button>&nbsp;
		</span></td>
	</tr>
</table>
</form>
<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
<div align="right">
<table class="ewListAdd">
	<tr>
		<td>
		<button type="button" onclick="javascript:window.location='clientesadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td>
	</tr>
</table>
</div>
<?php } ?>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Clientes</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form method="post">
<table id="ewlistmain" class="ewTable">
	<!-- Table header -->
	<tr class="ewTableHeader">
		<td valign="top"><span>
	<a href="clienteslist.php?order=<?php echo urlencode("organizacion"); ?>">
	Organizacion<?php if (@$_SESSION[ewSessionTblSort . "_x_organizacion"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_organizacion"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="clienteslist.php?order=<?php echo urlencode("nombre"); ?>">
	Nombre<?php if (@$_SESSION[ewSessionTblSort . "_x_nombre"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_nombre"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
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
		$x_id_cliente = $row["id_cliente"];
		$x_tipo = $row["tipo"];
		$x_organizacion = $row["organizacion"];
		$x_nombre = $row["nombre"];
		$x_direccion_1 = $row["direccion_1"];
		$x_direccion_2 = $row["direccion_2"];
		$x_pais = $row["pais"];
		$x_estado = $row["estado"];
		$x_ciudad = $row["ciudad"];
		$x_tel = $row["tel"];
		$x_fax = $row["fax"];
		$x_email = $row["email"];
		$x_estatus = $row["estatus"];
		$x_url = $row["url"];
		$x_ver_noticias = $row["ver_noticias"];
		$x_ver_anuncios = $row["ver_anuncios"];
		$x_db_imagenes = $row["db_imagenes"];
?>
	<!-- Table body -->
	<tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
		<!-- organizacion -->
		<td onclick="window.location='clientesview.php?id_cliente=<?= $x_id_cliente ?>'"><span>
<?php echo $x_organizacion; ?>
</span></td>
		<!-- nombre -->
		<td onclick="window.location='clientesview.php?id_cliente=<?= $x_id_cliente ?>'"><span>
<?php echo $x_nombre; ?>
</span></td>
<?php if (($ewCurSec & ewAllowView) == ewAllowView) { ?>
<?php } ?>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_cliente != "") {echo "clientesedit.php?id_cliente=" . urlencode($x_id_cliente); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/edit.gif" class="icon"/></a></span></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_cliente != "") {echo "clientesdelete.php?id_cliente=" . urlencode($x_id_cliente); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/delete.gif" class="icon"/></a></span></td>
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
<form action="clienteslist.php" name="ewpagerform" id="ewpagerform">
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
	<td><a href="clienteslist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="clienteslist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="clienteslist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="clienteslist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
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

	// Field tipo
	$sSrchStr = "";
		$GLOBALS["x_tipo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_tipo"]) : @$_GET["x_tipo"];
	$GLOBALS["z_tipo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_tipo"]) : @$_GET["z_tipo"];
	$arrFldOpr = split(",", $GLOBALS["z_tipo"]);
	if ($GLOBALS["x_tipo"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`tipo` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_tipo"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field organizacion
	$sSrchStr = "";
		$GLOBALS["x_organizacion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_organizacion"]) : @$_GET["x_organizacion"];
	$GLOBALS["z_organizacion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_organizacion"]) : @$_GET["z_organizacion"];
	$arrFldOpr = split(",", $GLOBALS["z_organizacion"]);
	if ($GLOBALS["x_organizacion"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`organizacion` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_organizacion"]) . @$arrFldOpr[2] . " ";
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

	// Field direccion_1
	$sSrchStr = "";
		$GLOBALS["x_direccion_1"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_direccion_1"]) : @$_GET["x_direccion_1"];
	$GLOBALS["z_direccion_1"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_direccion_1"]) : @$_GET["z_direccion_1"];
	$arrFldOpr = split(",", $GLOBALS["z_direccion_1"]);
	if ($GLOBALS["x_direccion_1"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`direccion_1` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_direccion_1"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field direccion_2
	$sSrchStr = "";
		$GLOBALS["x_direccion_2"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_direccion_2"]) : @$_GET["x_direccion_2"];
	$GLOBALS["z_direccion_2"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_direccion_2"]) : @$_GET["z_direccion_2"];
	$arrFldOpr = split(",", $GLOBALS["z_direccion_2"]);
	if ($GLOBALS["x_direccion_2"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`direccion_2` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_direccion_2"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field pais
	$sSrchStr = "";
		$GLOBALS["x_pais"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_pais"]) : @$_GET["x_pais"];
	$GLOBALS["z_pais"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_pais"]) : @$_GET["z_pais"];
	$arrFldOpr = split(",", $GLOBALS["z_pais"]);
	if ($GLOBALS["x_pais"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`pais` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_pais"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field estado
	$sSrchStr = "";
		$GLOBALS["x_estado"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_estado"]) : @$_GET["x_estado"];
	$GLOBALS["z_estado"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_estado"]) : @$_GET["z_estado"];
	$arrFldOpr = split(",", $GLOBALS["z_estado"]);
	if ($GLOBALS["x_estado"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`estado` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_estado"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field ciudad
	$sSrchStr = "";
		$GLOBALS["x_ciudad"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_ciudad"]) : @$_GET["x_ciudad"];
	$GLOBALS["z_ciudad"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_ciudad"]) : @$_GET["z_ciudad"];
	$arrFldOpr = split(",", $GLOBALS["z_ciudad"]);
	if ($GLOBALS["x_ciudad"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`ciudad` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_ciudad"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field tel
	$sSrchStr = "";
		$GLOBALS["x_tel"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_tel"]) : @$_GET["x_tel"];
	$GLOBALS["z_tel"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_tel"]) : @$_GET["z_tel"];
	$arrFldOpr = split(",", $GLOBALS["z_tel"]);
	if ($GLOBALS["x_tel"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`tel` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_tel"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field fax
	$sSrchStr = "";
		$GLOBALS["x_fax"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_fax"]) : @$_GET["x_fax"];
	$GLOBALS["z_fax"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_fax"]) : @$_GET["z_fax"];
	$arrFldOpr = split(",", $GLOBALS["z_fax"]);
	if ($GLOBALS["x_fax"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`fax` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_fax"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field email
	$sSrchStr = "";
		$GLOBALS["x_email"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_email"]) : @$_GET["x_email"];
	$GLOBALS["z_email"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_email"]) : @$_GET["z_email"];
	$arrFldOpr = split(",", $GLOBALS["z_email"]);
	if ($GLOBALS["x_email"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`email` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_email"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field estatus
	$sSrchStr = "";
		$GLOBALS["x_estatus"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_estatus"]) : @$_GET["x_estatus"];
	$GLOBALS["z_estatus"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_estatus"]) : @$_GET["z_estatus"];
	$arrFldOpr = split(",", $GLOBALS["z_estatus"]);
	if ($GLOBALS["x_estatus"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`estatus` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_estatus"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field url
	$sSrchStr = "";
		$GLOBALS["x_url"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_url"]) : @$_GET["x_url"];
	$GLOBALS["z_url"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_url"]) : @$_GET["z_url"];
	$arrFldOpr = split(",", $GLOBALS["z_url"]);
	if ($GLOBALS["x_url"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`url` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_url"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field ver_noticias
	$sSrchStr = "";
		$GLOBALS["x_ver_noticias"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_ver_noticias"]) : @$_GET["x_ver_noticias"];
	$GLOBALS["z_ver_noticias"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_ver_noticias"]) : @$_GET["z_ver_noticias"];
	$arrFldOpr = split(",", $GLOBALS["z_ver_noticias"]);
	if ($GLOBALS["x_ver_noticias"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`ver_noticias` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_ver_noticias"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field ver_anuncios
	$sSrchStr = "";
		$GLOBALS["x_ver_anuncios"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_ver_anuncios"]) : @$_GET["x_ver_anuncios"];
	$GLOBALS["z_ver_anuncios"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_ver_anuncios"]) : @$_GET["z_ver_anuncios"];
	$arrFldOpr = split(",", $GLOBALS["z_ver_anuncios"]);
	if ($GLOBALS["x_ver_anuncios"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`ver_anuncios` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_ver_anuncios"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field db_imagenes
	$sSrchStr = "";
		$GLOBALS["x_db_imagenes"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_db_imagenes"]) : @$_GET["x_db_imagenes"];
	$GLOBALS["z_db_imagenes"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_db_imagenes"]) : @$_GET["z_db_imagenes"];
	$arrFldOpr = split(",", $GLOBALS["z_db_imagenes"]);
	if ($GLOBALS["x_db_imagenes"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`db_imagenes` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_db_imagenes"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}
	if ($sSrchAdvanced != "") { // Save settings
		$_SESSION[ewSessionTblAdvSrch . "_x_id_cliente"] = $GLOBALS["x_id_cliente"];
		$_SESSION[ewSessionTblAdvSrch . "_x_tipo"] = $GLOBALS["x_tipo"];
		$_SESSION[ewSessionTblAdvSrch . "_x_organizacion"] = $GLOBALS["x_organizacion"];
		$_SESSION[ewSessionTblAdvSrch . "_x_nombre"] = $GLOBALS["x_nombre"];
		$_SESSION[ewSessionTblAdvSrch . "_x_direccion_1"] = $GLOBALS["x_direccion_1"];
		$_SESSION[ewSessionTblAdvSrch . "_x_direccion_2"] = $GLOBALS["x_direccion_2"];
		$_SESSION[ewSessionTblAdvSrch . "_x_pais"] = $GLOBALS["x_pais"];
		$_SESSION[ewSessionTblAdvSrch . "_x_estado"] = $GLOBALS["x_estado"];
		$_SESSION[ewSessionTblAdvSrch . "_x_ciudad"] = $GLOBALS["x_ciudad"];
		$_SESSION[ewSessionTblAdvSrch . "_x_tel"] = $GLOBALS["x_tel"];
		$_SESSION[ewSessionTblAdvSrch . "_x_fax"] = $GLOBALS["x_fax"];
		$_SESSION[ewSessionTblAdvSrch . "_x_email"] = $GLOBALS["x_email"];
		$_SESSION[ewSessionTblAdvSrch . "_x_estatus"] = $GLOBALS["x_estatus"];
		$_SESSION[ewSessionTblAdvSrch . "_x_url"] = $GLOBALS["x_url"];
		$_SESSION[ewSessionTblAdvSrch . "_x_ver_noticias"] = $GLOBALS["x_ver_noticias"];
		$_SESSION[ewSessionTblAdvSrch . "_x_ver_anuncios"] = $GLOBALS["x_ver_anuncios"];
		$_SESSION[ewSessionTblAdvSrch . "_x_db_imagenes"] = $GLOBALS["x_db_imagenes"];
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
	$_SESSION[ewSessionTblAdvSrch . "_x_id_cliente"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_tipo"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_organizacion"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_nombre"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_direccion_1"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_direccion_2"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_pais"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_estado"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_ciudad"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_tel"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_fax"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_email"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_estatus"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_url"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_ver_noticias"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_ver_anuncios"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_db_imagenes"] = "";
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
	$GLOBALS["x_id_cliente"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_cliente"];
	$GLOBALS["x_tipo"] = @$_SESSION[ewSessionTblAdvSrch . "_x_tipo"];
	$GLOBALS["x_organizacion"] = @$_SESSION[ewSessionTblAdvSrch . "_x_organizacion"];
	$GLOBALS["x_nombre"] = @$_SESSION[ewSessionTblAdvSrch . "_x_nombre"];
	$GLOBALS["x_direccion_1"] = @$_SESSION[ewSessionTblAdvSrch . "_x_direccion_1"];
	$GLOBALS["x_direccion_2"] = @$_SESSION[ewSessionTblAdvSrch . "_x_direccion_2"];
	$GLOBALS["x_pais"] = @$_SESSION[ewSessionTblAdvSrch . "_x_pais"];
	$GLOBALS["x_estado"] = @$_SESSION[ewSessionTblAdvSrch . "_x_estado"];
	$GLOBALS["x_ciudad"] = @$_SESSION[ewSessionTblAdvSrch . "_x_ciudad"];
	$GLOBALS["x_tel"] = @$_SESSION[ewSessionTblAdvSrch . "_x_tel"];
	$GLOBALS["x_fax"] = @$_SESSION[ewSessionTblAdvSrch . "_x_fax"];
	$GLOBALS["x_email"] = @$_SESSION[ewSessionTblAdvSrch . "_x_email"];
	$GLOBALS["x_estatus"] = @$_SESSION[ewSessionTblAdvSrch . "_x_estatus"];
	$GLOBALS["x_url"] = @$_SESSION[ewSessionTblAdvSrch . "_x_url"];
	$GLOBALS["x_ver_noticias"] = @$_SESSION[ewSessionTblAdvSrch . "_x_ver_noticias"];
	$GLOBALS["x_ver_anuncios"] = @$_SESSION[ewSessionTblAdvSrch . "_x_ver_anuncios"];
	$GLOBALS["x_db_imagenes"] = @$_SESSION[ewSessionTblAdvSrch . "_x_db_imagenes"];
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

		// Field `organizacion`
		if ($sOrder == "organizacion") {
			$sSortField = "`organizacion`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_organizacion"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_organizacion"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_organizacion"] != "") { @$_SESSION[ewSessionTblSort . "_x_organizacion"] = ""; }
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
			if (@$_SESSION[ewSessionTblSort . "_x_organizacion"] != "") { $_SESSION[ewSessionTblSort . "_x_organizacion"] = ""; }
			if (@$_SESSION[ewSessionTblSort . "_x_nombre"] != "") { $_SESSION[ewSessionTblSort . "_x_nombre"] = ""; }
		}

		// Reset start position (Reset command)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}
?>
