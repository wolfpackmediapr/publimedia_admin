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
<?php include ("advsecu2.php") ?>
<?php
/*if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = CurrentUserLevelPriv("usuarios_niveles");
if (($ewCurSec & ewAllowAdmin) != ewAllowAdmin) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}*/
?>
<?php

// Initialize common variables
$x_id_usuario_nivel = NULL;
$ox_id_usuario_nivel = NULL;
$z_id_usuario_nivel = NULL;
$ar_x_id_usuario_nivel = NULL;
$ari_x_id_usuario_nivel = NULL;
$x_id_usuario_nivelList = NULL;
$x_id_usuario_nivelChk = NULL;
$cbo_x_id_usuario_nivel_js = NULL;
$x_nivel = NULL;
$ox_nivel = NULL;
$z_nivel = NULL;
$ar_x_nivel = NULL;
$ari_x_nivel = NULL;
$x_nivelList = NULL;
$x_nivelChk = NULL;
$cbo_x_nivel_js = NULL;
?>
<?php
if (!is_array($arTableName)) {
	$_SESSION[ewSessionMessage] = "No hay tablas generadas";
	ob_end_clean();
	header("Location: usuarios_niveleslist.php");
	exit();
}
$sAction = @$_POST["a_edit"];
if (($sAction == "") || ((is_null($sAction)))) {
	$sAction = "I";	// Display record
	$x_id_usuario_nivel = @$_GET["id_usuario_nivel"];
	if (($x_id_usuario_nivel == "") or ((is_null($x_id_usuario_nivel)))) {
		ob_end_clean();
		header("Location: usuarios_niveleslist.php");
		exit();
	}
	if ($x_id_usuario_nivel == "-1") {
		$sDisabled = " disabled='true'";
	} else {
		$sDisabled = "";
	}
} else {

	// Get fields from form
	$x_id_usuario_nivel = @$_GET["id_usuario_nivel"];
	for ($i=0; $i<count($arTableName); $i++) {
		$arPriv[] = @$_POST["Add"][$i] + @$_POST["Delete"][$i] + @$_POST["Edit"][$i] + @$_POST["List"][$i];
	}
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display
		SetUpUserLevelEx(-2); // Get all user level info
		break;
	case "U": // Update
		if (EditData($conn)) { // Update Record based on key
			$_SESSION[ewSessionMessage] = "Actualizacion exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: usuarios_niveleslist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<script type="text/javascript">
<!--
EW_LookupFn = "ewlookup.php"; // ewlookup file name
EW_AddOptFn = "ewaddopt.php"; // ewaddopt.php file name

//-->
</script>
<script type="text/javascript" src="ewp.js"></script>
<script language="javascript">
<!--
function EW_SelectAll(sCtrl, bChecked)	{
	for (i=0; i<document.userpriv.elements.length; i++) {
		var elm = document.userpriv.elements[i];
		if (elm.type == "checkbox" && elm.name.substr(0, sCtrl.length) == sCtrl) {
			elm.checked = bChecked;
		}
	}
}

//-->
</script>
<table width="100%" border="0" cellspacing="0" cellpadding="3">
  <tr>
    <td align="right"><button type="button" onclick="javascript:window.location='usuarios_niveleslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button></td>
  </tr>
</table>
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="ewTableTitle">
  <tr>
    <td>Permisos de Nivel de Cliente <strong><?php echo GetUserLevelName($x_id_usuario_nivel);?></strong></td>
  </tr>
</table>
<form name="userpriv" id="userpriv" action="userpriv2.php" method="post">
<input type="hidden" name="a_edit" value="U">
<!--  hidden tag for User Level ID -->
<input type="hidden" name="x_id_usuario_nivel" value="<?php echo $x_id_usuario_nivel;?>">
<table class="ewTable">
	<tr class="ewTableHeader">
      <td><span>Modulos</span></td>
	  <td><div align="center"><span><img src="images/list.gif" width="16" height="16" class="icon" /> Listar / <img src="images/search.gif" width="16" height="16" class="icon" /> Buscar / <img src="images/view.gif" width="16" height="16" class="icon" /> Ver</span></div></td>
	  <td><div align="center"><span><img src="images/add.gif" width="16" height="16" class="icon" /> Agregar</span></div></td>
	  <td><div align="center"><span><img src="images/edit.gif" width="16" height="16" class="icon" /> Editar</span></div></td>
	  <td><div align="center"><span><img src="images/delete.gif" width="16" height="16" class="icon" /> Borrar</span></div></td>
    </tr>
	<?php
		for ($i=0; $i<count($arTableName); $i++) {
			$TempPriv = GetUserLevelPrivEx($arTableName[$i], $x_id_usuario_nivel);
			$sItemRowClass = " class=\"ewTableRow\"";
			$sListTrJs = "";
			if ($i % 2 != 1) { // Display alternate color for rows
				$sItemRowClass = " class=\"ewTableAltRow\"";
			}
	?>
	<?php if ( !array_key_exists($arTableName[$i], $modulos_no_edit) ){ $no = 1; }else{ $no = 0; } ?>

	<tr<?php echo $sItemRowClass?> <?php echo $sListTrJs?>><!--  alt color as in other tables -->
		<td><span class="phpmaker"><?php echo $modulos[$arTableName[$i]]?></span></td>
		<td align="center"><input type="checkbox" name="List[<?php echo $i ?>]" value="8"
		<?php if (($TempPriv & ewAllowList) == ewAllowList) echo "checked"?><?php echo $sDisabled;?> /></td>
		<td align="center">
		<?php if ($no == 1) {?>
		<input type="checkbox" name="Add[<?php echo $i ?>]" value="1"
		<?php if (($TempPriv & ewAllowAdd) == ewAllowAdd) echo "checked"?><?php echo $sDisabled;?> />
		<?php } ?>
		</td>
		<td align="center">
		<?php if ($no == 1) {?>
		<input type="checkbox" name="Edit[<?php echo $i ?>]" value="4"
		<?php if (($TempPriv & ewAllowEdit) == ewAllowEdit) echo "checked"?><?php echo $sDisabled;?> />
		<?php } ?>
		</td>
		<td align="center">
		<?php if ($no == 1) {?>
		<input type="checkbox" name="Delete[<?php echo $i ?>]" value="2"
		<?php if (($TempPriv & ewAllowDelete) == ewAllowDelete) echo "checked"?><?php echo $sDisabled;?> />
		<?php } ?>
		</td>
	</tr>
	<?php
		}
	?>
</table>
<p>
<input type="submit" name="btnSubmit" value="ACTUALIZAR"<?php echo $sDisabled;?>>
</form>
<?php include ("footer.php") ?>
<?php

//-------------------------------------------------------------------------------
// Function EditData

function EditData($conn)
{
	global $arTableName;
	global $arPriv;
	$x_id_usuario_nivel = @$_POST["x_id_usuario_nivel"];
	for ($i=0; $i<count($arTableName); $i++) {
		$sSql = "SELECT * FROM " . ewUsrLvlPrivTbl;
		$sWhere = " WHERE (" . ewUsrLvlPrivTblNameFld . " = '" . $arTableName[$i] . "') AND (" . ewUsrLvlPrivUsrLvlIdFld . " = " . $x_id_usuario_nivel.")";
		$sSql .= $sWhere;
		$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		if (phpmkr_num_rows($rs) == 0) {
			$sSql = "INSERT INTO " . ewUsrLvlPrivTbl . " (" . ewUsrLvlPrivTblNameFld . ", " . ewUsrLvlPrivUsrLvlIdFld . ", " . ewUsrLvlPrivPrivFld . ") VALUES ('" . $arTableName[$i] . "', " . $x_id_usuario_nivel . ", " . $arPriv[$i] . ")";
			phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		} else {
			$sSql = "UPDATE " . ewUsrLvlPrivTbl . " SET " . ewUsrLvlPrivPrivFld . " = " . $arPriv[$i];
			$sWhere = " WHERE (" . ewUsrLvlPrivTblNameFld . " = '" . $arTableName[$i] . "') AND (" . ewUsrLvlPrivUsrLvlIdFld . " = ".$x_id_usuario_nivel.")";
			$sSql .= $sWhere;
			$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		}
	}
	return true;
}
?>
