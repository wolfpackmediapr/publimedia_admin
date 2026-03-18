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
          <td><div align="center"><font size="4">Press Publicity Report<br>
              </font>
              From: <?= $_REQUEST['fe_desde'] ?> to <?= $_REQUEST['fe_hasta'] ?>
            </div></td>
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

// filtar solo datos del usuario o de admin
if ( @$_SESSION['admin'] != 1) {
$wsql = "(noticias.id_usuario = $_SESSION[id_usuario] OR noticias.id_usuario IS NULL) AND (noticias_clientes.id_cliente = $_SESSION[id_cliente]) AND";
}

// SQL medios
if ( isset($_REQUEST['id_medio']) ){
$msql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_medio']); $i++) {
	$msql .= " (noticias.id_medio = ".$_REQUEST['id_medio'][$i]." ) OR";
	};
$msql = substr($msql,0,strlen($msql)-2);
$msql .= " )";
$wsql .= $msql." AND";
}

// SQL fechas
$fe_desde = (empty($_REQUEST['fe_desde'])) ? '' : fecha_sql($_REQUEST['fe_desde']);
$fe_hasta = (empty($_REQUEST['fe_hasta'])) ? '' : fecha_sql($_REQUEST['fe_hasta']);
if ( $fe_desde != "" and $fe_hasta != "" ) {
	$wsql .= " (noticias.fecha BETWEEN '$fe_desde' AND '$fe_hasta') AND";
} elseif ($fe_desde != "") {
	$wsql .= " (noticias.fecha > '$fe_desde') AND";
} elseif ($fe_hasta != "") {
	$wsql .= " (noticias.fecha < '$fe_hasta') AND";
} else { };


// SQL instituciones
if ( isset($_REQUEST['id_ins']) ){
$insql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_ins']); $i++) {
	$insql .= " (noticias_instituciones.id_institucion = ".$_REQUEST['id_ins'][$i]." ) OR";
	};
$insql = substr($insql,0,strlen($insql)-2);
$insql .= " )";
$wsql .= $insql." AND";
}

$wsql = substr($wsql,0,strlen($wsql)-3);
if ( $wsql != "" ) $wsql = "WHERE " . $wsql;

// echo $wsql;

// Chequeamos si produce resultados


$sqla = "SELECT noticias.id_noticia FROM noticias
LEFT OUTER JOIN noticias_instituciones ON (noticias.id_noticia = noticias_instituciones.id_noticia)
LEFT OUTER JOIN noticias_clientes ON (noticias.id_noticia = noticias_clientes.id_noticia)
$wsql";

// echo $sqla;

$rs = $conn->query($sqla);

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
    Favor pruebe de nuevo <a href="reporte_prensa_noticias.php">Press Publicity Report</a></p></td>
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
    <td class="ewTableTitle">
    <?php if ( isset($_REQUEST['tono']) ) {?>
    <div align="center"><strong>Tono</strong></div>
    <?php } ?>
    </td>
    <td class="ewTableTitle"><div class="tit-tb-rep"><div class="no-print">Ver</div></div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Fecha</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Medio</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Seccion</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Titular</div>    </td>
    <td class="ewTableTitle"><div align="center" class="tit-tb-rep">Pag.</div></td>
    <td class="ewTableTitle"><div align="center" class="tit-tb-rep">Color</div></td>
    <td class="ewTableTitle"><div align="center" class="tit-tb-rep">Tama&ntilde;o</div></td>
    <td class="ewTableTitle"><div class="tit-tb-rep">Valor</div></td>
  </tr>
<?php 
$gins = array();
$gcos = array();
$totalg = 0;

// BUSCAMOS LOS NOMBRES DE LS INSITUCIONES
$sqli = "SELECT DISTINCT noticias_instituciones.id_institucion, instituciones.institucion
  FROM noticias
  LEFT OUTER JOIN noticias_instituciones ON (noticias.id_noticia = noticias_instituciones.id_noticia)
  LEFT OUTER JOIN noticias_clientes ON (noticias.id_noticia = noticias_clientes.id_noticia)
  INNER JOIN instituciones ON (noticias_instituciones.id_institucion = instituciones.id_institucion)
  $wsql ";

// echo $sqli;

$rsi = $conn->query($sqli);
while ($row_rsi = $rsi->fetch_assoc()) {;
$id_institucion = $row_rsi['id_institucion'];

$gins[] = $row_rsi['institucion'];
?>
  <tr>
    <td colspan="10" bgcolor="#FFFFFF"><strong><?php echo $row_rsi['institucion'] ?></strong></td>
  </tr>
<?php 
$total = 0;
$pos = 0;
$bal = 0;
$neg = 0;

$sql = "SELECT noticias.id_noticia, noticias.id_medio, noticias.id_usuario, noticias.id_grupo, noticias.id_cliente2, noticias.fecha, noticias.titulo, noticias.resumen, noticias.id_noticia_resumen, noticias.seccion, noticias.fuente, noticias.genero, noticias.titular, noticias.agregada, medios.nombre, noticias_analisis.direccion AS tono 
	FROM noticias 
    	INNER JOIN medios ON (noticias.id_medio = medios.id_medio)
	LEFT OUTER JOIN noticias_instituciones ON (noticias.id_noticia = noticias_instituciones.id_noticia)
	LEFT OUTER JOIN noticias_clientes ON (noticias.id_noticia = noticias_clientes.id_noticia)
	LEFT OUTER JOIN noticias_analisis ON (noticias.id_noticia = noticias_analisis.id_noticia) AND (noticias_analisis.id_usuario = ".$_SESSION['id_usuario'].")
	$wsql
	AND (noticias_instituciones.id_institucion = $id_institucion )
	GROUP BY noticias.id_noticia, noticias.id_medio, noticias.id_usuario, noticias.id_grupo, noticias.id_cliente2, noticias.fecha, noticias.titulo, noticias.resumen, noticias.id_noticia_resumen, noticias.seccion, noticias.fuente, noticias.genero, noticias.titular, noticias.agregada, medios.nombre, noticias_analisis.direccion, noticias.fecha, medios.medio, noticias_instituciones.id_institucion	
	ORDER BY fecha DESC, medio";

// echo $sql;

$rs = $conn->query($sql);
echo $conn->error;
while ($row_rs = $rs->fetch_assoc()) {;

switch ($row_rs['tono']) {;
 case "p":
 $pos = $pos + 1;
 break;
 case "b":
 $bal = $bal + 1;
 break; 
 case "n":
 $neg = $neg + 1;
 break;  
}; 

// datos de paginas
$rsp = $conn->query("SELECT * FROM noticias_paginas WHERE id_noticia =". $row_rs['id_noticia']);
if ($rsp->num_rows > 1) { $sep = "<br>";} else {$sep = "";};
?>
  <tr>
    <td class="tb-bg-in"><div align="center">
	<?php if ( isset($_REQUEST['tono']) ) {?>
	<?php echo tono_img($row_rs['tono']) ?></div>
    <?php }?>
    </td>
    <td class="tb-bg-in"><div class="no-print"><div align="center"><a href="noticiasview.php?id_noticia=<?php echo $row_rs['id_noticia'] ?>" target="_blank">ver</a></div></div></td>
    <td class="tb-bg-in"><div align="center"><?php echo fecha($row_rs['fecha']) ?></div></td>
    <td class="tb-bg-in"><?php echo $row_rs['nombre'] ?></td>
    <td class="tb-bg-in"><?php echo $row_rs['seccion'] ?>&nbsp;</td>
    <td class="tb-bg-in"><?php echo $row_rs['titulo'] ?></td>
    <td nowrap class="tb-bg-in"><div align="center">
      <?
	while ($row_rsp = $rsp->fetch_assoc()) {;
	echo $row_rsp['pagina'].$sep;
	}; ?>
    </div></td>
    <td nowrap class="tb-bg-in">
	<?php $rsp->data_seek(0);
	while ($row_rsp = $rsp->fetch_assoc()) {;
	echo $color_anu[$row_rsp['color']].$sep;
	};  ?>	</td>
    <td nowrap class="tb-bg-in"><div align="center">
      <?php $rsp->data_seek(0);
	while ($row_rsp = $rsp->fetch_assoc()) {;
	echo pulcol_t($row_rsp["espacio_tipo"], $row_rsp["espacio"], $row_rsp["pulgadas"]).$sep;
	};  ?>
    </div></td>
    <td class="tb-bg-in"><div align="right">
<?php 
$rsp->close();

$rsc = $conn->query("SELECT SUM(costo) AS costo FROM noticias_paginas
  WHERE (noticias_paginas.id_noticia = ".$row_rs['id_noticia'].")
  GROUP BY id_noticia");
$row_rsc = $rsc->fetch_assoc();
$costo = $row_rsc['costo'];
$rsc->close();

$total = $total + $costo;
?>
<?= numero($costo,2) ?>
	</div></td>
  </tr>
<?php }; $rs->close();?>
  <tr>
    <td colspan="9" class="tb-bg-sep"><div align="right"><strong>Total:</strong></div></td>
    <td class="tb-bg-sep"><div align="right"><strong><?= numero($total,2) ?></strong></div></td>
  </tr>
  <?php if ( isset($_REQUEST['tono']) ) {?>
  <tr>
    <td colspan="10" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="50%"><span class="tb-bg-in"><img src="reporte_pn_tono_gbarras.php?value[]=<?php echo $pos ?>&value[]=<?php echo $bal ?>&value[]=<?php echo $neg ?>"></span></td>
        <td width="50%"><span class="tb-bg-in"><img src="reporte_pn_tono_gpie.php?value[]=<?php echo $pos ?>&value[]=<?php echo $bal ?>&value[]=<?php echo $neg ?>"></span></td>
      </tr>
    </table></td>
  </tr>
<?php } ?>
<?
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
    <td class="tb-bg-in"><img src="reporte_pn_gbarras.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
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
    <td class="tb-bg-in"><img src="reporte_pn_gpie.php?<?= $_SERVER['QUERY_STRING'] ?>"></td>
  </tr>
</table>
</body>
</html>
<?php $conn->close();?>
