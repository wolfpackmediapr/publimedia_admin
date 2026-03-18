<?
if (!isset($_SESSION)) {
  session_start();
}

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';
include "lib/jpgraph/jpgraph.php";
include "lib/jpgraph/jpgraph_bar.php";



$arr_color = array("#0099FF","#66CC66","#CD6AC0","#FF5904","#996600","#CCCC00","#999999","#0099CC","#FF0000",
"#006F00","#0099FF","#FF66CC","#669966","#7C7CB4","#FF9933","#9900FF","#99FFCC","#CCCCFF","#669900","#1941A5");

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
$rs = $conn->query("SELECT noticias.id_noticia FROM noticias
LEFT OUTER JOIN noticias_instituciones ON (noticias.id_noticia = noticias_instituciones.id_noticia)
LEFT OUTER JOIN noticias_clientes ON (noticias.id_noticia = noticias_clientes.id_noticia)
$wsql");
echo $conn->error;
$total_reg = $rs->num_rows;
$rs->close();

$gins = array();
$gcos = array();

// Iteramos por instituciones
$sqli = "SELECT DISTINCT noticias_instituciones.id_institucion, instituciones.institucion, instituciones.nom_corto
  FROM noticias
  LEFT OUTER JOIN noticias_instituciones ON (noticias.id_noticia = noticias_instituciones.id_noticia)
  LEFT OUTER JOIN noticias_clientes ON (noticias.id_noticia = noticias_clientes.id_noticia)
  INNER JOIN instituciones ON (noticias_instituciones.id_institucion = instituciones.id_institucion)
  $wsql ";
$rsi = $conn->query($sqli);
while ($row_rsi = $rsi->fetch_assoc()) {;
$id_institucion = $row_rsi['id_institucion'];

// Abrevia nombre
if ($row_rsi['nom_corto'] != "") {
$ins = $row_rsi['nom_corto'];
} else {
$ins = substr($row_rsi['institucion'], 0, 20);
}

$gins[] = $ins;

$total = 0;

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

$rs = $conn->query($sql);
echo $conn->error;
while ($row_rs = $rs->fetch_assoc()) {;

$rsc = $conn->query("SELECT SUM(costo) AS costo FROM noticias_paginas
  WHERE (noticias_paginas.id_noticia = ".$row_rs['id_noticia'].")
  GROUP BY id_noticia");
$row_rsc = $rsc->fetch_assoc();
$costo = $row_rsc['costo'];
$rsc->close();

$total = $total + $costo;


}; $rs->close();

$gcos[] = $total;
}; $rsi->close();


$bplot = new BarPlot($gcos);
$bplot->SetFillColor($arr_color);

$graph = new Graph(700,400,"auto");
$graph->SetScale("textlin");
$graph->SetMarginColor("#FFFFFF");
$graph->SetMargin(60,40,60,150);
//$graph->title->Set("Titulo");
$graph->xaxis-> SetTickLabels($gins);
$graph->xaxis->SetLabelAngle(90);
$graph->SetTickDensity(TICKD_DENSE,TICKD_DENSE); 
$graph->Add($bplot);
$graph->Stroke();
?>


