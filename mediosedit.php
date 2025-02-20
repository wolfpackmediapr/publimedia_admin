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
<?php include ("mediosinfo.php") ?>
<?php include ("advsecu.php") ?>
<?php include ("phpmkrfn.php") ?>
<?php include ("ewupload.php") ?>
<?php
if (!IsLoggedIn()) {
	ob_end_clean();
	header("Location: login.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_nombre = NULL;
$ox_nombre = NULL;
$z_nombre = NULL;
$ar_x_nombre = NULL;
$ari_x_nombre = NULL;
$x_nombreList = NULL;
$x_nombreChk = NULL;
$cbo_x_nombre_js = NULL;
$x_medio = NULL;
$ox_medio = NULL;
$z_medio = NULL;
$ar_x_medio = NULL;
$ari_x_medio = NULL;
$x_medioList = NULL;
$x_medioChk = NULL;
$cbo_x_medio_js = NULL;
$x_cobertura = NULL;
$ox_cobertura = NULL;
$z_cobertura = NULL;
$ar_x_cobertura = NULL;
$ari_x_cobertura = NULL;
$x_coberturaList = NULL;
$x_coberturaChk = NULL;
$cbo_x_cobertura_js = NULL;
$x_zona = NULL;
$ox_zona = NULL;
$z_zona = NULL;
$ar_x_zona = NULL;
$ari_x_zona = NULL;
$x_zonaList = NULL;
$x_zonaChk = NULL;
$cbo_x_zona_js = NULL;
$x_orden = NULL;
$ox_orden = NULL;
$z_orden = NULL;
$ar_x_orden = NULL;
$ari_x_orden = NULL;
$x_ordenList = NULL;
$x_ordenChk = NULL;
$cbo_x_orden_js = NULL;
$x_frecuencia = NULL;
$ox_frecuencia = NULL;
$z_frecuencia = NULL;
$ar_x_frecuencia = NULL;
$ari_x_frecuencia = NULL;
$x_frecuenciaList = NULL;
$x_frecuenciaChk = NULL;
$cbo_x_frecuencia_js = NULL;
?>
<?php

// Load key from QueryString
$x_id_medio = @$_GET["id_medio"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_medio = @$_POST["x_id_medio"];
	$x_nombre = @$_POST["x_nombre"];
	$x_medio = @$_POST["x_medio"];
	$x_cobertura = @$_POST["x_cobertura"];
	$x_zona = @$_POST["x_zona"];
	$x_orden = @$_POST["x_orden"];
	$x_frecuencia = @$_POST["x_frecuencia"];
}
if (($x_id_medio == "") || (is_null($x_id_medio))) {
	ob_end_clean();
	header("Location: medioslist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: medioslist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: medioslist.php");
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
<button type="button" onclick="javascript:window.location='medioslist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Medios</td>
	</tr>
</table>
<form name="fmediosedit" id="fmediosedit" action="mediosedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
			<td class="ewTableHeader"><span>id medio</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_medio">
<?php echo $x_id_medio; ?><input type="hidden" id="x_id_medio" name="x_id_medio" value="<?php echo @$x_id_medio; ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Nombre</span></td>
			<td class="ewTableAltRow"><span id="cb_x_nombre">
<input type="text" name="x_nombre" id="x_nombre" size="30" maxlength="50" value="<?php echo htmlspecialchars(@$x_nombre) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Tipo</span></td>
			<td class="ewTableAltRow"><span id="cb_x_medio">
<?php
$x_medioList = "<select id='x_medio' name='x_medio'>";
$x_medioList .= "<option value=''>Por favor seleccione</option>";
	$x_medioList .= "<option value=\"1\"";
	if (@$x_medio == "1") {
		$x_medioList .= " selected";
	}
	$x_medioList .= ">" . "Prensa" . "</option>";
	$x_medioList .= "<option value=\"2\"";
	if (@$x_medio == "2") {
		$x_medioList .= " selected";
	}
	$x_medioList .= ">" . "Radio" . "</option>";
	$x_medioList .= "<option value=\"3\"";
	if (@$x_medio == "3") {
		$x_medioList .= " selected";
	}
	$x_medioList .= ">" . "TV" . "</option>";
$x_medioList .= "</select>";
echo $x_medioList;
?>
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='medioslist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_medio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_medio)) return false;
	$x_id_medio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_medio) : $x_id_medio;
	$sFilter = str_replace("@id_medio", AdjustSql($x_id_medio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_nombre"] = $row["nombre"];
		$GLOBALS["x_medio"] = $row["medio"];
		$GLOBALS["x_cobertura"] = $row["cobertura"];
		$GLOBALS["x_zona"] = $row["zona"];
		$GLOBALS["x_orden"] = $row["orden"];
		$GLOBALS["x_frecuencia"] = $row["frecuencia"];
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
	global $x_id_medio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_medio)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_medio) : $x_id_medio;
	$sFilter = str_replace("@id_medio", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_medio = @$_POST["x_id_medio"];
		$x_nombre = @$_POST["x_nombre"];
		$x_medio = @$_POST["x_medio"];
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_nombre"]) : $GLOBALS["x_nombre"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`nombre`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_medio"]) : $GLOBALS["x_medio"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`medio`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `medios` SET ";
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
	$table = "medios";
}
?>
