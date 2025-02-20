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
if (($ewCurSec & ewAllowView) != ewAllowView) {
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

// Get key
$x_id_radio_anuncio = @$_GET["id_radio_anuncio"];
if (($x_id_radio_anuncio == "") || (is_null($x_id_radio_anuncio))) {
	ob_end_clean();
	header("Location: radio_anuncioslist.php");
	exit();
}
if (!is_numeric($x_id_radio_anuncio)) {
	ob_end_clean();
	header("Location: radio_anuncioslist.php");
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
			header("Location: radio_anuncioslist.php");
			exit();
		}
}
?>
<?php include ("header.php") ?>
<script type="text/javascript" src="lib/prototype.js"></script>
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
    <td><button type="button" onclick="javascript:window.location='radio_anuncioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?><td><button type="button" onclick="javascript:window.location='radio_anunciosadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button></td><?php } ?>
    <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
    <td><button type="button" onclick="javascript:window.location='<?php if ($x_id_radio_anuncio != "") {echo "radio_anunciosedit.php?id_radio_anuncio=" . urlencode($x_id_radio_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/edit.gif" class="icon" /> Editar</button></td>
<?php } ?>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_radio_anuncio != "") {echo "radio_anunciosdelete.php?id_radio_anuncio=" . urlencode($x_id_radio_anuncio); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
<?php } ?>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Anuncios de Radio</td>
	</tr>
</table>
<form>
  <table class="ewTable">
    <tr>
      <td width="20%" class="ewTableHeader"><span>Agencia</span></td>
      <td class="ewTableAltRow"><span>
        <?php
if ((!is_null($x_id_agencia)) && ($x_id_agencia != "")) {
	$sSqlWrk = "SELECT `agencia` FROM `agencias`";
	$sTmp = $x_id_agencia;
	$sTmp = addslashes($sTmp);
	$sSqlWrk .= " WHERE `id_agencia` = " . $sTmp . "";
	$sSqlWrk .= " ORDER BY `agencia` ";
	$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
	if ($rswrk && $rowwrk = phpmkr_fetch_array($rswrk)) {
		$sTmp = $rowwrk["agencia"];
	}
	@phpmkr_free_result($rswrk);
} else {
	$sTmp = "";
}
$ox_id_agencia = $x_id_agencia; // Backup original value
$x_id_agencia = $sTmp;
?>
        <?php echo $x_id_agencia; ?>
        <?php $x_id_agencia = $ox_id_agencia; // Restore original value ?>
      </span></td>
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
    </tr>
    <tr>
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
      <td class="ewTableHeader"><span>Producto</span></td>
      <td class="ewTableAltRow"><span> <?php echo $x_producto; ?> </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Marca</span></td>
      <td class="ewTableAltRow"><span> <?php echo $x_marca; ?> </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Titulo</span></td>
      <td class="ewTableAltRow"><span> <?php echo $x_titulo; ?> </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Version</span></td>
      <td class="ewTableAltRow"><span> <?php echo $x_version; ?> </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Tiempo</span></td>
      <td class="ewTableAltRow"><span>
        <?php
switch ($x_tiempo) {
	case "15":
		$sTmp = "15";
		break;
	case "30":
		$sTmp = "30";
		break;
	case "45":
		$sTmp = "45";
		break;
	case "60":
		$sTmp = "60";
		break;
	default:
		$sTmp = "";
}
$ox_tiempo = $x_tiempo; // Backup original value
$x_tiempo = $sTmp;
?>
        <?php echo $x_tiempo; ?>
        <?php $x_tiempo = $ox_tiempo; // Restore original value ?>
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader">Anuncio</td>
      <td class="ewTableAltRow"><a href="../uploads/radio_anuncios/<?php echo $x_id_radio_anuncio; ?>.mp3" target="_blank">Escuchar</a></td>
    </tr>
  </table>
</form>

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
new Ajax.Updater('listacli', 'radio_anuncios_clientes.php?id_ma=<?= $x_id_radio_anuncio ?>');
}

function cliAdd(){
new Ajax.Updater('listacli', 'radio_anuncios_clientes.php?rsac=add&id_ma=<?= $x_id_radio_anuncio ?>' );
}

function cliAdded(){
var params = Form.serialize('formcli');
new Ajax.Request('radio_anuncios_clientes.php?rsac=added', { parameters: params, onComplete:cliList });
}

function cliEdit(id,id_ma){
new Ajax.Updater('listacli', 'radio_anuncios_clientes.php?id_ma=<?= $x_id_radio_anuncio ?>', { parameters: 'id='+id } );
}

function cliEdited(){
var params = Form.serialize('formcli');
new Ajax.Request('radio_anuncios_clientes.php?rsac=edited', { parameters: params, onComplete:cliList });
}

function cliDelete(id){
new Ajax.Request('radio_anuncios_clientes.php?rsac=deleted', { parameters: 'id='+id , onComplete:cliList });
}

cliList();

</script>

<table width="100%" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="ewTableTitle">Pautas<strong></strong></td>
  </tr>
</table>
<table width="100%" class="ewTable">
  <tr class="ewTableAltRow">
    <td class="ewTableHeader">Medio</td>
    <td class="ewTableHeader">Fecha</td>
    <td class="ewTableHeader">Hora</td>
    <td class="ewTableHeader">Programa</td>
    <td class="ewTableHeader">Pausa</td>
    <td class="ewTableHeader">Costo</td>
    <td class="ewTableHeader">Observaciones</td>
  </tr>
  <?php $sql = "SELECT radio_anuncios_pautas.*, medios.nombre
	FROM radio_anuncios_pautas
	INNER JOIN medios ON (radio_anuncios_pautas.id_medio = medios.id_medio)
	WHERE (radio_anuncios_pautas.id_radio_anuncio = $x_id_radio_anuncio)";
//echo $sql;
$rs = $conn->query($sql);
while ($row_rs = $rs->fetch_assoc()) {;
?>
  <tr class="ewTableAltRow">
    <td><?php echo $row_rs['nombre'] ?></td>
    <td><?php echo fecha($row_rs['fecha']) ?></td>
    <td><?php echo $row_rs['hora'] ?></td>
    <td><?php echo $row_rs['programa'] ?></td>
    <td><?php echo $row_rs['pausa'] ?></td>
    <td><?php echo $row_rs['costo'] ?></td>
    <td><?php echo $row_rs['observaciones'] ?></td>
  </tr>
  <?php }; $rs->close();?>
</table>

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
