<?php 
if (!isset($_SESSION)) {
  session_start();
}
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

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

$table = "anuncios_patrocinantes";
$id_table = "id_anuncio_patrocinante";

if ( isset($_REQUEST['id']) ) { $id = $_REQUEST['id']; } else { $id = ""; }
if ( isset($_REQUEST['id_ma']) ) { $id_ma = $_REQUEST['id_ma']; } else { $id_ma = ""; }
if ( isset($_REQUEST['rsac']) ) { $rsac = $_REQUEST["rsac"]; } else { $rsac = ""; }

switch ($rsac) {
	case "added":
		$institucion = $_REQUEST['institucion'];
		$rs = $conn->query("SELECT * FROM instituciones WHERE (institucion = '$institucion')");
		$row_rs = $rs->fetch_assoc();
		$id_institucion = $row_rs['id_institucion'];
		$rs->close();
	
		$sql = "INSERT INTO anuncios_patrocinantes (id_anuncio, id_institucion, nombre) VALUES ('$id_ma', '$id_institucion', '$institucion')";
		$conn->query($sql);
		echo "added";
		break;

	case "edited":
		$institucion = $_REQUEST['institucion'];
		$rs = $conn->query("SELECT * FROM instituciones WHERE (institucion = '$institucion')");
		$row_rs = $rs->fetch_assoc();
		$id_institucion = $row_rs['id_institucion'];
		$rs->close();
		
		$sql = "UPDATE anuncios_patrocinantes SET id_institucion='$id_institucion', nombre='$institucion' WHERE $id_table = $id";
		$conn->query($sql);
		echo "edited";
		break;

	case "deleted":
		$sql = "DELETE FROM $table WHERE $id_table = $id";
		$conn->query($sql);
		echo "deleted";
		break;


?>
<link href="panel.css" rel="stylesheet" type="text/css" />
<link href="raytrackings_admin.css" rel="stylesheet" type="text/css" />
<?php 

	default:
?>

<form name="formpatro" id="formpatro" action="anuncios_patrocinantes.php" method="post">
<table width="100%" class="ewTable">
<tr class="ewTableHeader">
  <td>Nombre (<a href="institucionesadd.php" target="_blank"><img src="../images/add.gif" width="16" height="16" class="icon" /> agregar Instituci&oacute;n</a>) </td>
  <td width="16" class="row-br">&nbsp;</td>
  <td width="16" class="row-br">&nbsp;</td>
</tr>

<?php if ($rsac == 'add') {?>
<tr class="ewTableAltRow">
  <td class="row-br"><input name="institucion" type="text" class="autoc" id="institucion" value="" style="width:100%">
		    <div class="autoc_bg" id="institucion_bg"><div class="autoc_cont" id="institucion_cont"></div></div></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="patroAdded();"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="patroList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } ?>

<?php $rs = $conn->query("SELECT nombre, id_anuncio_patrocinante AS id FROM anuncios_patrocinantes WHERE id_anuncio = $id_ma ORDER BY id DESC");
while ($row_rs = $rs->fetch_assoc()) {;

if ( $id == $row_rs['id'] ){ ?>
<tr class="ewTableAltRow">
  <td><input name="institucion" type="text" class="autoc" id="institucion" value="<?php echo $row_rs['nombre'] ?>" style="width:100%" >
		    <div class="autoc_bg" id="institucion_bg"><div class="autoc_cont" id="institucion_cont"></div></div></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="patroEdited(<?= $row_rs['id'] ?>);"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="patroList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } else {?>
<tr class="ewTableAltRow">
  <td><?php echo $row_rs['nombre'] ?></td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
  <a href="javascript:void(0);" onclick="patroEdit(<?= $row_rs['id'] ?>,<?= $id_ma ?>);"><img src="images/edit.gif" width="16" height="16" border="0"></a>
  <?php } ?>
  </td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
  <a href="javascript:if (confirm('Seguro de Borrar') == true) patroDelete(<?php echo $row_rs['id'] ?>)"><img src="images/delete.gif" width="16" height="16" border="0"></a>
  <?php } ?>
  </td>
</tr>
<?php }?>

<?php }; $rs->close();?>
</table>
<input type="hidden" name="id" value="<?= $id ?>">
<input type="hidden" name="id_ma" value="<?= $id_ma ?>">
</form>
<?php 
} // case
$conn->close();
?>
