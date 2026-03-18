<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

	header('Content-type: text/plain');
	$query = $_GET['query'];

$ret = "";
	
$rs = $conn->query("SELECT nombre, cargo FROM autoridades WHERE (nombre LIKE '%$query%') OR (cargo LIKE '%$query%')


ORDER BY nombre");
while ($row_rs = $rs->fetch_assoc()) {;

$ret .=  $row_rs['nombre'].",".$row_rs['cargo']."\n";

}; $rs->close();
$conn->close();

echo $ret;
?>