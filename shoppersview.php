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
<?php include ("shoppersinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("shoppers") : GetAnonymousPriv("shoppers");	
if (($ewCurSec & ewAllowView) != ewAllowView) {
	ob_end_clean();
	header("Location: shopperslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_shopper = NULL;
$ox_id_shopper = NULL;
$z_id_shopper = NULL;
$ar_x_id_shopper = NULL;
$ari_x_id_shopper = NULL;
$x_id_shopperList = NULL;
$x_id_shopperChk = NULL;
$cbo_x_id_shopper_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_nom_carpeta = NULL;
$ox_nom_carpeta = NULL;
$z_nom_carpeta = NULL;
$ar_x_nom_carpeta = NULL;
$ari_x_nom_carpeta = NULL;
$x_nom_carpetaList = NULL;
$x_nom_carpetaChk = NULL;
$cbo_x_nom_carpeta_js = NULL;
?>
<?php

// Get key
$x_id_shopper = @$_GET["id_shopper"];
if (($x_id_shopper == "") || (is_null($x_id_shopper))) {
	ob_end_clean();
	header("Location: shopperslist.php");
	exit();
}
if (!is_numeric($x_id_shopper)) {
	ob_end_clean();
	header("Location: shopperslist.php");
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
			header("Location: shopperslist.php");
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
    <td><button type="button" onclick="javascript:window.location='shopperslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
<?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
<td><button type="button" onclick="javascript:window.location='<?php if ($x_id_shopper != "") {echo "shoppersdelete.php?id_shopper=" . urlencode($x_id_shopper); } else { echo "javascript:alert('¡Registro Inválido! La Clave está Vacía');";} ?>';"><img src="images/delete.gif" class="icon" /> Borrar</button></td>
<?php } ?>
  </tr>
</table>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Shoppers</td>
	</tr>
</table>
<form>
<table class="ewTable">
	<tr>
		<td width="20%" class="ewTableHeader"><span>Nombre</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_nombre; ?>
</span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span>Nombre Carpeta</span></td>
		<td class="ewTableAltRow"><span>
<?php echo $x_nom_carpeta; ?>
</span></td>
	</tr>
</table>
</form>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
  <tr>
    <td> Publicaciones </td>
    <td align="right">
	<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
	<button type="button" onclick="pubAdd();"><img src="images/add.gif" class="icon" /> Agregar</button>
	<?php }?>
	</td>
  </tr>
</table>
<div id="listapub"></div>
<script language="JavaScript" type="text/javascript">

function pubList(){
new Ajax.Updater('listapub', 'shoppers_pub.php?id_ma=<?= $x_id_shopper ?>');
}

function pubAdd(){
new Ajax.Updater('listapub', 'shoppers_pub.php?rsac=add&id_ma=<?= $x_id_shopper ?>');
}

function pubAdded(){
var params = Form.serialize('formpub');
new Ajax.Request('shoppers_pub.php?rsac=added', { parameters: params, onComplete:pubList, onFailure: function(){ alert('Error') }   });
}

function pubEdit(id,id_ma){
new Ajax.Updater('listapub', 'shoppers_pub.php?id_ma=<?= $x_id_shopper ?>', { parameters: 'id='+id } );
}

function pubEdited(){
var params = Form.serialize('formpub');
new Ajax.Request('shoppers_pub.php?rsac=edited', { parameters: params, onComplete:pubList, onFailure: function(){ alert('Error') }   });
}

function pubDelete(id){
new Ajax.Request('shoppers_pub.php?rsac=deleted', { parameters: 'id='+id , onComplete:pubList, onFailure: function(){ alert('Error') }   });
}

pubList();

</script>
<p>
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
	global $x_id_shopper;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_shopper)) return false;
	$x_id_shopper =  (get_magic_quotes_gpc()) ? stripslashes($x_id_shopper) : $x_id_shopper;
	$sFilter = str_replace("@id_shopper", AdjustSql($x_id_shopper), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_shopper"] = $row["id_shopper"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_nom_carpeta"] = $row["nom_carpeta"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
