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
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("anuncios") : GetAnonymousPriv("anuncios");	
if (($ewCurSec & ewAllowSearch) != ewAllowSearch) {
	ob_end_clean();
	header("Location: anuncioslist.php");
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

// Get action
$sAction = @$_POST["a_search"];
switch ($sAction) {
	case "S": // Get search criteria

	// Build search string for advanced search, remove blank field
	$sSrchStr = "";

	// Field id_medio
	$x_id_medio = @$_POST["x_id_medio"];
	$z_id_medio = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_id_medio"]) : @$_POST["z_id_medio"];
	$sSrchWrk = "";
	if ($x_id_medio != "") {
		$sSrchWrk .= "x_id_medio=" . urlencode($x_id_medio);
		$sSrchWrk .= "&z_id_medio=" . urlencode($z_id_medio);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field fecha
	$x_fecha = @$_POST["x_fecha"];
	$z_fecha = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_fecha"]) : @$_POST["z_fecha"];
	$y_fecha = @$_POST["y_fecha"];
	$w_fecha = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["w_fecha"]) : @$_POST["w_fecha"];
	$sSrchWrk = "";
	if ($x_fecha != "") {
		$sSrchWrk .= "x_fecha=" . urlencode($x_fecha);
		$sSrchWrk .= "&z_fecha=" . urlencode($z_fecha);
	}
	if ($y_fecha != "" ) {
		if ($sSrchWrk != "") { $sSrchWrk .= "&";}
		$sSrchWrk .= "y_fecha=" . urlencode($y_fecha);
		$sSrchWrk .= "&w_fecha=" . urlencode($w_fecha);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field tema
	$x_tema = @$_POST["x_tema"];
	$z_tema = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_tema"]) : @$_POST["z_tema"];
	$sSrchWrk = "";
	if ($x_tema != "") {
		$sSrchWrk .= "x_tema=" . urlencode($x_tema);
		$sSrchWrk .= "&z_tema=" . urlencode($z_tema);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field id_institucion_cat
	$x_id_institucion_cat = @$_POST["x_id_institucion_cat"];
	$z_id_institucion_cat = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_id_institucion_cat"]) : @$_POST["z_id_institucion_cat"];
	$sSrchWrk = "";
	if ($x_id_institucion_cat != "") {
		$sSrchWrk .= "x_id_institucion_cat=" . urlencode($x_id_institucion_cat);
		$sSrchWrk .= "&z_id_institucion_cat=" . urlencode($z_id_institucion_cat);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field id_institucion
	$x_id_institucion = @$_POST["x_id_institucion"];
	$z_id_institucion = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_id_institucion"]) : @$_POST["z_id_institucion"];
	$sSrchWrk = "";
	if ($x_id_institucion != "") {
		$sSrchWrk .= "x_id_institucion=" . urlencode($x_id_institucion);
		$sSrchWrk .= "&z_id_institucion=" . urlencode($z_id_institucion);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field seccion
	$x_seccion = @$_POST["x_seccion"];
	$z_seccion = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_seccion"]) : @$_POST["z_seccion"];
	$sSrchWrk = "";
	if ($x_seccion != "") {
		$sSrchWrk .= "x_seccion=" . urlencode($x_seccion);
		$sSrchWrk .= "&z_seccion=" . urlencode($z_seccion);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field pagina
	$x_pagina = @$_POST["x_pagina"];
	$z_pagina = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_pagina"]) : @$_POST["z_pagina"];
	$sSrchWrk = "";
	if ($x_pagina != "") {
		$sSrchWrk .= "x_pagina=" . urlencode($x_pagina);
		$sSrchWrk .= "&z_pagina=" . urlencode($z_pagina);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field espacio_tipo
	$x_espacio_tipo = @$_POST["x_espacio_tipo"];
	$z_espacio_tipo = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_espacio_tipo"]) : @$_POST["z_espacio_tipo"];
	$sSrchWrk = "";
	if ($x_espacio_tipo != "") {
		$sSrchWrk .= "x_espacio_tipo=" . urlencode($x_espacio_tipo);
		$sSrchWrk .= "&z_espacio_tipo=" . urlencode($z_espacio_tipo);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field espacio
	$x_espacio = @$_POST["x_espacio"];
	$z_espacio = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_espacio"]) : @$_POST["z_espacio"];
	$sSrchWrk = "";
	if ($x_espacio != "") {
		$sSrchWrk .= "x_espacio=" . urlencode($x_espacio);
		$sSrchWrk .= "&z_espacio=" . urlencode($z_espacio);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field pulgadas
	// $x_pulgadas = @$_POST["x_pulgadas"];
	// $z_pulgadas = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_pulgadas"]) : @$_POST["z_pulgadas"];
	// $sSrchWrk = "";
	// if ($x_pulgadas != "") {
	// 	$sSrchWrk .= "x_pulgadas=" . urlencode($x_pulgadas);
	// 	$sSrchWrk .= "&z_pulgadas=" . urlencode($z_pulgadas);
	// }
	// if ($sSrchWrk != "") {
	// 	if ($sSrchStr != "") $sSrchStr .= "&";
	// 	$sSrchStr .= $sSrchWrk;
	// }

	// Field color
	$x_color = @$_POST["x_color"];
	$z_color = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_color"]) : @$_POST["z_color"];
	$sSrchWrk = "";
	if ($x_color != "") {
		$sSrchWrk .= "x_color=" . urlencode($x_color);
		$sSrchWrk .= "&z_color=" . urlencode($z_color);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}
	if ($sSrchStr != "") {
		ob_end_clean();
		header("Location: anuncioslist.php" . "?" . $sSrchStr);
		exit();
	}
	break;
	default: // Restore search settings
		$x_id_medio = @$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"];
		$x_fecha = @$_SESSION[ewSessionTblAdvSrch . "_x_fecha"];
		$y_fecha = @$_SESSION[ewSessionTblAdvSrch . "_y_fecha"];
		$x_tema = @$_SESSION[ewSessionTblAdvSrch . "_x_tema"];
		$x_id_institucion_cat = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"];
		$x_id_institucion = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"];
		$x_seccion = @$_SESSION[ewSessionTblAdvSrch . "_x_seccion"];
		$x_pagina = @$_SESSION[ewSessionTblAdvSrch . "_x_pagina"];
		$x_espacio_tipo = @$_SESSION[ewSessionTblAdvSrch . "_x_espacio_tipo"];
		$x_espacio = @$_SESSION[ewSessionTblAdvSrch . "_x_espacio"];
		$x_pulgadas = @$_SESSION[ewSessionTblAdvSrch . "_x_pulgadas"];
		$x_color = @$_SESSION[ewSessionTblAdvSrch . "_x_color"];
}

// Open connection to the database
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
?>
<?php include ("header.php") ?>
<script type="text/javascript" src="lib/prototype.js"></script>
<script type="text/javascript" src="lib/common.js"></script>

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
if (!EW_checkusdate(EW_this.x_fecha.value)) {
	if (!EW_onError(EW_this, EW_this.x_fecha, "TEXT", "Fecha incorrecta, formato = mm/dd/yyyy - Fecha"))
		return false; 
}
if (EW_this.x_pulgadas && !EW_checknumber(EW_this.x_pulgadas.value)) {
	if (!EW_onError(EW_this, EW_this.x_pulgadas, "TEXT", "Número de Punto Flotante Incorrecto - Colocar Pulgadas/col"))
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
<button type="button" onclick="javascript:window.location='anuncioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Prensa - Busqueda</td>
	</tr>
</table>
<form name="fanunciossearch" id="fanunciossearch" action="anunciossrch.php" method="post" onsubmit="return EW_checkMyForm(this);">
  <input type="hidden" name="a_search" value="S" />
  <table class="ewTable">
    <tr>
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Medio</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_id_medio" value="=,," />
          <span class="phpmaker">
          <?php
$x_id_medioList = "<select id='x_id_medio' name='x_id_medio'>";
$x_id_medioList .= "<option value=''>Por favor seleccione</option>";
$sSqlWrk = "SELECT `id_medio`, `nombre` FROM `medios`";
$sSqlWrk .= " WHERE (" . "`medio` = '1'" . ")";
$sSqlWrk .= " ORDER BY `nombre` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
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
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Fecha</span></td>
      <td class="ewTableAltRow">entre
        <input type="hidden" name="z_fecha" value="BETWEEN,','" />
        <span class="phpmaker">
          <input type="text" name="x_fecha" id="x_fecha" size="8" value="<?php echo FormatDateTime(@$x_fecha,6); ?>" />
          &nbsp;<img src="images/ew_calendar.gif" id="cx_fecha" alt="Seleccione una fecha" style="cursor:pointer;cursor:hand;" />
          <script type="text/javascript">
Calendar.setup(
{
inputField : "x_fecha", // ID of the input field
ifFormat : "%m/%d/%Y", // the date format
button : "cx_fecha" // ID of the button
}
);
</script>
          y
          <input type="hidden" name="w_fecha" value="AND,','" />
          <input type="text" name="y_fecha" id="y_fecha" size="8" value="<?php echo FormatDateTime(@$y_fecha,6); ?>" />
          &nbsp;<img src="images/ew_calendar.gif" id="cy_fecha" alt="Seleccione una fecha" style="cursor:pointer;cursor:hand;" />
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
    </tr>
    <tr>
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Tema de campa&ntilde;a</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_tema" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_tema" id="x_tema" size="80" maxlength="250" value="<?php echo htmlspecialchars(@$x_tema) ?>" />
        </span></td>
    </tr>
    <tr>
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Categoria de instituci&oacute;n</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_id_institucion_cat" value="=,," />
          <span class="phpmaker">
          <?php
$x_id_institucion_catList = "<select id='x_id_institucion_cat' name='x_id_institucion_cat' onChange='EW_updatecombo(this.form.x_id_institucion, ar_x_id_institucion, this.options[this.selectedIndex].value);'>";
$x_id_institucion_catList .= "<option value=''>Por favor seleccione</option>";
$sSqlWrk = "SELECT `id_institucion_cat`, `categoria` FROM `instituciones_cat`";
$sSqlWrk .= " ORDER BY `categoria` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_institucion_catList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_institucion_cat"] == @$x_id_institucion_cat) {
			$x_id_institucion_catList .= " selected";
		}
		$x_id_institucion_catList .= ">" . $datawrk["categoria"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_institucion_catList .= "</select>";
echo $x_id_institucion_catList;
?>
        </span></td>
    </tr>
    <tr>
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Instituci&oacute;n</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_id_institucion" value="=,," />
          <span class="phpmaker">
          <?php
$x_id_institucionList = "<select id='x_id_institucion' name='x_id_institucion'>";
$x_id_institucionList .= "<option value=''>Por favor seleccione</option>";
$cbo_x_id_institucion_js = ""; // Init
$sSqlWrk = "SELECT `id_institucion`, `institucion`, `id_institucion_cat` FROM `instituciones`";
$sSqlWrk .= " ORDER BY `institucion` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_institucionList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_institucion"] == @$x_id_institucion) {
			$x_id_institucionList .= " selected";
		}
		$x_id_institucionList .= ">" . $datawrk["institucion"] . "</option>";
		$cbo_x_id_institucion_js .= "ar_x_id_institucion[" . ($rowcntwrk*4) . "] = '" . str_replace("'","\\'",$datawrk["id_institucion"]) . "';"; // Value
		$cbo_x_id_institucion_js .= "ar_x_id_institucion[" . ($rowcntwrk*4+1) . "] = '" . str_replace("'","\\'",$datawrk["institucion"]) . "';"; // Display field 1
		$cbo_x_id_institucion_js .= "ar_x_id_institucion[" . ($rowcntwrk*4+2) . "] = '';";
		$cbo_x_id_institucion_js .= "ar_x_id_institucion[" . ($rowcntwrk*4+3) . "] = '" . str_replace("'","\\'",$datawrk["id_institucion_cat"]) . "';"; // Filter field
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_institucionList .= "</select>";
echo $x_id_institucionList;
?>
          <script type="text/javascript">
<!--
var ar_x_id_institucion = new Array();
<?php echo $cbo_x_id_institucion_js; ?>

//-->
  </script>
        </span></td>
    </tr>
    <tr>
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Secci&oacute;n</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_seccion" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_seccion" id="x_seccion" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_seccion) ?>" />
        </span></td>
    </tr>
    <tr>
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Pagina</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_pagina" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_pagina" id="x_pagina" size="5" maxlength="5" value="<?php echo htmlspecialchars(@$x_pagina) ?>" />
        </span></td>
    </tr>

<!--
    <tr>
//      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Espacio tipo</span></td>
//      <td class="ewTableAltRow"><input type="hidden" name="z_espacio_tipo" value="LIKE,'%,%'" />
//      <input type="hidden" name="z_espacio" value="=,," />
//      <input type="hidden" name="z_pulgadas" value="=,," />
	  
<table border="0" cellpadding="0" cellspacing="0" class="Table">
            <tr>
              <td><span><?php echo RenderControl(1, 0, 5, 1); ?>
                  <input name="x_espacio_tipo" type="radio"  onClick="$('se').show();$('co').hide();" value="<?php echo htmlspecialchars("se"); ?>" checked checked<?php if (@$x_espacio_tipo == "se") { ?> checked<?php } ?>>
                  <?php echo "Selecionar"; ?> <?php echo RenderControl(1, 0, 5, 2); ?> <?php echo RenderControl(1, 1, 5, 1); ?>
                  <input type="radio" name="x_espacio_tipo"<?php if (@$x_espacio_tipo == "co") { ?> checked<?php } ?> value="<?php echo htmlspecialchars("co"); ?>"  onClick="$('co').show();$('se').hide();">
                  <?php echo "Colocar Pul./Col"; ?> <?php echo RenderControl(1, 1, 5, 2); ?> </span></td>
              <td><div id="se"><span id="cb_x_espacio">
                <?php
$x_espacioList = "<select id='x_espacio' name='x_espacio'>";
$x_espacioList .= "<option value=''>Por favor seleccione</option>";
	$x_espacioList .= "<option value=\"1\"";
	if (@$x_espacio == "1") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "P&aacute;gina Completa" . "</option>";
	$x_espacioList .= "<option value=\"2\"";
	if (@$x_espacio == "2") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "1/2 P&aacute;gina" . "</option>";
	$x_espacioList .= "<option value=\"3\"";
	if (@$x_espacio == "3") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "1/4 P&aacute;gina" . "</option>";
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
	$x_espacioList .= ">" . "Cintillo 4\"/6Col" . "</option>";
$x_espacioList .= "</select>";
echo $x_espacioList;
?>
              </span></div>
                <div id="co"><span id="cb_x_pulgadas">
                <input type="text" name="x_pulgadas" id="x_pulgadas" size="5" value="<?php echo htmlspecialchars(@$x_pulgadas) ?>">
              </span>Pul./Col.</div></td>
            </tr>
          </table>
	  
	  </td>
    </tr>
//-->

    <tr>
      <td width="20%" nowarp="nowarp" class="ewTableHeader"><span>Color</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_color" value="=,," />
          <span class="phpmaker">
          <?php
$x_colorList = "<select id='x_color' name='x_color'>";
$x_colorList .= "<option value=''>Por favor seleccione</option>";
	$x_colorList .= "<option value=\"0\"";
	if (@$x_color == "0") {
		$x_colorList .= " selected";
	}
	$x_colorList .= ">" . "Blanco y negro" . "</option>";
	$x_colorList .= "<option value=\"1\"";
	if (@$x_color == "1") {
		$x_colorList .= " selected";
	}
	$x_colorList .= ">" . "Un color" . "</option>";
	$x_colorList .= "<option value=\"2\"";
	if (@$x_color == "2") {
		$x_colorList .= " selected";
	}
	$x_colorList .= ">" . "Dos Colores" . "</option>";
	$x_colorList .= "<option value=\"3\"";
	if (@$x_color == "3") {
		$x_colorList .= " selected";
	}
	$x_colorList .= ">" . "Full color" . "</option>";
$x_colorList .= "</select>";
echo $x_colorList;
?>
        </span></td>
    </tr>
  </table>
  <table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table border="0" align="right" cellpadding="3" cellspacing="0">
        <tr>
          <td><button type="submit" name="Action" value="Buscar"><img src="images/search.gif" border="0" class="icon" />Buscar</button></td>
          <td><button type="button" onclick="javascript:window.location='anuncioslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
<script language="JavaScript">
<!--
var f = document.fanunciossearch;
EW_updatecombo(f.x_id_institucion, ar_x_id_institucion, f.x_id_institucion_cat.options?f.x_id_institucion_cat.options[f.x_id_institucion_cat.selectedIndex].value:f.x_id_institucion_cat.value);

$('co').hide();

//-->
</script>
<?php include ("footer.php") ?>
<?php
phpmkr_db_close($conn);
?>
