<?
if (!isset($_SESSION)) {
  session_start();
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="refresh" content="600">
<title>Panel de Control</title>
<link href="panel.css" rel="stylesheet" type="text/css">
</head>
<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="100%"  border="0" cellpadding="0" cellspacing="0" background="images/sup_fondo.jpg">
  <tr>
    <td width="330" height="55"><img src="images/sup_logo.jpg" width="300" height="55"></td>
    <td valign="bottom"><table style="color:#FFFFFF;" width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#999999">
      <tr>
        <td><table border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td><img src="images/sup_esq.jpg" width="22" height="22"></td>
            <td>Usuario:&nbsp;<strong><?= $_SESSION['raytrackings_admin_status_UserName'] ?></strong></td>
            </tr>
        </table></td>
        <td><table border="0" align="right" cellpadding="0" cellspacing="0">
          <tr>
            <td nowrap><a href="changepwd.php" target="cont" class="menu"><img src="images/sup_clave.jpg" width="22" height="22" class="icon"> Cambiar Contrase&ntilde;a</a> </td>
            <td width="10">&nbsp;</td>
            <td nowrap><a href="logout.php" target="_top" class="menu"><img src="images/sup_salir.jpg" width="22" height="22" class="icon"> Salir</a> </td>
            <td width="10">&nbsp;</td>
            <td nowrap><a href="manual.php" target="cont" class="menu"><img src="images/sup_ayuda.jpg" width="22" height="22" class="icon"> Ayuda</a></td>
            <td width="10">&nbsp;</td>
          </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
</table>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td bgcolor="#666666"><img src="images/spacer.gif" width="5" height="5"></td>
  </tr>
</table>
</body>
</html>
