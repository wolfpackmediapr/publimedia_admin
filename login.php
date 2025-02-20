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
<?php include ("usuarios_admininfo.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php
LoadUserLevel(); // Load user level
if (@$_POST["submit"] != "") {
	$bValidPwd = false;

	// Setup variables
	$sUsername = @$_POST["username"];
	$sPassword = @$_POST["password"];
	if (ValidateUser($sUsername, $sPassword)) {

		// Write cookies
		$sLoginType = strtolower($_POST["rememberme"]);
		$expirytime = time() + 365*24*60*60; // change cookie expiry time here
		if ($sLoginType == "a") {
			setCookie(ewCookieAutoLogin, "autologin", $expirytime);
			setCookie(ewCookieUserName, $sUsername, $expirytime);
			setCookie(ewCookiePassword, TEAencrypt($sPassword, EW_RANDOM_KEY), $expirytime);
		} elseif ($sLoginType == "u") {
			setCookie(ewCookieAutoLogin, "rememberusername", $expirytime);
			setCookie(ewCookieUserName, $sUsername, $expirytime);
		} else {
			setCookie(ewCookieAutoLogin, "", $expirytime);
		}
		$_SESSION[ewSessionStatus] = "login";
		ob_end_clean();
		header("Location: frame.php");
		exit();
	} else {
		$_SESSION[ewSessionMessage] = "Identificación de Usuario o Contraseña Incorrecta";
	}
} else {
	if (IsLoggedIn()) {
		if ($_SESSION[ewSessionMessage] == "") {
			ob_end_clean();
			header("Location: index.php?log=1");
			exit();
		}
	} else { // Check auto login
		if (@$_COOKIE[ewCookieAutoLogin] == "autologin") {
			$sUsername = @$_COOKIE[ewCookieUserName] ;
			$sPassword = TEAdecrypt(@$_COOKIE[ewCookiePassword] , EW_RANDOM_KEY);
			if (ValidateUser($sUsername, $sPassword)) {
				ob_end_clean();
				header("Location: index.php?log=1");
				exit();
			}
		}
	}
}
?>
<html>
<head>
<title></title>
<link href="panel.css" rel="stylesheet" type="text/css" />
<link href="raytrackings_admin.css" rel="stylesheet" type="text/css" />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" /></head>
<body bgcolor="#666666">
<p>
  <script type="text/javascript" src="ewp.js"></script>
  <script type="text/javascript">
<!--
function EW_checkMyForm(EW_this) {
	if (!EW_hasValue(EW_this.username, "TEXT" )) {
		if  (!EW_onError(EW_this, EW_this.username, "TEXT", "Por favor ingrese una Identificación de Usuario"))
			return false;
	}
	if (!EW_hasValue(EW_this.password, "PASSWORD" )) {
		if (!EW_onError(EW_this, EW_this.password, "PASSWORD", "Por favor ingrese contraseña"))
			return false;
	}
	return true;
}

//-->
</script>
</p>
<p>&nbsp;</p>
<table border="0" align="center" cellpadding="2" cellspacing="1" bgcolor="#999999">
  <tr>
    <td bgcolor="#FFFFFF"><div align="center"><img src="../images/logo.jpg" width="309" height="55" /></div></td>
  </tr>
  <?php if (@$_SESSION[ewSessionMessage] != "") { ?>
  <tr>
    <td bgcolor="#F0F0F0"><p><span class="phpmaker" style="color: Red;"><?php echo $_SESSION[ewSessionMessage]; ?></span></p></td>
  </tr>
  <?php 	$_SESSION[ewSessionMessage] = ""; // Clear message
} ?>
  <tr>
    <td bgcolor="F0F0F0"><form action="login.php" method="post" onSubmit="return EW_checkMyForm(this);">
     <table border="0" cellspacing="0" cellpadding="4">
        <tr>
          <td colspan="2" align="center" ><span class="phpmaker">Administracion</span></td>
        </tr>
        <tr>
          <td><span class="phpmaker">Nombre de usuario</span></td>
          <td><span class="phpmaker">
            <input type="text" name="username" size="20" value="<?php echo @$_COOKIE[ewCookieUserName]; ?>" />
          </span></td>
        </tr>       <tr>
          <td><span class="phpmaker">Contrase&ntilde;a</span></td>
          <td><span class="phpmaker">
            <input type="password" name="password" size="20" />
          </span></td>
        </tr>
        <tr>
          <td colspan="2"><span class="phpmaker">
            <?php if (@$_COOKIE[ewCookieAutoLogin] == "autologin") { ?>
            <input type="radio" name="rememberme" value="a" checked="checked" />
            Ingresar autom&aacute;ticamente<br />
            <input type="radio" name="rememberme" value="u" />
            Guardar mi nombre de usuario<br />
            <input type="radio" name="rememberme" value="n" />
            Siempre preguntar por mi usuario y contrase&ntilde;a
            <?php } elseif (@$_COOKIE[ewCookieAutoLogin] == "rememberusername") { ?>
            <input type="radio" name="rememberme" value="a" />
            Ingresar autom&aacute;ticamente<br />
            <input type="radio" name="rememberme" value="u" checked="checked" />
            Guardar mi nombre de usuario<br />
            <input type="radio" name="rememberme" value="n" />
            Siempre preguntar por mi usuario y contrase&ntilde;a
            <?php } else { ?>
            <input type="radio" name="rememberme" value="a" />
            Ingresar autom&aacute;ticamente<br />
            <input type="radio" name="rememberme" value="u" />
            Guardar mi nombre de usuario<br />
            <input type="radio" name="rememberme" value="n" checked="checked" />
            Siempre preguntar por mi usuario y contrase&ntilde;a
            <?php } ?>
          </span></td>
        </tr>
        <tr>
          <td colspan="2" align="center"><span class="phpmaker">
            <input type="submit" name="submit" value="Ingresar" />
          </span></td>
        </tr>
      </table>
    </form></td>
  </tr>
</table>
<br>
<p><span class="phpmaker">
</span></p>
<?php

// Function to validate user
function ValidateUser($Username,$Password)
{
	$ValidateUser = false;
	$CaseSensitive = false; // Modify case sensitivity here

	// Check other users
	if (!$ValidateUser)	{
	$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
	$Username = (!get_magic_quotes_gpc()) ? addslashes($Username) : $Username;
	$sFilter = "(`usuario` = '" . AdjustSql($Username) . "')";
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$query = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($query) > 0) {
		$rs = phpmkr_fetch_array($query);
		if ($CaseSensitive) {
			$ValidateUser=($rs["clave"] == $Password);
		} else {
			$ValidateUser=(strtolower($rs["clave"]) == strtolower($Password));
		}
    if ($ValidateUser) {
			$_SESSION[ewSessionStatus] = "login";
			$_SESSION[ewSessionUserName] = $rs["usuario"];
			$_SESSION[ewSessionSysAdmin] = 0; // Non system admin
			$_SESSION[ewSessionUserLevel] = $rs["id_usuario_admin_nivel"]; // User Level
			$_SESSION['id_usuario'] = $rs["id_usuario_admin"];
			$_SESSION['idioma'] = 'es';
			$_SESSION['admin'] = '1';
		SetUpUserLevel();
    }
	}
	phpmkr_free_result($query);
	phpmkr_db_close($conn);
	}
	return $ValidateUser;
}
?>
<?php include ("footer.php") ?>
