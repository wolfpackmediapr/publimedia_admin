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



// Total
$rs = $conn->query("SELECT 
  SUM(radio_anuncios_pautas.costo) AS totalg
  FROM radio_anuncios
  LEFT OUTER JOIN radio_anuncios_clientes ON (radio_anuncios.id_radio_anuncio = radio_anuncios_clientes.id_radio_anuncio)
  INNER JOIN radio_anuncios_pautas ON (radio_anuncios.id_radio_anuncio = radio_anuncios_pautas.id_radio_anuncio)
 $wsql");
$row_rs = $rs->fetch_assoc();
$totalg = $row_rs['totalg'];
$rs->close();

$sqlt = "SELECT 
  instituciones.institucion, instituciones.nom_corto,
  SUM(radio_anuncios_pautas.costo) AS total
FROM
  radio_anuncios
  INNER JOIN instituciones ON (radio_anuncios.id_institucion = instituciones.id_institucion)
  LEFT OUTER JOIN radio_anuncios_clientes ON (radio_anuncios.id_radio_anuncio = radio_anuncios_clientes.id_radio_anuncio)
  INNER JOIN radio_anuncios_pautas ON (radio_anuncios.id_radio_anuncio = radio_anuncios_pautas.id_radio_anuncio)
  $wsql
  GROUP BY instituciones.institucion";
  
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


