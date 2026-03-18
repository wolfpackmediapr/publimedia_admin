<?
//header("Cache-Control: no-store, no-cache, must-revalidate");
header('Content-Type: text/xml');
printf("<%sxml version=\"1.0\" encoding=\"UTF-8\"%s>\n","?","?");
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';

?>
<data>
<?php $rs = $conn->query("SELECT * FROM instituciones_cat ORDER BY categoria");
while ($row_rs = $rs->fetch_assoc()) {;?>
  <item>
    <id><?php echo $row_rs["id_institucion_cat"];?></id>
	<name><?php echo htmlspecialchars( utf8_encode($row_rs["categoria"]) );?></name>
	<url><?php echo "rdata_ins.php?id_cat=".$row_rs["id_institucion_cat"];?></url>
	<urlp><?php echo "rdata_pro.php?id_cat=".$row_rs["id_institucion_cat"];?></urlp>
  </item>
<?php }; $rs->close();?>
</data>
<?php $conn->close(); ?>



