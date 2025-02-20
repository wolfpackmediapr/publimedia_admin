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
<?php include ("tarifas_detinfo.php") ?>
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
$x_id_tarifa_det = NULL;
$ox_id_tarifa_det = NULL;
$z_id_tarifa_det = NULL;
$ar_x_id_tarifa_det = NULL;
$ari_x_id_tarifa_det = NULL;
$x_id_tarifa_detList = NULL;
$x_id_tarifa_detChk = NULL;
$cbo_x_id_tarifa_det_js = NULL;
$x_id_tarifa = NULL;
$ox_id_tarifa = NULL;
$z_id_tarifa = NULL;
$ar_x_id_tarifa = NULL;
$ari_x_id_tarifa = NULL;
$x_id_tarifaList = NULL;
$x_id_tarifaChk = NULL;
$cbo_x_id_tarifa_js = NULL;
$x_pag_desde = NULL;
$ox_pag_desde = NULL;
$z_pag_desde = NULL;
$ar_x_pag_desde = NULL;
$ari_x_pag_desde = NULL;
$x_pag_desdeList = NULL;
$x_pag_desdeChk = NULL;
$cbo_x_pag_desde_js = NULL;
$x_pag_hasta = NULL;
$ox_pag_hasta = NULL;
$z_pag_hasta = NULL;
$ar_x_pag_hasta = NULL;
$ari_x_pag_hasta = NULL;
$x_pag_hastaList = NULL;
$x_pag_hastaChk = NULL;
$cbo_x_pag_hasta_js = NULL;
$x_seccion = NULL;
$ox_seccion = NULL;
$z_seccion = NULL;
$ar_x_seccion = NULL;
$ari_x_seccion = NULL;
$x_seccionList = NULL;
$x_seccionChk = NULL;
$cbo_x_seccion_js = NULL;
$x_espacio = NULL;
$ox_espacio = NULL;
$z_espacio = NULL;
$ar_x_espacio = NULL;
$ari_x_espacio = NULL;
$x_espacioList = NULL;
$x_espacioChk = NULL;
$cbo_x_espacio_js = NULL;
$x_dias = NULL;
$ox_dias = NULL;
$z_dias = NULL;
$ar_x_dias = NULL;
$ari_x_dias = NULL;
$x_diasList = NULL;
$x_diasChk = NULL;
$cbo_x_dias_js = NULL;
$x_tarifa = NULL;
$ox_tarifa = NULL;
$z_tarifa = NULL;
$ar_x_tarifa = NULL;
$ari_x_tarifa = NULL;
$x_tarifaList = NULL;
$x_tarifaChk = NULL;
$cbo_x_tarifa_js = NULL;
$x_total = NULL;
$ox_total = NULL;
$z_total = NULL;
$ar_x_total = NULL;
$ari_x_total = NULL;
$x_totalList = NULL;
$x_totalChk = NULL;
$cbo_x_total_js = NULL;
?>
<?php

// Load key from QueryString
$x_id_tarifa_det = @$_GET["id_tarifa_det"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
} else {

	// Get fields from form
	$x_id_tarifa_det = @$_POST["x_id_tarifa_det"];
	$x_id_tarifa = @$_POST["x_id_tarifa"];
	$x_pag_desde = @$_POST["x_pag_desde"];
	$x_pag_hasta = @$_POST["x_pag_hasta"];
	$x_seccion = @$_POST["x_seccion"];
	$x_espacio = @$_POST["x_espacio"];
	$x_dias = @$_POST["x_dias"];
	$x_tarifa = @$_POST["x_tarifa"];
	$x_total = @$_POST["x_total"];
}
if (($x_id_tarifa_det == "") || (is_null($x_id_tarifa_det))) {
	ob_end_clean();
	header("Location: tarifas_detlist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: tarifas_detlist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: tarifas_detlist.php");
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
if (EW_this.x_id_tarifa && !EW_checkinteger(EW_this.x_id_tarifa.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_tarifa, "TEXT", "Entero Incorrecto - id tarifa"))
		return false; 
}
if (EW_this.x_pag_desde && !EW_checkinteger(EW_this.x_pag_desde.value)) {
	if (!EW_onError(EW_this, EW_this.x_pag_desde, "TEXT", "Entero Incorrecto - Pagina desde"))
		return false; 
}
if (EW_this.x_pag_hasta && !EW_checkinteger(EW_this.x_pag_hasta.value)) {
	if (!EW_onError(EW_this, EW_this.x_pag_hasta, "TEXT", "Entero Incorrecto - Pagina hasta"))
		return false; 
}
if (EW_this.x_tarifa && !EW_checkinteger(EW_this.x_tarifa.value)) {
	if (!EW_onError(EW_this, EW_this.x_tarifa, "TEXT", "Entero Incorrecto - Tarifa"))
		return false; 
}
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
<button type="button" onclick="javascript:window.location='tarifas_detlist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>tarifas det</td>
	</tr>
</table>
<form name="ftarifas_detedit" id="ftarifas_detedit" action="tarifas_detedit.php" method="post" onSubmit="return EW_checkMyForm(this);">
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
			<td class="ewTableHeader"><span>id tarifa det</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_tarifa_det">
<?php echo $x_id_tarifa_det; ?><input type="hidden" id="x_id_tarifa_det" name="x_id_tarifa_det" value="<?php echo @$x_id_tarifa_det; ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>id tarifa</span></td>
			<td class="ewTableAltRow"><span id="cb_x_id_tarifa">
<?php if (@$_SESSION["tarifas_det_MasterKey_id_tarifa"] != "") { ?>
<?php $x_id_tarifa = @$_SESSION["tarifas_det_MasterKey_id_tarifa"]; ?>
<?php echo $x_id_tarifa; ?>
<input type="hidden" id="x_id_tarifa" name="x_id_tarifa" value="<?php echo $x_id_tarifa; ?>">
<?php } else { ?>
<input type="text" name="x_id_tarifa" id="x_id_tarifa" size="30" value="<?php echo htmlspecialchars(@$x_id_tarifa) ?>">
<?php } ?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Pagina desde</span></td>
			<td class="ewTableAltRow"><span id="cb_x_pag_desde">
<input type="text" name="x_pag_desde" id="x_pag_desde" size="30" value="<?php echo htmlspecialchars(@$x_pag_desde) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Pagina hasta</span></td>
			<td class="ewTableAltRow"><span id="cb_x_pag_hasta">
<input type="text" name="x_pag_hasta" id="x_pag_hasta" size="30" value="<?php echo htmlspecialchars(@$x_pag_hasta) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Seccion</span></td>
			<td class="ewTableAltRow"><span id="cb_x_seccion">
<input type="text" name="x_seccion" id="x_seccion" size="30" maxlength="250" value="<?php echo htmlspecialchars(@$x_seccion) ?>">
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Espacio</span></td>
			<td class="ewTableAltRow"><span id="cb_x_espacio">
<?php
$x_espacioList = "<select id='x_espacio' name='x_espacio'>";
$x_espacioList .= "<option value=''>Por favor seleccione</option>";
	$x_espacioList .= "<option value=\"1\"";
	if (@$x_espacio == "1") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Página Completa" . "</option>";
	$x_espacioList .= "<option value=\"2\"";
	if (@$x_espacio == "2") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "1/2 Página" . "</option>";
	$x_espacioList .= "<option value=\"3\"";
	if (@$x_espacio == "3") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "1/4 Página" . "</option>";
	$x_espacioList .= "<option value=\"4\"";
	if (@$x_espacio == "4") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 1\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"5\"";
	if (@$x_espacio == "5") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 2\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"6\"";
	if (@$x_espacio == "6") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 3\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"7\"";
	if (@$x_espacio == "7") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 4\"/6Col" . "</option>";
	$x_espacioList .= "<option value=\"8\"";
	if (@$x_espacio == "8") {
		$x_espacioList .= " selected";
	}
	$x_espacioList .= ">" . "Cintillo 5\"/6Col" . "</option>";
$x_espacioList .= "</select>";
echo $x_espacioList;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Dias</span></td>
			<td class="ewTableAltRow"><span id="cb_x_dias">
<?php
$x_diasList = "<select id='x_dias' name='x_dias'>";
$x_diasList .= "<option value=''>Por favor seleccione</option>";
	$x_diasList .= "<option value=\"1\"";
	if (@$x_dias == "1") {
		$x_diasList .= " selected";
	}
	$x_diasList .= ">" . "Todos los dias" . "</option>";
	$x_diasList .= "<option value=\"2\"";
	if (@$x_dias == "2") {
		$x_diasList .= " selected";
	}
	$x_diasList .= ">" . "Lunes a Sabado" . "</option>";
	$x_diasList .= "<option value=\"3\"";
	if (@$x_dias == "3") {
		$x_diasList .= " selected";
	}
	$x_diasList .= ">" . "Domingos" . "</option>";
$x_diasList .= "</select>";
echo $x_diasList;
?>
</span></td>
		</tr>
		<tr>
			<td class="ewTableHeader"><span>Tarifa</span></td>
			<td class="ewTableAltRow"><span id="cb_x_tarifa">
<input type="text" name="x_tarifa" id="x_tarifa" size="30" value="<?php echo htmlspecialchars(@$x_tarifa) ?>">
</span></td>
		</tr>
	</table>
<table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table border="0" align="right" cellpadding="3" cellspacing="0">
      <tr>
        <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
        <td><button type="button" onclick="javascript:window.location='tarifas_detlist.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_tarifa_det;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa_det)) return false;
	$x_id_tarifa_det =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det;
	$sFilter = str_replace("@id_tarifa_det", AdjustSql($x_id_tarifa_det), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_tarifa_det"] = $row["id_tarifa_det"];
		$GLOBALS["x_id_tarifa"] = $row["id_tarifa"];
		$GLOBALS["x_pag_desde"] = $row["pag_desde"];
		$GLOBALS["x_pag_hasta"] = $row["pag_hasta"];
		$GLOBALS["x_seccion"] = $row["seccion"];
		$GLOBALS["x_espacio"] = $row["espacio"];
		$GLOBALS["x_dias"] = $row["dias"];
		$GLOBALS["x_tarifa"] = $row["tarifa"];
		$GLOBALS["x_total"] = $row["total"];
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
	global $x_id_tarifa_det;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_tarifa_det)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_tarifa_det) : $x_id_tarifa_det;
	$sFilter = str_replace("@id_tarifa_det", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
		$x_id_tarifa_det = @$_POST["x_id_tarifa_det"];
		$x_id_tarifa = @$_POST["x_id_tarifa"];
		$x_pag_desde = @$_POST["x_pag_desde"];
		$x_pag_hasta = @$_POST["x_pag_hasta"];
		$x_seccion = @$_POST["x_seccion"];
		$x_espacio = @$_POST["x_espacio"];
		$x_dias = @$_POST["x_dias"];
		$x_tarifa = @$_POST["x_tarifa"];
		$theValue = ($GLOBALS["x_id_tarifa"] != "") ? intval($GLOBALS["x_id_tarifa"]) : "NULL";
		$fieldList["`id_tarifa`"] = $theValue;
		$theValue = ($GLOBALS["x_pag_desde"] != "") ? intval($GLOBALS["x_pag_desde"]) : "NULL";
		$fieldList["`pag_desde`"] = $theValue;
		$theValue = ($GLOBALS["x_pag_hasta"] != "") ? intval($GLOBALS["x_pag_hasta"]) : "NULL";
		$fieldList["`pag_hasta`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_seccion"]) : $GLOBALS["x_seccion"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`seccion`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_espacio"]) : $GLOBALS["x_espacio"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`espacio`"] = $theValue;
		$theValue = ($GLOBALS["x_dias"] != "") ? intval($GLOBALS["x_dias"]) : "NULL";
		$fieldList["`dias`"] = $theValue;
		$theValue = ($GLOBALS["x_tarifa"] != "") ? intval($GLOBALS["x_tarifa"]) : "NULL";
		$fieldList["`tarifa`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `tarifas_det` SET ";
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
	$table = "tarifas_det";
}
?>
