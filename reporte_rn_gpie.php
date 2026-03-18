<?
if (!isset($_SESSION)) {
  session_start();
}

require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';
include "lib/jpgraph/jpgraph.php";
include "lib/jpgraph/jpgraph_pie.php";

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
  echo "<br/> Debe seleccionar al menos una instituci�n";  die;
}


// consulta
$wsql = "";

// por cliente
if ( @$_SESSION['admin'] != 1) {
$wsql = "(radio_clientes.id_cliente = $_SESSION[id_cliente]) AND";
}

// SQL medios
if ( isset($_REQUEST['id_medio']) ){
$msql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_medio']); $i++) {
	$msql .= " (radio.id_medio = ".$_REQUEST['id_medio'][$i]." ) OR";
	};
$msql = substr($msql,0,strlen($msql)-2);
$msql .= " )";
$wsql .= $msql." AND";
}

// SQL fechas
$fe_desde = (empty($_REQUEST['fe_desde'])) ? '' : fecha_sql($_REQUEST['fe_desde']);
$fe_hasta = (empty($_REQUEST['fe_hasta'])) ? '' : fecha_sql($_REQUEST['fe_hasta']);
if ( $fe_desde != "" and $fe_hasta != "" ) {
	$wsql .= " (radio.fecha BETWEEN '$fe_desde' AND '$fe_hasta') AND";
} elseif ($fe_desde != "") {
	$wsql .= " (radio.fecha > '$fe_desde') AND";
} elseif ($fe_hasta != "") {
	$wsql .= " (radio.fecha < '$fe_hasta') AND";
} else { };


// SQL instituciones
if ( isset($_REQUEST['id_ins']) ){
$insql = "( ";
	for ($i = 0; $i < sizeof($_REQUEST['id_ins']); $i++) {
	$insql .= " (radio_instituciones.id_institucion = ".$_REQUEST['id_ins'][$i]." ) OR";
	};
$insql = substr($insql,0,strlen($insql)-2);
$insql .= " )";
$wsql .= $insql." AND";
}

$wsql = substr($wsql,0,strlen($wsql)-3);
if ( $wsql != "" ) $wsql = "WHERE " . $wsql;

// echo $wsql;

// Chequeamos si produce resultados
$rs = $conn->query("SELECT radio.id_radio FROM radio
LEFT OUTER JOIN radio_instituciones ON (radio.id_radio = radio_instituciones.id_radio)
LEFT OUTER JOIN radio_clientes ON (radio.id_radio =radio_clientes.id_radio)
$wsql");
echo $conn->error;
$total_reg = $rs->num_rows;
$rs->close();


// echo "primero<br>";
// echo "SELECT radio.id_radio FROM radio
// LEFT OUTER JOIN radio_instituciones ON (radio.id_radio = radio_instituciones.id_radio)
// LEFT OUTER JOIN radio_clientes ON (radio.id_radio =radio_clientes.id_radio)
// $wsql";

$gins = array();
$gcos = array();
$totalg = 0;

// Iteramos por instituciones
$sqli = "SELECT DISTINCT radio_instituciones.id_institucion, instituciones.institucion
FROM radio
LEFT OUTER JOIN radio_instituciones ON (radio.id_radio = radio_instituciones.id_radio)
LEFT OUTER JOIN radio_clientes ON (radio.id_radio =radio_clientes.id_radio)
INNER JOIN instituciones ON (radio_instituciones.id_institucion = instituciones.id_institucion)
$wsql ";
// echo "segundo<br>";
// echo $sqli;
$rsi = $conn->query($sqli);
while ($row_rsi = $rsi->fetch_assoc()) {;
$id_institucion = $row_rsi['id_institucion'];

$gins[] = $row_rsi['institucion'];

$total = 0;
$sql = "SELECT radio.id_radio, radio.id_medio, radio.fecha, radio.programa, radio.periodista, radio.tiempo_desde, radio.tiempo_hasta, radio.tiempo_total, radio.resumen, radio.id_radio_resumen, radio.costo, radio.tarifa, medios.nombre, costo, radio_analisis.direccion AS tono FROM radio
    	INNER JOIN medios ON (radio.id_medio = medios.id_medio)
	LEFT OUTER JOIN radio_instituciones ON (radio.id_radio = radio_instituciones.id_radio)
	LEFT OUTER JOIN radio_clientes ON (radio.id_radio =radio_clientes.id_radio)
	LEFT OUTER JOIN radio_analisis ON (radio.id_radio =radio_analisis.id_radio) AND (radio_analisis.id_usuario = ".$_SESSION['id_usuario'].")
	$wsql AND (radio_instituciones.id_institucion = $id_institucion )
	GROUP BY id_radio, id_medio, fecha, programa, periodista, tiempo_desde, tiempo_hasta, tiempo_total, resumen, id_radio_resumen, costo, tarifa, medios.nombre, costo, radio_analisis.direccion";
  // echo "tercero<br>";
  // echo $sql;
$rs = $conn->query($sql);
echo $conn->error;
while ($row_rs = $rs->fetch_assoc()) {;
$costo = $row_rs['costo'];
$total = $total + $costo;

}; $rs->close();
$gcos[] = $total;
}; $rsi->close();


$p1 = new PiePlot($gcos);
$p1->SetLegends($gins);
$p1->SetSliceColors($arr_color);
$p1->SetCenter(0.3,0.6);


$graph = new PieGraph(700,400,"auto");
$graph->SetScale("textlin");
$graph->SetMarginColor("#FFFFFF");
$graph->SetMargin(60,40,60,60);
$graph->Add($p1);
$graph->Stroke();

?>
