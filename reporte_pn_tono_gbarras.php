<?
include "lib/jpgraph/jpgraph.php";
include "lib/jpgraph/jpgraph_bar.php";

$arr_color = array("#339900","#003399","#990000");
$labels = array("Positivas","Balanceadas","Negativas");
$values = $_REQUEST['value'];

$bplot = new BarPlot($values);
$bplot->SetFillColor($arr_color);

$graph = new Graph(350,200,"auto");
$graph->SetScale("textlin");
$graph->SetMarginColor("#FFFFFF");
$graph->SetMargin(60,40,20,30);
$graph->xaxis-> SetTickLabels($labels);
$graph->SetTickDensity(TICKD_DENSE,TICKD_DENSE); 
$graph->Add($bplot);
$graph->Stroke();
?>


