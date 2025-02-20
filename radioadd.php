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
<?php include ("radioinfo.php") ?>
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
$ewCurSec = (IsLoggedIn())? CurrentUserLevelPriv("radio") : GetAnonymousPriv("radio");	
if (($ewCurSec & ewAllowAdd) != ewAllowAdd) {
	ob_end_clean();
	header("Location: radiolist.php");
	exit();
}
?>
<?php

// Initialize common variables
$x_id_radio = NULL;
$ox_id_radio = NULL;
$z_id_radio = NULL;
$ar_x_id_radio = NULL;
$ari_x_id_radio = NULL;
$x_id_radioList = NULL;
$x_id_radioChk = NULL;
$cbo_x_id_radio_js = NULL;
$x_fecha = (empty($_SESSION['x_fecha_rn'])) ? date("m/d/Y") : $_SESSION['x_fecha_rn'];
//$x_fecha = date("m/d/Y");
$ox_fecha = NULL;
$z_fecha = NULL;
$y_fecha = NULL;
$w_fecha = NULL;
$ar_x_fecha = NULL;
$ari_x_fecha = NULL;
$x_fechaList = NULL;
$x_fechaChk = NULL;
$cbo_x_fecha_js = NULL;
$v_fecha = NULL;
$y_fecha = NULL;
$w_fecha = NULL;
$ar_y_fecha = NULL;
$ari_y_fecha = NULL;
$y_fechaList = NULL;
$y_fechaChk = NULL;
$cbo_y_fecha_js = NULL;
$x_id_medio = (empty($_SESSION['x_id_medio_rn'])) ? NULL : $_SESSION['x_id_medio_rn'];
//$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_programa = (empty($_SESSION['x_programa_rn'])) ? NULL : $_SESSION['x_programa_rn'];
//$x_programa = NULL;
$ox_programa = NULL;
$z_programa = NULL;
$ar_x_programa = NULL;
$ari_x_programa = NULL;
$x_programaList = NULL;
$x_programaChk = NULL;
$cbo_x_programa_js = NULL;
$x_periodista = NULL;
$ox_periodista = NULL;
$z_periodista = NULL;
$ar_x_periodista = NULL;
$ari_x_periodista = NULL;
$x_periodistaList = NULL;
$x_periodistaChk = NULL;
$cbo_x_periodista_js = NULL;
$x_tiempo_desde = NULL;
$ox_tiempo_desde = NULL;
$z_tiempo_desde = NULL;
$ar_x_tiempo_desde = NULL;
$ari_x_tiempo_desde = NULL;
$x_tiempo_desdeList = NULL;
$x_tiempo_desdeChk = NULL;
$cbo_x_tiempo_desde_js = NULL;
$x_tiempo_hasta = NULL;
$ox_tiempo_hasta = NULL;
$z_tiempo_hasta = NULL;
$ar_x_tiempo_hasta = NULL;
$ari_x_tiempo_hasta = NULL;
$x_tiempo_hastaList = NULL;
$x_tiempo_hastaChk = NULL;
$cbo_x_tiempo_hasta_js = NULL;
$x_tiempo_total = NULL;
$ox_tiempo_total = NULL;
$z_tiempo_total = NULL;
$ar_x_tiempo_total = NULL;
$ari_x_tiempo_total = NULL;
$x_tiempo_totalList = NULL;
$x_tiempo_totalChk = NULL;
$cbo_x_tiempo_total_js = NULL;
$x_resumen = NULL;
$ox_resumen = NULL;
$z_resumen = NULL;
$ar_x_resumen = NULL;
$ari_x_resumen = NULL;
$x_resumenList = NULL;
$x_resumenChk = NULL;
$cbo_x_resumen_js = NULL;
$x_id_radio_resumen = NULL;
$ox_id_radio_resumen = NULL;
$z_id_radio_resumen = NULL;
$ar_x_id_radio_resumen = NULL;
$ari_x_id_radio_resumen = NULL;
$x_id_radio_resumenList = NULL;
$x_id_radio_resumenChk = NULL;
$cbo_x_id_radio_resumen_js = NULL;
$x_costo = NULL;
$ox_costo = NULL;
$z_costo = NULL;
$ar_x_costo = NULL;
$ari_x_costo = NULL;
$x_costoList = NULL;
$x_costoChk = NULL;
$cbo_x_costo_js = NULL;
$x_tarifa = NULL;
$ox_tarifa = NULL;
$z_tarifa = NULL;
$ar_x_tarifa = NULL;
$ari_x_tarifa = NULL;
$x_tarifaList = NULL;
$x_tarifaChk = NULL;
$cbo_x_tarifa_js = NULL;
?>
<?php

// Load key from QueryString
$bCopy = true;
$x_id_radio = @$_GET["id_radio"];
if (($x_id_radio == "") || (is_null($x_id_radio))) $bCopy = false;

// Get action
$sAction = @$_POST["a_add"];
if (($sAction == "") || ((is_null($sAction)))) {
	if ($bCopy) {
		$sAction = "C"; // Copy record
	} else {
		$sAction = "I"; // Display blank record
	}
} else {

	// Get fields from form
	$x_id_radio = @$_POST["x_id_radio"];
	$x_fecha = @$_POST["x_fecha"];
	$x_id_medio = @$_POST["x_id_medio"];
	$x_programa = @$_POST["x_programa"];
	$x_periodista = @$_POST["x_periodista"];
	$x_tiempo_desde = @$_POST["x_tiempo_desde"];
	$x_tiempo_hasta = @$_POST["x_tiempo_hasta"];
	$x_tiempo_total = @$_POST["x_tiempo_total"];
	$x_resumen = @$_POST["x_resumen"];
	$x_id_radio_resumen = @$_POST["x_id_radio_resumen"];
	$x_costo = @$_POST["x_costo"];
	$x_tarifa = @$_POST["x_tarifa"];
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "C": // Copy record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radiolist.php");
			exit();
		}
		break;
	case "A": // Add
		if (AddData($conn)) { // Add new record
			//$_SESSION[ewSessionMessage] = "Registro agregado satisfactoriamente";
			phpmkr_db_close($conn);
			ob_end_clean();
			global $id;
			header("Location: radioview.php?id_radio=$id");
			//header("Location: radiolist.php");
			exit();
		}
		break;
}
?>
<?php include ("header.php") ?>
<script src="lib/yui/yahoo.js"></script>
<script src="lib/yui/dom.js"></script>
<script src="lib/yui/event.js"></script>
<script src="lib/yui/connection.js"></script>
<script src="lib/yui/animation.js"></script>
<script src="lib/yui/autocomplete.js"></script>

<script>
    function autoCompInit() {
        proData = new YAHOO.widget.DS_XHR("data_radiop.php", ["\n", "\t"]);
        proData.responseType = YAHOO.widget.DS_XHR.prototype.TYPE_FLAT;
        proData.maxCacheEntries = 0;
        proData.queryMatchSubset = true;
        proAuto = new YAHOO.widget.AutoComplete('x_programa','programa_cont',proData);
		proAuto.forceSelection = false;
        proAuto.queryDelay = 0;

    }
   YAHOO.util.Event.addListener(this,'load',autoCompInit);
</script>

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
if (!EW_checkusdate(EW_this.x_fecha.value)) {
	if (!EW_onError(EW_this, EW_this.x_fecha, "TEXT", "Fecha incorrecta, formato = mm/dd/yyyy - Fecha"))
		return false; 
}
if (EW_this.x_tiempo_desde && !EW_checktime(EW_this.x_tiempo_desde.value)) {
	if (!EW_onError(EW_this, EW_this.x_tiempo_desde, "TEXT", "Hora Incorrecta (hh:mm:ss) - Hora ini"))
		return false; 
}
if (EW_this.x_tiempo_hasta && !EW_checktime(EW_this.x_tiempo_hasta.value)) {
	if (!EW_onError(EW_this, EW_this.x_tiempo_hasta, "TEXT", "Hora Incorrecta (hh:mm:ss) - Hora fin"))
		return false; 
}
if (EW_this.x_tiempo_total && !EW_checktime(EW_this.x_tiempo_total.value)) {
	if (!EW_onError(EW_this, EW_this.x_tiempo_total, "TEXT", "Hora Incorrecta (hh:mm:ss) - Duración"))
		return false; 
}
if (EW_this.x_id_radio_resumen && !EW_checkinteger(EW_this.x_id_radio_resumen.value)) {
	if (!EW_onError(EW_this, EW_this.x_id_radio_resumen, "TEXT", "Entero Incorrecto - id radio resumen"))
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
<link rel="stylesheet" type="text/css" media="all" href="calendar/calendar-win2k-1.css" title="win2k-1" />
<script type="text/javascript" src="calendar/calendar.js"></script>
<script type="text/javascript" src="calendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="calendar/calendar-setup.js"></script>
<div align="right" style="margin:3px;">
<button type="button" onclick="javascript:window.location='radiolist.php';"><img src="images/list_all.gif" class="icon" /> Volver al listado</button>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='radiosrch.php';" name="busqueda"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Busqueda</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Noticias de Radio</td>
	</tr>
</table>
<form action="radioadd.php" method="post" enctype="multipart/form-data" name="fradioadd" id="fradioadd" >
  <input type="hidden" name="a_add" value="A" />
  <?php
if (@$_SESSION[ewSessionMessage] != "") {
?>
  <p><span class="ewmsg"><?php echo $_SESSION[ewSessionMessage] ?></span></p>
  <?php
	$_SESSION[ewSessionMessage] = ""; // Clear message
}
?>
  <table class="ewTable">
    <tr>
      <td width="10%" class="ewTableHeader"><span>Medio</span></td>
      <td width="40%" class="ewTableAltRow"><span id="medios">
        <?php
$x_id_medioList = "<select id='x_id_medio' name='x_id_medio'>";
$x_id_medioList .= "<option value=''>Por favor seleccione</option>";
$sSqlWrk = "SELECT `id_medio`, `nombre` FROM `medios`";
$sSqlWrk .= " WHERE (" . "`medio` = '2'" . ")";
$sSqlWrk .= " ORDER BY `nombre` ";
$rswrk = phpmkr_query($sSqlWrk,$conn) or die("Fallo al ejecutar la consulta en la l&iacute;nea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL:' . $sSqlWrk);
if ($rswrk) {
	$rowcntwrk = 0;
	while ($datawrk = phpmkr_fetch_array($rswrk)) {
		$x_id_medioList .= "<option value=\"" . htmlspecialchars($datawrk[0]) . "\"";
		if ($datawrk["id_medio"] == @$x_id_medio) {
			$x_id_medioList .= " selected";
		}
		$x_id_medioList .= ">" . $datawrk["nombre"] . "</option>";
		$rowcntwrk++;
	}
}
@phpmkr_free_result($rswrk);
$x_id_medioList .= "</select>";
echo $x_id_medioList;
?>
      </span></td>
      <td width="10%" class="ewTableHeader"><span>Fecha</span></td>
      <td width="40%" class="ewTableAltRow"><span id="cb_x_fecha">
        <input type="text" name="x_fecha" id="x_fecha" size="8" value="<?php echo FormatDateTime(@$x_fecha,6); ?>" />
        &nbsp;<img src="images/ew_calendar.gif" id="cx_fecha" alt="Seleccione una fecha" style="cursor:pointer;cursor:hand;" />
        <script type="text/javascript">
Calendar.setup(
{
inputField : "x_fecha", // ID of the input field
ifFormat : "%m/%d/%Y", // the date format
button : "cx_fecha" // ID of the button
}
);
</script>
      </span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Hora ini</span></td>
      <td class="ewTableAltRow">
        <span id="tiempo_desde">
        <input type="text" name="x_tiempo_desde" id="x_tiempo_desde" size="8" value="<?php echo FormatDateTime(@$x_tiempo_desde,4); ?>" />
        (formato HH:MM:SS 24Horas)
        <span class="textfieldRequiredMsg">Debe colocar hora.</span>
		<span class="textfieldInvalidFormatMsg">El formato no es valido.</span>
		</span></td>
      <td class="ewTableHeader">Duraci&oacute;n</td>
      <td class="ewTableAltRow"><span id="x_tiempo_total">
        <input type="text" name="x_tiempo_total" id="x_tiempo_total" size="8" value="<?php echo FormatDateTime(@$x_tiempo_total,4); ?>" />
        (formato HH:MM:SS 24Horas)</span></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Hora fin</span></td>
      <td class="ewTableAltRow">
        <input type="text" name="x_tiempo_hasta" id="x_tiempo_hasta" size="8" value="<?php echo FormatDateTime(@$x_tiempo_hasta,4); ?>" /> 
        (formato HH:MM:SS 24Horas)
      </td>
      <td class="ewTableHeader">Valor</td>
      <td class="ewTableAltRow">Calculado</td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Programa</span></td>
      <td class="ewTableAltRow"><span id="cb_x_programa">
        <input type="text" name="x_programa" id="x_programa" class="autoc" size="40" maxlength="100" value="<?php echo htmlspecialchars(@$x_programa) ?>" />
        <div class="autoc_bg" id="pro_bg">
          <div class="autoc_cont" id="programa_cont"></div>
        </div>
      </span></td>
      <td class="ewTableHeader">Periodista</td>
      <td class="ewTableAltRow"><input name="x_periodista" type="text" id="x_periodista" value="<?php echo @$x_periodista; ?>" size="20" /></td>
    </tr>
    <tr>
      <td class="ewTableHeader">Categorias</td>
      <td colspan="3" class="ewTableAltRow"><div id="categorias">
        <? check_list("id_categoria", "categoria", "", "SELECT * FROM categorias ORDER BY categoria", "id_categoria") ?>
	  <span style="float:left; margin:5px; padding:2px;" class="checkboxRequiredMsg">Debe seleccionar al menos una categoria</span>
</div>
	  <script type="text/javascript">
<!--
var categorias = new Spry.Widget.ValidationCheckbox("categorias", {minSelections:1, validateOn:["change", "blur"]});
var medios = new Spry.Widget.ValidationSelect("medios", {validateOn:["change"], invalidValue:"Por favor seleccione"});
var tiempo_desde = new Spry.Widget.ValidationTextField("tiempo_desde", "time", {format:"HH:mm:ss",validateOn:["change", "blur"],useCharacterMasking:true});
var tiempo_total = new Spry.Widget.ValidationTextField("tiempo_total", "time", {format:"HH:mm:ss",validateOn:["change", "blur"],useCharacterMasking:true,isRequired:false});
//-->
</script></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Resumen</span></td>
      <td colspan="3" class="ewTableAltRow"><table width="100%" border="0" cellpadding="0" cellspacing="0" class="Table">
        <tr>
          <td width="5%"><span id="cb_x_resumen">
            <textarea cols="80" rows="4" id="x_resumen" name="x_resumen"><?php echo @$x_resumen; ?></textarea>
          </span></td>
          <td valign="top"><button type="button" onclick="window.open('noticias_select.php?fn=fradioadd','Noticias','width=700,height=500,left=150,top=100,toolbar=0,status=0,scrollbars=1');"><img src="images/search.gif" class="icon" />Buscar Resumen</button></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td class="ewTableHeader">Archivo</td>
      <td colspan="3" class="ewTableAltRow"><input type="file" name="file" /></td>
    </tr>
  </table>
  <table class="ewTableHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table border="0" align="right" cellpadding="3" cellspacing="0">
        <tr>
          <td><button type="submit" name="btnAction" id="btnAction" value="Agregar" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
          <td><button type="button" onclick="javascript:window.location='radiosrch.php';" name="cancel"><img src="images/cancel.gif" width="16" height="16" border="0" class="icon" />Cancelar </button></td>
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
	global $x_id_radio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio)) return false;
	$x_id_radio =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio) : $x_id_radio;
	$sFilter = str_replace("@id_radio", AdjustSql($x_id_radio), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
	if (phpmkr_num_rows($rs) == 0) {
		$bLoadData = false;
	} else {
		$bLoadData = true;
		$row = phpmkr_fetch_array($rs);

		// Get the field contents
		$GLOBALS["x_id_radio"] = $row["id_radio"];
		$GLOBALS["x_fecha"] = $row["fecha"];
		$GLOBALS["x_id_medio"] = $row["id_medio"];
		$GLOBALS["x_programa"] = $row["programa"];
		$GLOBALS["x_periodista"] = $row["periodista"];
		$GLOBALS["x_tiempo_desde"] = $row["tiempo_desde"];
		$GLOBALS["x_tiempo_hasta"] = $row["tiempo_hasta"];
		$GLOBALS["x_tiempo_total"] = $row["tiempo_total"];
		$GLOBALS["x_resumen"] = $row["resumen"];
		$GLOBALS["x_id_radio_resumen"] = $row["id_radio_resumen"];
		$GLOBALS["x_costo"] = $row["costo"];
		$GLOBALS["x_tarifa"] = $row["tarifa"];
	}
	phpmkr_free_result($rs);
	return $bLoadData;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function AddData
// - Add Data
// - Variables used: field variables

function AddData($conn)
{
	global $x_id_radio;
	$sFilter = ewSqlKeyWhere;

	// Check for duplicate key
	$bCheckKey = true;
	if ((@$x_id_radio == "") || (is_null(@$x_id_radio))) {
		$bCheckKey = false;
	} else {
		$sFilter = str_replace("@id_radio", AdjustSql($x_id_radio), $sFilter); // Replace key value
	}
	if ($bCheckKey) {
		$sSqlChk = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "");
		$rsChk = phpmkr_query($sSqlChk, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSqlChk);
		if (phpmkr_num_rows($rsChk) > 0) {
			$_SESSION[ewSessionMessage] = "Valor Duplicado para la Clave Primaria";
			phpmkr_free_result($rsChk);
			return false;
		}
		phpmkr_free_result($rsChk);
	}

	// Field fecha
	$theValue = ($GLOBALS["x_fecha"] != "") ? " '" . ConvertDateToMysqlFormat($GLOBALS["x_fecha"]) . "'" : "Null";
	$fieldList["`fecha`"] = $theValue;

	// Field id_medio
	$theValue = ($GLOBALS["x_id_medio"] != "") ? intval($GLOBALS["x_id_medio"]) : "NULL";
	$fieldList["`id_medio`"] = $theValue;

	// Field programa
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_programa"]) : $GLOBALS["x_programa"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`programa`"] = $theValue;

	// Field periodista
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_periodista"]) : $GLOBALS["x_periodista"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`periodista`"] = $theValue;

	// Field tiempo_desde
	$theValue = ($GLOBALS["x_tiempo_desde"] != "") ? " '" . $GLOBALS["x_tiempo_desde"] . "'" : "Null";
	$fieldList["`tiempo_desde`"] = $theValue;

	// Field tiempo_hasta
	$theValue = ($GLOBALS["x_tiempo_hasta"] != "") ? " '" . $GLOBALS["x_tiempo_hasta"] . "'" : "Null";
	$fieldList["`tiempo_hasta`"] = $theValue;
	
	// Field tiempo_total
	$theValue = ($GLOBALS["x_tiempo_total"] != "") ? " '" . $GLOBALS["x_tiempo_total"] . "'" : "Null";
	$fieldList["`tiempo_total`"] = $theValue;

	// Field resumen
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_resumen"]) : $GLOBALS["x_resumen"]; 
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$fieldList["`resumen`"] = $theValue;

	// Field id_radio_resumen
	$theValue = ($GLOBALS["x_id_radio_resumen"] != "") ? intval($GLOBALS["x_id_radio_resumen"]) : "NULL";
	$fieldList["`id_radio_resumen`"] = $theValue;

	// Inserting event
	if (Recordset_Inserting($fieldList)) {

		// Insert
		$sSql = "INSERT INTO `radio` (";
		$sSql .= implode(",", array_keys($fieldList));
		$sSql .= ") VALUES (";
		$sSql .= implode(",", array_values($fieldList));
		$sSql .= ")";	
		phpmkr_query($sSql, $conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);
		$fieldList["id_radio"] = phpmkr_insert_id($conn);
		$result = (phpmkr_affected_rows($conn) > 0);

		// Inserted event
		if ($result) Recordset_Inserted($fieldList);
	} else {
		$result = false;
	}
	return $result;
}

// Inserting event
function Recordset_Inserting(&$newrs)
{

	// Enter your customized codes here
	return true;
}

// Inserted event
function Recordset_Inserted($newrs)
{
global $conn, $id;
	$table = "radio";
	$id = $newrs["id_radio"];
	$id_medio = $_REQUEST['x_id_medio'];
	$fecha = fecha_sql($_REQUEST['x_fecha']);
	$hora_ini = $_REQUEST['x_tiempo_desde'];

	// variables predeteminadas para poximas noticias
	$_SESSION['x_id_medio_rn'] = $id_medio;
	$_SESSION['x_programa_rn'] = $_REQUEST['x_programa'];
	$_SESSION['x_fecha_rn'] = $_REQUEST['x_fecha'];
	
	// Calcula tarifa
	$tarifa = radio_tarifa($id_medio, $fecha, $hora_ini);
	// Calcula segundos
	$rs = $conn->query("SELECT TIME_TO_SEC(tiempo_total) AS seg FROM radio WHERE (radio.id_radio = ${id})");
	$row_rs = $rs->fetch_assoc();
	$tiempo_seg = $row_rs['seg'];
	$rs->close();	

	// Calcula costo
	$costo = ($tarifa/30) * $tiempo_seg;
	
	// Actualiza campos
	$sql = "UPDATE radio SET costo='$costo',tarifa='$tarifa' WHERE id_radio = ${id}";
	$conn->query($sql);
	
	// Categorias
	if (isset($_REQUEST['id_categoria'])){
		for ($i = 0; $i < sizeof($_REQUEST['id_categoria']); $i++) {
			$sql = "INSERT INTO radio_categorias (id_radio,id_categoria) VALUES ($id,".$_REQUEST['id_categoria'][$i].")";
			$conn->query($sql);
		};
	};

	// upload
	move_uploaded_file($_FILES['file']['tmp_name'],"../uploads/radio_noticias/$id.mp3");
}
?>
