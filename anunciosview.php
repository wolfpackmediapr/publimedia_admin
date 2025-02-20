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
if (($ewCurSec & ewAllowView) != ewAllowView) {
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

// Get key
$x_id_anuncio = @$_GET["id_anuncio"];
if (($x_id_anuncio == "") || (is_null($x_id_anuncio))) {
	ob_end_clean();
	header("Location: anuncioslist.php");
	exit();
}
if (!is_numeric($x_id_anuncio)) {
	ob_end_clean();
	header("Location: anuncioslist.php");
	exit();
}

// Get action
$sAction = @$_POST["a_view"];
if (($sAction == "") || ((is_null($sAction)))) {
	$sAction = "I";	// Display record
}

// Open connection to the database
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction)
{
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: anuncioslist.php");
			exit();
		}
}
?>
<?php include ("header.php") ?>
<script type="text/javascript" src="lib/prototype.js"></script>

<script src="lib/yui/yahoo.js"></script>
<script src="lib/yui/dom.js"></script>
<script src="lib/yui/event.js"></script>
<script src="lib/yui/connection.js"></script>
<script src="lib/yui/animation.js"></script>
<script src="lib/yui/autocomplete.js"></script>

<script>
    function autoCompInit() {
        InstitucionData = new YAHOO.widget.DS_XHR("data_instituciones.php", ["\n", "\t"]);
        InstitucionData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        InstitucionData.maxCacheEntries = 0;
        InstitucionData.queryMatchSubset = true;
        InstitucionAuto = new YAHOO.widget.AutoComplete('institucion','institucion_cont',InstitucionData);
		InstitucionAuto.forceSelection = true;
        InstitucionAuto.queryDelay = 0;
    }
//    YAHOO.util.Event.addListener(this,'load',autoCompInit);
</script>

<script type="text/javascript">
<!--
EW_LookupFn = "ewlookup.php"; // ewlookup file name
EW_AddOptFn = "ewaddopt.php"; // ewaddopt.php file name

//-->
</script>
<script type="text/javascript" src="ewp.js"></script>
<div align="right">
<table border="0" cellpadding="3" cellspacing="0">
  <tr>
    <td><button type="button" onclick="javascript:window.location='anuncioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?><td><button type="button" onclick="javascript:window.location='anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td><?php } ?>
    <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_anuncio != "") {echo "anunciosedit.php?id_anuncio=" . urlencode($x_id_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_anuncio != "") {echo "anunciosdelete.php?id_anuncio=" . urlencode($x_id_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
<?php } ?>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Prensa</td>
	</tr>
</table>
<form>
  <table class="ewTable">
    <tr>
      <td width="20%" class="ewTableHeader"><span>Medio</span></td>
      <td width="30%" class="ewTableAltRow"><span>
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
      <td width="20%" class="ewTableHeader"><span>Fecha</span></td>
      <td width="30%" class="ewTableAltRow"><span><?php echo FormatDateTime($x_fecha,6); ?></span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Tema de campa&ntilde;a</span></td>
      <td colspan="3" class="ewTableAltRow"><span> <?php echo $x_tema; ?> </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Categoria de instituci&oacute;n</span></td>
      <td class="ewTableAltRow"><span>
        <?php
if ((!is_null($x_id_institucion_cat)) && ($x_id_institucion_cat != "")) {
	$sSqlWrk = "SELECT `categoria` FROM `instituciones_cat`";
	$sTmp = $x_id_institucion_cat;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_institucion_cat` = " . $sTmp . "";
	$sSqlWrk .= " ORDER BY `categoria` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
	if ($rswrk && $rowwrk = phpmkr_fetch_array($rswrk)) {
		$sTmp = $rowwrk["categoria"];
	}
	@phpmkr_free_result($rswrk);
} else {
	$sTmp = "";
}
$ox_id_institucion_cat = $x_id_institucion_cat; // Backup original value
$x_id_institucion_cat = $sTmp;
?>
        <?php echo $x_id_institucion_cat; ?>
        <?php $x_id_institucion_cat = $ox_id_institucion_cat; // Restore original value ?>
      </span></td>
      <td class="ewTableHeader"><span>Instituci&oacute;n</span></td>
      <td class="ewTableAltRow"><span>
        <?php
if ((!is_null($x_id_institucion)) && ($x_id_institucion != "")) {
	$sSqlWrk = "SELECT `institucion` FROM `instituciones`";
	$sTmp = $x_id_institucion;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_institucion` = " . $sTmp . "";
	$sSqlWrk .= " ORDER BY `institucion` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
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
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Secci&oacute;n</span></td>
      <td class="ewTableAltRow"><span> <?php echo $x_seccion; ?> </span></td>
      <td class="ewTableHeader"><span>Pagina</span></td>
      <td class="ewTableAltRow"><span><?php echo $x_pagina; ?></span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Espacio tipo</span></td>
      <td class="ewTableAltRow"><span>
        <?php
switch ($x_espacio_tipo) {
	case "se":
		$sTmp = "Selecionar";
		break;
	case "co":
		$sTmp = "Colocar Pul./Col";
		break;
	default:
		$sTmp = "";
}
$ox_espacio_tipo = $x_espacio_tipo; // Backup original value
$x_espacio_tipo = $sTmp;
?>
        <?php echo $x_espacio_tipo; ?>
        <?php $x_espacio_tipo = $ox_espacio_tipo; // Restore original value ?>
        <span>
          <?php
switch ($x_espacio) {
	case "1":
		$sTmp = "P&aacute;gina Completa";
		break;
	case "2":
		$sTmp = "1/2 P&aacute;gina";
		break;
	case "3":
		$sTmp = "1/4 P&aacute;gina";
		break;
	case "4":
		$sTmp = "Cintillo 1\"/6Col";
		break;
	case "5":
		$sTmp = "Cintillo 2\"/6Col";
		break;
	case "6":
		$sTmp = "Cintillo 3\"/6Col";
		break;
	case "7":
		$sTmp = "Cintillo 4\"/6Col";
		break;
	case "8":
		$sTmp = "Cintillo 4\"/6Col";
		break;
	default:
		$sTmp = "";
}
$ox_espacio = $x_espacio; // Backup original value
$x_espacio = $sTmp;
?>
          <?php echo $x_espacio; ?>
          <?php $x_espacio = $ox_espacio; // Restore original value ?>
          <span><?php echo $x_pulgadas; ?></span></span></span></td>
      <td class="ewTableHeader"><span>Color</span></td>
      <td class="ewTableAltRow"><span>
        <?php
switch ($x_color) {
	case "0":
		$sTmp = "Blanco y negro";
		break;
	case "1":
		$sTmp = "Un color";
		break;
	case "2":
		$sTmp = "Dos Colores";
		break;
	case "3":
		$sTmp = "Full color";
		break;
	default:
		$sTmp = "";
}
$ox_color = $x_color; // Backup original value
$x_color = $sTmp;
?>
        <?php echo $x_color; ?>
        <?php $x_color = $ox_color; // Restore original value ?>
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Tarifa</span></td>
      <td class="ewTableAltRow"><span> <?php echo $x_tarifa; ?> </span></td>
      <td class="ewTableHeader"><span>Valor</span></td>
      <td class="ewTableAltRow"><span><?php echo $x_costo; ?></span></td>
    </tr>
  </table>
</form>
<br />
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
  <tr>
    <td><img src="../images/ico_par.gif" width="22" height="22" class="icon" /> PARTICIPANTES </td>
    <td align="right">
	<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<button type="button" onclick="patroAdd();"><img src="images/add.gif" class="icon" /> Agregar</button>
	<?php } ?>
	</td>
  </tr>
</table>
<div id="listapatro"></div>
<script language="JavaScript" type="text/javascript">

function patroList(){
new Ajax.Updater('listapatro', 'anuncios_patrocinantes.php?id_ma=<?= $x_id_anuncio ?>');
}

function patroAdd(){
new Ajax.Updater('listapatro', 'anuncios_patrocinantes.php?rsac=add&id_ma=<?= $x_id_anuncio ?>',{ onComplete:autoCompInit } );
}

function patroAdded(){
var params = Form.serialize('formpatro');
new Ajax.Request('anuncios_patrocinantes.php?rsac=added', { parameters: params, onComplete:patroList });
}

function patroEdit(id,id_ma){
new Ajax.Updater('listapatro', 'anuncios_patrocinantes.php?id_ma=<?= $x_id_anuncio ?>', { parameters: 'id='+id, onComplete:autoCompInit } );
}

function patroEdited(){
var params = Form.serialize('formpatro');
new Ajax.Request('anuncios_patrocinantes.php?rsac=edited', { parameters: params, onComplete:patroList });
}

function patroDelete(id){
new Ajax.Request('anuncios_patrocinantes.php?rsac=deleted', { parameters: 'id='+id , onComplete:patroList });
}

patroList();

</script>
<br />

<table border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
  <tr>
    <td>Anuncio</td>
    <td><div align="right"><a href="../uploads/anuncios/<?= $x_id_anuncio ?>.jpg" target="_blank" style="color:#FFFFFF; text-decoration:none;"><img src="../images/search.gif" width="16" height="16" class="icon" /> Ampliar </a></div></td>
  </tr>
  <tr>
    <td colspan="2" class="ewTableAltRow"><img src="../uploads/anuncios/<?= $x_id_anuncio ?>tn.jpg?<?php mktime();?>" /></td>
  </tr>
</table>

<br />
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
  <tr>
    <td><img src="images/ico_user.gif" width="22" height="22" class="icon" /> Clientes </td>
    <td align="right">
	<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<button type="button" onclick="cliAdd();"><img src="images/add.gif" class="icon" /> Agregar</button>
	<?php } ?>
	</td>
  </tr>
</table>
<div id="listacli"></div>
<script language="JavaScript" type="text/javascript">

function cliList(){
new Ajax.Updater('listacli', 'anuncios_clientes.php?id_ma=<?= $x_id_anuncio ?>');
}

function cliAdd(){
new Ajax.Updater('listacli', 'anuncios_clientes.php?rsac=add&id_ma=<?= $x_id_anuncio ?>' );
}

function cliAdded(){
var params = Form.serialize('formcli');
new Ajax.Request('anuncios_clientes.php?rsac=added', { parameters: params, onComplete:cliList });
}

function cliEdit(id,id_ma){
new Ajax.Updater('listacli', 'anuncios_clientes.php?id_ma=<?= $x_id_anuncio ?>', { parameters: 'id='+id } );
}

function cliEdited(){
var params = Form.serialize('formcli');
new Ajax.Request('anuncios_clientes.php?rsac=edited', { parameters: params, onComplete:cliList });
}

function cliDelete(id){
new Ajax.Request('anuncios_clientes.php?rsac=deleted', { parameters: 'id='+id , onComplete:cliList });
}

cliList();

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
