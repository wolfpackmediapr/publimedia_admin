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
if (($ewCurSec & ewAllowView) != ewAllowView) {
	ob_end_clean();
	header("Location: noticiaslist.php");
	exit();
}
?>
<?php

$fecha = (empty($_SESSION['fecha_resumen'])) ? date("m/d/Y") : $_SESSION['fecha_resumen'];

// Initialize common variables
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

// Get key
$x_id_noticia = @$_GET["id_noticia"];
if (($x_id_noticia == "") || (is_null($x_id_noticia))) {
	ob_end_clean();
	header("Location: noticiaslist.php");
	exit();
}
if (!is_numeric($x_id_noticia)) {
	ob_end_clean();
	header("Location: noticiaslist.php");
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
			header("Location: noticiaslist.php");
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
        PersonaData = new YAHOO.widget.DS_XHR("data_criterios.php", ["\n", "\t"]);
        PersonaData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        PersonaData.maxCacheEntries = 0;
        PersonaData.queryMatchSubset = true;

        oAutoComp0 = new YAHOO.widget.AutoComplete('persona','persona_cont',PersonaData);
        oAutoComp0.delimChar = "";
        oAutoComp0.queryDelay = 0;
 		oAutoComp0.formatResult = function(oResultItem, sQuery) {
            var sMarkup = oResultItem[0];
            return (sMarkup);
	        };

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
              <td><input name="fecha" type="text" class="form-txt" id="fecha" size="8" maxlength="100" value="<?= $fecha ?>" /></td>
              <td nowrap="nowrap"><button type="submit" name="btnAction" id="btnAction" value="Buscar" ><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar</button></td>
            </tr>
          </form>
        </table></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<div align="right">
<table border="0" cellpadding="3" cellspacing="0">
  <tr>
    <td><button type="button" onclick="javascript:window.location='noticiaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<td><button type="button" onclick="javascript:window.location='noticiasadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td>
    <td><button type="button" onclick="javascript:window.location='noticiascopy.php?id_noticia=<?= $x_id_noticia ?>';" name="mostrar"><img src="images/copy.gif" width="16" height="16" border="0" class="icon" /> Copiar</button></td>
    <?php } ?>
    <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_noticia != "") {echo "noticiasedit.php?id_noticia=" . urlencode($x_id_noticia); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" />&nbsp;Editar</button></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_noticia != "") {echo "noticiasdelete.php?id_noticia=" . urlencode($x_id_noticia); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" />&nbsp;Borrar</button></td>
<?php } ?>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td><img src="../images/ico_news.gif" width="22" height="22" class="icon" /> Noticias de Prensa</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td width="10%" class="ewTableHeader"><span>Medio</span></td>
		<td width="40%" class="ewTableAltRow"><span>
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
	    <td width="10%" class="ewTableHeader"><span>Fecha</span></td>
	    <td width="40%" class="ewTableAltRow"><span><?php echo FormatDateTime($x_fecha,6); ?></span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Titulo</span></td>
		<td colspan="3" class="ewTableAltRow"><span>
<?php echo $x_titulo; ?>
</span></td>
    </tr>
	<tr>
		<td class="ewTableHeader"><span>Fuente</span></td>
		<td class="ewTableAltRow"><span><?php echo $x_fuente; ?></span></td>
	    <td class="ewTableHeader"><span>Titular</span></td>
	    <td class="ewTableAltRow"><span><span>
	      <?php
switch ($x_titular) {
	case "1":
		$sTmp = "Llamativo";
		break;
	case "2":
		$sTmp = "Informativo";
		break;
	default:
		$sTmp = "";
}
$ox_titular = $x_titular; // Backup original value
$x_titular = $sTmp;
?>
          <?php echo $x_titular; ?>
          <?php $x_titular = $ox_titular; // Restore original value ?>
        </span></span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Seccion</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_seccion; ?>
</span></td>
	    <td class="ewTableHeader"><span>Genero</span></td>
	    <td class="ewTableAltRow"><span>
	      <?php
if ((!is_null($x_genero)) && ($x_genero != "")) {
	$sSqlWrk = "SELECT `genero` FROM `generos`";
	$sTmp = $x_genero;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_genero` = " . $sTmp . "";
	$sSqlWrk .= " ORDER BY `genero` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
	if ($rswrk && $rowwrk = phpmkr_fetch_array($rswrk)) {
		$sTmp = $rowwrk["genero"];
	}
	@phpmkr_free_result($rswrk);
} else {
	$sTmp = "";
}
$ox_genero = $x_genero; // Backup original value
$x_genero = $sTmp;
?>
          <?php echo $x_genero; ?>
          <?php $x_genero = $ox_genero; // Restore original value ?>
        </span></td>
	</tr>
	<tr>
	  <td class="ewTableHeader">Categorias</td>
	  <td colspan="3" class="ewTableAltRow"><?php $rsc = $conn->query("SELECT DISTINCT categorias.categoria FROM categorias
  INNER JOIN noticias_categorias ON (categorias.id_categoria = noticias_categorias.id_categoria)
WHERE (noticias_categorias.id_noticia = $x_id_noticia) ");
while ($row_rsc = $rsc->fetch_assoc()) {;?>
        <?php echo $row_rsc['categoria'] ?>,
      <?php }; $rsc->close();?></td>
    </tr>
	<tr>
	  <td class="ewTableHeader">Paginas</td>
	  <td colspan="3" class="ewTableAltRow"><table border="0" cellpadding="2" cellspacing="1" bgcolor="#E1E1E1">
        <tr>
          <td bgcolor="#CCCCCC"><div align="center">N&ordm; Pagina </div></td>
          <td bgcolor="#CCCCCC"><div align="center">Color</div></td>
          <td bgcolor="#CCCCCC"><div align="center">Espacio</div></td>
          <td bgcolor="#CCCCCC">Valor</td>
          <td bgcolor="#CCCCCC">&nbsp;</td>
        </tr>
        <?php $ctotal = 0 ?>
        <?php $rsp = $conn->query("SELECT * FROM noticias_paginas WHERE id_noticia = $x_id_noticia");
				while ($row_rsp = $rsp->fetch_assoc()) {;?>
        <tr>
          <td bgcolor="#F0F0F0"><div align="center"><?php echo $row_rsp["pagina"] ?></div></td>
          <td bgcolor="#F0F0F0"><?php echo $color_anu[$row_rsp["color"]] ?></td>
          <td bgcolor="#F0F0F0"><?php pulcol_t($row_rsp["espacio_tipo"], $row_rsp["espacio"], $row_rsp["pulgadas"]) ?></td>
          <td bgcolor="#F0F0F0">$<?php echo numero($row_rsp["costo"],2) ?></td>
          <td bgcolor="#F0F0F0"><a style="text-decoration:none; color:#0099CC;" href="../uploads/clippings/<?php echo $row_rsp['id_noticia_pagina'] ?>.jpg" target="_blank"> Ver Clipping</a> </td>
        </tr>
        <?php $ctotal = $ctotal + $row_rsp["costo"] ?>
        <?php }; $rsp->close();?>
      </table>
	    <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td><span style="font-size:13; font-weight:bold;">Valor Total: $
                  <?= numero($ctotal,2) ?>
            </span></td>
          </tr>
        </table></td>
    </tr>
	<tr>
	  <td class="ewTableHeader"><span>Resumen</span></td>
	  <td colspan="3" class="ewTableAltRow"><span><?php echo str_replace(chr(10), "<br>", $x_resumen); ?></span></td>
    </tr>
</table>
</form>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
  <tr>
    <td><img src="../images/ico_par.gif" width="22" height="22" class="icon" /> Participantes de la Noticia</td>
    <td align="right">
	<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<button type="button" onclick="autoAdd();"><img src="images/add.gif" class="icon" /> Agregar</button>
	<?php } ?>
	</td>
  </tr>
</table>
<div id="listaauto"></div>
<script language="JavaScript" type="text/javascript">

function autoList(){
new Ajax.Updater('listaauto', 'noticias_autoridades.php?id_ma=<?= $x_id_noticia ?>');
}

function autoAdd(){
new Ajax.Updater('listaauto', 'noticias_autoridades.php?rsac=add&id_ma=<?= $x_id_noticia ?>',{ onComplete:autoCompInit } );
}

function autoAdded(){
var params = Form.serialize('formauto');
new Ajax.Request('noticias_autoridades.php?rsac=added', { parameters: params, onComplete:autoList, onFailure: function(){ alert('Error') }   });
}

function autoEdit(id,id_ma){
new Ajax.Updater('listaauto', 'noticias_autoridades.php?id_ma=<?= $x_id_noticia ?>', { parameters: 'id='+id, onComplete:autoCompInit } );
}

function autoEdited(){
var params = Form.serialize('formauto');
new Ajax.Request('noticias_autoridades.php?rsac=edited', { parameters: params, onComplete:autoList, onFailure: function(){ alert('Error') }   });
}

function autoDelete(id){
new Ajax.Request('noticias_autoridades.php?rsac=deleted', { parameters: 'id='+id , onComplete:autoList, onFailure: function(){ alert('Error') }   });
}

autoList();

</script>

<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
  <tr>
    <td><img src="../images/ico_org.gif" width="22" height="22" class="icon" /> Instituciones </td>
    <td align="right">
	<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<button type="button" onclick="insAdd();"><img src="images/add.gif" class="icon" /> Agregar</button>
	<?php } ?>
	</td>
  </tr>
</table>
<div id="listains"></div>
<script language="JavaScript" type="text/javascript">

function insList(){
new Ajax.Updater('listains', 'noticias_instituciones.php?id_ma=<?= $x_id_noticia ?>');
}

function insAdd(){
new Ajax.Updater('listains', 'noticias_instituciones.php?rsac=add&id_ma=<?= $x_id_noticia ?>',{ onComplete:autoCompInit } );
}

function insAdded(){
var params = Form.serialize('formins');
new Ajax.Request('noticias_instituciones.php?rsac=added', { parameters: params, onComplete:insList, onFailure: function(){ alert('Error') }   });
}

function insEdit(id,id_ma){
new Ajax.Updater('listains', 'noticias_instituciones.php?id_ma=<?= $x_id_noticia ?>', { parameters: 'id='+id, onComplete:autoCompInit } );
}

function insEdited(){
var params = Form.serialize('formins');
new Ajax.Request('noticias_instituciones.php?rsac=edited', { parameters: params, onComplete:insList, onFailure: function(){ alert('Error') }   });
}

function insDelete(id){
new Ajax.Request('noticias_instituciones.php?rsac=deleted', { parameters: 'id='+id , onComplete:insList, onFailure: function(){ alert('Error') }   });
}

insList();

</script>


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
new Ajax.Updater('listacli', 'noticias_clientes.php?id_ma=<?= $x_id_noticia ?>');
}

function cliAdd(){
new Ajax.Updater('listacli', 'noticias_clientes.php?rsac=add&id_ma=<?= $x_id_noticia ?>' );
}

function cliAdded(){
var params = Form.serialize('formcli');
new Ajax.Request('noticias_clientes.php?rsac=added', { parameters: params, onComplete:cliList });
}

function cliEdit(id,id_ma){
new Ajax.Updater('listacli', 'noticias_clientes.php?id_ma=<?= $x_id_noticia ?>', { parameters: 'id='+id } );
}

function cliEdited(){
var params = Form.serialize('formcli');
new Ajax.Request('noticias_clientes.php?rsac=edited', { parameters: params, onComplete:cliList });
}

function cliDelete(id){
new Ajax.Request('noticias_clientes.php?rsac=deleted', { parameters: 'id='+id , onComplete:cliList });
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
	global $x_id_noticia;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_noticia)) return false;
	$x_id_noticia =  (get_magic_quotes_gpc()) ? stripslashes($x_id_noticia) : $x_id_noticia;
	$sFilter = str_replace("@id_noticia", AdjustSql($x_id_noticia), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_noticia"] = $row["id_noticia"];
		$GLOBALS["x_id_usuario"] = $row["id_usuario"];
		$GLOBALS["x_id_grupo"] = $row["id_grupo"];
		$GLOBALS["x_id_cliente"] = $row["id_cliente"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_fecha"] = $row["fecha"];
		$GLOBALS["x_titulo"] = $row["titulo"];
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
