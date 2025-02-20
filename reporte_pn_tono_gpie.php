<?
include "lib/jpgraph/jpgraph.php";
include "lib/jpgraph/jpgraph_pie.php";

$arr_color = array("#990000","#003399","#339900");
$labels = array("Positivas","Balanceadas","Negativas");
$values = $_REQUEST['value'];

$p1 = new PiePlot($values);
$p1->SetLegends($labels);
$p1->SetSliceColors($arr_color);
$p1->SetCenter(0.3,0.5);

$graph = new PieGraph(350,200,"auto");
$graph->SetScale("textlin");
$graph->SetMarginColor("#FFFFFF");
$graph->SetMargin(60,40,60,60);
$graph->Add($p1);
$graph->Stroke();

?>


