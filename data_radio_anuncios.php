<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

	header('Content-type: text/plain');
	$query = $_GET['query'];

$ret = "";
	
$rs = $conn->query("SELECT 
  CONCAT(producto, ' - ', version) AS prover
  FROM radio_anuncios
  WHERE producto LIKE '$query%' ORDER BY producto");
while ($row_rs = $rs->fetch_assoc()) {;

$ret .=  utf8_encode($row_rs['prover']) ."\n";

}; $rs->close();
$conn->close();

echo $ret;
?>