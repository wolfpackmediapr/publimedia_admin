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
          <td><div align="center"><font size="4">TV 5 Publicity Report<br>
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

// por cliente
if ( @$_SESSION['admin'] != 1) {
$wsql = "(tv_clientes.id_cliente = $_SESSION[id_cliente]) AND";
}

// SQL medios
if ( isset($_REQUEST['id_medio']) ){
$msql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_medio']); $i++) {
	$msql .= " (tv.id_medio = ".$_REQUEST['id_medio'][$i]." ) OR";
	};
$msql = substr($msql,0,strlen($msql)-2);
$msql .= " )";
$wsql .= $msql." AND";
}

// SQL fechas
$fe_desde = (empty($_REQUEST['fe_desde'])) ? '' : fecha_sql($_REQUEST['fe_desde']);
$fe_hasta = (empty($_REQUEST['fe_hasta'])) ? '' : fecha_sql($_REQUEST['fe_hasta']);
if ( $fe_desde != "" and $fe_hasta != "" ) {
	$wsql .= " (tv.fecha BETWEEN '$fe_desde' AND '$fe_hasta') AND";
} elseif ($fe_desde != "") {
	$wsql .= " (tv.fecha > '$fe_desde') AND";
} elseif ($fe_hasta != "") {
	$wsql .= " (tv.fecha < '$fe_hasta') AND";
} else { };


// SQL instituciones
if ( isset($_REQUEST['id_ins']) ){
$insql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_ins']); $i++) {
	$insql .= " (tv_instituciones.id_institucion = ".$_REQUEST['id_ins'][$i]." ) OR";
	};
$insql = substr($insql,0,strlen($insql)-2);
$insql .= " )";
//$wsql .= $insql." AND";
}

//$wsql = substr($wsql,0,strlen($wsql)-3);
if ( $wsql != "" ) $wsql = "WHERE " . $wsql;

// echo $wsql;

// Chequeamos si produce resultados
$rs = $conn->query("SELECT tv.id_tv FROM tv
LEFT OUTER JOIN tv_instituciones ON (tv.id_tv = tv_instituciones.id_tv)
LEFT OUTER JOIN tv_clientes ON (tv.id_tv =tv_clientes.id_tv)
$wsql $insql");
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
    Favor pruebe de nuevo <a href="reporte_tv_noticias.php">Radio Publicity Report</a></p></td>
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
    <td class="ewTableTitle"><div class="tit-tb-rep">Fecha</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Medio</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Programa</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Resumen</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Hora</div>    </td>
    <td class="ewTableTitle"><div align="center" class="tit-tb-rep">Duraci&oacute;n</div></td>
    <td class="ewTableTitle"><div align="center" class="tit-tb-rep">Tono</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Valor</div></td>
  </tr>
<?php 
$gins = array();
$gcos = array();
$totalg = 0;

// Iteramos por instituciones
$sqli = "SELECT DISTINCT tv_instituciones.id_institucion, instituciones.institucion
FROM tv
LEFT OUTER JOIN tv_instituciones ON (tv.id_tv = tv_instituciones.id_tv)
LEFT OUTER JOIN tv_clientes ON (tv.id_tv = tv_clientes.id_tv)
INNER JOIN instituciones ON (tv_instituciones.id_institucion = instituciones.id_institucion)
$wsql $insql";
$rsi = $conn->query($sqli);
while ($row_rsi = $rsi->fetch_assoc()) {;
$id_institucion = $row_rsi['id_institucion'];

$gins[] = $row_rsi['institucion'];
?>
  <tr>
    <td colspan="9" bgcolor="#FFFFFF"><strong><?php echo $row_rsi['institucion'] ?></strong></td>
  </tr>
<?php 
$total = 0;
$sql = "SELECT tv.id_tv, tv.id_medio, tv.fecha, tv.programa, tv.periodista, tv.tiempo_desde, tv.tiempo_hasta, tv.tiempo_total, tv.resumen, tv.id_tv_resumen, tv.costo, tv.tarifa, medios.nombre, costo, tv_analisis.direccion AS tono FROM tv 
    INNER JOIN medios ON (tv.id_medio = medios.id_medio)
	LEFT OUTER JOIN tv_instituciones ON (tv.id_tv = tv_instituciones.id_tv)
	LEFT OUTER JOIN tv_clientes ON (tv.id_tv =tv_clientes.id_tv)
	LEFT OUTER JOIN tv_analisis ON (tv.id_tv =tv_analisis.id_tv) AND (tv_analisis.id_usuario = ".$_SESSION['id_usuario'].")
	$wsql (tv_instituciones.id_institucion = $id_institucion ) 
	GROUP BY tv.id_tv, tv.id_medio, tv.fecha, tv.programa, tv.periodista, tv.tiempo_desde, tv.tiempo_hasta, tv.tiempo_total, tv.resumen, tv.id_tv_resumen, tv.costo, tv.tarifa, medios.nombre, costo, tv_analisis.direccion";

$rs = $conn->query($sql);
echo $conn->error;
while ($row_rs = $rs->fetch_assoc()) {;
$costo = $row_rs['costo'];
$total = $total + $costo;
?>
  <tr>
    <td class="tb-bg-in"><div align="center" class="no-print"><a href="tvview.php?id_tv=<?php echo $row_rs['id_tv'] ?>" target="_blank">ver</a></div></td>
    <td class="tb-bg-in"><div align="center"><?php echo fecha($row_rs['fecha']) ?></div></td>
    <td class="tb-bg-in"><?php echo $row_rs['nombre'] ?></td>
    <td class="tb-bg-in"><?php echo $row_rs['programa'] ?>&nbsp;</td>
    <td class="tb-bg-in"><?php echo $row_rs['resumen'] ?></td>
    <td class="tb-bg-in"><div align="center"><?php echo FormatDateTime($row_rs['tiempo_desde'],3); ?>&nbsp;</div></td>
    <td class="tb-bg-in"><div align="center"><?php echo $row_rs['tiempo_total'] ?>&nbsp;</div></td>
    <td class="tb-bg-in"><div align="center"><?php echo tono_t($row_rs['tono']) ?>&nbsp;</div></td>
    <td class="tb-bg-in"><div align="right"><?= numero($costo,2) ?></div></td>
  </tr>
<?php }; $rs->close();?>
  <tr>
    <td colspan="8" class="tb-bg-sep"><div align="right"><strong>Total:</strong></div></td>
    <td class="tb-bg-sep"><div align="right"><strong><?= numero($total,2) ?></strong></div></td>
  </tr>
<?php 
$gcos[] = $total;
$totalg = $totalg + $total;
}; $rsi->close();
?>
</table>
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
  <?php 
$data = array_combine($gins, $gcos);
foreach ($data as $key => $value) { ?>
  <tr>
    <td class="tb-bg-in"><?= $key ?></td>
    <td class="tb-bg-in"><div align="right"><?php echo numero($value,2) ?></div></td>
    <td class="tb-bg-in"><div align="right">
      <?= numero( ($value/$totalg)*100 ,2) ?>
    </div></td>
  </tr>
  <?php }?>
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
    <td class="tb-bg-in"><img src="reporte_tn_gbarras.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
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
    <td class="tb-bg-in"><img src="reporte_tn_gpie.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
  </tr>
</table>
</body>
</html>
<?php $conn->close();?>
