<?
if (!isset($_SESSION)) {
  session_start();
}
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

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

$table = "shoppers_pub";
$id_table = "id_shopper_pub";

if ( isset($_REQUEST['id']) ) { $id = $_REQUEST['id']; } else { $id = ""; }
if ( isset($_REQUEST['id_ma']) ) { $id_ma = $_REQUEST['id_ma']; } else { $id_ma = ""; }
if ( isset($_REQUEST['rsac']) ) { $rsac = $_REQUEST["rsac"]; } else { $rsac = ""; }

switch ($rsac) {
	case "added":
		$insert = new insert;
		$insert->table($table);
		$insert->addColumn("id_shopper", "int", "var", "id_ma");
		$insert->addColumn("fecha", "date");
		$insert->addColumn("medios", "text");
		$conn->query($insert->sql());
		$id = $conn->insert_id;
		echo "added";
		break;

	case "edited":
		$update = new update;
		$update->table($table);
		$update->field_id($id_table);
		$update->id($id);
		$update->addColumn("fecha", "date");
		$update->addColumn("medios", "text");
		$conn->query($update->sql());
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
<form name="formpub" id="formpub" action="shoppers_pub.php" method="post">
<table width="100%" class="ewTable">
<tr class="ewTableHeader">
  <td>Fecha</td>
  <td class="row-br">Medios</td>
  <td width="16" class="row-br">&nbsp;</td>
  <td width="16" class="row-br">&nbsp;</td>
</tr>

<?php if ($rsac == 'add') {?>
<tr class="ewTableAltRow">
  <td class="row-br"><input name="fecha" type="text" id="fecha" size="8" maxlength="10" /></td>
  <td class="row-br"><input name="medios" type="text" id="medios" /></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="pubAdded();"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="pubList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } ?>

<?php $rs = $conn->query("SELECT fecha, medios, $id_table AS id FROM $table WHERE id_shopper = $id_ma ORDER BY id DESC");
while ($row_rs = $rs->fetch_assoc()) {;

if ( $id == $row_rs['id'] ){ ?>
<tr class="ewTableAltRow">
  <td><input name="fecha" type="text" id="fecha" value="<?php echo fecha($row_rs['fecha']) ?>" size="8" maxlength="10" /></td>
  <td><input name="medios" type="text" id="medios" value="<?php echo $row_rs['medios'] ?>"></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="pubEdited(<?= $row_rs['id'] ?>);"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="pubList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } else {?>
<tr class="ewTableAltRow">
  <td><?php echo fecha($row_rs['fecha']) ?></td>
  <td><?php echo $row_rs['medios'] ?></td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
  <a href="javascript:void(0);" onclick="pubEdit(<?= $row_rs['id'] ?>,<?= $id_ma ?>);"><img src="images/edit.gif" width="16" height="16" border="0"></a>
  <?php } ?>
  </td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
  <a href="javascript:if (confirm('Seguro de Borrar') == true) pubDelete(<?php echo $row_rs['id'] ?>)"><img src="images/delete.gif" width="16" height="16" border="0"></a>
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
