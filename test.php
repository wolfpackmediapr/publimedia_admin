<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once "lib/common.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body><?= radio_tarifa(16, '2007/06/24', '10:30') ?>
</body>
</html>
<?php 
$conn->close();
?>