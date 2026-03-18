<?
if (!isset($_SESSION)) {
  session_start();
}
require_once "lib/common.php";
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
?>
<?php include ("ewconfig.php") ?>
<?php include ("noticiasinfo.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("noticias") : GetAnonymousPriv("noticias");	
if (($ewCurSec & ewAllowList) != ewAllowList) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}

if ( @$_REQUEST['fecha'] != ''){
	$_SESSION['fecha_resumen'] = $_REQUEST['fecha'];
}

$resumen = (empty($_REQUEST['resumen'])) ? '' : $_REQUEST['resumen'];
$fecha = !isset($_SESSION['fecha_resumen']) ? date("m-d-Y") : $_SESSION['fecha_resumen'];

$table = "noticias";
$id_table = "id_noticia";

?>
<html>
<head>
<title></title>
<link href="panel.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/javascript" src="lib/prototype.js"></script>
<script type="text/javascript" src="lib/common.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="raytrackings_admin.css" rel="stylesheet" type="text/css">
</head>

<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<form name="form1" method="post" action="">
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="ewTableTitle">
  <tr>
    <td><font color="#FFFFFF">Buscar Noticia Relacionada</font></td>
    <td><table border="0" align="right" cellpadding="2" cellspacing="1">
      <tr>
        <td>Resumen:</td>
        <td><input name="resumen" type="text" class="form-txt" id="resumen" size="50" maxlength="100" /></td>
        <td>Fecha:</td>
        <td><input name="fecha" type="text" class="form-txt" id="fecha" size="8" maxlength="100" value="<?= $fecha ?>" /></td>
        <td nowrap="nowrap"><button type="submit" name="btnAction" id="btnAction" value="Buscar" ><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar</button></td>
      </tr>
    </table></td>
  </tr>
</table>
<table border="0" cellpadding="3" cellspacing="0" class="ewBasicSearch">
  <tr>
    <td><button type="button" onclick="javascript:window.location='noticiaslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
    <td align="right"><?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
        <button type="button" onclick="javascript:window.location='noticiasadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
      <?php } ?></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="30">Resultados </td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="ewTableHeader">
  <tr>
    <td width="110">Buscando por :</td>
    <td><strong><?php echo $resumen ?></strong></td>
    <td width="60">Fecha:</td>
    <td><strong><?php echo $fecha ?></strong></td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="tb-br-in">
<?php $rs = $conn->query("SELECT $id_table, resumen FROM $table
 WHERE (resumen LIKE '%$resumen%') AND (fecha = '".fecha_sql($fecha)."')
 GROUP BY ${table}.resumen ");
while ($row_rs = $rs->fetch_assoc()) {;?>
  <tr onMouseOver="over($(this),'tb-bg-in-hover');" onMouseOut="out($(this),'tb-bg-in-hover');" onClick="javascript:post_value<?= $row_rs[$id_table] ?>('<?= $row_rs[$id_table] ?>')">
    <td style="border-bottom:#000000 solid 1px;">
	<?php echo $row_rs['resumen'] ?> (<a href="noticiascopy.php?id_noticia=<?= $row_rs['id_noticia'] ?>"><img src="images/copy.gif" width="16" height="16" class="icon"> Copiar</a>)</td>
    <td nowrap style="border-bottom:#000000 solid 1px;">
<?php $rsd = $conn->query("SELECT DISTINCT *, medios.nombre AS medio, $table.$id_table FROM $table
  INNER JOIN medios ON (${table}.id_medio = medios.id_medio)
  WHERE ($table.resumen = '".addslashes($row_rs['resumen'])."')
  AND (fecha = '".fecha_sql($fecha)."')
  ");
while ($row_rsd = $rsd->fetch_assoc()) {;?>
      <?php echo $row_rsd['medio'] ?>
	  <?php if ($table == 'radio' or $table == 'tv'){ ?>
	  (<?php echo $row_rsd['programa'] ?>)
	  <?php }?>
	  <br>
      <?php }; $rsd->close();?>	  </td>
  </tr>
<?php }; $rs->close(); ?>
</table>
</form>
</body>
</html>
<?php $conn->close();?>