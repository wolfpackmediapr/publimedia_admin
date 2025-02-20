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
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio_anuncios") : GetAnonymousPriv("radio_anuncios");	
if (($ewCurSec & ewAllowSearch) != ewAllowSearch) {
	ob_end_clean();
	header("Location: radio_anuncioslist.php");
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

// Get action
$sAction = @$_POST["a_search"];
switch ($sAction) {
	case "S": // Get search criteria

	// Build search string for advanced search, remove blank field
	$sSrchStr = "";

	// Field id_agencia
	$x_id_agencia = @$_POST["x_id_agencia"];
	$z_id_agencia = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_id_agencia"]) : @$_POST["z_id_agencia"];
	$sSrchWrk = "";
	if ($x_id_agencia != "") {
		$sSrchWrk .= "x_id_agencia=" . urlencode($x_id_agencia);
		$sSrchWrk .= "&z_id_agencia=" . urlencode($z_id_agencia);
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

	// Field producto
	$x_producto = @$_POST["x_producto"];
	$z_producto = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_producto"]) : @$_POST["z_producto"];
	$sSrchWrk = "";
	if ($x_producto != "") {
		$sSrchWrk .= "x_producto=" . urlencode($x_producto);
		$sSrchWrk .= "&z_producto=" . urlencode($z_producto);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}

	// Field marca
	$x_marca = @$_POST["x_marca"];
	$z_marca = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_marca"]) : @$_POST["z_marca"];
	$sSrchWrk = "";
	if ($x_marca != "") {
		$sSrchWrk .= "x_marca=" . urlencode($x_marca);
		$sSrchWrk .= "&z_marca=" . urlencode($z_marca);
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

	// Field version
	$x_version = @$_POST["x_version"];
	$z_version = (get_magic_quotes_gpc()) ? stripslashes(@$_POST["z_version"]) : @$_POST["z_version"];
	$sSrchWrk = "";
	if ($x_version != "") {
		$sSrchWrk .= "x_version=" . urlencode($x_version);
		$sSrchWrk .= "&z_version=" . urlencode($z_version);
	}
	if ($sSrchWrk != "") {
		if ($sSrchStr != "") $sSrchStr .= "&";
		$sSrchStr .= $sSrchWrk;
	}
	if ($sSrchStr != "") {
		ob_end_clean();
		header("Location: radio_anuncioslist.php" . "?" . $sSrchStr);
		exit();
	}
	break;
	default: // Restore search settings
		$x_id_agencia = @$_SESSION[ewSessionTblAdvSrch . "_x_id_agencia"];
		$x_id_institucion_cat = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion_cat"];
		$x_id_institucion = @$_SESSION[ewSessionTblAdvSrch . "_x_id_institucion"];
		$x_producto = @$_SESSION[ewSessionTblAdvSrch . "_x_producto"];
		$x_marca = @$_SESSION[ewSessionTblAdvSrch . "_x_marca"];
		$x_titulo = @$_SESSION[ewSessionTblAdvSrch . "_x_titulo"];
		$x_version = @$_SESSION[ewSessionTblAdvSrch . "_x_version"];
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
return true;
}

//-->
</script>
<script type="text/javascript">
<!--
	var EW_DHTMLEditors = [];

//-->
</script>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='radio_anuncioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='radio_anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Radio - Busqueda</td>
	</tr>
</table>
<form name="fradio_anunciossearch" id="fradio_anunciossearch" action="radio_anunciossrch.php" method="post" onSubmit="return EW_checkMyForm(this);">
<input type="hidden" name="a_search" value="S">
<table class="ewTable">
	<tr>
		<td width="20%" nowarp class="ewTableHeader"><span>Agencia</span></td>
		<td class="ewTableAltRow"><input type="hidden" name="z_id_agencia" value="=,,"><span class="phpmaker">
<?php
$x_id_agenciaList = "<select id='x_id_agencia' name='x_id_agencia'>";
$x_id_agenciaList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_agencia`, `agencia` FROM `agencias`";
$sSqlWrk .= " ORDER BY `agencia` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_agenciaList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_agencia"] == @$x_id_agencia) {
			$x_id_agenciaList .= " selected";
		}
		$x_id_agenciaList .= ">" . $datawrk["agencia"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_agenciaList .= "</select>";
echo $x_id_agenciaList;
?>
</span></td>
	</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span>Categoria de institución</span></td>
		<td class="ewTableAltRow"><input type="hidden" name="z_id_institucion_cat" value="=,,"><span class="phpmaker">
<?php
$x_id_institucion_catList = "<select id='x_id_institucion_cat' name='x_id_institucion_cat' onChange='EW_updatecombo(this.form.x_id_institucion, ar_x_id_institucion, this.options[this.selectedIndex].value);'>";
$x_id_institucion_catList .= "<option value=''>Por favor Seleccione</option>";
$sSqlWrk = "SELECT `id_institucion_cat`, `categoria` FROM `instituciones_cat`";
$sSqlWrk .= " ORDER BY `categoria` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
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
		<td width="10%" nowarp class="ewTableHeader"><span>Institucion</span></td>
		<td class="ewTableAltRow"><input type="hidden" name="z_id_institucion" value="=,,"><span class="phpmaker">
<?php
$x_id_institucionList = "<select id='x_id_institucion' name='x_id_institucion'>";
$x_id_institucionList .= "<option value=''>Por favor Seleccione</option>";
$cbo_x_id_institucion_js = ""; // Init
$sSqlWrk = "SELECT `id_institucion`, `institucion`, `id_institucion_cat` FROM `instituciones`";
$sSqlWrk .= " ORDER BY `institucion` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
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
		<td width="10%" nowarp class="ewTableHeader"><span>Producto</span></td>
		<td class="ewTableAltRow"><input type="hidden" name="z_producto" value="LIKE,'%,%'"><span class="phpmaker">
<input type="text" name="x_producto" id="x_producto" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_producto) ?>">
</span></td>
	</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span>Marca</span></td>
		<td class="ewTableAltRow"><input type="hidden" name="z_marca" value="LIKE,'%,%'"><span class="phpmaker">
<input type="text" name="x_marca" id="x_marca" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_marca) ?>">
</span></td>
	</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span>Titulo</span></td>
		<td class="ewTableAltRow"><input type="hidden" name="z_titulo" value="LIKE,'%,%'"><span class="phpmaker">
<input type="text" name="x_titulo" id="x_titulo" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_titulo) ?>">
</span></td>
	</tr>
	<tr>
		<td width="10%" nowarp class="ewTableHeader"><span>Version</span></td>
		<td class="ewTableAltRow"><input type="hidden" name="z_version" value="LIKE,'%,%'"><span class="phpmaker">
<input type="text" name="x_version" id="x_version" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_version) ?>">
</span></td>
	</tr>
</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="Action" value="Buscar"><img src="images/search.gif" border="0" class="icon" />Buscar</button></td>
        <td><button type="button" onclick="javascript:window.location='radio_anuncioslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
      </tr>
    </table></td>
  </tr>
</table>
</form>
<script language="JavaScript">
<!--
var f = document.fradio_anunciossearch;
EW_updatecombo(f.x_id_institucion, ar_x_id_institucion, f.x_id_institucion_cat.options?f.x_id_institucion_cat.options[f.x_id_institucion_cat.selectedIndex].value:f.x_id_institucion_cat.value);

//-->
</script>
<?php include ("footer.php") ?>
<?php
phpmkr_db_close($conn);
?>
