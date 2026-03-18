<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

	header('Content-type: text/plain');
	$query = $_GET['query'];

$ret = "";
	
$rs = $conn->query("SELECT * FROM secciones WHERE seccion LIKE '$query%' ORDER BY seccion");
while ($row_rs = $rs->fetch_assoc()) {;

$ret .=  utf8_encode($row_rs['seccion']) ."\n";

}; $rs->close();
$conn->close();

echo $ret;
?>