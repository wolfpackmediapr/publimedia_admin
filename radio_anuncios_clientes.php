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

$table = "radio_anuncios_clientes";
$id_table = "id_radio_anuncio_cliente";

if ( isset($_REQUEST['id']) ) { $id = $_REQUEST['id']; } else { $id = ""; }
if ( isset($_REQUEST['id_ma']) ) { $id_ma = $_REQUEST['id_ma']; } else { $id_ma = ""; }
if ( isset($_REQUEST['rsac']) ) { $rsac = $_REQUEST["rsac"]; } else { $rsac = ""; }

switch ($rsac) {
	case "added":
		$sql = "INSERT INTO $table (id_radio_anuncio, id_cliente) VALUES ('$id_ma', ".$_REQUEST['id_cliente'].")";
		$conn->query($sql);
		echo "added";
		break;

	case "edited":
		$sql = "UPDATE $table SET id_cliente=".$_REQUEST['id_cliente']." WHERE $id_table = $id";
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

<form name="formcli" id="formcli" action="" method="post">
<table width="100%" class="ewTable">
<tr class="ewTableHeader">
  <td>Cliente</td>
  <td width="16" class="row-br">&nbsp;</td>
  <td width="16" class="row-br">&nbsp;</td>
</tr>

<?php if ($rsac == 'add') {?>
<tr class="ewTableAltRow">
  <td class="row-br"><?php select("id_cliente", "nombre", "", "SELECT id_cliente, CONCAT(organizacion,' ',nombre) AS nombre FROM clientes ORDER BY nombre", "id_cliente")?></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="cliAdded();"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="cliList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } ?>

<?php $rs = $conn->query("SELECT CONCAT(organizacion,' ',nombre) AS nombre, $id_table AS id, radio_anuncios_clientes.id_cliente FROM $table
 INNER JOIN clientes ON (clientes.id_cliente = radio_anuncios_clientes.id_cliente)
 WHERE id_radio_anuncio = $id_ma ORDER BY id DESC");
 echo $conn->error;
while ($row_rs = $rs->fetch_assoc()) {;

if ( $id == $row_rs['id'] ){ ?>
<tr class="ewTableAltRow">
  <td><span class="row-br">
    <?php select("id_cliente", "nombre", $row_rs['id_cliente'], "SELECT id_cliente, CONCAT(organizacion,' ',nombre) AS nombre FROM clientes ORDER BY nombre", "id_cliente")?>
  </span></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="cliEdited(<?= $row_rs['id'] ?>);"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="cliList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } else {?>
<tr class="ewTableAltRow">
  <td><?php echo $row_rs['nombre'] ?></td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
  <a href="javascript:void(0);" onclick="cliEdit(<?= $row_rs['id'] ?>,<?= $id_ma ?>);"><img src="images/edit.gif" width="16" height="16" border="0"></a>
  <?php } ?>
  </td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
  <a href="javascript:if (confirm('Seguro de Borrar') == true) cliDelete(<?php echo $row_rs['id'] ?>)"><img src="images/delete.gif" width="16" height="16" border="0"></a>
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
