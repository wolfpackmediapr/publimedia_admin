<?
if (!isset($_SESSION)) {
  session_start();
}
?>
<?php include ("ewconfig.php") ?>
<?php include ("db.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio_anuncios_pautas") : GetAnonymousPriv("radio_anuncios_pautas");	
if (($ewCurSec & ewAllowView) != ewAllowView) {
	header("Location: index.php");
	exit();
}

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

$table = "tv_anuncios_pautas";
$id_table = "id_tv_anuncio_pauta";

if ( isset($_REQUEST['id']) ) { $id = $_REQUEST['id']; } else { $id = ""; }
if ( isset($_REQUEST['rsac']) ) { $rsac = $_REQUEST["rsac"]; } else { $rsac = ""; }

switch ($rsac) {
	case "added":
	
	// buscamos id_tv_anuncio y tiempo
	$rs = $conn->query("SELECT id_tv_anuncio, tiempo FROM tv_anuncios WHERE CONCAT(producto,' - ',version) = '$_REQUEST[anuncio]'");
	$row_rs = $rs->fetch_assoc();
	$id_tv_anuncio = $row_rs['id_tv_anuncio'];
	$tiempo = $row_rs['tiempo'];
	$rs->close();
	
	// calculamos tarifa
	$costo = tv_tarifa($_REQUEST['id_medio'], fecha_sql($_REQUEST['fecha']), $_REQUEST['hora'], $tiempo);
	
		$insert = new insert;
		$insert->table($table);
		$insert->addColumn("id_tv_anuncio", "int", "var");
		$insert->addColumn("id_medio", "int");
		$insert->addColumn("fecha", "date");
		$insert->addColumn("hora", "text");
		$insert->addColumn("programa", "text");
		$insert->addColumn("pausa", "text");
		$insert->addColumn("costo", "double", "var");
		$insert->addColumn("observaciones", "text");
		$conn->query($insert->sql());
		$id = $conn->insert_id;
		echo $conn->error;
		break;

	case "edited":
		$update = new update;
		$update->table($table);
		$update->field_id($id_table);
		$update->id($id);
		$update->addColumn("id_tv_anuncio", "int", "var");
		$update->addColumn("id_medio", "int");
		$update->addColumn("fecha", "date");
		$update->addColumn("hora", "text");
		$update->addColumn("programa", "text");
		$update->addColumn("pausa", "text");
		$update->addColumn("costo", "double", "var");
		$update->addColumn("observaciones", "text");
		$conn->query($update->sql());
		echo "edited";
		break;

	case "deleted":
		$sql = "DELETE FROM $table WHERE $id_table = $id";
		$conn->query($sql);
		$rsac = "add";
		break;

	case "clear":
		$_SESSION['tv_anuncios'] = 0;
		break;
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>raytrackings</title>
<link href="panel.css" rel="stylesheet" type="text/css" />
<link href="raytrackings_admin.css" rel="stylesheet" type="text/css" />
<script src="lib/yui/yahoo.js"></script>
<script src="lib/yui/dom.js"></script>
<script src="lib/yui/event.js"></script>
<script src="lib/yui/connection.js"></script>
<script src="lib/yui/animation.js"></script>
<script src="lib/yui/autocomplete.js"></script>
<script language="JavaScript" type="text/javascript" src="lib/common.js"></script>

<script language="JavaScript" type="text/javascript" src="lib/calendar/calendar.js"></script>
<script type="text/javascript" src="lib/calendar/lang/calendar-es.js"></script>
<script type="text/javascript" src="lib/calendar/calendar-setup.js"></script>
<link href="lib/calendar/calendar-win2k-1.css" rel="stylesheet" type="text/css">

<script type="text/javascript" src="../lib/spry/SpryValidationTextField.js"></script>
<link href="lib/spry/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
</head>
<body>


<?php 
if ( isset($_POST['id_medio']) ){
	$_SESSION['tv_fecha'] = $_REQUEST['fecha'];
	$_SESSION['tv_id_medio'] = $_REQUEST['id_medio'];
	$rs = $conn->query("SELECT nombre FROM medios WHERE id_medio = $_REQUEST[id_medio]");
	$row_rs = $rs->fetch_assoc();
	$_SESSION['tv_medio'] = $row_rs['nombre'];
	$rs->close();
	$_SESSION['tv_programa'] = $_REQUEST['programa'];
	$_SESSION['tv_anuncios'] = 1;
}
?>

<?php if ( @$_SESSION['tv_anuncios'] == 1 ){?>


<script>
    function autoCompInit() {
        anuncioData = new YAHOO.widget.DS_XHR("data_tv_anuncios.php", ["\n", "\t"]);
        anuncioData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        anuncioData.maxCacheEntries = 0;
        anuncioData.queryMatchSubset = true;
        anuncioAuto = new YAHOO.widget.AutoComplete('anuncio','anuncio_cont',anuncioData);
		anuncioAuto.forceSelection = true;
		anuncioAuto.maxResultsDisplayed = 50;
		anuncioAuto.useIFrame = true; 
        anuncioAuto.queryDelay = 0;

    }


    YAHOO.util.Event.addListener(this,'load',autoCompInit);
</script>
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="ewTableTitle">
  <tr>
    <td>TV Noticias Pautas</td>
    <td align="right"><button type="button" onclick="javascript:window.location='tv_anunciospautas.php?rsac=clear';" name="btnAction" id="btnAction" value="Agregar" > Cambiar Valores Predeterminados</button></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td width="20%" class="ewTableHeader">Fecha</td>
    <td class="ewTableAltRow"><?= $_SESSION['tv_fecha'] ?></td>
  </tr>
  <tr>
    <td class="ewTableHeader">Medio</td>
    <td class="ewTableAltRow"><?= $_SESSION['tv_medio'] ?></td>
  </tr>
  <tr>
    <td class="ewTableHeader">Programa</td>
    <td class="ewTableAltRow"><?= $_SESSION['tv_programa'] ?></td>
  </tr>
</table>
<?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
<form name="formpauta" action="tv_anunciospautas.php?rsac=added" method="post">
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="ewTableTitle">
  <tr>
    <td>Nueva Pauta</td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td width="20%" class="ewTableHeader">Anuncio<br /> 
      (producto - version)</td>
    <td class="ewTableAltRow"><input name="anuncio" type="text" class="autoc" id="anuncio" style="width:100%" maxlength="50">
    <div class="autoc_bg"><div class="autoc_cont" id="anuncio_cont" style="overflow:scroll; height:100;"></div></div></td>
  </tr>
  <tr>
    <td class="ewTableHeader">Hora</td>
    <td class="ewTableAltRow">
    <span id="hora">
    <input name="hora" type="text" id="hora" size="8" /> (formato HH:MM:SS 24Horas)
    <span class="textfieldRequiredMsg">Debe colocar hora.</span>
	<span class="textfieldInvalidFormatMsg">El formato no es valido.</span>
	</span>
    </td>
  </tr>
  <tr>
    <td class="ewTableHeader">Pausa</td>
    <td class="ewTableAltRow"><select name="pausa" id="pausa">
      <option selected="selected">--</option>
      <option value="1">1</option>
      <option value="2">2</option>
      <option value="3">3</option>
      <option value="4">4</option>
      <option value="5">5</option>
      <option value="6">6</option>
      <option value="7">7</option>
      <option value="8">8</option>
      <option value="9">9</option>
      <option value="10">10</option>
      <option value="11">11</option>
      <option value="12">12</option>
      <option value="13">13</option>
      <option value="14">14</option>
      <option value="15">15</option>
      <option value="16">16</option>
      <option value="17">17</option>
      <option value="18">18</option>
      <option value="19">19</option>
      <option value="20">20</option>
    </select>
    </td>
  </tr>
  <tr>
    <td class="ewTableHeader">Observaciones</td>
    <td class="ewTableAltRow"><textarea name="observaciones" cols="60" rows="4" id="observaciones"></textarea></td>
  </tr>
</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="Agregar" ><img src="images/save.gif" width="15" height="15" border="0" class="icon" /> Guardar</button></td>
      </tr>
    </table></td>
  </tr>
</table>
<input name="fecha" type="hidden" value="<?= $_SESSION['tv_fecha'] ?>" />
<input name="id_medio" type="hidden" value="<?= $_SESSION['tv_id_medio'] ?>" />
<input name="programa" type="hidden" value="<?= $_SESSION['tv_programa'] ?>" />
</form>
<script type="text/javascript">
<!--
var hora = new Spry.Widget.ValidationTextField("hora", "time", {format:"HH:mm:ss",validateOn:["change", "blur"],useCharacterMasking:true});
//-->
</script>
<?php } ?>
<table width="100%" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="ewTableTitle">Pautas Fecha: <strong>
      <?= $_SESSION['tv_fecha'] ?>
    </strong> Medio: <strong>
    <?= $_SESSION['tv_medio'] ?>
    </strong> Programa: <strong>
    <?= $_SESSION['tv_programa'] ?>
    </strong></td>
  </tr>
</table>
<table width="100%" class="ewTable">
<tr class="ewTableAltRow">
  <td class="ewTableHeader">Producto</td>
  <td class="ewTableHeader">Anuncio</td>
  <td class="ewTableHeader">Hora</td>
  <td class="ewTableHeader">Pausa</td>
  <td class="ewTableHeader">Valor</td>
  <td class="ewTableHeader">Observaciones</td>
  <td width="16" class="ewTableHeader">&nbsp;</td>
  <td width="16" class="ewTableHeader">&nbsp;</td>
</tr>
<?php $sql = "SELECT tv_anuncios_pautas.*, id_tv_anuncio_pauta AS id, tv_anuncios.version, tv_anuncios.producto
  FROM tv_anuncios_pautas
  LEFT OUTER JOIN tv_anuncios ON (tv_anuncios_pautas.id_tv_anuncio = tv_anuncios.id_tv_anuncio)
  WHERE (tv_anuncios_pautas.fecha = '".fecha_sql($_SESSION['tv_fecha'])."')
  AND (tv_anuncios_pautas.id_medio = ".$_SESSION['tv_id_medio'].")
  AND (tv_anuncios_pautas.programa = '".$_SESSION['tv_programa']."')";
//echo $sql;
$rs = $conn->query($sql);
while ($row_rs = $rs->fetch_assoc()) {;

if ( 0 == $row_rs['id'] ){ ?>

<tr class="ewTableAltRow">
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td width="16" class="row-br"><a href="javascript:void(0);" onclick="autoEdited(<?= $row_rs['id'] ?>);"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td width="16" class="row-br"><a href="javascript:void(0);" onclick="autoList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } else {?>
<tr class="ewTableAltRow">
  <td><?php echo $row_rs['producto'] ?></td>
  <td><?php echo $row_rs['version'] ?></td>
  <td><?php echo $row_rs['hora'] ?></td>
  <td><?php echo $row_rs['pausa'] ?></td>
  <td><?php echo $row_rs['costo'] ?></td>
  <td><?php echo $row_rs['observaciones'] ?></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="autoEdit(<?= $row_rs['id'] ?>,<?= $id_ma ?>);"></a></td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
  <a href="javascript:;" onClick="confirmar('Seguro de borrar','tv_anunciospautas.php?rsac=deleted&id=<?php echo $row_rs['id'] ?>'); return self.rValue"><img src="images/delete.gif" width="16" height="16" border="0"></a>
  <?php } ?>  </td>
</tr>
<?php }?>

<?php }; $rs->close();?>
</table>
<input type="hidden" name="id" value="<?= $id ?>">


<?php } else {?>


<script>
    function autoCompInit() {
        proData = new YAHOO.widget.DS_XHR("data_tvp.php", ["\n", "\t"]);
        proData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        proData.maxCacheEntries = 0;
        proData.queryMatchSubset = true;
        proAuto = new YAHOO.widget.AutoComplete('programa','programa_cont',proData);
		proAuto.forceSelection = true;
        proAuto.queryDelay = 0;

    }


    YAHOO.util.Event.addListener(this,'load',autoCompInit);
</script>
<form name="form1" action="tv_anunciospautas.php?rsac=add" method="post">
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="ewTableTitle">
  <tr>
    <td>Anuncio de TV (Valores Predetermionados)</td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td width="10%" class="ewTableHeader">Fecha</td>
    <td class="ewTableAltRow"><input name="fecha" id="fecha" value="<?= date("m/d/Y") ?>" type="text" size="8" maxlength="10" />
	<input type="image" id="b_fecha" src="lib/calendar/cal.gif" />
<script type="text/javascript">
<!--
Calendar.setup( {inputField:"fecha",ifFormat:"%m/%d/%Y",button:"b_fecha",firstDay:1,weekNumbers:false,showOthers:true} );
//-->
</script>
	</td>
  </tr>
  <tr>
    <td class="ewTableHeader">Medio</td>
    <td class="ewTableAltRow"><?php select("id_medio", "nombre", "", "SELECT * FROM medios WHERE (medio = 3) ORDER BY nombre", "id_medio")?></td>
  </tr>
  <tr>
    <td class="ewTableHeader">Programa</td>
    <td class="ewTableAltRow"><input name="programa" type="text" class="autoc" id="programa" size="60" maxlength="50">
	  <div class="autoc_bg"><div class="autoc_cont" id="programa_cont"></div></div></td>
  </tr>
</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="Agregar" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        </tr>
    </table></td>
  </tr>
</table>
</form>
<?php } //if ?>
</body>
</html>
<?php $conn->close(); ?>