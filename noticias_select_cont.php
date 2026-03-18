<?
if (!isset($_SESSION)) {
  session_start();
}
require_once "lib/common.php";
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

if ( @$_REQUEST['fecha'] != ''){
	$_SESSION['fecha_resumen'] = $_REQUEST['fecha'];
}

$resumen = (empty($_REQUEST['resumen'])) ? '' : $_REQUEST['resumen'];
$fecha = (empty($_REQUEST['fecha'])) ? date("Y-m-d") : $_REQUEST['fecha'];

switch ($_REQUEST['fn']) {;
	 case "fnoticiasadd":
	 case "fnoticiasedit":
	 $table = "noticias";
	 $id_table = "id_noticia";
 break;
	 case "fradioadd":
	 case "fradioedit":
	 $table = "radio";
	 $id_table = "id_radio";
 break;
	 case "ftvadd":
	 case "ftvedit":
	 $table = "tv";
	 $id_table = "id_tv";
 break;
};


?>
<html>
<head>
<title>SEIC</title>
<link href="panel.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/javascript" src="lib/prototype.js"></script>
<script type="text/javascript" src="lib/common.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<form name="form1" method="post" action="">
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="tb-br-in">
<?php $rs = $conn->query("SELECT $id_table, resumen FROM $table
 WHERE (resumen LIKE '%$resumen%') AND (fecha = '".fecha_sql($fecha)."')
 GROUP BY ${table}.resumen ");
while ($row_rs = $rs->fetch_assoc()) {;?>
  <tr onMouseOver="over($(this),'tb-bg-in-hover');" onMouseOut="out($(this),'tb-bg-in-hover');" onClick="javascript:post_value<?= $row_rs[$id_table] ?>('<?= $row_rs[$id_table] ?>')">
    <td style="border-bottom:#000000 solid 1px;">
	<?php echo $row_rs['resumen'] ?><input type="hidden" name="resumen<?= $row_rs[$id_table] ?>" value="<?php echo htmlspecialchars($row_rs['resumen']) ?>">
<script langauge="javascript">
function post_value<?= $row_rs[$id_table] ?>(id){
parent.opener.document.<?= $_REQUEST['fn'] ?>.x_resumen.value = form1.resumen<?= $row_rs[$id_table] ?>.value;
parent.close();
}
</script></td>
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