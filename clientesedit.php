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
<?php include ("clientesinfo.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php include ("ewupload.php") ?>
<?php
if (!IsLoggedIn() && (@$_COOKIE[ewCookieAutoLogin] == "autologin" && @$_COOKIE[ewCookiePassword] != "")) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
LoadUserLevel();
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("clientes") : GetAnonymousPriv("clientes");	
if (($ewCurSec & ewAllowEdit) != ewAllowEdit) {
	ob_end_clean();
	header("Location: clienteslist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_cliente = NULL;
$ox_id_cliente = NULL;
$z_id_cliente = NULL;
$ar_x_id_cliente = NULL;
$ari_x_id_cliente = NULL;
$x_id_clienteList = NULL;
$x_id_clienteChk = NULL;
$cbo_x_id_cliente_js = NULL;
$x_tipo = NULL;
$ox_tipo = NULL;
$z_tipo = NULL;
$ar_x_tipo = NULL;
$ari_x_tipo = NULL;
$x_tipoList = NULL;
$x_tipoChk = NULL;
$cbo_x_tipo_js = NULL;
$x_organizacion = NULL;
$ox_organizacion = NULL;
$z_organizacion = NULL;
$ar_x_organizacion = NULL;
$ari_x_organizacion = NULL;
$x_organizacionList = NULL;
$x_organizacionChk = NULL;
$cbo_x_organizacion_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_direccion_1 = NULL;
$ox_direccion_1 = NULL;
$z_direccion_1 = NULL;
$ar_x_direccion_1 = NULL;
$ari_x_direccion_1 = NULL;
$x_direccion_1List = NULL;
$x_direccion_1Chk = NULL;
$cbo_x_direccion_1_js = NULL;
$x_direccion_2 = NULL;
$ox_direccion_2 = NULL;
$z_direccion_2 = NULL;
$ar_x_direccion_2 = NULL;
$ari_x_direccion_2 = NULL;
$x_direccion_2List = NULL;
$x_direccion_2Chk = NULL;
$cbo_x_direccion_2_js = NULL;
$x_pais = NULL;
$ox_pais = NULL;
$z_pais = NULL;
$ar_x_pais = NULL;
$ari_x_pais = NULL;
$x_paisList = NULL;
$x_paisChk = NULL;
$cbo_x_pais_js = NULL;
$x_estado = NULL;
$ox_estado = NULL;
$z_estado = NULL;
$ar_x_estado = NULL;
$ari_x_estado = NULL;
$x_estadoList = NULL;
$x_estadoChk = NULL;
$cbo_x_estado_js = NULL;
$x_ciudad = NULL;
$ox_ciudad = NULL;
$z_ciudad = NULL;
$ar_x_ciudad = NULL;
$ari_x_ciudad = NULL;
$x_ciudadList = NULL;
$x_ciudadChk = NULL;
$cbo_x_ciudad_js = NULL;
$x_tel = NULL;
$ox_tel = NULL;
$z_tel = NULL;
$ar_x_tel = NULL;
$ari_x_tel = NULL;
$x_telList = NULL;
$x_telChk = NULL;
$cbo_x_tel_js = NULL;
$x_fax = NULL;
$ox_fax = NULL;
$z_fax = NULL;
$ar_x_fax = NULL;
$ari_x_fax = NULL;
$x_faxList = NULL;
$x_faxChk = NULL;
$cbo_x_fax_js = NULL;
$x_email = NULL;
$ox_email = NULL;
$z_email = NULL;
$ar_x_email = NULL;
$ari_x_email = NULL;
$x_emailList = NULL;
$x_emailChk = NULL;
$cbo_x_email_js = NULL;
$x_estatus = NULL;
$ox_estatus = NULL;
$z_estatus = NULL;
$ar_x_estatus = NULL;
$ari_x_estatus = NULL;
$x_estatusList = NULL;
$x_estatusChk = NULL;
$cbo_x_estatus_js = NULL;
$x_url = NULL;
$ox_url = NULL;
$z_url = NULL;
$ar_x_url = NULL;
$ari_x_url = NULL;
$x_urlList = NULL;
$x_urlChk = NULL;
$cbo_x_url_js = NULL;
$x_ver_noticias = NULL;
$ox_ver_noticias = NULL;
$z_ver_noticias = NULL;
$ar_x_ver_noticias = NULL;
$ari_x_ver_noticias = NULL;
$x_ver_noticiasList = NULL;
$x_ver_noticiasChk = NULL;
$cbo_x_ver_noticias_js = NULL;
$x_ver_anuncios = NULL;
$ox_ver_anuncios = NULL;
$z_ver_anuncios = NULL;
$ar_x_ver_anuncios = NULL;
$ari_x_ver_anuncios = NULL;
$x_ver_anunciosList = NULL;
$x_ver_anunciosChk = NULL;
$cbo_x_ver_anuncios_js = NULL;
$x_db_imagenes = NULL;
$ox_db_imagenes = NULL;
$z_db_imagenes = NULL;
$ar_x_db_imagenes = NULL;
$ari_x_db_imagenes = NULL;
$x_db_imagenesList = NULL;
$x_db_imagenesChk = NULL;
$cbo_x_db_imagenes_js = NULL;
?>
<?php

// Load key from QueryString
$x_id_cliente = @$_GET["id_cliente"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_cliente = @$_POST["x_id_cliente"];
	$x_tipo = @$_POST["x_tipo"];
	$x_organizacion = @$_POST["x_organizacion"];
	$x_nombre = @$_POST["x_nombre"];
	$x_direccion_1 = @$_POST["x_direccion_1"];
	$x_direccion_2 = @$_POST["x_direccion_2"];
	$x_pais = @$_POST["x_pais"];
	$x_estado = @$_POST["x_estado"];
	$x_ciudad = @$_POST["x_ciudad"];
	$x_tel = @$_POST["x_tel"];
	$x_fax = @$_POST["x_fax"];
	$x_email = @$_POST["x_email"];
	$x_estatus = @$_POST["x_estatus"];
	$x_url = @$_POST["x_url"];
	$x_ver_noticias = @$_POST["x_ver_noticias"];
	$x_ver_anuncios = @$_POST["x_ver_anuncios"];
	$x_db_imagenes = @$_POST["x_db_imagenes"];
}
if (($x_id_cliente == "") || (is_null($x_id_cliente))) {
	ob_end_clean();
	header("Location: clienteslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: clienteslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: clienteslist.php");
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
<script type="text/javascript">
<!--
EW_dateSep = "/"; // set date separator
EW_UploadAllowedFileExt = "gif,jpg,jpeg,bmp,png,doc,xls,pdf,zip"; // allowed upload file extension

//-->
</script>
<script type="text/javascript">
<!--
function EW_checkMyForm(EW_this) {
return true;
}

//-->
</script>
<script type="text/javascript">
<!--
	var EW_DHTMLEditors = [];

//-->
</script>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='clienteslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Clientes</td>
	</tr>
</table>
<form name="fclientesedit" id="fclientesedit" action="clientesedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
	<input type="hidden" name="a_edit" value="U">
<?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
	<p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage]; ?></span></p>
<?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
	<table class="ewTable">
		<tr>
			<td width="10%" class="ewTableHeader"><span>Organizacion</span></td>
			<td class="ewTableAltRow"><span id="cb_x_organizacion">
<input type="text" name="x_organizacion" id="x_organizacion" size="50" maxlength="100" value="<?php echo htmlspecialchars(@$x_organizacion) ?>">
<span id="cb_x_id_cliente">
<input type="hidden" id="x_id_cliente" name="x_id_cliente" value="<?php echo @$x_id_cliente; ?>" />
</span></span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Nombre</span></td>
			<td class="ewTableAltRow"><span id="cb_x_nombre">
<input type="text" name="x_nombre" id="x_nombre" size="50" maxlength="100" value="<?php echo htmlspecialchars(@$x_nombre) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Dirección 1</span></td>
			<td class="ewTableAltRow"><span id="cb_x_direccion_1">
<input type="text" name="x_direccion_1" id="x_direccion_1" size="30" maxlength="30" value="<?php echo htmlspecialchars(@$x_direccion_1) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Dirección 2</span></td>
			<td class="ewTableAltRow"><span id="cb_x_direccion_2">
<input type="text" name="x_direccion_2" id="x_direccion_2" size="30" maxlength="30" value="<?php echo htmlspecialchars(@$x_direccion_2) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Pais</span></td>
			<td class="ewTableAltRow"><span id="cb_x_pais">
<input type="text" name="x_pais" id="x_pais" size="30" maxlength="30" value="<?php echo htmlspecialchars(@$x_pais) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Estado</span></td>
			<td class="ewTableAltRow"><span id="cb_x_estado">
<input type="text" name="x_estado" id="x_estado" size="30" maxlength="30" value="<?php echo htmlspecialchars(@$x_estado) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Ciudad</span></td>
			<td class="ewTableAltRow"><span id="cb_x_ciudad">
<input type="text" name="x_ciudad" id="x_ciudad" size="30" maxlength="30" value="<?php echo htmlspecialchars(@$x_ciudad) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Teléfono</span></td>
			<td class="ewTableAltRow"><span id="cb_x_tel">
<input type="text" name="x_tel" id="x_tel" size="30" maxlength="20" value="<?php echo htmlspecialchars(@$x_tel) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Fax</span></td>
			<td class="ewTableAltRow"><span id="cb_x_fax">
<input type="text" name="x_fax" id="x_fax" size="30" maxlength="20" value="<?php echo htmlspecialchars(@$x_fax) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Email</span></td>
			<td class="ewTableAltRow"><span id="cb_x_email">
<input type="text" name="x_email" id="x_email" size="30" maxlength="80" value="<?php echo htmlspecialchars(@$x_email) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='clienteslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
      </tr>
    </table></td>
  </tr>
</table>
</form>
<?php include ("footer.php") ?>
<?php
phpmkr_db_close($conn);
?>
<?php

//-------------------------------------------------------------------------------
// Function LoadData
// - Variables setup: field variables

function LoadData($conn)
{
	global $x_id_cliente;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_cliente)) return false;
	$x_id_cliente =  (get_magic_quotes_gpc()) ? stripslashes($x_id_cliente) : $x_id_cliente;
	$sFilter = str_replace("@id_cliente", AdjustSql($x_id_cliente), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_cliente"] = $row["id_cliente"];
		$GLOBALS["x_tipo"] = $row["tipo"];
		$GLOBALS["x_organizacion"] = $row["organizacion"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_direccion_1"] = $row["direccion_1"];
		$GLOBALS["x_direccion_2"] = $row["direccion_2"];
		$GLOBALS["x_pais"] = $row["pais"];
		$GLOBALS["x_estado"] = $row["estado"];
		$GLOBALS["x_ciudad"] = $row["ciudad"];
		$GLOBALS["x_tel"] = $row["tel"];
		$GLOBALS["x_fax"] = $row["fax"];
		$GLOBALS["x_email"] = $row["email"];
		$GLOBALS["x_estatus"] = $row["estatus"];
		$GLOBALS["x_url"] = $row["url"];
		$GLOBALS["x_ver_noticias"] = $row["ver_noticias"];
		$GLOBALS["x_ver_anuncios"] = $row["ver_anuncios"];
		$GLOBALS["x_db_imagenes"] = $row["db_imagenes"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function EditData
// - Variables used: field variables

function EditData($conn)
{
	global $x_id_cliente;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_cliente)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_cliente) : $x_id_cliente;
	$sFilter = str_replace("@id_cliente", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_cliente = @$_POST["x_id_cliente"];
		$x_organizacion = @$_POST["x_organizacion"];
		$x_nombre = @$_POST["x_nombre"];
		$x_direccion_1 = @$_POST["x_direccion_1"];
		$x_direccion_2 = @$_POST["x_direccion_2"];
		$x_pais = @$_POST["x_pais"];
		$x_estado = @$_POST["x_estado"];
		$x_ciudad = @$_POST["x_ciudad"];
		$x_tel = @$_POST["x_tel"];
		$x_fax = @$_POST["x_fax"];
		$x_email = @$_POST["x_email"];
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_organizacion"]) : $GLOBALS["x_organizacion"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`organizacion`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nombre"]) : $GLOBALS["x_nombre"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`nombre`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_direccion_1"]) : $GLOBALS["x_direccion_1"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`direccion_1`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_direccion_2"]) : $GLOBALS["x_direccion_2"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`direccion_2`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_pais"]) : $GLOBALS["x_pais"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`pais`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_estado"]) : $GLOBALS["x_estado"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`estado`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_ciudad"]) : $GLOBALS["x_ciudad"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`ciudad`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_tel"]) : $GLOBALS["x_tel"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`tel`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_fax"]) : $GLOBALS["x_fax"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`fax`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_email"]) : $GLOBALS["x_email"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`email`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `clientes` SET ";
			foreach ($fieldList as $key=>$temp) {
				$sSql .= "$key = $temp, ";
			}
			if (substr($sSql, -2) == ", ") {
				$sSql = substr($sSql, 0, strlen($sSql)-2);
			}
			$sSql .= " WHERE " . $sFilter;
			phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
			$result = (phpmkr_affected_rows($conn) >= 0);

			// Updated event
			if ($result) Recordset_Updated($fieldList, $oldrs);
		} else {
			$result = false; // Update Failed
		}
	}
	return $result;
}

// Updating Event
function Recordset_Updating(&$newrs, $oldrs)
{

	// Enter your customized codes here
	return true;
}

// Updated event
function Recordset_Updated($newrs, $oldrs)
{
	$table = "clientes";
}
?>
