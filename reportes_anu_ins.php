<?
header("Cache-Control: no-store, no-cache, must-revalidate");
printf("<%sxml version=\"1.0\" encoding=\"UTF-8\"%s>\n","?","?");
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

?>
<data>
  <item>
<?php $rs = $conn->query("SELECT * FROM instituciones WHERE id_institucion_cat = $_REQUEST[id_cat] ORDER BY institucion");
while ($row_rs = $rs->fetch_assoc()) {;?>
    <id><?php echo $row_rs["institucion"];?></id>
	<name><?php echo htmlspecialchars( utf8_encode($row_rs["institucion"]) );?></name>
<?php }; $rs->close();?>
  </item>
</data>
<?php $conn->close(); ?>



