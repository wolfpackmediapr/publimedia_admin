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
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("noticias") : GetAnonymousPriv("noticias");	
if (($ewCurSec & ewAllowSearch) != ewAllowSearch) {
	ob_end_clean();
	header("Location: noticiaslist.php");
	exit();
}
?>
<?php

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

	// Field titulo
	$x_titulo = @$_POST["x_titulo"];
	$z_titulo = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_titulo"]) : @$_POST["z_titulo"];
	$sSrchWrk = "";
	if ($x_titulo != "") {
		$sSrchWrk .= "x_titulo=" . urlencode($x_titulo);
		$sSrchWrk .= "&z_titulo=" . urlencode($z_titulo);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}
	
	// Field institucion
	$x_institucion = @$_POST["x_institucion"];
	$z_institucion = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_institucion"]) : @$_POST["z_institucion"];
	$sSrchWrk = "";
	if ($x_institucion != "") {
		$sSrchWrk .= "x_institucion=" . urlencode($x_institucion);
		$sSrchWrk .= "&z_institucion=" . urlencode($z_institucion);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field participante
	$x_participante = @$_POST["x_participante"];
	$z_participante = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_participante"]) : @$_POST["z_participante"];
	$sSrchWrk = "";
	if ($x_participante != "") {
		$sSrchWrk .= "x_participante=" . urlencode($x_participante);
		$sSrchWrk .= "&z_participante=" . urlencode($z_participante);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field categoria
	$x_categoria = @$_POST["x_categoria"];
	$z_categoria = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_categoria"]) : @$_POST["z_categoria"];
	$sSrchWrk = "";
	if ($x_categoria != "") {
		$sSrchWrk .= "x_categoria=" . urlencode($x_categoria);
		$sSrchWrk .= "&z_categoria=" . urlencode($z_categoria);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field resumen
	$x_resumen = @$_POST["x_resumen"];
	$z_resumen = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_resumen"]) : @$_POST["z_resumen"];
	$sSrchWrk = "";
	if ($x_resumen != "") {
		$sSrchWrk .= "x_resumen=" . urlencode($x_resumen);
		$sSrchWrk .= "&z_resumen=" . urlencode($z_resumen);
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

	// Field fuente
	$x_fuente = @$_POST["x_fuente"];
	$z_fuente = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_fuente"]) : @$_POST["z_fuente"];
	$sSrchWrk = "";
	if ($x_fuente != "") {
		$sSrchWrk .= "x_fuente=" . urlencode($x_fuente);
		$sSrchWrk .= "&z_fuente=" . urlencode($z_fuente);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field genero
	$x_genero = @$_POST["x_genero"];
	$z_genero = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_genero"]) : @$_POST["z_genero"];
	$sSrchWrk = "";
	if ($x_genero != "") {
		$sSrchWrk .= "x_genero=" . urlencode($x_genero);
		$sSrchWrk .= "&z_genero=" . urlencode($z_genero);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field titular
	$x_titular = @$_POST["x_titular"];
	$z_titular = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_titular"]) : @$_POST["z_titular"];
	$sSrchWrk = "";
	if ($x_titular != "") {
		$sSrchWrk .= "x_titular=" . urlencode($x_titular);
		$sSrchWrk .= "&z_titular=" . urlencode($z_titular);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}
	if ($sSrchStr != "") {
		ob_end_clean();
		header("Location: noticiaslist.php" . "?" . $sSrchStr);
		exit();
	}
	break;
	default: // Restore search settings
		$x_id_medio = @$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"];
		$x_fecha = @$_SESSION[ewSessionTblAdvSrch . "_x_fecha"];
		$y_fecha = @$_SESSION[ewSessionTblAdvSrch . "_y_fecha"];
		$x_titulo = @$_SESSION[ewSessionTblAdvSrch . "_x_titulo"];
		$x_institucion = @$_SESSION[ewSessionTblAdvSrch . "_x_institucion"];
		$x_participante = @$_SESSION[ewSessionTblAdvSrch . "_x_participante"];
		$x_categoria = @$_SESSION[ewSessionTblAdvSrch . "_x_categoria"];
		$x_resumen = @$_SESSION[ewSessionTblAdvSrch . "_x_resumen"];
		$x_seccion = @$_SESSION[ewSessionTblAdvSrch . "_x_seccion"];
		$x_fuente = @$_SESSION[ewSessionTblAdvSrch . "_x_fuente"];
		$x_genero = @$_SESSION[ewSessionTblAdvSrch . "_x_genero"];
		$x_titular = @$_SESSION[ewSessionTblAdvSrch . "_x_titular"];
}

// Open connection to the database
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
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
if (!EW_checkusdate(EW_this.x_fecha.value)) {
	if (!EW_onError(EW_this, EW_this.x_fecha, "TEXT", "Fecha incorrecta, formato = mm/dd/yyyy - Fecha"))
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
<button type="button" onclick="javascript:window.location='noticiaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='noticiasadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Noticias de Prensa</td>
	</tr>
</table>
<form name="fnoticiassearch" id="fnoticiassearch" action="noticiassrch.php" method="post" onsubmit="return EW_checkMyForm(this);">
  <input type="hidden" name="a_search" value="S" />
  <table class="ewTable">
    <tr>
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Medio</span></td>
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
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Fecha</span></td>
      <td class="ewTableAltRow">desde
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
          hasta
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
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Titulo</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_titulo" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_titulo" id="x_titulo" size="80" maxlength="250" value="<?php echo htmlspecialchars(@$x_titulo) ?>" />
        </span></td>
    </tr>
    <tr>
      <td nowarp="nowarp" class="ewTableHeader"><span>Institucion</span></td>
      <td class="ewTableAltRow"><input name="z_institucion" type="hidden" id="z_institucion" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_institucion" id="x_institucion" size="80" maxlength="250" value="<?php echo htmlspecialchars(@$x_institucion) ?>" />
        </span></td>
    </tr>
    <tr>
      <td nowarp="nowarp" class="ewTableHeader"><span>Participante</span></td>
      <td class="ewTableAltRow"><input name="z_participante" type="hidden" id="z_participante" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_participante" id="x_participante" size="80" maxlength="250" value="<?php echo htmlspecialchars(@$x_participante) ?>" />
        </span></td>
    </tr>
    <tr>
      <td nowarp="nowarp" class="ewTableHeader">Categoria</td>
      <td class="ewTableAltRow"><input name="z_categoria" type="hidden" id="z_categoria" value="=,," />
          <? select("id_categoria", "categoria", @$x_categoria, "SELECT * FROM categorias ORDER BY categoria", "x_categoria",1)?></td>
    </tr>
    <tr>
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Resumen</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_resumen" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <textarea cols="60" rows="4" id="x_resumen" name="x_resumen"><?php echo @$x_resumen; ?></textarea>
        </span></td>
    </tr>
    <tr>
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Seccion</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_seccion" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_seccion" id="x_seccion" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_seccion) ?>" />
        </span></td>
    </tr>
    <tr>
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Fuente</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_fuente" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_fuente" id="x_fuente" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_fuente) ?>" />
        </span></td>
    </tr>
    <tr>
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Genero</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_genero" value="=,," />
          <span class="phpmaker">
          <?php
$x_generoList = "<select id='x_genero' name='x_genero'>";
$x_generoList .= "<option value=''>Por favor seleccione</option>";
$sSqlWrk = "SELECT `id_genero`, `genero` FROM `generos`";
$sSqlWrk .= " ORDER BY `genero` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_generoList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_genero"] == @$x_genero) {
			$x_generoList .= " selected";
		}
		$x_generoList .= ">" . $datawrk["genero"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_generoList .= "</select>";
echo $x_generoList;
?>
        </span></td>
    </tr>
    <tr>
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Titular</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_titular" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <?php
$x_titularList = "<select id='x_titular' name='x_titular'>";
$x_titularList .= "<option value=''>Por favor seleccione</option>";
	$x_titularList .= "<option value=\"1\"";
	if (@$x_titular == "1") {
		$x_titularList .= " selected";
	}
	$x_titularList .= ">" . "Llamativo" . "</option>";
	$x_titularList .= "<option value=\"2\"";
	if (@$x_titular == "2") {
		$x_titularList .= " selected";
	}
	$x_titularList .= ">" . "Informativo" . "</option>";
$x_titularList .= "</select>";
echo $x_titularList;
?>
        </span></td>
    </tr>
  </table>
  <table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table border="0" align="right" cellpadding="3" cellspacing="0">
        <tr>
          <td><button type="submit" name="Action" value="Buscar"><img src="images/search.gif" border="0" class="icon" />Buscar</button></td>
          <td><button type="button" onclick="javascript:window.location='noticiaslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
<?php include ("footer.php") ?>
<?php
phpmkr_db_close($conn);
?>
