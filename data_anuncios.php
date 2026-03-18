<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

	header('Content-type: text/plain');
	$query = $_GET['query'];

$ret = "";
	
$rs = $conn->query("SELECT * FROM radio_anuncios WHERE version LIKE '$query%' ORDER BY version");
while ($row_rs = $rs->fetch_assoc()) {;

$ret .=  utf8_encode($row_rs['version']) ."\n";

}; $rs->close();
$conn->close();

echo $ret;
?>