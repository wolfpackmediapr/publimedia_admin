<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

	header('Content-type: text/plain');
	$query = $_GET['query'];

$ret = "";
	
$rs = $conn->query("SELECT * FROM instituciones WHERE institucion LIKE '%$query%' ORDER BY institucion");
while ($row_rs = $rs->fetch_assoc()) {;

$ret .=  utf8_encode($row_rs['institucion']) ."\n";

}; $rs->close();
$conn->close();

echo $ret;
?>