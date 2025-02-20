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
<?php include ("radioinfo.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio") : GetAnonymousPriv("radio");	
if (($ewCurSec & ewAllowSearch) != ewAllowSearch) {
	ob_end_clean();
	header("Location: radiolist.php");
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

$x_id_radio = NULL;
$ox_id_radio = NULL;
$z_id_radio = NULL;
$ar_x_id_radio = NULL;
$ari_x_id_radio = NULL;
$x_id_radioList = NULL;
$x_id_radioChk = NULL;
$cbo_x_id_radio_js = NULL;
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
$x_tiempo_desde = NULL;
$ox_tiempo_desde = NULL;
$z_tiempo_desde = NULL;
$ar_x_tiempo_desde = NULL;
$ari_x_tiempo_desde = NULL;
$x_tiempo_desdeList = NULL;
$x_tiempo_desdeChk = NULL;
$cbo_x_tiempo_desde_js = NULL;
$x_tiempo_hasta = NULL;
$ox_tiempo_hasta = NULL;
$z_tiempo_hasta = NULL;
$ar_x_tiempo_hasta = NULL;
$ari_x_tiempo_hasta = NULL;
$x_tiempo_hastaList = NULL;
$x_tiempo_hastaChk = NULL;
$cbo_x_tiempo_hasta_js = NULL;
$x_tiempo_total = NULL;
$ox_tiempo_total = NULL;
$z_tiempo_total = NULL;
$ar_x_tiempo_total = NULL;
$ari_x_tiempo_total = NULL;
$x_tiempo_totalList = NULL;
$x_tiempo_totalChk = NULL;
$cbo_x_tiempo_total_js = NULL;
$x_resumen = NULL;
$ox_resumen = NULL;
$z_resumen = NULL;
$ar_x_resumen = NULL;
$ari_x_resumen = NULL;
$x_resumenList = NULL;
$x_resumenChk = NULL;
$cbo_x_resumen_js = NULL;
$x_id_radio_resumen = NULL;
$ox_id_radio_resumen = NULL;
$z_id_radio_resumen = NULL;
$ar_x_id_radio_resumen = NULL;
$ari_x_id_radio_resumen = NULL;
$x_id_radio_resumenList = NULL;
$x_id_radio_resumenChk = NULL;
$cbo_x_id_radio_resumen_js = NULL;
$x_costo = NULL;
$ox_costo = NULL;
$z_costo = NULL;
$ar_x_costo = NULL;
$ari_x_costo = NULL;
$x_costoList = NULL;
$x_costoChk = NULL;
$cbo_x_costo_js = NULL;
$x_tarifa = NULL;
$ox_tarifa = NULL;
$z_tarifa = NULL;
$ar_x_tarifa = NULL;
$ari_x_tarifa = NULL;
$x_tarifaList = NULL;
$x_tarifaChk = NULL;
$cbo_x_tarifa_js = NULL;
?>
<?php

// Get action
$sAction = @$_POST["a_search"];
switch ($sAction) {
	case "S": // Get search criteria

	// Build search string for advanced search, remove blank field
	$sSrchStr = "";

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

	// Field programa
	$x_programa = @$_POST["x_programa"];
	$z_programa = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_programa"]) : @$_POST["z_programa"];
	$sSrchWrk = "";
	if ($x_programa != "") {
		$sSrchWrk .= "x_programa=" . urlencode($x_programa);
		$sSrchWrk .= "&z_programa=" . urlencode($z_programa);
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
	if ($sSrchStr != "") {
		ob_end_clean();
		header("Location: radiolist.php" . "?" . $sSrchStr);
		exit();
	}
	break;
	default: // Restore search settings
		$x_fecha = @$_SESSION[ewSessionTblAdvSrch . "_x_fecha"];
		$y_fecha = @$_SESSION[ewSessionTblAdvSrch . "_y_fecha"];
		$x_id_medio = @$_SESSION[ewSessionTblAdvSrch . "_x_id_medio"];
		$x_programa = @$_SESSION[ewSessionTblAdvSrch . "_x_programa"];
		$x_institucion = @$_SESSION[ewSessionTblAdvSrch . "_x_institucion"];
		$x_participante = @$_SESSION[ewSessionTblAdvSrch . "_x_participante"];
		$x_categoria = @$_SESSION[ewSessionTblAdvSrch . "_x_categoria"];
		$x_resumen = @$_SESSION[ewSessionTblAdvSrch . "_x_resumen"];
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
<button type="button" onclick="javascript:window.location='radiolist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='radioadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Noticias de Radio</td>
	</tr>
</table>
<form name="fradiosearch" id="fradiosearch" action="radiosrch.php" method="post" onsubmit="return EW_checkMyForm(this);">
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
$sSqlWrk .= " WHERE (" . "`medio` = '2'" . ")";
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
      <td class="ewTableAltRow">Desde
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
          Hasta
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
      <td width="10%" nowarp="nowarp" class="ewTableHeader"><span>Programa</span></td>
      <td class="ewTableAltRow"><input type="hidden" name="z_programa" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_programa" id="x_programa" size="30" maxlength="100" value="<?php echo htmlspecialchars(@$x_programa) ?>" />
        </span></td>
    </tr>
    <tr>
      <td nowarp="nowarp" class="ewTableHeader">Institucion</td>
      <td class="ewTableAltRow"><input name="z_institucion" type="hidden" id="z_institucion" value="LIKE,'%,%'" />
          <span class="phpmaker">
          <input type="text" name="x_institucion" id="x_institucion" size="80" maxlength="250" value="<?php echo htmlspecialchars(@$x_institucion) ?>" />
        </span></td>
    </tr>
    <tr>
      <td nowarp="nowarp" class="ewTableHeader">Participante</td>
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
  </table>
  <table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table border="0" align="right" cellpadding="3" cellspacing="0">
        <tr>
          <td><button type="submit" name="Action" value="Buscar"><img src="images/search.gif" border="0" class="icon" />Buscar</button></td>
          <td><button type="button" onclick="javascript:window.location='radiolist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
<?php include ("footer.php") ?>
<?php
phpmkr_db_close($conn);
?>
