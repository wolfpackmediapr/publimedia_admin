<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

	header('Content-type: text/plain');
	$query = $_GET['query'];

$ret = "";
	
$rs = $conn->query("SELECT * FROM radio_programas WHERE programa LIKE '$query%' ORDER BY programa");
while ($row_rs = $rs->fetch_assoc()) {;

$ret .=  utf8_encode($row_rs['programa']) ."\n";

}; $rs->close();
$conn->close();

echo $ret;
?>