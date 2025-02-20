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
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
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
<form id="fanuncioslistsrch" name="fanuncioslistsrch" action="anuncioslist.php" >
	<tr>
		<td>
			<button type="button" onclick="javascript:window.location='anuncioslist.php?cmd=reset';" name="mostrar"><img src="images/list_all.gif" width="16" height="16" border="0" class="icon" /> Mostrar todo</button> 
			<button type="button" onclick="javascript:window.location='anunciossrch.php';" name="cancel"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Búsqueda avanzada</button>
		</td>
		<td align="right">
			<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
				<button type="button" onclick="javascript:window.location='anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
			<?php } ?>
		</td>
	</tr>
</form>
</table>

<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Prensa - Listado</td>
	</tr>
</table>
<?php if ($nTotalRecs > 0)  { ?>
<form method="post">
<table id="ewlistmain" class="ewTable">
	<!-- Table header -->
	<tr class="ewTableHeader">
	  <td width="80" valign="top"><span> <a href="anuncioslist.php?order=<?php echo urlencode("fecha"); ?>"> Fecha
	          <?php if (@$_SESSION[ewSessionTblSort . "_x_fecha"] == "ASC") { ?>
	    <img src="images/sortup.gif" width="10" height="9" border="0" />
	    <?php } elseif (@$_SESSION[ewSessionTblSort . "_x_fecha"] == "DESC") { ?>
	    <img src="images/sortdown.gif" width="10" height="9" border="0" />
	    <?php } ?>
      </a> </span></td>
		<td valign="top"><span>
	<a href="anuncioslist.php?order=<?php echo urlencode("id_medio"); ?>">
	Medio<?php if (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_id_medio"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
		<td valign="top"><span>
	<a href="anuncioslist.php?order=<?php echo urlencode("id_institucion"); ?>">
	Institución<?php if (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?>
	</a>
		</span></td>
        <td valign="top">Tema de Campa&ntilde;a </td>
        <td width="16">&nbsp;</td>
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
		$x_id_anuncio = $row["id_anuncio"];
		$x_id_usuario = $row["id_usuario"];
		$x_tipo_usuario = $row["tipo_usuario"];
		$x_id_grupo = $row["id_grupo"];
		$x_id_cliente = $row["id_cliente"];
		$x_id_medio = $row["id_medio"];
		$x_fecha = $row["fecha"];
		$x_tema = $row["tema"];
		$x_id_institucion_cat = $row["id_institucion_cat"];
		$x_id_institucion = $row["id_institucion"];
		$x_id_institucion_pro = $row["id_institucion_pro"];
		$x_seccion = $row["seccion"];
		$x_pagina = $row["pagina"];
		$x_espacio_tipo = $row["espacio_tipo"];
		$x_espacio = $row["espacio"];
		$x_pulgadas = $row["pulgadas"];
		$x_color = $row["color"];
		$x_tarifa = $row["tarifa"];
		$x_costo = $row["costo"];
		$x_agregada = $row["agregada"];
?>
	<!-- Table body -->
	<tr<?php echo $sItemRowClass; ?><?php echo $sListTrJs; ?>>
	  <td onclick="window.location='anunciosview.php?id_anuncio=<?= $x_id_anuncio ?>'"><span> <?php echo FormatDateTime($x_fecha,6); ?> </span></td>
		<!-- id_medio -->
		<td onclick="window.location='anunciosview.php?id_anuncio=<?= $x_id_anuncio ?>'"><span>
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
		<!-- fecha -->
		<!-- id_institucion -->
		<td onclick="window.location='anunciosview.php?id_anuncio=<?= $x_id_anuncio ?>'"><span>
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
        <td onclick="window.location='anunciosview.php?id_anuncio=<?= $x_id_anuncio ?>'"><?php echo $x_tema; ?></td>
        <td><?php if ($x_id_usuario != '') { ?>
          <img src="images/client_add.gif" width="16" height="16" />
          <?php }?></td>
      <?php if (($ewCurSec & ewAllowView) == ewAllowView) { ?>
<?php } ?>
<?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_anuncio != "") {echo "anunciosedit.php?id_anuncio=" . urlencode($x_id_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/edit.gif" class="icon"/></a></span></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><span class="phpmaker"><a href="<?php if ($x_id_anuncio != "") {echo "anunciosdelete.php?id_anuncio=" . urlencode($x_id_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>"><img src="images/delete.gif" class="icon"/></a></span></td>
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
<form action="anuncioslist.php" name="ewpagerform" id="ewpagerform">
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
	<td><a href="anuncioslist.php?start=1"><img src="images/first.gif" alt="Primera" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($PrevStart == $nStartRec) { ?>
	<td><img src="images/prevdisab.gif" alt="Anterior" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="anuncioslist.php?start=<?php echo $PrevStart; ?>"><img src="images/prev.gif" alt="Anterior" width="16" height="16" border="0"></a></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" value="<?php echo intval(($nStartRec-1)/$nDisplayRecs+1); ?>" size="4"></td>
<!--next page button-->
	<?php if ($NextStart == $nStartRec) { ?>
	<td><img src="images/nextdisab.gif" alt="Siguiente" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="anuncioslist.php?start=<?php echo $NextStart; ?>"><img src="images/next.gif" alt="Siguiente" width="16" height="16" border="0"></a></td>
	<?php  } ?>
<!--last page button-->
	<?php if ($LastStart == $nStartRec) { ?>
	<td><img src="images/lastdisab.gif" alt="Ultima" width="16" height="16" border="0"></td>
	<?php } else { ?>
	<td><a href="anuncioslist.php?start=<?php echo $LastStart; ?>"><img src="images/last.gif" alt="Ultima" width="16" height="16" border="0"></a></td>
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

	// Field tema
	$sSrchStr = "";
		$GLOBALS["x_tema"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_tema"]) : @$_GET["x_tema"];
	$GLOBALS["z_tema"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_tema"]) : @$_GET["z_tema"];
	$arrFldOpr = split(",", $GLOBALS["z_tema"]);
	if ($GLOBALS["x_tema"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`tema` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_tema"]) . @$arrFldOpr[2] . " ";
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

	// Field pagina
	$sSrchStr = "";
		$GLOBALS["x_pagina"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_pagina"]) : @$_GET["x_pagina"];
	$GLOBALS["z_pagina"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_pagina"]) : @$_GET["z_pagina"];
	$arrFldOpr = split(",", $GLOBALS["z_pagina"]);
	if ($GLOBALS["x_pagina"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`pagina` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_pagina"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field espacio_tipo
	$sSrchStr = "";
		$GLOBALS["x_espacio_tipo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_espacio_tipo"]) : @$_GET["x_espacio_tipo"];
	$GLOBALS["z_espacio_tipo"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_espacio_tipo"]) : @$_GET["z_espacio_tipo"];
	$arrFldOpr = split(",", $GLOBALS["z_espacio_tipo"]);
	if ($GLOBALS["x_espacio_tipo"] != "" And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`espacio_tipo` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_espacio_tipo"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field espacio
	$sSrchStr = "";
		$GLOBALS["x_espacio"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_espacio"]) : @$_GET["x_espacio"];
	$GLOBALS["z_espacio"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_espacio"]) : @$_GET["z_espacio"];
	$arrFldOpr = split(",", $GLOBALS["z_espacio"]);
	if ($GLOBALS["x_espacio"] != "" And is_numeric($GLOBALS["x_espacio"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`espacio` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_espacio"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field pulgadas
	$sSrchStr = "";
		$GLOBALS["x_pulgadas"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_pulgadas"]) : @$_GET["x_pulgadas"];
	$GLOBALS["z_pulgadas"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_pulgadas"]) : @$_GET["z_pulgadas"];
	$arrFldOpr = split(",", $GLOBALS["z_pulgadas"]);
	if ($GLOBALS["x_pulgadas"] != "" And is_numeric($GLOBALS["x_pulgadas"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`pulgadas` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_pulgadas"]) . @$arrFldOpr[2] . " ";
	}
	if ($sSrchStr != "") {
		if ($sSrchAdvanced != "") $sSrchAdvanced .= " AND ";
		$sSrchAdvanced .= "(" . $sSrchStr . ")";
	}

	// Field color
	$sSrchStr = "";
		$GLOBALS["x_color"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["x_color"]) : @$_GET["x_color"];
	$GLOBALS["z_color"] = (get_magic_quotes_gpc()) ? stripslashes(@$_GET["z_color"]) : @$_GET["z_color"];
	$arrFldOpr = split(",", $GLOBALS["z_color"]);
	if ($GLOBALS["x_color"] != "" And is_numeric($GLOBALS["x_color"]) And isValidOpr($arrFldOpr)) {
		$sSrchStr .= "`color` " . $arrFldOpr[0] . " " . @$arrFldOpr[1] . AdjustSql($GLOBALS["x_color"]) . @$arrFldOpr[2] . " ";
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
		$_SESSION[ewSessionTblAdvSrch . "_x_tema"] = $GLOBALS["x_tema"];
		$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"] = $GLOBALS["x_id_institucion_cat"];
		$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"] = $GLOBALS["x_id_institucion"];
		$_SESSION[ewSessionTblAdvSrch . "_x_seccion"] = $GLOBALS["x_seccion"];
		$_SESSION[ewSessionTblAdvSrch . "_x_pagina"] = $GLOBALS["x_pagina"];
		$_SESSION[ewSessionTblAdvSrch . "_x_espacio_tipo"] = $GLOBALS["x_espacio_tipo"];
		$_SESSION[ewSessionTblAdvSrch . "_x_espacio"] = $GLOBALS["x_espacio"];
		$_SESSION[ewSessionTblAdvSrch . "_x_pulgadas"] = $GLOBALS["x_pulgadas"];
		$_SESSION[ewSessionTblAdvSrch . "_x_color"] = $GLOBALS["x_color"];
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
	$_SESSION[ewSessionTblAdvSrch . "_x_tema"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_seccion"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_pagina"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_espacio_tipo"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_espacio"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_pulgadas"] = "";
	$_SESSION[ewSessionTblAdvSrch . "_x_color"] = "";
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
	$GLOBALS["x_tema"] = @$_SESSION[ewSessionTblAdvSrch . "_x_tema"];
	$GLOBALS["x_id_institucion_cat"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"];
	$GLOBALS["x_id_institucion"] = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"];
	$GLOBALS["x_seccion"] = @$_SESSION[ewSessionTblAdvSrch . "_x_seccion"];
	$GLOBALS["x_pagina"] = @$_SESSION[ewSessionTblAdvSrch . "_x_pagina"];
	$GLOBALS["x_espacio_tipo"] = @$_SESSION[ewSessionTblAdvSrch . "_x_espacio_tipo"];
	$GLOBALS["x_espacio"] = @$_SESSION[ewSessionTblAdvSrch . "_x_espacio"];
	$GLOBALS["x_pulgadas"] = @$_SESSION[ewSessionTblAdvSrch . "_x_pulgadas"];
	$GLOBALS["x_color"] = @$_SESSION[ewSessionTblAdvSrch . "_x_color"];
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

		// Field `id_institucion`
		if ($sOrder == "id_institucion") {
			$sSortField = "`id_institucion`";
			$sLastSort = @$_SESSION[ewSessionTblSort . "_x_id_institucion"];
			$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			$_SESSION[ewSessionTblSort . "_x_id_institucion"] = $sThisSort;
		} else {
			if (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] != "") { @$_SESSION[ewSessionTblSort . "_x_id_institucion"] = ""; }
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
			if (@$_SESSION[ewSessionTblSort . "_x_id_institucion"] != "") { $_SESSION[ewSessionTblSort . "_x_id_institucion"] = ""; }
		}

		// Reset start position (Reset command)
		$nStartRec = 1;
		$_SESSION[ewSessionTblStartRec] = $nStartRec;
	}
}
?>
