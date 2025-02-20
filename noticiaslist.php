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
<?php include ("noticiasinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("noticias") : GetAnonymousPriv("noticias");	
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

$fecha = (empty($_SESSION['fecha_resumen'])) ? date("m/d/Y") : $_SESSION['fecha_resumen'];

// Initialize common variables
$x_institucion = NULL;
$ox_institucion = NULL;
$z_institucion = NULL;
$ar_x_institucion = NULL;
$ari_x_institucion = NULL;

$x_participante = NULL;
$ox_participante = NULL;
$z_participante = NULL;
$ar_x_participante = NULL;
$ari_x_participante = NULL;

$x_categoria = NULL;
$ox_categoria = NULL;
$z_categoria = NULL;
$ar_x_categoria = NULL;
$ari_x_categoria = NULL;

$x_id_noticia = NULL;
$ox_id_noticia = NULL;
$z_id_noticia = NULL;
$ar_x_id_noticia = NULL;
$ari_x_id_noticia = NULL;
$x_id_noticiaList = NULL;
$x_id_noticiaChk = NULL;
$cbo_x_id_noticia_js = NULL;
$x_id_usuario = NULL;
$ox_id_usuario = NULL;
$z_id_usuario = NULL;
$ar_x_id_usuario = NULL;
$ari_x_id_usuario = NULL;
$x_id_usuarioList = NULL;
$x_id_usuarioChk = NULL;
$cbo_x_id_usuario_js = NULL;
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
$x_titulo = NULL;
$ox_titulo = NULL;
$z_titulo = NULL;
$ar_x_titulo = NULL;
$ari_x_titulo = NULL;
$x_tituloList = NULL;
$x_tituloChk = NULL;
$cbo_x_titulo_js = NULL;
$x_resumen = NULL;
$ox_resumen = NULL;
$z_resumen = NULL;
$ar_x_resumen = NULL;
$ari_x_resumen = NULL;
$x_resumenList = NULL;
$x_resumenChk = NULL;
$cbo_x_resumen_js = NULL;
$x_seccion = NULL;
$ox_seccion = NULL;
$z_seccion = NULL;
$ar_x_seccion = NULL;
$ari_x_seccion = NULL;
$x_seccionList = NULL;
$x_seccionChk = NULL;
$cbo_x_seccion_js = NULL;
$x_fuente = NULL;
$ox_fuente = NULL;
$z_fuente = NULL;
$ar_x_fuente = NULL;
$ari_x_fuente = NULL;
$x_fuenteList = NULL;
$x_fuenteChk = NULL;
$cbo_x_fuente_js = NULL;
$x_genero = NULL;
$ox_genero = NULL;
$z_genero = NULL;
$ar_x_genero = NULL;
$ari_x_genero = NULL;
$x_generoList = NULL;
$x_generoChk = NULL;
$cbo_x_genero_js = NULL;
$x_titular = NULL;
$ox_titular = NULL;
$z_titular = NULL;
$ar_x_titular = NULL;
$ari_x_titular = NULL;
$x_titularList = NULL;
$x_titularChk = NULL;
$cbo_x_titular_js = NULL;
$x_agregada = NULL;
$ox_agregada = NULL;
$z_agregada = NULL;
$ar_x_agregada = NULL;
$ari_x_agregada = NULL;
$x_agregadaList = NULL;
$x_agregadaChk = NULL;
$cbo_x_agregada_js = NULL;
$x_id_noticia_resumen = NULL;
$ox_id_noticia_resumen = NULL;
$z_id_noticia_resumen = NULL;
$ar_x_id_noticia_resumen = NULL;
$ari_x_id_noticia_resumen = NULL;
$x_id_noticia_resumenList = NULL;
$x_id_noticia_resumenChk = NULL;
$cbo_x_id_noticia_resumen_js = NULL;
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
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td bgcolor="#999999"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><font color="#FFFFFF">Buscar Noticia Relacionada</font></td>
        <td><table border="0" align="right" cellpadding="2" cellspacing="1">
          <form method="post" action="noticias_relacionadas.php">
            <tr>
              <td>Resumen:</td>
              <td><input name="resumen" type="text" class="form-txt" id="resumen" size="50" maxlength="100" /></td>
              <td>Fecha:</td>
              <td><input name="fecha" type="text" class="form-txt" id="fecha" size="8" maxlength="100" value="<php echo htmlspecialchars($fecha); ?>" /></td>
              <td nowrap="nowrap"><button type="submit" name="btnAction" id="btnAction" value="Buscar" ><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar</button></td>
            </tr>
          </form>
        </table></td>
      </tr>
    </table>
      </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>

<table width="100%" border="0" cellpadding="3" cellspacing="0" class="ewBasicSearch">
<form id="fnoticiaslistsrch" name="fnoticiaslistsrch" action="noticiaslist.php" style="margin::0;" >
  <tr>
    <td>
	<button type="button" onclick="javascript:window.location='noticiaslist.php?cmd=reset';" name="mostrar"><img src="images/list_all.gif" width="16" height="16" border="0" class="icon" /> Mostrar todo</button>
	<button type="button" onclick="javascript:window.location='noticiassrch.php';" name="cancel"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Búsqueda avanzada</button>
    </td>
    <td align="right">
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='noticiasadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    </td>
  </tr>
</form>
</table>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Noticias de Prensa</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form method="post">
  <table id="ewlistmain" class="ewTable">
    <!-- Table header -->
    <tr class="ewTableHeader">
      <td width="80" valign="top"><span> <a href="noticiaslist.php?order=<?php echo urlencode("fecha"); ?>"> Fecha
        <?php if (@$_SESSION[ewSessionTblSort . "_x_fecha"] == "ASC") { ?>
              <img src="images/sortup.gif" width="10" height="9" border="0" />
              <?php } elseif (@$_SESSION[ewSessionTblSort . "_x_fecha"] == "DESC") { ?>
              <img src="images/sortdown.gif" width="10" height="9" border="0" />
              <?php } ?>
      </a> </span></td>
      <td valign="top"><span> <a href="noticiaslist.php?order=<?php echo urlencode("titulo"); ?>"> Titulo
        <?php if (@$_SESSION[ewSessionTblSort . "_x_titulo"] == "ASC") { ?>
              <img src="images/sortup.gif" width="10" height="9" border="0" />
              <?php } elseif (@$_SESSION[ewSessionTblSort . "_x_titulo"] == "DESC") { ?>
              <img src="images/sortdown.gif" width="10" height="9" border="0" />
              <?php } ?>
      </a> </span></td>
      <td valign="top"><span> <a href="noticiaslist.php?order=<?php echo urlencode("id_medio"); ?>"> Medio
              <?php if (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "ASC") { ?>
        <img src="images/sortup.gif" width="10" height="9" border="0" />
        <?php } elseif (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "DESC") { ?>
        <img src="images/sortdown.gif" width="10" height="9" border="0" />
        <?php } ?>
      </a> </span></td>
      <td valign="top">Resumen</td>
      <td width="16px">&nbsp;</td>
      <td width="16">&nbsp;</td>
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
		$x_id_noticia = $row["id_noticia"];
		$x_id_usuario = $row["id_usuario"];
		$x_id_grupo = $row["id_grupo"];
		$x_id_cliente = $row["id_cliente"];
		$x_id_medio = $row["id_medio"];
		$x_fecha = $row["fecha"];
		$x_titulo = $row["titulo"];
		$x_resumen = $row["resumen"];
		$x_seccion = $row["seccion"];
		$x_fuente = $row["fuente"];
		$x_genero = $row["genero"];
		$x_titular = $row["titular"];
		$x_agregada = $row["agregada"];
?>
    <!-- Table body -->
    <tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
      <td onclick="window.location='noticiasview.php?id_noticia=<?= $x_id_noticia ?>'"><span> <?php echo FormatDateTime($x_fecha,6); ?> </span></td>
      <td onclick="window.location='noticiasview.php?id_noticia=<?= $x_id_noticia ?>'"><span> <?php echo $x_titulo; ?> </span></td>
      <!-- id_medio -->
      <td onclick="window.location='noticiasview.php?id_noticia=<?= $x_id_noticia ?>'"><span>
        <?php
if ((!is_null($x_id_medio)) && ($x_id_medio != "")) {
	$sSqlWrk = "SELECT `nombre` FROM `medios`";
	$sTmp = $x_id_medio;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_medio` = " . $sTmp . "";
	$sSqlWrk .= " AND (" . "`medio` = '1'" . ")"; // Selection list filter
	$sSqlWrk .= " ORDER BY `nombre` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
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
      <td onclick="window.location='noticiasview.php?id_noticia=<?= $x_id_noticia ?>'"><?= nl2br($x_resumen) ?>
        &nbsp;</td>
      <td><?php if ($x_id_usuario != '') { ?>
	  <img src="images/client_add.gif" width="16" height="16" />
	  <?php }?></td>
      <td width="16"><span class="phpmaker"><a href="noticiascopy.php?id_noticia=<?= $x_id_noticia ?>"><img src="images/copy.gif" alt="Copiar" border="0" class="icon"/></a></span></td>
      <!-- fecha -->
      <!-- titulo -->
      <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
	  <td width="16"><span class="phpmaker"><a href="<?php if ($x_id_noticia != "") {echo "noticiasedit.php?id_noticia=" . urlencode($x_id_noticia); } else { echo "javascript:alert('&iexcl;Registro Inv&aacute;lido! La Clave est&aacute; Vac&iacute;a');";} ?>"><img src="images/edit.gif" class="icon"/></a></span></td>
      <?php } ?>
	  <?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
	  <td width="16"><span class="phpmaker"><a href="<?php if ($x_id_noticia != "") {echo "noticiasdelete.php?id_noticia=" . urlencode($x_id_noticia); } else { echo "javascript:alert('&iexcl;Registro Inv&aacute;lido! La Clave est&aacute; Vac&iacute;a');";} ?>"><img src="images/delete.gif" class="icon"/></a></span></td>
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
<form action="noticiaslist.php" name="ewpagerform" id="ewpagerform">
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
	<td><a href="noticiaslist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="noticiaslist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="noticiaslist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="noticiaslist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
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

	// Field institucion
	$sSrchStr = "";
		$GLOBALS["x_institucion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_institucion"]) : @$_GET["x_institucion"];
	$GLOBALS["z_institucion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_institucion"]) : @$_GET["z_institucion"];
	$arrFldOpr = split(",", $GLOBALS["z_institucion"]);
	if ($GLOBALS["x_institucion"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "noticias_instituciones.nombre " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_institucion"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field participante
	$sSrchStr = "";
		$GLOBALS["x_participante"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_participante"]) : @$_GET["x_participante"];
	$GLOBALS["z_participante"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_participante"]) : @$_GET["z_participante"];
	$arrFldOpr = split(",", $GLOBALS["z_participante"]);
	if ($GLOBALS["x_participante"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "noticias_autoridades.nombre " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_participante"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field categoria
	$sSrchStr = "";
		$GLOBALS["x_categoria"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_categoria"]) : @$_GET["x_categoria"];
	$GLOBALS["z_categoria"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_categoria"]) : @$_GET["z_categoria"];
	$arrFldOpr = split(",", $GLOBALS["z_categoria"]);
	if ($GLOBALS["x_categoria"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "noticias_categorias.id_categoria " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_categoria"]) . @$arrFldOpr[2] . " ";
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

	// Field seccion
	$sSrchStr = "";
		$GLOBALS["x_seccion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_seccion"]) : @$_GET["x_seccion"];
	$GLOBALS["z_seccion"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_seccion"]) : @$_GET["z_seccion"];
	$arrFldOpr = split(",", $GLOBALS["z_seccion"]);
	if ($GLOBALS["x_seccion"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`seccion` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_seccion"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field fuente
	$sSrchStr = "";
		$GLOBALS["x_fuente"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_fuente"]) : @$_GET["x_fuente"];
	$GLOBALS["z_fuente"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_fuente"]) : @$_GET["z_fuente"];
	$arrFldOpr = split(",", $GLOBALS["z_fuente"]);
	if ($GLOBALS["x_fuente"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`fuente` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_fuente"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field genero
	$sSrchStr = "";
		$GLOBALS["x_genero"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_genero"]) : @$_GET["x_genero"];
	$GLOBALS["z_genero"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_genero"]) : @$_GET["z_genero"];
	$arrFldOpr = split(",", $GLOBALS["z_genero"]);
	if ($GLOBALS["x_genero"] != "" And is_numeric($GLOBALS["x_genero"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`genero` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_genero"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field titular
	$sSrchStr = "";
		$GLOBALS["x_titular"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_titular"]) : @$_GET["x_titular"];
	$GLOBALS["z_titular"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_titular"]) : @$_GET["z_titular"];
	$arrFldOpr = split(",", $GLOBALS["z_titular"]);
	if ($GLOBALS["x_titular"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`titular` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_titular"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}
	if ($sSrchAdvanced != "") { // Save settings
		$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"] = $GLOBALS["x_id_medio"];
		$_SESSION[ewSessionTblAdvSrch . "_x_fecha"] = $GLOBALS["x_fecha"];
		$_SESSION[ewSessionTblAdvSrch . "_v_fecha"] = $GLOBALS["v_fecha"];
		$_SESSION[ewSessionTblAdvSrch . "_y_fecha"] = $GLOBALS["y_fecha"];
		$_SESSION[ewSessionTblAdvSrch . "_x_titulo"] = $GLOBALS["x_titulo"];
		$_SESSION[ewSessionTblAdvSrch . "_x_institucion"] = $GLOBALS["x_institucion"];
		$_SESSION[ewSessionTblAdvSrch . "_x_participante"] = $GLOBALS["x_participante"];
		$_SESSION[ewSessionTblAdvSrch . "_x_categoria"] = $GLOBALS["x_categoria"];
		$_SESSION[ewSessionTblAdvSrch . "_x_resumen"] = $GLOBALS["x_resumen"];
		$_SESSION[ewSessionTblAdvSrch . "_x_seccion"] = $GLOBALS["x_seccion"];
		$_SESSION[ewSessionTblAdvSrch . "_x_fuente"] = $GLOBALS["x_fuente"];
		$_SESSION[ewSessionTblAdvSrch . "_x_genero"] = $GLOBALS["x_genero"];
		$_SESSION[ewSessionTblAdvSrch . "_x_titular"] = $GLOBALS["x_titular"];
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
	$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_fecha"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_y_fecha"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_titulo"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_institucion"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_participante"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_categoria"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_resumen"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_seccion"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_fuente"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_genero"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_titular"] = "";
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
	$GLOBALS["x_id_medio"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"];
	$GLOBALS["x_fecha"] = @$_SESSION[ewSessionTblAdvSrch . "_x_fecha"];
	$GLOBALS["y_fecha"] = @$_SESSION[ewSessionTblAdvSrch . "_y_fecha"];
	$GLOBALS["x_titulo"] = @$_SESSION[ewSessionTblAdvSrch . "_x_titulo"];
	$GLOBALS["x_institucion"] = @$_SESSION[ewSessionTblAdvSrch . "_x_institucion"];
	$GLOBALS["x_participante"] = @$_SESSION[ewSessionTblAdvSrch . "_x_participante"];
	$GLOBALS["x_categoria"] = @$_SESSION[ewSessionTblAdvSrch . "_x_categoria"];
	$GLOBALS["x_resumen"] = @$_SESSION[ewSessionTblAdvSrch . "_x_resumen"];
	$GLOBALS["x_seccion"] = @$_SESSION[ewSessionTblAdvSrch . "_x_seccion"];
	$GLOBALS["x_fuente"] = @$_SESSION[ewSessionTblAdvSrch . "_x_fuente"];
	$GLOBALS["x_genero"] = @$_SESSION[ewSessionTblAdvSrch . "_x_genero"];
	$GLOBALS["x_titular"] = @$_SESSION[ewSessionTblAdvSrch . "_x_titular"];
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

		// Field `titulo`
		if ($sOrder == "titulo") {
			$sSortField = "`titulo`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_titulo"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_titulo"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_titulo"] != "") { @$_SESSION[ewSessionTblSort . "_x_titulo"] = ""; }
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
			if (@$_SESSION[ewSessionTblSort . "_x_titulo"] != "") { $_SESSION[ewSessionTblSort . "_x_titulo"] = ""; }
		}

		// Reset start position (Reset command)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}
?>
