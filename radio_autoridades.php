<?php 
if (!isset($_SESSION)) {
  session_start();
}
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

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

$table = "radio_autoridades";
$id_table = "id_radio_autoridad";

if ( isset($_REQUEST['id']) ) { $id = $_REQUEST['id']; } else { $id = ""; }
if ( isset($_REQUEST['id_ma']) ) { $id_ma = $_REQUEST['id_ma']; } else { $id_ma = ""; }
if ( isset($_REQUEST['rsac']) ) { $rsac = $_REQUEST["rsac"]; } else { $rsac = ""; }

switch ($rsac) {
	case "added":
		list($nombre, $cargo) = split('[,]', $_REQUEST['persona']);
		$sql = "INSERT INTO $table (id_radio, nombre, cargo) VALUES ('$_REQUEST[id_ma]', '$nombre', '$cargo')";
		$conn->query($sql);
		echo "added".$conn->error;
		break;

	case "edited":
		$update = new update;
		$update->table($table);
		$update->field_id($id_table);
		$update->id($id);
		$update->addColumn("nombre", "text");
		$update->addColumn("cargo", "text");
		$conn->query($update->sql());
		echo "edited".$conn->error;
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

<form name="formauto" id="formauto" action="radio_autoridades.php" method="post">
<table width="100%" class="ewTable">
<tr class="ewTableHeader">
  <td>Nombre</td>
  <td class="row-br">Cargo</td>
  <td width="16" class="row-br">&nbsp;</td>
  <td width="16" class="row-br">&nbsp;</td>
</tr>

<?php if ($rsac == 'add') {?>
<tr class="ewTableAltRow">
  <td colspan="2" class="row-br"><input name="persona" type="text" id="persona" class="autoc" style="width:100%;" maxlength="50">
	  <div class="autoc_bg" id="persona_bg"><div class="autoc_cont" id="persona_cont"></div></div></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="autoAdded();"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="autoList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } ?>

<?php $rs = $conn->query("SELECT nombre, cargo, $id_table AS id FROM $table WHERE id_radio = $id_ma ORDER BY id DESC");
while ($row_rs = $rs->fetch_assoc()) {;

if ( $id == $row_rs['id'] ){ ?>
<tr class="ewTableAltRow">
  <td><input name="nombre" type="text" id="nombre" style="width:100%" value="<?php echo $row_rs['nombre'] ?>"></td>
  <td><input name="cargo" type="text" id="cargo" style="width:100%" value="<?php echo $row_rs['cargo'] ?>"></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="autoEdited(<?= $row_rs['id'] ?>);"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="autoList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } else {?>
<tr class="ewTableAltRow">
  <td><?php echo $row_rs['nombre'] ?></td>
  <td><?php echo $row_rs['cargo'] ?></td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
  <a href="javascript:void(0);" onclick="autoEdit(<?= $row_rs['id'] ?>,<?= $id_ma ?>);"><img src="images/edit.gif" width="16" height="16" border="0"></a>
  <?php } ?>  
  </td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
  <a href="javascript:if (confirm('Seguro de Borrar') == true) autoDelete(<?php echo $row_rs['id'] ?>)"><img src="images/delete.gif" width="16" height="16" border="0"></a>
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
