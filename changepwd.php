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
if (!IsLoggedIn() || IsSysAdmin()) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php
if (@$_POST["submit"] != "") {
	$bValidPwd = False;
	$bPwdUpdated = False;

	// Setup variables
	$sUsername = CurrentUserName();
	$sOPwd = @$_POST["opwd"];
	$sNPwd = @$_POST["npwd"];
	$sCPwd = @$_POST["cpwd"];
	if ($sNPwd == $sCPwd) {
		$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
		$sFilter = "(`usuario` = '" . AdjustSql($sUsername) . "')";
		$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
		$rs = phpmkr_query($sSql, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		if (phpmkr_num_rows($rs) > 0) {
			$row = phpmkr_fetch_array($rs);
			if ($sOPwd == $row["clave"]) {
				$sSql = "UPDATE `usuarios_admin`";
				$sSql .= " SET `clave` = '" . $sNPwd . "'";
				$sSql .= " WHERE `usuario` = '" . $sUsername . "'";
				phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
				$bValidPwd = true;
				$bPwdUpdated = true;
			}
		}
		phpmkr_free_result($rs);
		phpmkr_db_close($conn);
	}
	if ($bPwdUpdated) {
		$_SESSION[ewSessionMessage] = "Contraseña cambiada";
		header("Location: index.php");
		exit();		
	}
} else {
	$bValidPwd = true;
}
?>
<?php include ("header.php") ?>
<script type="text/javascript" src="ewp.js"></script>
<script type="text/javascript">
<!-- start JavaScript
function  EW_checkMyForm(EW_this) {
if  (!EW_hasValue(EW_this.opwd, "TEXT" )) {
            if  (!EW_onError(EW_this, EW_this.opwd, "TEXT", "Por favor ingrese contraseña"))
                return false;
        }
if  (!EW_hasValue(EW_this.npwd, "TEXT" )) {
            if  (!EW_onError(EW_this, EW_this.npwd, "TEXT", "Por favor ingrese contraseña"))
                return false;
        }
if  (EW_this.npwd.value != EW_this.cpwd.value) {
            if  (!EW_onError(EW_this, EW_this.cpwd, "TEXT", "Contraseñas no coinciden"))
                return false;
        }
return true;
}

// end JavaScript -->
</script>
<?php if (!$bValidPwd) { ?>
<p><span class="phpmaker" style="color: Red;">Contraseña Inválida</span></p>
<?php } ?>
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="ewTableTitle">
  <tr>
    <td>Cambiar Contrase&ntilde;a </td>
  </tr>
</table>
<form action="changepwd.php" method="post" onSubmit="return EW_checkMyForm(this);">
<table width="100%" border="0" cellpadding="4" cellspacing="0">
	<tr>
		<td width="20%" class="ewTableHeader"><span class="phpmaker">Contraseña Anterior</span></td>
		<td class="ewTableAltRow"><span class="phpmaker">
	  <input type="password" name="opwd" size="20"></span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span class="phpmaker">Nueva Contraseña</span></td>
		<td class="ewTableAltRow"><span class="phpmaker">
	  <input type="password" name="npwd" size="20"></span></td>
	</tr>
	<tr>
		<td class="ewTableHeader"><span class="phpmaker">Confirmar Contraseña</span></td>
		<td class="ewTableAltRow"><span class="phpmaker">
	  <input type="password" name="cpwd" size="20"></span></td>
	</tr>
	<tr>
		<td class="ewTableHeader">&nbsp;</td>
		<td class="ewTableHeader"><span class="phpmaker">
	  <input type="submit" name="submit" value="Cambiar Contraseña"></span></td>
	</tr>
</table>
</form>
<br>
<?php include ("footer.php") ?>
