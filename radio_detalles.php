<?
if (!isset($_SESSION)) {
  session_start();
}
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

$table = "radio_det";
$id_table = "id_radio_det";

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

		// diferencia de tiempo
		$rs = $conn->query("SELECT TIMEDIFF('$_REQUEST[tiempo_desde]', '$_REQUEST[tiempo_hasta]') AS tiempo");
		$row_rs = $rs->fetch_assoc();
		$tiempo_total = $row_rs['tiempo'];
		$rs->close();		
		
		$insert = new insert;
		$insert->table($table);
		$insert->addColumn("id_radio", "int", "var", "id_ma"); 
		$insert->addColumn("tiempo_desde", "text"); 
		$insert->addColumn("tiempo_hasta", "text"); 
		$insert->addColumn("tiempo_total", "text", "var");
		$insert->addColumn("resumen", "text"); 
		$insert->addColumn("categorias", "text"); 
		$insert->addColumn("participantes", "text", "var"); 
		$insert->addColumn("id_institucion", "text", "var"); 
		$insert->addColumn("institucion", "text", "var"); 
		//echo $insert->sql(); die;
		$conn->query($insert->sql());
		$id = $conn->insert_id;

		// Categorias
		if (isset($_REQUEST['id_categoria'])){
			for ($i = 0; $i < sizeof($_REQUEST['id_categoria']); $i++) {
				$sql = "INSERT INTO radio_categorias (id_radio_det,id_categoria) VALUES ($id,".$_REQUEST['id_categoria'][$i].")";
				$conn->query($sql);
			};
		};
		echo "added";
		break;

	case "edited":
		$sql = "UPDATE noticias_instituciones SET nombre='$_REQUEST[nombre]' WHERE $id_table = $id";
		$conn->query($sql);
		echo "edited";
		break;

	case "deleted":
		$sql = "DELETE FROM $table WHERE $id_table = $id";
		$conn->query($sql);
		echo "deleted";
		break;


?>
<link href="../panel.css" rel="stylesheet" type="text/css" />
<link href="../raytrackings.css" rel="stylesheet" type="text/css" />
<?php 

	default:
?>

<form name="formrd" id="formrd" action="../radio_detalles.php" method="post">
<?php if ($rsac == 'add') {?>
<table width="100%" border="0" cellspacing="2" cellpadding="0">
  <tr>
    <td width="10%" class="ewTableHeader">Hora inicio </td>
    <td class="ewTableAltRow"><input name="tiempo_desde" type="text" id="tiempo_desde" /> 
      (HH:MM) 24 horas </td>
  </tr>
  <tr>
    <td class="ewTableHeader">Hora fin </td>
    <td class="ewTableAltRow"><input name="tiempo_hasta" type="text" id="tiempo_hasta" />
(HH:MM) </td>
  </tr>
  <tr>
    <td class="ewTableHeader">Categorias</td>
    <td class="ewTableAltRow"><? check_list("id_categoria", "categoria", "", "SELECT * FROM categorias ORDER BY categoria", "id_categoria") ?></td>
  </tr>
  <tr>
    <td class="ewTableHeader">Resumen</td>
    <td class="ewTableAltRow"><textarea name="resumen" cols="80" rows="4" id="resumen"></textarea></td>
  </tr>
  <tr>
    <td class="ewTableHeader">Institucion</td>
    <td class="ewTableAltRow"><input name="institucion" type="text" class="autoc" id="institucion" value="" style="width:100%" />
        <div class="autoc_bg" id="institucion_bg"><div class="autoc_cont" id="institucion_cont"></div></div></td>
  </tr>
  <tr>
    <td class="ewTableHeader">&nbsp;</td>
    <td class="ewTableHeader"><button type="button" onclick="rdAdded();"><img src="images/save.gif" class="icon" /> Guardar</button>
       <button type="button" onclick="rdList();"><img src="images/cancel.gif" class="icon" /> Cancelar</button></td>
  </tr>
</table>
<?php } ?>


<table width="100%" class="ewTable">
<tr class="ewTableHeader">
  <td>Tiempo de duracion </td>
  <td>Categoria</td>
  <td>Resumen</td>
  <td>Intitucion</td>
  <td width="16" class="row-br">&nbsp;</td>
</tr>


<?php $rs = $conn->query("SELECT *, id_radio_det AS id FROM radio_det WHERE id_radio = $id_ma ORDER BY id DESC");
while ($row_rs = $rs->fetch_assoc()) {;

if ( $id == $row_rs['id'] ){ ?>
<tr class="ewTableAltRow">
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><input name="nombre" type="text" id="nombre" style="width:100%" value="<?php echo $row_rs['nombre'] ?>"></td>
  <td class="row-br"><a href="javascript:void(0);" onclick="rdList()"><img src="../images/cancel.gif" width="16" height="16" border="0"></a></td>
</tr>
<?php } else {?>
<tr class="ewTableAltRow">
  <td><?php echo $row_rs['tiempo_desde'] ?> - <?php echo $row_rs['tiempo_hasta'] ?> (<?php echo $row_rs['tiempo_total'] ?>)</td>
  <td><?php $rsc = $conn->query("SELECT categorias.categoria FROM categorias
  INNER JOIN radio_categorias ON (categorias.id_categoria = radio_categorias.id_categoria)
WHERE (radio_categorias.id_radio_det = ".$row_rs['id_radio_det'].") ");
while ($row_rsc = $rsc->fetch_assoc()) {;?>
        <?php echo utf8_encode($row_rsc['categoria']) ?>,
      <?php }; $rsc->close();?></td>
  <td><?php echo $row_rs['resumen'] ?></td>
  <td><?php echo $row_rs['institucion'] ?></td>
  <td class="row-br"><a href="javascript:if (confirm('Seguro de Borrar') == true) rdDelete(<?php echo $row_rs['id'] ?>)"><img src="../images/delete.gif" width="16" height="16" border="0"></a></td>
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
