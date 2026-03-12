<?php 
session_start();
ob_start();
?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include ("ewconfig.php") ?>
<?php include ("db.php") ?>
<?php include ("advsecu.php") ?>
<?php 
ob_start();
ob_end_clean();

if (IsLoggedIn()) {?>
<link href="panel.css" rel="stylesheet" type="text/css" />
<link href="raytrackings_admin.css" rel="stylesheet" type="text/css" />

<br>
<table width="300" border="0" align="center" cellpadding="3" cellspacing="0" class="ewTableTitle">
  <tr>
    <td><strong>Acceso denegado</strong></td>
  </tr>
</table>
<table width="300" border="0" align="center" cellpadding="4" cellspacing="1" class="ewTableAltRow">
  <tr>
    <td><img src="images/ico_lock.gif" width="32" height="32" /></td>
    <td>No tiene permisos para usar este modulo </td>
  </tr>
</table>

<?php
} else {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
