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
require_once 'phpmkrfn.php';
require_once 'lang/'.$_SESSION['idioma'].'.php';
?>
<html>
<head>
<title>Publimedia On-line</title>
<link href="panel.css" rel="stylesheet" type="text/css">
<link href="print.css" rel="stylesheet" type="text/css" media="print">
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
          <td><div align="right"><?= hoy() ?></div></td>
        </tr>
      </table>
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td width="310"><img src="images/logo.jpg" width="309" height="55"></td>
          <td><div align="center"><font size="4">Radio </font><font size="4">Competitive Report<br>
              </font>From: <?= $_REQUEST['fe_desde'] ?> to <?= $_REQUEST['fe_hasta'] ?></div></td>
        </tr>
      </table></td>
  </tr>
</table>
<?php 

// SQL Categoria Institucion 
if ( isset($_REQUEST['id_ins']) ){
  $sqlci = "SELECT instituciones_cat.categoria FROM instituciones
  INNER JOIN instituciones_cat ON (instituciones.id_institucion_cat = instituciones_cat.id_institucion_cat)
  WHERE (instituciones.id_institucion = ".$_REQUEST['id_ins'][0].")";
  $rsci = $conn->query($sqlci);
  $row_rsci = $rsci->fetch_assoc();
  $categoria = $row_rsci['categoria'];
  $rsci->close();
} else {
  echo "<br/> Debe seleccionar al menos una institución";  die;
}


// consulta
$wsql = "";

// filtar solo datos asignados al cliente
if ( @$_SESSION['admin'] != 1) {
$wsql = "(radio_anuncios_clientes.id_cliente = ".$_SESSION['id_cliente'].") AND";
}

// SQL fechas
$wsqlf = "";
$fe_desde = (empty($_REQUEST['fe_desde'])) ? '' : fecha_sql($_REQUEST['fe_desde']);
$fe_hasta = (empty($_REQUEST['fe_hasta'])) ? '' : fecha_sql($_REQUEST['fe_hasta']);
if ( $fe_desde != "" and $fe_hasta != "" ) {
	$wsqlf .= " (radio_anuncios_pautas.fecha BETWEEN '$fe_desde' AND '$fe_hasta') AND";
} elseif ($fe_desde != "") {
	$wsqlf .= " (radio_anuncios_pautas.fecha > '$fe_desde') AND";
} elseif ($fe_hasta != "") {
	$wsqlf .= " (radio_anuncios_pautas.fecha < '$fe_hasta') AND";
} else { };
$wsql .= $wsqlf;
$wsqlf = substr($wsqlf,0,strlen($wsqlf)-3);

// SQL instituciones
if ( isset($_REQUEST['id_ins']) ){
$insql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_ins']); $i++) {
	$insql .= " (radio_anuncios.id_institucion = ".$_REQUEST['id_ins'][$i]." ) OR";
	};
$insql = substr($insql,0,strlen($insql)-2);
$insql .= " )";
$wsql .= $insql." AND";
}

$wsql = substr($wsql,0,strlen($wsql)-3);
if ( $wsql != "" ) $wsql = "WHERE " . $wsql;

// echo $wsql;

// Chequeamos si produce resultados
$rs = $conn->query("SELECT radio_anuncios.id_radio_anuncio FROM radio_anuncios
 LEFT OUTER JOIN radio_anuncios_pautas ON (radio_anuncios.id_radio_anuncio = radio_anuncios_pautas.id_radio_anuncio)
 LEFT OUTER JOIN radio_anuncios_clientes ON (radio_anuncios.id_radio_anuncio = radio_anuncios_clientes.id_radio_anuncio)
 $wsql");
echo $conn->error;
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
    Favor pruebe de nuevo <a href="reporte_radio_anuncios.php">Radio Competition Reports</a></p></td>
  </tr>
</table>';
die;
}
?>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Categoria: <strong><?= $categoria ?></strong></td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#CCCCCC">
  <tr>
    <td class="ewTableTitle"><div class="tit-tb-rep no-print">Ver</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Producto</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Version</div>    </td>
    <td class="ewTableTitle"><div align="center" class="tit-tb-rep">Medio</div></td>
    <td class="ewTableTitle"><div align="center" class="tit-tb-rep">Spots</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Valor</div></td>
  </tr>
<?php 

// Total
$rs = $conn->query("SELECT 
  SUM(radio_anuncios_pautas.costo) AS totalg
FROM
  radio_anuncios
  LEFT OUTER JOIN radio_anuncios_clientes ON (radio_anuncios.id_radio_anuncio = radio_anuncios_clientes.id_radio_anuncio)
  INNER JOIN radio_anuncios_pautas ON (radio_anuncios.id_radio_anuncio = radio_anuncios_pautas.id_radio_anuncio)
 $wsql");
$row_rs = $rs->fetch_assoc();
$totalg = $row_rs['totalg'];
$rs->close();

// Iteramos por instituciones
$sqli = "SELECT DISTINCT radio_anuncios.id_institucion, instituciones.institucion
  FROM radio_anuncios
  LEFT OUTER JOIN radio_anuncios_pautas ON (radio_anuncios.id_radio_anuncio = radio_anuncios_pautas.id_radio_anuncio)
  LEFT OUTER JOIN radio_anuncios_clientes ON (radio_anuncios.id_radio_anuncio = radio_anuncios_clientes.id_radio_anuncio)
  INNER JOIN instituciones ON (radio_anuncios.id_institucion = instituciones.id_institucion)
  ORDER BY Institucion
  $wsql";
$rsi = $conn->query($sqli);
while ($row_rsi = $rsi->fetch_assoc()) {;
$id_institucion = $row_rsi['id_institucion'];
?>
  <tr>
    <td colspan="6" bgcolor="#FFFFFF" class="tb-bg-sep"><strong><?php echo $row_rsi['institucion'] ?></strong></td>
  </tr>
<?php 
$sql = "SELECT DISTINCT radio_anuncios.* FROM radio_anuncios
 LEFT OUTER JOIN radio_anuncios_pautas ON (radio_anuncios.id_radio_anuncio = radio_anuncios_pautas.id_radio_anuncio)
 LEFT OUTER JOIN radio_anuncios_clientes ON (radio_anuncios.id_radio_anuncio = radio_anuncios_clientes.id_radio_anuncio)
 WHERE $wsqlf
 AND (radio_anuncios.id_institucion = $id_institucion )
 AND (radio_anuncios_clientes.id_cliente = ".$_SESSION['id_cliente'].") ";
$rs = $conn->query($sql);
//echo $sql.$conn->error;
while ($row_rs = $rs->fetch_assoc()) {;
?>
  <tr>
    <td class="tb-bg-in"><div align="center" class="no-print"><a href="radio_anunciosview.php?id_radio_anuncio=<?php echo $row_rs['id_radio_anuncio'] ?>" target="_blank">ver</a></div></td>
    <td class="tb-bg-in"><?php echo $row_rs['producto'] ?>&nbsp;</td>
    <td class="tb-bg-in">&nbsp;<?php echo $row_rs['version'] ?></td>
    <td class="tb-bg-in">&nbsp;</td>
    <td class="tb-bg-in">&nbsp;</td>
    <td class="tb-bg-in">&nbsp;</td>
  </tr>
<?
$total = 0;
 $sql = "SELECT radio_anuncios_pautas.*, count(id_radio_anuncio_pauta) AS cant, SUM(costo) AS costo, medios.nombre FROM radio_anuncios_pautas
 LEFT OUTER JOIN medios ON (radio_anuncios_pautas.id_medio = medios.id_medio)
 WHERE $wsqlf AND (radio_anuncios_pautas.id_radio_anuncio = ".$row_rs['id_radio_anuncio'].")
 GROUP BY medios.id_medio
 ";
$rss = $conn->query($sql);
//echo $sql."<br><br>".$conn->error;
while ($row_rss = $rss->fetch_assoc()) {;
$costo = $row_rss['costo'];
$total = $total + $costo;
?>
  <tr>
    <td bgcolor="#FFFFFF">&nbsp;</td>
    <td bgcolor="#FFFFFF">&nbsp;</td>
    <td bgcolor="#FFFFFF">&nbsp;</td>
    <td bgcolor="#FFFFFF"><div align="center"><?php echo $row_rss['nombre'] ?></div></td>
    <td bgcolor="#FFFFFF"><div align="center"><?php echo $row_rss['cant'] ?></div></td>
    <td bgcolor="#FFFFFF"><div align="right"><?php echo $row_rss['costo'] ?></div></td>
  </tr>
<?php }; $rss->close();?>
  <tr>
    <td colspan="5" bgcolor="#FFFFFF"><div align="right"><strong>Total:</strong></div></td>
    <td bgcolor="#FFFFFF"><div align="right"><strong><?= numero($total,2) ?></strong></div></td>
  </tr>
<?php }; $rs->close();?>
<?php }; $rsi->close();
?>
</table>

<div style="page-break-after:always"></div>
<?php 

if ( isset($_REQUEST['show_graph']) ) {

$sqlt = "SELECT 
  instituciones.institucion,
  SUM(radio_anuncios_pautas.costo) AS total
FROM
  radio_anuncios
  INNER JOIN instituciones ON (radio_anuncios.id_institucion = instituciones.id_institucion)
  LEFT OUTER JOIN radio_anuncios_clientes ON (radio_anuncios.id_radio_anuncio = radio_anuncios_clientes.id_radio_anuncio)
  INNER JOIN radio_anuncios_pautas ON (radio_anuncios.id_radio_anuncio = radio_anuncios_pautas.id_radio_anuncio)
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
    <td class="ewTableTitle"><font color="#FFFFFF"><strong>Grafico de barras </strong></font></td>
  </tr>
  <tr>
    <td class="tb-bg-in"><img src="reporte_ra_gbarras.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#666666">
  <tr>
    <td class="ewTableTitle"><font color="#FFFFFF"><strong>Grafico Porcentual </strong></font></td>
  </tr>
  <tr>
    <td class="tb-bg-in"><img src="reporte_ra_gpie.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
  </tr>
</table>
<?php } ?>
<div style="page-break-after:always"></div>
</body>
</html>
<?php $conn->close();?>
