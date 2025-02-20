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
<?php include ("ewupload.php") ?>
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio") : GetAnonymousPriv("radio");	
if (($ewCurSec & ewAllowView) != ewAllowView) {
	ob_end_clean();
	header("Location: radiolist.php");
	exit();
}
?>
<?php

// Initialize common variables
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
$x_periodista = NULL;
$ox_periodista = NULL;
$z_periodista = NULL;
$ar_x_periodista = NULL;
$ari_x_periodista = NULL;
$x_periodistaList = NULL;
$x_periodistaChk = NULL;
$cbo_x_periodista_js = NULL;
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

// Get key
$x_id_radio = @$_GET["id_radio"];
if (($x_id_radio == "") || (is_null($x_id_radio))) {
	ob_end_clean();
	header("Location: radiolist.php");
	exit();
}
if (!is_numeric($x_id_radio)) {
	ob_end_clean();
	header("Location: radiolist.php");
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
			header("Location: radiolist.php");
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
<div align="right">
<table border="0" cellpadding="3" cellspacing="0">
  <tr>
    <td><button type="button" onclick="javascript:window.location='radiolist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<td><button type="button" onclick="javascript:window.location='radioadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td>
    <td><button type="button" onclick="javascript:window.location='radiocopy.php?id_radio=<?= $x_id_radio ?>';" name="mostrar"><img src="images/copy.gif" width="16" height="16" border="0" class="icon" /> Copiar</button></td>
    <?php } ?>
    <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_radio != "") {echo "radioedit.php?id_radio=" . urlencode($x_id_radio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_radio != "") {echo "radiodelete.php?id_radio=" . urlencode($x_id_radio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
<?php } ?>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Noticias de Radio</td>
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
	$sSqlWrk .= " AND (" . "`medio` = '2'" . ")"; // Selection list filter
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
		<td class="ewTableHeader"><span>Hora ini</span></td>
		<td class="ewTableAltRow"><span><?php echo FormatDateTime($x_tiempo_desde,3); ?></span></td>
	    <td class="ewTableHeader"><span>Duración</span></td>
	    <td class="ewTableAltRow"><span><?php echo $x_tiempo_total; ?></span></td>
	</tr>
	<tr>
	  <td class="ewTableHeader"><span>Hora fin</span></td>
	  <td class="ewTableAltRow"><span><?php echo FormatDateTime($x_tiempo_hasta,3); ?></span></td>
	  <td class="ewTableHeader">Valor</td>
	  <td class="ewTableAltRow"><span>$<?php echo numero($x_costo,2); ?></span></td>
    </tr>
	<tr>
		<td class="ewTableHeader"><span>Programa</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_programa; ?>
</span></td>
        <td class="ewTableHeader">Periodista</td>
        <td class="ewTableAltRow"><?= $x_periodista ?>&nbsp;</td>
	</tr>
	<tr>
		<td class="ewTableHeader">Categorias</td>
		<td colspan="3" class="ewTableAltRow"><?php $rsc = $conn->query("SELECT categorias.categoria FROM categorias
  INNER JOIN radio_categorias ON (categorias.id_categoria = radio_categorias.id_categoria)
WHERE (radio_categorias.id_radio = $x_id_radio) ");
while ($row_rsc = $rsc->fetch_assoc()) {;?>
        <?php echo $row_rsc['categoria'] ?>,
      <?php }; $rsc->close();?></td>
    </tr>
	<tr>
		<td class="ewTableHeader"><span>Resumen</span></td>
		<td colspan="3" class="ewTableAltRow"><span>
<?php echo str_replace(chr(10), "<br>", $x_resumen); ?>
</span></td>
    </tr>
	<tr>
	  <td class="ewTableHeader">Archivo</td>
	  <td colspan="3" class="ewTableAltRow"><a href="../uploads/radio_noticias/<?= $x_id_radio ?>.mp3" target="_blank">Escuchar</a></td>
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
new Ajax.Updater('listaauto', 'radio_autoridades.php?id_ma=<?= $x_id_radio ?>');
}

function autoAdd(){
new Ajax.Updater('listaauto', 'radio_autoridades.php?rsac=add&id_ma=<?= $x_id_radio ?>',{ onComplete:autoCompInit } );
}

function autoAdded(){
var params = Form.serialize('formauto');
new Ajax.Request('radio_autoridades.php?rsac=added', { parameters: params, onComplete:autoList, onFailure: function(){ alert('Error') }   });
}

function autoEdit(id,id_ma){
new Ajax.Updater('listaauto', 'radio_autoridades.php?id_ma=<?= $x_id_radio ?>', { parameters: 'id='+id } );
}

function autoEdited(){
var params = Form.serialize('formauto');
new Ajax.Request('radio_autoridades.php?rsac=edited', { parameters: params, onComplete:autoList, onFailure: function(){ alert('Error') }   });
}

function autoDelete(id){
new Ajax.Request('radio_autoridades.php?rsac=deleted', { parameters: 'id='+id , onComplete:autoList, onFailure: function(){ alert('Error') }   });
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
new Ajax.Updater('listains', 'radio_instituciones.php?id_ma=<?= $x_id_radio ?>');
}

function insAdd(){
new Ajax.Updater('listains', 'radio_instituciones.php?rsac=add&id_ma=<?= $x_id_radio ?>',{ onComplete:autoCompInit } );
}

function insAdded(){
var params = Form.serialize('formins');
new Ajax.Request('radio_instituciones.php?rsac=added', { parameters: params, onComplete:insList, onFailure: function(){ alert('Error') }   });
}

function insEdit(id,id_ma){
new Ajax.Updater('listains', 'radio_instituciones.php?id_ma=<?= $x_id_radio ?>', { parameters: 'id='+id } );
}

function insEdited(){
var params = Form.serialize('formins');
new Ajax.Request('radio_instituciones.php?rsac=edited', { parameters: params, onComplete:insList, onFailure: function(){ alert('Error') }   });
}

function insDelete(id){
new Ajax.Request('radio_instituciones.php?rsac=deleted', { parameters: 'id='+id , onComplete:insList, onFailure: function(){ alert('Error') }   });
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
new Ajax.Updater('listacli', 'radio_clientes.php?id_ma=<?= $x_id_radio ?>');
}

function cliAdd(){
new Ajax.Updater('listacli', 'radio_clientes.php?rsac=add&id_ma=<?= $x_id_radio ?>' );
}

function cliAdded(){
var params = Form.serialize('formcli');
new Ajax.Request('radio_clientes.php?rsac=added', { parameters: params, onComplete:cliList });
}

function cliEdit(id,id_ma){
new Ajax.Updater('listacli', 'radio_clientes.php?id_ma=<?= $x_id_radio ?>', { parameters: 'id='+id } );
}

function cliEdited(){
var params = Form.serialize('formcli');
new Ajax.Request('radio_clientes.php?rsac=edited', { parameters: params, onComplete:cliList });
}

function cliDelete(id){
new Ajax.Request('radio_clientes.php?rsac=deleted', { parameters: 'id='+id , onComplete:cliList });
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
	global $x_id_radio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio)) return false;
	$x_id_radio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio) : $x_id_radio;
	$sFilter = str_replace("@id_radio", AdjustSql($x_id_radio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_radio"] = $row["id_radio"];
		$GLOBALS["x_fecha"] = $row["fecha"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_programa"] = $row["programa"];
		$GLOBALS["x_periodista"] = $row["periodista"];
		$GLOBALS["x_tiempo_desde"] = $row["tiempo_desde"];
		$GLOBALS["x_tiempo_hasta"] = $row["tiempo_hasta"];
		$GLOBALS["x_tiempo_total"] = $row["tiempo_total"];
		$GLOBALS["x_resumen"] = $row["resumen"];
		$GLOBALS["x_id_radio_resumen"] = $row["id_radio_resumen"];
		$GLOBALS["x_costo"] = $row["costo"];
		$GLOBALS["x_tarifa"] = $row["tarifa"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
