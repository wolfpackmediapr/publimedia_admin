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


$gins = array();
$gcos = array();

$totalg = 0;

// Iteramos por instituciones
$sqli = "SELECT DISTINCT tv_instituciones.id_institucion, instituciones.institucion, instituciones.nom_corto
FROM tv
LEFT OUTER JOIN tv_instituciones ON (tv.id_tv = tv_instituciones.id_tv)
LEFT OUTER JOIN tv_clientes ON (tv.id_tv = tv_clientes.id_tv)
INNER JOIN instituciones ON (tv_instituciones.id_institucion = instituciones.id_institucion)
$wsql $insql";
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


