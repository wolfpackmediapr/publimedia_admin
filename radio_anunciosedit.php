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
if (($ewCurSec & ewAllowEdit) != ewAllowEdit) {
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

// Load key from QueryString
$x_id_radio_anuncio = @$_GET["id_radio_anuncio"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_radio_anuncio = @$_POST["x_id_radio_anuncio"];
	$x_id_agencia = @$_POST["x_id_agencia"];
	$x_id_institucion_cat = @$_POST["x_id_institucion_cat"];
	$x_id_institucion = @$_POST["x_id_institucion"];
	$x_producto = @$_POST["x_producto"];
	$x_marca = @$_POST["x_marca"];
	$x_titulo = @$_POST["x_titulo"];
	$x_version = @$_POST["x_version"];
	$x_tiempo = @$_POST["x_tiempo"];
}
if (($x_id_radio_anuncio == "") || (is_null($x_id_radio_anuncio))) {
	ob_end_clean();
	header("Location: radio_anuncioslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radio_anuncioslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radio_anuncioslist.php");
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
    <button type="button" onclick="javascript:window.location='radio_anunciossrch.php';" name="busqueda"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Busqueda</button>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='radio_anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Radio - Editar</td>
	</tr>
</table>
<form action="radio_anunciosedit.php" method="post" enctype="multipart/form-data" name="fradio_anunciosedit" id="fradio_anunciosedit" onsubmit="return EW_checkMyForm(this);">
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
      <td width="20%" class="ewTableHeader"><span>Agencia</span></td>
      <td class="ewTableAltRow"><span id="cb_x_id_agencia">
        <?php
$x_id_agenciaList = "<select id='x_id_agencia' name='x_id_agencia'>";
$x_id_agenciaList .= "<option value=''>Por favor seleccione</option>";
$sSqlWrk = "SELECT `id_agencia`, `agencia` FROM `agencias`";
$sSqlWrk .= " ORDER BY `agencia` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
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
        <span id="cb_x_id_radio_anuncio">
          <input type="hidden" id="x_id_radio_anuncio" name="x_id_radio_anuncio" value="<?php echo @$x_id_radio_anuncio; ?>" />
        </span></span></td>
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
      <td class="ewTableHeader"><span>Institucion</span></td>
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
      <td class="ewTableHeader"><span>Producto</span></td>
      <td class="ewTableAltRow"><span id="cb_x_producto">
        <input type="text" name="x_producto" id="x_producto" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_producto) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Marca</span></td>
      <td class="ewTableAltRow"><span id="cb_x_marca">
        <input type="text" name="x_marca" id="x_marca" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_marca) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Titulo</span></td>
      <td class="ewTableAltRow"><span id="cb_x_titulo">
        <input type="text" name="x_titulo" id="x_titulo" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_titulo) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Version</span></td>
      <td class="ewTableAltRow"><span id="cb_x_version">
        <input type="text" name="x_version" id="x_version" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_version) ?>" />
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Tiempo</span></td>
      <td class="ewTableAltRow"><span id="cb_x_tiempo">  <?php echo RenderControl(3, 0, 5, 1); ?>
<input type="radio" name="x_tiempo"<?php if (@$x_tiempo == "15") { ?> checked<?php } ?> value="<?php echo htmlspecialchars("15"); ?>">
<?php echo "15s"; ?>
<?php echo RenderControl(3, 0, 5, 2); ?>
<?php echo RenderControl(3, 1, 5, 1); ?>
<input type="radio" name="x_tiempo"<?php if (@$x_tiempo == "30") { ?> checked<?php } ?> value="<?php echo htmlspecialchars("30"); ?>">
<?php echo "30s"; ?>
<?php echo RenderControl(3, 1, 5, 2); ?>
<?php echo RenderControl(3, 2, 5, 1); ?>
<input type="radio" name="x_tiempo"<?php if (@$x_tiempo == "45") { ?> checked<?php } ?> value="<?php echo htmlspecialchars("45"); ?>">
<?php echo "45s"; ?>
<?php echo RenderControl(3, 2, 5, 2); ?>
<?php echo RenderControl(3, 3, 5, 1); ?>
<input type="radio" name="x_tiempo"<?php if (@$x_tiempo == "60") { ?> checked<?php } ?> value="<?php echo htmlspecialchars("60"); ?>">
<?php echo "60s"; ?>
<?php echo RenderControl(3, 3, 5, 2); ?> </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader">Archivo</td>
      <td class="ewTableAltRow"><input type="file" name="file" /></td>
    </tr>
  </table>
  <table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table border="0" align="right" cellpadding="3" cellspacing="0">
        <tr>
          <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
          <td><button type="button" onclick="javascript:window.location='radio_anunciossrch.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
<script language="JavaScript">
<!--
var f = document.fradio_anunciosedit;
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
	global $x_id_radio_anuncio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio_anuncio)) return false;
	$x_id_radio_anuncio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio_anuncio) : $x_id_radio_anuncio;
	$sFilter = str_replace("@id_radio_anuncio", AdjustSql($x_id_radio_anuncio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_radio_anuncio"] = $row["id_radio_anuncio"];
		$GLOBALS["x_id_agencia"] = $row["id_agencia"];
		$GLOBALS["x_id_institucion_cat"] = $row["id_institucion_cat"];
		$GLOBALS["x_id_institucion"] = $row["id_institucion"];
		$GLOBALS["x_producto"] = $row["producto"];
		$GLOBALS["x_marca"] = $row["marca"];
		$GLOBALS["x_titulo"] = $row["titulo"];
		$GLOBALS["x_version"] = $row["version"];
		$GLOBALS["x_tiempo"] = $row["tiempo"];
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
	global $x_id_radio_anuncio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio_anuncio)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio_anuncio) : $x_id_radio_anuncio;
	$sFilter = str_replace("@id_radio_anuncio", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_radio_anuncio = @$_POST["x_id_radio_anuncio"];
		$x_id_agencia = @$_POST["x_id_agencia"];
		$x_id_institucion_cat = @$_POST["x_id_institucion_cat"];
		$x_id_institucion = @$_POST["x_id_institucion"];
		$x_producto = @$_POST["x_producto"];
		$x_marca = @$_POST["x_marca"];
		$x_titulo = @$_POST["x_titulo"];
		$x_version = @$_POST["x_version"];
		$x_tiempo = @$_POST["x_tiempo"];
		$theValue = ($GLOBALS["x_id_agencia"] != "") ? intval($GLOBALS["x_id_agencia"]) : "NULL";
		$fieldList["`id_agencia`"] = $theValue;
		$theValue = ($GLOBALS["x_id_institucion_cat"] != "") ? intval($GLOBALS["x_id_institucion_cat"]) : "NULL";
		$fieldList["`id_institucion_cat`"] = $theValue;
		$theValue = ($GLOBALS["x_id_institucion"] != "") ? intval($GLOBALS["x_id_institucion"]) : "NULL";
		$fieldList["`id_institucion`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_producto"]) : $GLOBALS["x_producto"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`producto`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_marca"]) : $GLOBALS["x_marca"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`marca`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_titulo"]) : $GLOBALS["x_titulo"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`titulo`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_version"]) : $GLOBALS["x_version"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`version`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_tiempo"]) : $GLOBALS["x_tiempo"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`tiempo`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `radio_anuncios` SET ";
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
	$table = "radio_anuncios";
	global $x_id_radio_anuncio;
	$id = $x_id_radio_anuncio;
	if ($_FILES['file']['size'] != 0){
		move_uploaded_file($_FILES['file']['tmp_name'],"../uploads/radio_anuncios/$id.mp3");
	}
}
?>
