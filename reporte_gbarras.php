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

$fe_desde = (empty($_REQUEST['fe_desde'])) ? '' : fecha_sql($_REQUEST['fe_desde']);
$fe_hasta = (empty($_REQUEST['fe_hasta'])) ? '' : fecha_sql($_REQUEST['fe_hasta']);
$tema = (empty($_REQUEST['tema'])) ? '' : $_REQUEST['tema'];
$id_institucion = (empty($_REQUEST['id_institucion'])) ? '' : $_REQUEST['id_institucion'];
$id_institucion_cat = (empty($_REQUEST['id_institucion_cat'])) ? '' : $_REQUEST['id_institucion_cat'];

$wsql = "";
if ( @$_SESSION['admin'] != 1) {
$wsql .= "(anuncios_clientes.id_cliente = ".$_SESSION['id_cliente'].") AND";
}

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

$sqlt = "SELECT sum(costo) AS total, instituciones.institucion, instituciones.nom_corto
	FROM anuncios
	INNER JOIN instituciones ON (anuncios.id_institucion = instituciones.id_institucion)
	LEFT OUTER JOIN anuncios_clientes ON (anuncios.id_anuncio = anuncios_clientes.id_anuncio)
	$wsql
	GROUP BY instituciones.institucion ORDER BY total DESC";
$rs = $conn->query($sqlt);
while ($row_rs = $rs->fetch_assoc()) {;

// Abrevia nombre
if ($row_rs['nom_corto'] != "") {
$ins = $row_rs['nom_corto'];
} else {
$ins = substr($row_rs['institucion'], 0, 20);
}

$datay[] = $row_rs['total'];
$datax[] = $ins;
}; $rs->close();
$conn->close();

$bplot = new BarPlot($datay);
$bplot->SetFillColor($arr_color);
$bplot->SetFillColor($arr_color);


$graph = new Graph(700,400,"auto");
$graph->SetScale("textlin");
$graph->SetMarginColor("#FFFFFF");
$graph->SetMargin(60,40,60,150);
//$graph->title->Set("Titulo");
$graph->xaxis-> SetTickLabels($datax);
$graph->xaxis->SetLabelAngle(90);
$graph->SetTickDensity(TICKD_DENSE,TICKD_DENSE); 
$graph->Add($bplot);
$graph->Stroke();
?>


