<?
include "lib/jpgraph/jpgraph.php";
include "lib/jpgraph/jpgraph_pie.php";

$arr_color = array("#66CC66","#0099FF");
$labels = array("Publicity","Competitive");
$values = $_REQUEST['value'];

$p1 = new PiePlot($values);
$p1->SetLegends($labels);
$p1->SetSliceColors($arr_color);
$p1->SetCenter(0.3,0.6);

$graph = new PieGraph(350,200,"auto");
$graph->SetScale("textlin");
$graph->SetMarginColor("#FFFFFF");
$graph->SetMargin(60,40,60,60);
$graph->Add($p1);
$graph->Stroke();

?>


