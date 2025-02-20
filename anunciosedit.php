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
if (($ewCurSec & ewAllowEdit) != ewAllowEdit) {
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

// Load key from QueryString
$x_id_anuncio = @$_GET["id_anuncio"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_anuncio = @$_POST["x_id_anuncio"];
	$x_id_usuario = @$_POST["x_id_usuario"];
	$x_tipo_usuario = @$_POST["x_tipo_usuario"];
	$x_id_grupo = @$_POST["x_id_grupo"];
	$x_id_cliente = @$_POST["x_id_cliente"];
	$x_id_medio = @$_POST["x_id_medio"];
	$x_fecha = @$_POST["x_fecha"];
	$x_tema = @$_POST["x_tema"];
	$x_id_institucion_cat = @$_POST["x_id_institucion_cat"];
	$x_id_institucion = @$_POST["x_id_institucion"];
	$x_id_institucion_pro = @$_POST["x_id_institucion_pro"];
	$x_seccion = @$_POST["x_seccion"];
	$x_pagina = @$_POST["x_pagina"];
	$x_espacio_tipo = @$_POST["x_espacio_tipo"];
	$x_espacio = @$_POST["x_espacio"];
	$x_pulgadas = @$_POST["x_pulgadas"];
	$x_color = @$_POST["x_color"];
	$x_tarifa = @$_POST["x_tarifa"];
	$x_costo = @$_POST["x_costo"];
	$x_agregada = @$_POST["x_agregada"];
}
if (($x_id_anuncio == "") || (is_null($x_id_anuncio))) {
	ob_end_clean();
	header("Location: anuncioslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: anuncioslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: anuncioslist.php");
			exit();
		}
		break;
}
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
if (EW_this.x_fecha && !EW_hasValue(EW_this.x_fecha, "TEXT")) {
	if (!EW_onError(EW_this, EW_this.x_fecha, "TEXT", "Por favor ingrese los campos requeridos - Fecha"))
		return false;
}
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
<button type="button" onclick="javascript:window.location='anuncioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
    <button type="button" onclick="javascript:window.location='anunciossrch.php';" name="busqueda"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Busqueda</button>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Prensa - Editar</td>
	</tr>
</table>
<form action="anunciosedit.php" method="post" enctype="multipart/form-data" name="fanunciosedit" id="fanunciosedit" onsubmit="return EW_checkMyForm(this);">
  <input type="hidden" name="a_edit" value="U" />
  <?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
  <p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage]; ?></span></p>
  <?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
  <table class="ewTable">
    <tr>
      <td width="20%" class="ewTableHeader"><span>Medio</span></td>
      <td width="80%" class="ewTableAltRow"><span id="cb_x_id_medio">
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
        <span id="cb_x_id_anuncio">
          <input type="hidden" id="x_id_anuncio" name="x_id_anuncio" value="<?php echo @$x_id_anuncio; ?>" />
        </span></span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Fecha<span class='ewmsg'>&nbsp;*</span></span></td>
      <td class="ewTableAltRow"><span id="cb_x_fecha">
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
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Tema de campa&ntilde;a</span></td>
      <td class="ewTableAltRow"><span id="cb_x_tema">
        <input type="text" name="x_tema" id="x_tema" size="80" maxlength="250" value="<?php echo htmlspecialchars(@$x_tema) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Categoria de instituci&oacute;n</span></td>
      <td class="ewTableAltRow"><span id="cb_x_id_institucion_cat">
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
      <td class="ewTableHeader"><span>Instituci&oacute;n</span></td>
      <td class="ewTableAltRow"><span id="cb_x_id_institucion">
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
      <td class="ewTableHeader"><span>Secci&oacute;n</span></td>
      <td class="ewTableAltRow"><span id="cb_x_seccion">
        <input type="text" name="x_seccion" id="x_seccion" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_seccion) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Pagina</span></td>
      <td class="ewTableAltRow"><span id="cb_x_pagina">
        <input type="text" name="x_pagina" id="x_pagina" size="5" maxlength="5" value="<?php echo htmlspecialchars(@$x_pagina) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Espacio tipo</span></td>
      <td class="ewTableAltRow"><span id="cb_x_espacio_tipo"> <?php echo RenderControl(1, 0, 5, 1); ?>
            <input type="radio" name="x_espacio_tipo"<?php if (@$x_espacio_tipo == "se") { echo 'checked=checked'; } ?> value="<?php echo htmlspecialchars("se"); ?>" />
            <?php echo "Selecionar"; ?> <?php echo RenderControl(1, 0, 5, 2); ?> <?php echo RenderControl(1, 1, 5, 1); ?>
            <input type="radio" name="x_espacio_tipo"<?php if (@$x_espacio_tipo == "co") { echo 'checked=checked'; } ?> value="<?php echo htmlspecialchars("co"); ?>" />
            <?php echo "Colocar Pul./Col"; ?> <?php echo RenderControl(1, 1, 5, 2); ?> </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Seleccionar Espacio</span></td>
      <td class="ewTableAltRow"><span id="cb_x_espacio">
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
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Colocar Pulgadas/col</span></td>
      <td class="ewTableAltRow"><span id="cb_x_pulgadas">
        <input type="text" name="x_pulgadas" id="x_pulgadas" size="30" value="<?php echo htmlspecialchars(@$x_pulgadas) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Color</span></td>
      <td class="ewTableAltRow"><span id="cb_x_color">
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
    <tr>
      <td class="ewTableHeader">Imagen</td>
      <td class="ewTableAltRow"><input type="file" name="file" /></td>
    </tr>
  </table>
  <table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table border="0" align="right" cellpadding="3" cellspacing="0">
        <tr>
          <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
          <td><button type="button" onclick="javascript:window.location='anunciossrch.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
<script language="JavaScript">
<!--
var f = document.fanunciosedit;
EW_updatecombo(f.x_id_institucion, ar_x_id_institucion, f.x_id_institucion_cat.options?f.x_id_institucion_cat.options[f.x_id_institucion_cat.selectedIndex].value:f.x_id_institucion_cat.value);

//-->
</script>
<?php include ("footer.php") ?>
<?php
phpmkr_db_close($conn);
?>
<?php

//-------------------------------------------------------------------------------
// Function LoadData
// - Variables setup: field variables

function LoadData($conn)
{
	global $x_id_anuncio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_anuncio)) return false;
	$x_id_anuncio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_anuncio) : $x_id_anuncio;
	$sFilter = str_replace("@id_anuncio", AdjustSql($x_id_anuncio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_anuncio"] = $row["id_anuncio"];
		$GLOBALS["x_id_usuario"] = $row["id_usuario"];
		$GLOBALS["x_tipo_usuario"] = $row["tipo_usuario"];
		$GLOBALS["x_id_grupo"] = $row["id_grupo"];
		$GLOBALS["x_id_cliente"] = $row["id_cliente"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_fecha"] = $row["fecha"];
		$GLOBALS["x_tema"] = $row["tema"];
		$GLOBALS["x_id_institucion_cat"] = $row["id_institucion_cat"];
		$GLOBALS["x_id_institucion"] = $row["id_institucion"];
		$GLOBALS["x_id_institucion_pro"] = $row["id_institucion_pro"];
		$GLOBALS["x_seccion"] = $row["seccion"];
		$GLOBALS["x_pagina"] = $row["pagina"];
		$GLOBALS["x_espacio_tipo"] = $row["espacio_tipo"];
		$GLOBALS["x_espacio"] = $row["espacio"];
		$GLOBALS["x_pulgadas"] = $row["pulgadas"];
		$GLOBALS["x_color"] = $row["color"];
		$GLOBALS["x_tarifa"] = $row["tarifa"];
		$GLOBALS["x_costo"] = $row["costo"];
		$GLOBALS["x_agregada"] = $row["agregada"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function EditData
// - Variables used: field variables

function EditData($conn)
{
	global $x_id_anuncio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_anuncio)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_anuncio) : $x_id_anuncio;
	$sFilter = str_replace("@id_anuncio", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_anuncio = @$_POST["x_id_anuncio"];
		$x_id_medio = @$_POST["x_id_medio"];
		$x_fecha = @$_POST["x_fecha"];
		$x_tema = @$_POST["x_tema"];
		$x_id_institucion_cat = @$_POST["x_id_institucion_cat"];
		$x_id_institucion = @$_POST["x_id_institucion"];
		$x_seccion = @$_POST["x_seccion"];
		$x_pagina = @$_POST["x_pagina"];
		$x_espacio_tipo = @$_POST["x_espacio_tipo"];
		$x_espacio = @$_POST["x_espacio"];
		$x_pulgadas = @$_POST["x_pulgadas"];
		$x_color = @$_POST["x_color"];
		$theValue = ($GLOBALS["x_id_medio"] != "") ? intval($GLOBALS["x_id_medio"]) : "NULL";
		$fieldList["`id_medio`"] = $theValue;
		$theValue = ($GLOBALS["x_fecha"] != "") ? " '" . ConvertDateToMysqlFormat($GLOBALS["x_fecha"]) . "'" : "Null";
		$fieldList["`fecha`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_tema"]) : $GLOBALS["x_tema"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`tema`"] = $theValue;
		$theValue = ($GLOBALS["x_id_institucion_cat"] != "") ? intval($GLOBALS["x_id_institucion_cat"]) : "NULL";
		$fieldList["`id_institucion_cat`"] = $theValue;
		$theValue = ($GLOBALS["x_id_institucion"] != "") ? intval($GLOBALS["x_id_institucion"]) : "NULL";
		$fieldList["`id_institucion`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_seccion"]) : $GLOBALS["x_seccion"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`seccion`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_pagina"]) : $GLOBALS["x_pagina"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`pagina`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_espacio_tipo"]) : $GLOBALS["x_espacio_tipo"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`espacio_tipo`"] = $theValue;
		$theValue = ($GLOBALS["x_espacio"] != "") ? intval($GLOBALS["x_espacio"]) : "NULL";
		$fieldList["`espacio`"] = $theValue;
		$theValue = ($GLOBALS["x_pulgadas"] != "") ? doubleval($GLOBALS["x_pulgadas"]) : "NULL";
		$fieldList["`pulgadas`"] = $theValue;
		$theValue = ($GLOBALS["x_color"] != "") ? intval($GLOBALS["x_color"]) : "NULL";
		$fieldList["`color`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `anuncios` SET ";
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
global $conn, $x_id_anuncio;
	$table = "anuncios";
	$id = $x_id_anuncio;
	$id_medio = $_REQUEST['x_id_medio'];
	$fecha = fecha_sql($_REQUEST['x_fecha']);
	$seccion = $_REQUEST['x_seccion'];
	$pagina = $_REQUEST['x_pagina'];
	$espacio = $_REQUEST['x_espacio'];
	$pulgadas = $_REQUEST['x_pulgadas'];
	$color = $_REQUEST['x_color'];
	
	$id_tarifa_det = id_tarifa_det($id_medio, $seccion, $pagina, $espacio, $fecha);
	$tarifa = cal_tarifa($id_tarifa_det);
	$costo = cal_costo($id_tarifa_det, $pulgadas, $color);
	
	$sql = "UPDATE anuncios SET tarifa='$tarifa',costo='$costo' WHERE id_anuncio = $id";
	//echo $sql; die;
	$conn->query($sql);

	if ($_FILES['file']['size'] != 0){
		$img_path = $_FILES['file']['tmp_name'];
		$img = new Image_Toolbox($img_path);
		$img->newOutputSize(300, 380, 2);
		$img->save("../uploads/anuncios/$id"."tn".".jpg", 'jpg', 80);
		move_uploaded_file($_FILES['file']['tmp_name'],"../uploads/anuncios/$id.jpg");
	}
}
?>
