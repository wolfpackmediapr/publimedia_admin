<?php 
if (!isset($_SESSION)) {
  session_start();
}

$fecha = (empty($_SESSION['fecha_resumen'])) ? date("m/d/Y") : $_SESSION['fecha_resumen'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title></title>
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>
<link href="raytrackings_admin.css" rel="stylesheet" type="text/css" />
<link href="panel.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" media="all" href="calendar/calendar-win2k-1.css" title="win2k-1" />
<script type="text/javascript" src="calendar/calendar.js"></script>
<script type="text/javascript" src="calendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="calendar/calendar-setup.js"></script>
</head>

<body>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td class="ewTableTitle"><table border="0" cellspacing="1" cellpadding="2">
	<form method="post" action="noticias_select_cont.php" target="sub_cont">
      <tr>
        <td width="50">Resumen:</td>
        <td><input name="resumen" type="text" class="form-txt" id="resumen" size="50" maxlength="100" /></td>
        <td>Fecha:</td>
        <td><input name="fecha" type="text" class="form-txt" id="fecha" size="8" maxlength="100" value="<?= $fecha ?>" /></td>
        <td><button type="submit" name="btnAction" id="btnAction" value="Buscar" ><img src="images/search.gif" width="16" height="16" border="0" class="icon" />Buscar</button></td>
      </tr>
	  <input type="hidden" name="fn" value="<?= $_REQUEST['fn'] ?>" />
	  </form>
    </table></td>
  </tr>
</table>
</body>
</html>
