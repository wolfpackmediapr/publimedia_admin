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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("clientes") : GetAnonymousPriv("clientes");	

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

$table = "usuarios";
$id_table = "id_usuario";

if ( isset($_REQUEST['id']) ) { $id = $_REQUEST['id']; } else { $id = ""; }
if ( isset($_REQUEST['id_ma']) ) { $id_ma = $_REQUEST['id_ma']; } else { $id_ma = ""; }
if ( isset($_REQUEST['rsac']) ) { $rsac = $_REQUEST["rsac"]; } else { $rsac = ""; }

switch ($rsac) {
	case "added":
		$insert = new insert;
		$insert->table("usuarios");
		$insert->addColumn("id_cliente", "int", "var", "id_ma"); 
		$insert->addColumn("id_usuario_nivel", "int"); 
		$insert->addColumn("usuario", "text"); 
		$insert->addColumn("clave", "text");
		$insert->addColumn("email", "text");
		$conn->query($insert->sql());
		echo "added".$conn->error;
		break;

	case "edited":
		$update = new update;
		$update->table($table);
		$update->field_id($id_table);
		$update->id($id);
		$update->addColumn("id_usuario_nivel", "int"); 
		$update->addColumn("usuario", "text");
		$update->addColumn("clave", "text");
		$update->addColumn("email", "text");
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

<form name="formuser" id="formuser" action="clientes_usuarios.php" method="post">
<table width="100%" class="ewTable">
<tr class="ewTableHeader">
  <td>Nombre de Usuario </td>
  <td>Nivel de acceso </td>
  <td class="row-br">Clave</td>
  <td class="row-br">Email</td>
  <td width="16" class="row-br">&nbsp;</td>
  <td width="16" class="row-br">&nbsp;</td>
</tr>

<?php if ($rsac == 'add') {?>
<tr class="ewTableAltRow">
  <td class="row-br"><input name="usuario" type="text" id="usuario" size="20" /></td>
  <td class="row-br"><?php select("id_usuario_nivel", "nivel", "", "SELECT * FROM usuarios_niveles ORDER BY nivel", "id_usuario_nivel")?></td>
  <td class="row-br"><input name="clave" type="text" id="clave" size="20" /></td>
  <td class="row-br"><input name="email" type="text" id="email" size="30" /></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="userAdded();"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="userList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } ?>

<?php $rs = $conn->query("SELECT usuarios.*, $id_table AS id, usuarios_niveles.id_usuario_nivel, usuarios_niveles.nivel FROM $table
LEFT OUTER JOIN usuarios_niveles ON (usuarios.id_usuario_nivel = usuarios_niveles.id_usuario_nivel)
WHERE id_cliente = $id_ma ORDER BY id DESC");
while ($row_rs = $rs->fetch_assoc()) {;

if ( $id == $row_rs['id'] ){ ?>
<tr class="ewTableAltRow">
  <td><input name="usuario" type="text" id="usuario" value="<?php echo $row_rs['usuario'] ?>" size="20"></td>
  <td><span class="row-br">
    <?php select("id_usuario_nivel", "nivel", $row_rs['id_usuario_nivel'], "SELECT * FROM usuarios_niveles ORDER BY nivel", "id_usuario_nivel")?>
  </span></td>
  <td><input name="clave" type="text" id="clave" value="<?php echo $row_rs['clave'] ?>" size="20" /></td>
  <td><input name="email" type="text" id="email" value="<?php echo $row_rs['email'] ?>" size="30"></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="userEdited(<?= $row_rs['id'] ?>);"><img src="images/save.gif" width="15" height="15" border="0"></a></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="userList()"><img src="images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } else {?>
<tr class="ewTableAltRow">
  <td><?php echo $row_rs['usuario'] ?></td>
  <td><?php echo $row_rs['nivel'] ?></td>
  <td><?php echo $row_rs['clave'] ?></td>
  <td><?php echo $row_rs['email'] ?></td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowEdit) == ewAllowEdit) { ?>
  <a href="javascript:void(0);" onclick="userEdit(<?= $row_rs['id'] ?>,<?= $id_ma ?>);"><img src="images/edit.gif" width="16" height="16" border="0"></a>
  <?php } ?>
  </td>
  <td class="row-br">
  <?php if (($ewCurSec & ewAllowDelete) == ewAllowDelete) { ?>
  <a href="javascript:if (confirm('Seguro de Borrar') == true) userDelete(<?php echo $row_rs['id'] ?>)"><img src="images/delete.gif" width="16" height="16" border="0"></a>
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
