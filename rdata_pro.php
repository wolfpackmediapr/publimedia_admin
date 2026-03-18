<?
header("Cache-Control: no-store, no-cache, must-revalidate");
header('Content-Type: text/xml');
printf("<%sxml version=\"1.0\" encoding=\"UTF-8\"%s>\n","?","?");
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

?>
<data>
<?php $rs = $conn->query("SELECT * FROM instituciones_pro WHERE id_institucion_cat = $_REQUEST[id_cat] ORDER BY producto");
while ($row_rs = $rs->fetch_assoc()) {;?>
  <item>
    <id><?php echo $row_rs["id_institucion_pro"];?></id>
	<name><?php echo htmlspecialchars( utf8_encode($row_rs["producto"]) );?></name>
  </item>
<?php }; $rs->close();?>
</data>
<?php $conn->close(); ?>



