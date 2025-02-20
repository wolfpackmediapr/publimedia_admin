<?php
session_start();
ob_start();

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0

include ("ewconfig.php");
include ("db.php");
include ("advsecu.php");
if (!IsLoggedIn()) {
	ob_end_clean();
	echo '<script type="text/javascript"> parent.location="login.php" </script>';
	exit();
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN" "http://www.w3.org/TR/html4/frameset.dtd">
<html>
<head>
<title>Panel de Control</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<frameset rows="60,*" cols="*" frameborder="NO" border="0" framespacing="0">
  <frame src="sup.php" name="sup" id="sup" frameborder="no" scrolling="NO" noresize marginwidth="0" marginheight="0">
  <frameset cols="150,*" frameborder="no" border="0" framespacing="0">
    <frame src="menu.php" name="menu" id="menu" frameborder="no" scrolling="auto" noresize marginwidth="0" marginheight="0">
    <frame src="home.php" name="cont" id="cont" frameborder="no" noresize marginwidth="5" marginheight="5">
  </frameset>
</frameset>
<noframes><body>

</body></noframes>
</html>
