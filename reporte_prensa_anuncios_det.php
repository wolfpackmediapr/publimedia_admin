<?
if (!isset($_SESSION)) {
  session_start();
}

if ( !isset($_SESSION['id_usuario']) ) {
  header("Location: "."login.php"); 
  exit;
}

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';
require_once 'lang/'.$_SESSION['idioma'].'.php';


?>
<html>
<head>
<title>Publimedia On-line</title>
<link href="panel.css" rel="stylesheet" type="text/css">
<link href="print.css" rel="stylesheet" type="text/css" media="print">
<style type="text/css">
<!--
.ad-box {
	background-color: #F0F0F0;
	float: left;
	width: 330px;
	height: 450px;
	margin: 10px;
}
-->
</style>
<link href="raytrackings.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="no-print">
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td align="right"><button type="button" onClick="javascript:window.print();"><img src="images/print.gif" width="16" height="16" class="icon" /> Imprimir</button></td>
    </tr>
  </table>
</div>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><div align="right">
              <?= hoy() ?>
            </div></td>
        </tr>
      </table>
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td width="310"><img src="images/logo.jpg" width="309" height="55"></td>
          <td><div align="center"><font size="4">Press Competitive Report<br>
              </font><font size="4"><font size="3">
              <?= $lang['resumen_anuncios_medios'] ?>
              </font></font><br>
              <?= $_REQUEST['fe_desde'] ?>
              <?= $lang['al'] ?>
              <?= $_REQUEST['fe_hasta'] ?>
            </div></td>
        </tr>
      </table></td>
  </tr>
</table>
<?php 
// variabels del formulario
$fe_desde = (empty($_REQUEST['fe_desde'])) ? '' : fecha_sql($_REQUEST['fe_desde']);
$fe_hasta = (empty($_REQUEST['fe_hasta'])) ? '' : fecha_sql($_REQUEST['fe_hasta']);
$tema = (empty($_REQUEST['tema'])) ? '' : $_REQUEST['tema'];

// SQL instituciones tabla instituciones
if ( isset($_REQUEST['id_ins']) ){
$inssql = "WHERE ( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_ins']); $i++) {
	$inssql .= " (instituciones.id_institucion = ".$_REQUEST['id_ins'][$i]." ) OR";
	};
$inssql = substr($inssql,0,strlen($inssql)-2);
$inssql .= " ) ";
} else {
echo "<br/> Debe seleccionar al menos una institución";
die;
}

// consulta
$wsql = "";

// filtar solo datos asignados al cliente
if ( @$_SESSION['admin'] != 1) {
$wsql .= "(anuncios_clientes.id_cliente = ".$_SESSION['id_cliente'].") AND";
}

// filtar solo datos del usuario o de admin
$wsql .= "(id_usuario = $_SESSION[id_usuario] OR id_usuario IS NULL) AND";

//$wsql .= select_anuncios();
if ( $fe_desde != "" and $fe_hasta != "" ) {
	$wsql .= " (anuncios.fecha BETWEEN '$fe_desde' AND '$fe_hasta') AND";
} elseif ($fe_desde != "") {
	$wsql .= " (anuncios.fecha > '$fe_desde') AND";
} elseif ($fe_hasta != "") {
	$wsql .= " (anuncios.fecha < '$fe_hasta') AND";
} else { };

if ($tema != "") $wsql .= " (anuncios.tema LIKE '%$tema%' ) AND";

// SQL medios
if ( isset($_REQUEST['id_medio']) ){
$msql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_medio']); $i++) {
	$msql .= " (anuncios.id_medio = ".$_REQUEST['id_medio'][$i]." ) OR";
	};
$msql = substr($msql,0,strlen($msql)-2);
$msql .= " )";
$wsql .= $msql." AND";
}

// SQL instituciones
if ( isset($_REQUEST['id_ins']) ){
$insql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_ins']); $i++) {
	$insql .= " (anuncios.id_institucion = ".$_REQUEST['id_ins'][$i]." ) OR";
	};
$insql = substr($insql,0,strlen($insql)-2);
$insql .= " )";
$wsql .= $insql." AND";
}

// SQL productos
if ( isset($_REQUEST['id_pro']) ){
$prosql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_pro']); $i++) {
	$prosql .= " (anuncios.id_institucion_pro = ".$_REQUEST['id_pro'][$i]." ) OR";
	};
$prosql = substr($prosql,0,strlen($prosql)-2);
$prosql .= " )";
$wsql .= $prosql." AND";
}

$wsql = substr($wsql,0,strlen($wsql)-3);
if ( $wsql != "" ) $wsql = "WHERE " . $wsql;
// echo $wsql;

// Chequeamos si produce resultados
$rs = $conn->query("SELECT anuncios.id_anuncio FROM anuncios
 LEFT OUTER JOIN anuncios_clientes ON (anuncios.id_anuncio = anuncios_clientes.id_anuncio)
 $wsql");
$total_reg = $rs->num_rows;
$rs->close();

if ($total_reg == 0) { 
echo '<table width="400" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td height="50"></td>
    <td></td>
  </tr>
  <tr bgcolor="F0F0F0">
    <td width="32"><img src="images/ico_note.gif"></td>
    <td><p>Su b&uacute;squeda no produjo resultados<br>
    Favor pruebe de nuevo <a href="reporte_prensa_anuncios.php">Competitive Report</a></p></td>
  </tr>
</table>';
die;
}

// Total
$rs = $conn->query("SELECT sum(costo) as totalg FROM anuncios
 LEFT OUTER JOIN anuncios_clientes ON (anuncios.id_anuncio = anuncios_clientes.id_anuncio)
 $wsql");
$row_rs = $rs->fetch_assoc();
$totalg = $row_rs['totalg'];
$rs->close();

// Iteramos por instituciones
$sqli = "SELECT DISTINCT anuncios.id_institucion, instituciones_cat.categoria, instituciones.institucion
  FROM anuncios
  INNER JOIN instituciones ON (anuncios.id_institucion = instituciones.id_institucion)
  INNER JOIN instituciones_cat ON (instituciones.id_institucion_cat = instituciones_cat.id_institucion_cat)
  LEFT OUTER JOIN anuncios_clientes ON (anuncios.id_anuncio = anuncios_clientes.id_anuncio)
  $wsql";
$rsi = $conn->query($sqli);
$tins = $rsi->num_rows;
while ($row_rsi = $rsi->fetch_assoc()) {;

// variables de instituciones
$id_institucion = $row_rsi['id_institucion'];
$institucion = $row_rsi['institucion'];
$categoria = $row_rsi['categoria'];
?>

<?php if (@$_REQUEST['competitive'] == 1) {?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><strong>COMPETTIVE</strong> / 
      <?= $lang['institucion'] ?>: <strong><?= $institucion ?></strong>
        <?= $lang['categoria'] ?>: <strong><?= $categoria ?></strong></td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#666666">
  <tr>
    <td class="ewTableTitle"><div class="tit-tb-rep no-print">Ver</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Fecha</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep"><?= $lang['medio'] ?></div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Tema de Campa&ntilde;a </div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep"><?= $lang['color'] ?></div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep"><?= $lang['tamano'] ?></div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep"><?= $lang['pagina'] ?></div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep"><?= $lang['costo_pauta'] ?></div></td>
  </tr>
<?php 
$subtotal = 0;
$sql = "SELECT anuncios.*, instituciones_pro.producto FROM anuncios 
		LEFT OUTER JOIN instituciones_pro ON (anuncios.id_institucion_pro = instituciones_pro.id_institucion_pro)
		LEFT OUTER JOIN anuncios_clientes ON (anuncios.id_anuncio = anuncios_clientes.id_anuncio)
		$wsql AND (anuncios.id_institucion = $id_institucion ) ORDER BY anuncios.fecha DESC";
$rs = $conn->query($sql);
while ($row_rs = $rs->fetch_assoc()) {;
$subtotal = $subtotal + $row_rs['costo'];
?>
  <tr>
    <td class="tb-bg-in"><div align="center" class="no-print"><a href="uploads/anuncios/<?php echo $row_rs['id_anuncio'] ?>.jpg" target="_blank"><img src="images/ico_color.gif" width="15" height="15" border="0"></a></div></td>
    <td class="tb-bg-in"><div align="center"><?php echo fecha($row_rs['fecha']) ?></div></td>
    <td class="tb-bg-in"><?php echo $medios_anu[$row_rs['id_medio']] ?></td>
    <td class="tb-bg-in"><?php echo $row_rs['tema'] ?>&nbsp;</td>
    <td class="tb-bg-in"><?php echo $color_anu[$row_rs['color']] ?></td>
    <td class="tb-bg-in"><?php if ($row_rs["espacio"] != '') { echo $espacio_anu[$row_rs["espacio"]]; } else { echo $row_rs["pulgadas"]." \"/Col "; } ?></td>
    <td class="tb-bg-in"><div align="center"><?php echo $row_rs['pagina'] ?></div></td>
    <td class="tb-bg-in"><div align="center"><?php echo numero($row_rs['costo'],2) ?></div></td>
  </tr>
  <?php }; $rs->close();?>
  <tr>
    <td colspan="6" class="tb-bg-sep"><div align="right"><strong><?php if (@$_REQUEST['publicity'] == 1) {?>Sub <?php } ?>Total</strong></div></td>
    <td colspan="2" class="tb-bg-sep"><div align="right"> <strong><?= numero($subtotal,2) ?></strong></div></td>
  </tr>
  <tr>
    <td colspan="6" class="tb-bg-sep"><div align="right">% of Value </div></td>
    <td colspan="2" class="tb-bg-sep"><div align="right"><?= numero( ($subtotal/$totalg)*100 ,2) ?>%</div></td>
  </tr>
</table>
<?php }?>
<?php if (@$_REQUEST['publicity'] == 1) {?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><strong>Publicity</strong> /
      <?= $lang['institucion'] ?>
      : <strong>
        <?= $institucion ?>
        </strong>
        <?= $lang['categoria'] ?>
      : <strong>
        <?= $categoria ?>
      </strong></td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#666666">
  <tr>
    <td class="ewTableTitle"><div class="tit-tb-rep no-print">Ver</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Fecha</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">
      <?= $lang['medio'] ?>
    </div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Tema de Campa&ntilde;a </div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">
      <?= $lang['color'] ?>
    </div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">
      <?= $lang['tamano'] ?>
    </div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">
      <?= $lang['pagina'] ?>
    </div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">
      <?= $lang['costo_pauta'] ?>
    </div></td>
  </tr>
  <?php 
$subtotal_publi = 0;
$sql = "SELECT anuncios.*, instituciones_pro.producto FROM anuncios 
		LEFT OUTER JOIN instituciones_pro ON (anuncios.id_institucion_pro = instituciones_pro.id_institucion_pro)
		LEFT OUTER JOIN anuncios_clientes ON (anuncios.id_anuncio = anuncios_clientes.id_anuncio)
		LEFT OUTER JOIN anuncios_patrocinantes ON (anuncios.id_anuncio = anuncios_patrocinantes.id_anuncio)
		$wsql AND (anuncios_patrocinantes.id_institucion = $id_institucion ) ORDER BY anuncios.fecha DESC";

$rs = $conn->query($sql);
while ($row_rs = $rs->fetch_assoc()) {;

// buscamos el total de patrocinantes del anuncio
$rs_patro = $conn->query("SELECT * FROM anuncios_patrocinantes WHERE id_anuncio = ".$row_rs['id_anuncio']);
$num_anuncios = $rs_patro->num_rows; 
$rs_patro->close();
// dividimos el costo esntre los patrocinantes
$costo_div = 0;
if ($num_anuncios != 0){
	$costo_div = $row_rs['costo'] / $num_anuncios;
}

$subtotal_publi = $subtotal_publi + $costo_div;

?>
  <tr>
    <td class="tb-bg-in"><div align="center" class="no-print"><a href="uploads/anuncios/<?php echo $row_rs['id_anuncio'] ?>.jpg" target="_blank"><img src="images/ico_color.gif" width="15" height="15" border="0"></a></div></td>
    <td class="tb-bg-in"><div align="center"><?php echo fecha($row_rs['fecha']) ?></div></td>
    <td class="tb-bg-in"><?php echo $medios_anu[$row_rs['id_medio']] ?></td>
    <td class="tb-bg-in"><?php echo $row_rs['tema'] ?>&nbsp;</td>
    <td class="tb-bg-in"><?php echo $color_anu[$row_rs['color']] ?></td>
    <td class="tb-bg-in"><?php if ($row_rs["espacio"] != '') { echo $espacio_anu[$row_rs["espacio"]]; } else { echo $row_rs["pulgadas"]." \"/Col "; } ?></td>
    <td class="tb-bg-in"><div align="center"><?php echo $row_rs['pagina'] ?></div></td>
    <td class="tb-bg-in"><div align="center"><?php echo numero($costo_div,2) ?></div></td>
  </tr>
  <?php }; $rs->close();?>
  <tr>
    <td colspan="6" class="tb-bg-sep"><div align="right"><strong><?php if (@$_REQUEST['competitive'] == 1) {?>Sub<?php }?> Total</strong></div></td>
    <td colspan="2" class="tb-bg-sep"><div align="right"> <strong><?= numero($subtotal_publi,2) ?></strong></div></td>
  </tr>
</table>
<?php } ?>

<?php if (@$_REQUEST['publicity'] == 1 && @$_REQUEST['competitive'] == 1) {?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr class="tb-bg-sep">
    <td><?= $lang['institucion'] ?>
: <strong>
<?= $institucion ?>
</strong>
<?= $lang['categoria'] ?>
: <strong>
<?= $categoria ?>
</strong></td>
    <td><div align="right"><strong>Total COMPETITIVE &amp; PUBLICITY</strong></div></td>
    <td><strong>
      <div align="right">
        <?= numero( ($subtotal + $subtotal_publi) ,2) ?>
    </div></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><span class="tb-bg-in"><img src="reporte_pap_gbarras.php?value[]=<?php echo $subtotal ?>&value[]=<?php echo $subtotal_publi ?>"></span></td>
    <td><span class="tb-bg-in"><img src="reporte_pap_gpie.php?value[]=<?php echo $subtotal ?>&value[]=<?php echo $subtotal_publi ?>"></span></td>
  </tr>
</table>
<?php }?>

<?php }; $rsi->close(); ?>
<div style="page-break-after:always"></div>
<?php 
if ( $tins >= 2 ){;

if ( isset($_REQUEST['show_graph']) ) {

$sqlt = "SELECT sum(costo) AS total, instituciones.institucion
  FROM anuncios
  INNER JOIN instituciones ON (anuncios.id_institucion = instituciones.id_institucion)
  LEFT OUTER JOIN anuncios_clientes ON (anuncios.id_anuncio = anuncios_clientes.id_anuncio)
  $wsql
  GROUP BY instituciones.institucion";
?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<table border="0" cellpadding="2" cellspacing="1" bgcolor="#666666">
  <tr>
    <td class="ewTableTitle"><font color="#FFFFFF"><strong>Instituci&oacute;n</strong></font></td>
    <td class="ewTableTitle"><div align="right"><font color="#FFFFFF"><strong>Monto</strong></font></div></td>
    <td class="ewTableTitle"><div align="right"><font color="#FFFFFF"><strong>%</strong></font></div></td>
  </tr>
  <?php $rs = $conn->query($sqlt);
while ($row_rs = $rs->fetch_assoc()) {;?>
  <tr>
    <td class="tb-bg-in"><?php echo $row_rs['institucion'] ?></td>
    <td class="tb-bg-in"><div align="right"><?php echo numero($row_rs['total'],2) ?></div></td>
    <td class="tb-bg-in"><div align="right">
        <?= numero( ($row_rs['total']/$totalg)*100 ,2) ?>
      </div></td>
  </tr>
  <?php }; $rs->close();?>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#666666">
  <tr>
    <td class="ewTableTitle"><font color="#FFFFFF"><strong>COMPETTIVE Grafico de barras </strong></font></td>
  </tr>
  <tr>
    <td class="tb-bg-in"><img src="reporte_gbarras.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#666666">
  <tr>
    <td class="ewTableTitle"><font color="#FFFFFF"><strong>COMPETTIVE Grafico Porcentual </strong></font></td>
  </tr>
  <tr>
    <td class="tb-bg-in"><img src="reporte_gpie.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
  </tr>
</table>
<?php } ?>
<div style="page-break-after:always"></div>
<br>
<?
if ( isset($_REQUEST['show_img']) ) {

$img_wsql = "";


// SQL instituciones
$img_wsql .= "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_ins']); $i++) {
	$img_wsql .= " (anuncios.id_institucion = ".$_REQUEST['id_ins'][$i]." ) OR";
	};
$img_wsql = substr($img_wsql,0,strlen($img_wsql)-2);
$img_wsql .= " ) AND";

// SQL medios
$img_wsql .= "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_medio']); $i++) {
	$img_wsql .= " (anuncios.id_medio = ".$_REQUEST['id_medio'][$i]." ) OR";
	};
$img_wsql = substr($img_wsql,0,strlen($img_wsql)-2);
$img_wsql .= " ) AND";
// --------

if ( $fe_desde != "" and $fe_hasta != "" ) {
	$img_wsql .= " (anuncios.fecha BETWEEN '$fe_desde' AND '$fe_hasta') AND";
} elseif ($fe_desde != "") {
	$img_wsql .= " (anuncios.fecha > '$fe_desde') AND";
} elseif ($fe_hasta != "") {
	$img_wsql .= " (anuncios.fecha < '$fe_hasta') AND";
} else { };

if ($tema != "") $img_wsql .= " (anuncios.tema LIKE '%$tema%' ) AND";

$img_wsql = substr($img_wsql,0,strlen($img_wsql)-3);
if ( $img_wsql != "" ) $img_wsql = "WHERE " . $img_wsql;

$sqlc = "SELECT anuncios.*, medios.nombre, instituciones.institucion FROM anuncios 
  INNER JOIN medios ON (anuncios.id_medio = medios.id_medio)
  INNER JOIN instituciones ON (anuncios.id_institucion = instituciones.id_institucion)
  $img_wsql ORDER BY anuncios.id_institucion";

// echo $sqlc;
$num = 0;

$rs = $conn->query($sqlc);
while ($row_rs = $rs->fetch_assoc()) {;
$id =  $row_rs['id_anuncio'];
?>
<div class="ad-box">
  <table width="330" border="0" cellpadding="0" cellspacing="1" bgcolor="#999999">
    <tr>
      <td width="218" bgcolor="#FFFFFF"><?php echo $row_rs['institucion'] ?>&nbsp;</td>
      <td width="111" bgcolor="#FFFFFF"><div align="right"><?php echo fecha($row_rs['fecha'] )?></div></td>
    </tr>
    <tr>
      <td colspan="2" bgcolor="#FFFFFF"><?php echo $row_rs['tema'] ?></td>
    </tr>
    <tr>
      <td bgcolor="#FFFFFF"><?php echo $row_rs['nombre'] ?>, <?php echo $row_rs['pagina'] ?></td>
      <td bgcolor="#FFFFFF"><div align="right">
          <?php if ($row_rs["espacio"] != '') {
			  echo $espacio_anu[$row_rs["espacio"]];
			  } else {
			  echo $row_rs["pulgadas"]." Pulgadas Columnales";
			  } ?>
        </div></td>
    </tr>
    <tr>
      <td colspan="2" bgcolor="#FFFFFF"><div align="center"><a href="uploads/anuncios/<?= $id ?>.jpg" target="_blank"><img src="uploads/anuncios/<?= $id ?>.jpg" width="300" height="380" border="0"></a> </div></td>
    </tr>
  </table>
</div>
<?
$num++ ;  

if ($num == 4) {
	echo '<div style="page-break-after:always"></div><br/>';
	$num = 0;
}

 }; $rs->close();
 } // if 

} // mas de una institucion
?>
</body>
</html>
<?php $conn->close();?>
