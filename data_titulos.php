<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
header('Content-type: text/plain');
$query = $_GET['query'];
$ret = "";
$rs = $conn->query("SELECT titulo FROM noticias WHERE titulo LIKE '$query%' ORDER BY titulo");
while ($row_rs = $rs->fetch_assoc()) {;
$ret .=  utf8_encode($row_rs['titulo']) ."\n";
}; $rs->close();
$conn->close();
echo $ret;
?>