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
if (($ewCurSec & ewAllowAdd) != ewAllowAdd) {
	ob_end_clean();
	header("Location: noticiaslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_noticia = NULL;
$ox_id_noticia = NULL;
$z_id_noticia = NULL;
$ar_x_id_noticia = NULL;
$ari_x_id_noticia = NULL;
$x_id_noticiaList = NULL;
$x_id_noticiaChk = NULL;
$cbo_x_id_noticia_js = NULL;
$x_fecha = (empty($_SESSION['x_fecha_pn'])) ? date("m/d/Y") : $_SESSION['x_fecha_pn'];
//$x_fecha = date("m/d/Y");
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
$x_id_medio = (empty($_SESSION['x_id_medio_pn'])) ? NULL : $_SESSION['x_id_medio_pn'];
//$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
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

// Load key from QueryString
$bCopy = true;
$x_id_noticia = @$_GET["id_noticia"];
if (($x_id_noticia == "") || (is_null($x_id_noticia))) $bCopy = false;

// Get action
$sAction = @$_POST["a_add"];
if (($sAction == "") || ((is_null($sAction)))) {
	if ($bCopy) {
		$sAction = "C"; // Copy record
	} else {
		$sAction = "I"; // Display blank record
	}
} else {

	// Get fields from form
	$x_id_noticia = @$_POST["x_id_noticia"];
	$x_fecha = @$_POST["x_fecha"];
	$x_titulo = @$_POST["x_titulo"];
	$x_id_medio = @$_POST["x_id_medio"];
	$x_id_usuario = @$_POST["x_id_usuario"];
	$x_id_grupo = @$_POST["x_id_grupo"];
	$x_id_cliente = @$_POST["x_id_cliente"];
	$x_resumen = @$_POST["x_resumen"];
	$x_seccion = @$_POST["x_seccion"];
	$x_fuente = @$_POST["x_fuente"];
	$x_genero = @$_POST["x_genero"];
	$x_titular = @$_POST["x_titular"];
	$x_agregada = @$_POST["x_agregada"];
	$x_id_noticia_resumen = @$_POST["x_id_noticia_resumen"];
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);

if ($sAction == "C"){

echo $x_id_noticia." copiar";

}

switch ($sAction) {
	case "C": // Copy record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: noticiaslist.php");
			exit();
		}
		break;
	case "A": // Add
		if (AddData($conn)) { // Add new record
			$_SESSION[ewSessionMessage] = "Registro agregado satisfactoriamente";
			phpmkr_db_close($conn);
			ob_end_clean();
			global $id;
			header("Location: noticiasview.php?id_noticia=$id");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<script type="text/javascript" src="lib/prototype.js"></script>
<script type="text/javascript" src="lib/common.js"></script>

<script src="lib/yui/yahoo.js"></script>
<script src="lib/yui/dom.js"></script>
<script src="lib/yui/event.js"></script>
<script src="lib/yui/connection.js"></script>
<script src="lib/yui/animation.js"></script>
<script src="lib/yui/autocomplete.js"></script>

<script>
    function autoCompInit() {
        tituloData = new YAHOO.widget.DS_XHR("data_titulos.php", ["\n", "\t"]);
        tituloData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        tituloData.maxCacheEntries = 0;
        tituloData.queryMatchSubset = true;
        tituloAuto = new YAHOO.widget.AutoComplete('x_titulo','titulo_cont',tituloData);
		tituloAuto.forceSelection = false;
        tituloAuto.queryDelay = 0;

        fuenteData = new YAHOO.widget.DS_XHR("data_fuentes.php", ["\n", "\t"]);
        fuenteData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        fuenteData.maxCacheEntries = 0;
        fuenteData.queryMatchSubset = true;
        fuenteAuto = new YAHOO.widget.AutoComplete('x_fuente','fuente_cont',fuenteData);
		fuenteAuto.forceSelection = false;
        fuenteAuto.queryDelay = 0;

        seccionData = new YAHOO.widget.DS_XHR("data_secciones.php", ["\n", "\t"]);
        seccionData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        seccionData.maxCacheEntries = 0;
        seccionData.queryMatchSubset = true;
        seccionAuto = new YAHOO.widget.AutoComplete('x_seccion','seccion_cont',seccionData);
		seccionAuto.forceSelection = false;
        seccionAuto.queryDelay = 0;
    }
   YAHOO.util.Event.addListener(this,'load',autoCompInit);
</script>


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


if (EW_this.x_id_usuario && !EW_checkinteger(EW_this.x_id_usuario.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_usuario, "TEXT", "Entero Incorrecto - id usuario"))
		return false;
}
if (EW_this.x_id_grupo && !EW_checkinteger(EW_this.x_id_grupo.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_grupo, "TEXT", "Entero Incorrecto - id grupo"))
		return false;
}
if (EW_this.x_id_cliente && !EW_checkinteger(EW_this.x_id_cliente.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_cliente, "TEXT", "Entero Incorrecto - id cliente"))
		return false;
}
if (EW_this.x_genero && !EW_checkinteger(EW_this.x_genero.value)) {
	if (!EW_onError(EW_this, EW_this.x_genero, "TEXT", "Entero Incorrecto - genero"))
		return false;
}
if (EW_this.x_agregada && !EW_hasValue(EW_this.x_agregada, "TEXT")) {
	if (!EW_onError(EW_this, EW_this.x_agregada, "TEXT", "Por favor ingrese los campos requeridos - agregada"))
		return false;
}
if (!EW_checkusdate(EW_this.x_agregada.value)) {
	if (!EW_onError(EW_this, EW_this.x_agregada, "TEXT", "Fecha incorrecta, formato = mm/dd/yyyy - agregada"))
		return false;
}
if (EW_this.x_id_noticia_resumen && !EW_checkinteger(EW_this.x_id_noticia_resumen.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_noticia_resumen, "TEXT", "Entero Incorrecto - id noticia resumen"))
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
    <button type="button" onclick="javascript:window.location='noticiassrch.php';" name="busqueda"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Busqueda</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Noticias</td>
	</tr>
</table>
<form name="fnoticiasadd" id="fnoticiasadd" action="noticiasadd.php" method="post" enctype="multipart/form-data" >
  <input type="hidden" name="a_add" value="A" />
  <?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
  <p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage] ?></span></p>
  <?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
  <table class="ewTable">
    <tr>
      <td width="10%" class="ewTableHeader"><span>Medio</span></td>
      <td width="40%" class="ewTableAltRow"><span id="medios">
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
      </span>
	  </td>
      <td width="10%" class="ewTableHeader"><span>Fecha</span></td>
      <td width="40%" class="ewTableAltRow"><span id="cb_x_fecha">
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
      <td class="ewTableHeader"><span>Titulo</span></td>
      <td colspan="3" class="ewTableAltRow"><span id="cb_x_titulo">
        <input type="text" name="x_titulo" id="x_titulo" size="80" maxlength="250" value="<?php echo htmlspecialchars(@$x_titulo) ?>" /><br/>
		<div class="autoc_bg"><div class="autoc_cont" id="titulo_cont"></div></div>
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Fuente</span></td>
      <td class="ewTableAltRow">
        <input type="text" name="x_fuente" id="x_fuente" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_fuente) ?>" />
        <br />
        <div class="autoc_bg"><div class="autoc_cont" id="fuente_cont"></div></div></td>
      <td class="ewTableHeader"><span>Titular</span></td>
      <td class="ewTableAltRow"><span id="cb_x_titular">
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
    <tr>
      <td class="ewTableHeader"><span>Seccion</span></td>
      <td class="ewTableAltRow">
        <input type="text" name="x_seccion" id="x_seccion" size="30" maxlength="200" value="<?php echo htmlspecialchars(@$x_seccion) ?>" />
        <br />
        <div class="autoc_bg"><div class="autoc_cont" id="seccion_cont"></div>
      </div></td>
      <td class="ewTableHeader"><span>Genero</span></td>
      <td class="ewTableAltRow"><span id="cb_x_genero">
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
         </span>
	  </td>
    </tr>
    <tr>
      <td class="ewTableHeader">Categorias</td>
      <td colspan="3" class="ewTableAltRow">
		<div id="categorias">
			<?php check_list("id_categoria", "categoria", "", "SELECT * FROM categorias ORDER BY categoria", "id_categoria"); ?>
			<span style="float:left; margin:5px; padding:2px;" class="checkboxRequiredMsg">Debe seleccionar al menos una categoria</span>
		</div>
		<script type="text/javascript">
			<!--
			var categorias = new Spry.Widget.ValidationCheckbox("categorias", {minSelections:1, validateOn:["change", "blur"]});
			var medios = new Spry.Widget.ValidationSelect("medios", {validateOn:["change"], invalidValue:"Por favor seleccione"});
			//-->
		</script>
	  </td>
    </tr>
    <tr>
      <td class="ewTableHeader">Paginas</td>
      <td colspan="3" class="ewTableAltRow"><table width="100%" border="0" cellpadding="0" cellspacing="0" class="Table">
        <tr>
          <td>Cantidad de P&aacute;ginas
            <select name="paginas" onchange="javascript:muestra_pag(document.fnoticiasadd.paginas.value)">
                  <option value="1" selected="selected">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                  <option value="6">6</option>
                  <option value="7">7</option>
                  <option value="8">8</option>
                  <option value="9">9</option>
                  <option value="10">10</option>
              </select>          </td>
        </tr>
      </table>
          <table style="padding:0px; margin:0px;" border="0" cellpadding="0" cellspacing="1" bgcolor="#999999">
            <tr>
              <td bgcolor="#CCCCCC">
				<div align="center">N&ordm; Pagina </div>
			  </td>
              <td bgcolor="#CCCCCC">
				<div align="center">Color</div>
			  </td>
              <td bgcolor="#CCCCCC">
				<div align="center">Espacio</div>
			  </td>
              <td bgcolor="#CCCCCC">
				<div align="center">Clipping</div>
			  </td>
            </tr>
            <? fpag(1);?>
            <? fpag(2)?>
            <? fpag(3)?>
            <? fpag(4)?>
            <? fpag(5)?>
            <? fpag(6)?>
            <? fpag(7)?>
            <? fpag(8)?>
            <? fpag(9)?>
            <? fpag(10)?>
        </table></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Resumen</span></td>
      <td colspan="3" class="ewTableAltRow"><table width="100%" border="0" cellpadding="0" cellspacing="0" class="Table">
        <tr>
          <td width="5%"><span id="cb_x_resumen">
            <textarea cols="80" rows="4" id="x_resumen" name="x_resumen"><?php echo @$x_resumen; ?></textarea>
          </span></td>
          <td valign="top"><button type="button" onclick=window.open("noticias_select.php?fn=fnoticiasadd","noticias","width=700,height=500,left=150,top=100,toolbar=0,status=0,scrollbars=1");><img src="images/search.gif" class="icon" />Buscar Resumen</button></td>
        </tr>
      </table></td>
    </tr>
  </table>
  <table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table border="0" align="right" cellpadding="3" cellspacing="0">
        <tr>
          <td><button type="submit" name="btnAction" id="btnAction" value="Agregar" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
          <td><button type="button" onclick="javascript:window.location='noticiassrch.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
<script language="JavaScript" type="text/javascript">
	muestra_pag('1');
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
	global $x_id_noticia;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_noticia)) return false;
	$x_id_noticia =  (get_magic_quotes_gpc()) ? stripslashes($x_id_noticia) : $x_id_noticia;
	$sFilter = str_replace("@id_noticia", AdjustSql($x_id_noticia), $sFilter); // Replace key value
	if ((CurrentUserID() != "-1") && (CurrentUserID() != "")) {

	//$sFilter .= " AND " . str_replace("#UserID", AdjustSql(CurrentuserID()), ewSqlUserIDFilter);
	$sFilter .= " AND " . ewSqlUserIDFilter;
	$sFilter = str_replace("#Key", "`id_usuario`", $sFilter);
	$sFilter = str_replace("#UserID", AdjustSql(CurrentUserID()), $sFilter);
	}
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_noticia"] = $row["id_noticia"];
		$GLOBALS["x_fecha"] = $row["fecha"];
		$GLOBALS["x_titulo"] = $row["titulo"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_id_usuario"] = $row["id_usuario"];
		$GLOBALS["x_id_grupo"] = $row["id_grupo"];
		$GLOBALS["x_id_cliente"] = $row["id_cliente"];
		$GLOBALS["x_resumen"] = $row["resumen"];
		$GLOBALS["x_seccion"] = $row["seccion"];
		$GLOBALS["x_fuente"] = $row["fuente"];
		$GLOBALS["x_genero"] = $row["genero"];
		$GLOBALS["x_titular"] = $row["titular"];
		$GLOBALS["x_agregada"] = $row["agregada"];
		$GLOBALS["x_id_noticia_resumen"] = $row["id_noticia_resumen"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function AddData
// - Add Data
// - Variables used: field variables

function AddData($conn)
{
	global $x_id_noticia;
	$sFilter = ewSqlKeyWhere;

	// Check for duplicate key
	$bCheckKey = true;
	if ((@$x_id_noticia == "") || (is_null(@$x_id_noticia))) {
		$bCheckKey = false;
	} else {
		$sFilter = str_replace("@id_noticia", AdjustSql($x_id_noticia), $sFilter); // Replace key value
	}
	if ($bCheckKey) {
		$sSqlChk = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "");
		$rsChk = phpmkr_query($sSqlChk, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSqlChk);
		if (phpmkr_num_rows($rsChk) > 0) {
			$_SESSION[ewSessionMessage] = "Valor Duplicado para la Clave Primaria";
			phpmkr_free_result($rsChk);
			return false;
		}
		phpmkr_free_result($rsChk);
	}

	// Field fecha
	$theValue = ($GLOBALS["x_fecha"] != "") ? " '" . ConvertDateToMysqlFormat($GLOBALS["x_fecha"]) . "'" : "Null";
	$fieldList["`fecha`"] = $theValue;

	// Field titulo
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_titulo"]) : $GLOBALS["x_titulo"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`titulo`"] = $theValue;

	// Field id_medio
	$theValue = ($GLOBALS["x_id_medio"] != "") ? intval($GLOBALS["x_id_medio"]) : "NULL";
	$fieldList["`id_medio`"] = $theValue;

	// Field id_usuario
	$theValue = ($GLOBALS["x_id_usuario"] != "") ? intval($GLOBALS["x_id_usuario"]) : "NULL";
	$fieldList["`id_usuario`"] = $theValue;

	// Field id_grupo
	$theValue = ($GLOBALS["x_id_grupo"] != "") ? intval($GLOBALS["x_id_grupo"]) : "NULL";
	$fieldList["`id_grupo`"] = $theValue;

	// Field id_cliente
	// $theValue = ($GLOBALS["x_id_cliente"] != "") ? intval($GLOBALS["x_id_cliente"]) : "NULL";
	// $fieldList["`id_cliente`"] = $theValue;

	// Field resumen
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_resumen"]) : $GLOBALS["x_resumen"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`resumen`"] = $theValue;

	// Field seccion
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_seccion"]) : $GLOBALS["x_seccion"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`seccion`"] = $theValue;

	// Field fuente
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_fuente"]) : $GLOBALS["x_fuente"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`fuente`"] = $theValue;

	// Field genero
	$theValue = ($GLOBALS["x_genero"] != "") ? intval($GLOBALS["x_genero"]) : "NULL";
	$fieldList["`genero`"] = $theValue;

	// Field titular
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_titular"]) : $GLOBALS["x_titular"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`titular`"] = $theValue;

	// Field agregada
	$theValue = ($GLOBALS["x_agregada"] != "") ? " '" . ConvertDateToMysqlFormat($GLOBALS["x_agregada"]) . "'" :  "'" . date("Y-m-d") . "'";
	$fieldList["`agregada`"] = $theValue;

	// Field id_noticia_resumen
	$theValue = ($GLOBALS["x_id_noticia_resumen"] != "") ? intval($GLOBALS["x_id_noticia_resumen"]) : "NULL";
	$fieldList["`id_noticia_resumen`"] = $theValue;

	// User ID field
	if ((CurrentUserID() != -1) && (CurrentUserID() != "")) { // Non system admin
		$fieldList["`id_usuario`"] = "" . CurrentUserID() . "";
	}

	// Inserting event
	if (Recordset_Inserting($fieldList)) {

		// Insert
		$sSql = "INSERT INTO `noticias` (";
		$sSql .= implode(",", array_keys($fieldList));
		$sSql .= ") VALUES (";
		$sSql .= implode(",", array_values($fieldList));
		$sSql .= ")";
		phpmkr_query($sSql, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		$fieldList["id_noticia"] = phpmkr_insert_id($conn);
		$result = (phpmkr_affected_rows($conn) > 0);

		// Inserted event
		if ($result) Recordset_Inserted($fieldList);
	} else {
		$result = false;
	}
	return $result;
}

// Inserting event
function Recordset_Inserting(&$newrs)
{

	// Enter your customized codes here
	return true;
}

// Inserted event
function Recordset_Inserted($newrs)
{
	$table = "noticias";
global $conn, $id, $id_medio, $pagina, $espacio_tipo, $espacio, $pulgadas, $color, $tarifa, $costo;
$id = $newrs["id_noticia"];
$id_medio = $_REQUEST['x_id_medio'];
$seccion = $_REQUEST['x_seccion'];
$fecha = fecha_sql($_REQUEST['x_fecha']);

	// variables predeteminadas para poximas noticias
	$_SESSION['x_id_medio_pn'] = $id_medio;
	$_SESSION['x_fecha_pn'] = $_REQUEST['x_fecha'];
	
	// agregamos las páginas
	for ($i = 0; $i < $_REQUEST['paginas']; $i++) {
		$espacio_tipo = (empty($_REQUEST["espacio_tipo$i"])) ? '' : $_REQUEST["espacio_tipo$i"];
		$espacio = (empty($_REQUEST["espacio$i"])) ? '' : $_REQUEST["espacio$i"];
		$pulgadas = (empty($_REQUEST["pulgadas$i"])) ? '' : $_REQUEST["pulgadas$i"];
		$pagina = (empty($_REQUEST["pagina$i"])) ? '' : $_REQUEST["pagina$i"];
		$color = $_REQUEST["color$i"];

		// calcula las pulgadas si se selecciono
		if ($espacio_tipo == 'se'){ $pulgadas = esp_pul($id_medio, $espacio); }

		// borra espacio si se coloco pul/col
		if ($espacio_tipo == 'co'){ $espacio = ''; }

		$id_tarifa_det = id_tarifa_det($id_medio, $seccion, $pagina, $espacio, $fecha);
		$tarifa = cal_tarifa($id_tarifa_det);
		$costo = cal_costo($id_tarifa_det, $pulgadas, $color);

		$insert = new insert;
		$insert->table("noticias_paginas");
		$insert->addColumn("id_noticia", "int", "var", "id");
		$insert->addColumn("pagina", "text", "var");
		$insert->addColumn("espacio_tipo", "text", "var");
		$insert->addColumn("espacio", "text", "var");
		$insert->addColumn("pulgadas", "double", "var");
		$insert->addColumn("color", "text", "var");
		$insert->addColumn("tarifa", "double", "var");
		$insert->addColumn("costo", "double", "var");
		$conn->query($insert->sql());
		$idp = $conn->insert_id;
		if ($_FILES['file'.$i]['size'] != 0){
		  move_uploaded_file($_FILES['file'.$i]['tmp_name'],"../uploads/clippings/$idp.jpg");
		}
	};

		// Categorias
		if (isset($_REQUEST['id_categoria'])){
			for ($i = 0; $i < sizeof($_REQUEST['id_categoria']); $i++) {
				$sql = "INSERT INTO noticias_categorias (id_noticia,id_categoria) VALUES ($id,".$_REQUEST['id_categoria'][$i].")";
				$conn->query($sql);
			};
		};
		
}

function check_list($field_value, $field_label, $field_array, $sql, $control_name) {
	  global $conn;
      $rs = $conn->query($sql);
	  $ret="";
 	  $xarray[] = ""; 
	  if ($field_array == "") $field_array = $xarray;
      while ($row_rs = $rs->fetch_assoc()) {;
        if ( array_search($row_rs[$field_value],$field_array) ) {;
			$ret.="<div style='float:left; width:200px'><input name=\"$control_name"."[]\" type=\"checkbox\" value=\"".htmlspecialchars($row_rs[$field_value])."\" checked=\"checked\"/>".htmlspecialchars( $row_rs[$field_label] )."</div>";
        } else {;
			$ret.="<div style='float:left; width:200px'><input name=\"$control_name"."[]\" type=\"checkbox\" value=\"".htmlspecialchars($row_rs[$field_value])."\"/>".htmlspecialchars( $row_rs[$field_label] )."</div>";
        };
      };
     $rs->close();
	 print $ret;
};

?>
