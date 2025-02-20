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
if (($ewCurSec & ewAllowEdit) != ewAllowEdit) {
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
$x_fecha = NULL;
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
$x_id_medio = NULL;
$ox_id_medio = NULL;
$z_id_medio = NULL;
$ar_x_id_medio = NULL;
$ari_x_id_medio = NULL;
$x_id_medioList = NULL;
$x_id_medioChk = NULL;
$cbo_x_id_medio_js = NULL;
$x_programa = NULL;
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
$x_id_radio = @$_GET["id_radio"];

// Get action
$sAction = @$_POST["a_edit"];
if ($sAction == "") {
	$sAction = "I";	// Display record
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
if (($x_id_radio == "") || (is_null($x_id_radio))) {
	ob_end_clean();
	header("Location: radiolist.php");
	exit();
}
$conn = phpmkr_db_connect(HOST, USER, PASS, DB, PORT);
switch ($sAction) {
	case "I": // Display record
		if (!LoadData($conn)) { // Load record
			$_SESSION[ewSessionMessage] = "No se encontraron registros";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radiolist.php");
			exit();
		}
		break;
	case "U": // Update
		if (EditData($conn)) { // Update record
			$_SESSION[ewSessionMessage] = "Actualización de Registro Exitosa";
			phpmkr_db_close($conn);
			ob_end_clean();
			header("Location: radioview.php?id_radio=$x_id_radio");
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
    <button type="button" onclick="javascript:window.location='radiosrch.php';" name="busqueda"><img src="images/search.gif" width="16" height="16" border="0" class="icon" /> Busqueda</button>
    <?php if (($ewCurSec & ewAllowAdd) == ewAllowAdd) { ?>
    <button type="button" onclick="javascript:window.location='radioadd.php';" name="mostrar"><img src="images/add.gif" width="16" height="16" border="0" class="icon" /> Agregar</button>
    <?php } ?>    
</div>
<table width="100%" border="0" cellspacing="1" cellpadding="3" class="ewTableTitle">
	<tr>
		<td>Noticias de Radio</td>
	</tr>
</table>
<form action="radioedit.php" method="post" enctype="multipart/form-data" name="fradioedit" id="fradioedit" onsubmit="return EW_checkMyForm(this);">
  <input type="hidden" name="a_edit" value="U" />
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
      <td width="10%" class="ewTableHeader"><span>Medio</span></td>
      <td width="40%" class="ewTableAltRow"><span id="cb_x_id_medio">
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
        <span id="cb_x_id_radio">
          <input type="hidden" id="x_id_radio" name="x_id_radio" value="<?php echo @$x_id_radio; ?>" />
        </span></span></td>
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
      <td class="ewTableAltRow"><span id="cb_x_tiempo_desde">
        <input type="text" name="x_tiempo_desde" id="x_tiempo_desde" size="8" value="<?php echo FormatDateTime(@$x_tiempo_desde,4); ?>" />
        (formato HH:MM:SS 24Horas)</span></td>
      <td class="ewTableHeader">Duracion</td>
      <td class="ewTableAltRow"><input type="text" name="x_tiempo_total" id="x_tiempo_total" size="8" value="<?php echo FormatDateTime(@$x_tiempo_total,4); ?>" />
(formato HH:MM:SS 24Horas)</td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Hora fin</span></td>
      <td class="ewTableAltRow"><span id="cb_x_tiempo_hasta">
        <input type="text" name="x_tiempo_hasta" id="x_tiempo_hasta" size="8" value="<?php echo FormatDateTime(@$x_tiempo_hasta,4); ?>" />
        (formato HH:MM:SS 24Horas)</span></td>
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
      <td colspan="3" class="ewTableAltRow"><?php $items[] = "";
			$rss = $conn->query("SELECT id_categoria FROM radio_categorias WHERE id_radio = $x_id_radio");
			while ($row_rss = $rss->fetch_assoc()) {;
			  $items[] = $row_rss['id_categoria'];
			}; $rss->close();
			check_list("id_categoria", "categoria", $items, "SELECT * FROM categorias ORDER BY categoria", "id_categoria") ?></td>
    </tr>
    <tr>
      <td class="ewTableHeader"><span>Resumen</span></td>
      <td colspan="3" class="ewTableAltRow"><table width="100%" border="0" cellpadding="0" cellspacing="0" class="Table">
        <tr>
          <td width="5%"><span id="cb_x_resumen">
            <textarea cols="80" rows="4" id="x_resumen" name="x_resumen"><?php echo @$x_resumen; ?></textarea>
          </span></td>
          <td valign="top"><button type="button" onclick="window.open(&quot;noticias_select.php?fn=fradioedit&quot;,&quot;noticias&quot;,&quot;width=700,height=500,left=150,top=100,toolbar=0,status=0,scrollbars=1&quot;);"><img src="images/search.gif" class="icon" />Buscar Resumen</button></td>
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
          <td><button type="submit" name="btnAction" id="btnAction" value="EDITAR" ><img src="images/ok.gif" border="0" class="icon" />Aceptar</button></td>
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
// Function EditData
// - Variables used: field variables

function EditData($conn)
{
	global $x_id_radio;
	$sFilter = ewSqlKeyWhere;
	if (!is_numeric($x_id_radio)) return false;
	$sTmp =  (get_magic_quotes_gpc()) ? stripslashes($x_id_radio) : $x_id_radio;
	$sFilter = str_replace("@id_radio", AdjustSql($sTmp), $sFilter); // Replace key value
	$sSql = ewBuildSql(ewSqlSelect, ewSqlWhere, ewSqlGroupBy, ewSqlHaving, ewSqlOrderBy, $sFilter, "", "");
	$rs = phpmkr_query($sSql,$conn) or die("Fallo al ejecutar la consulta en la línea" . __LINE__ . ": " . phpmkr_error($conn) . '<br>SQL: ' . $sSql);

	// Get old recordset
	$oldrs = phpmkr_fetch_array($rs);
	if (phpmkr_num_rows($rs) == 0) {
		return false; // Update Failed
	} else {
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
		$theValue = ($GLOBALS["x_fecha"] != "") ? " '" . ConvertDateToMysqlFormat($GLOBALS["x_fecha"]) . "'" : "Null";
		$fieldList["`fecha`"] = $theValue;
		$theValue = ($GLOBALS["x_id_medio"] != "") ? intval($GLOBALS["x_id_medio"]) : "NULL";
		$fieldList["`id_medio`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_programa"]) : $GLOBALS["x_programa"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`programa`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_periodista"]) : $GLOBALS["x_periodista"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`periodista`"] = $theValue;
		$theValue = ($GLOBALS["x_tiempo_desde"] != "") ? " '" . $GLOBALS["x_tiempo_desde"] . "'" : "Null";
		$fieldList["`tiempo_desde`"] = $theValue;
		$theValue = ($GLOBALS["x_tiempo_hasta"] != "") ? " '" . $GLOBALS["x_tiempo_hasta"] . "'" : "Null";
		$fieldList["`tiempo_hasta`"] = $theValue;
		$theValue = ($GLOBALS["x_tiempo_total"] != "") ? " '" . $GLOBALS["x_tiempo_total"] . "'" : "Null";
		$fieldList["`tiempo_total`"] = $theValue;
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_resumen"]) : $GLOBALS["x_resumen"]; 
		$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
		$fieldList["`resumen`"] = $theValue;
		$theValue = ($GLOBALS["x_id_radio_resumen"] != "") ? intval($GLOBALS["x_id_radio_resumen"]) : "NULL";
		$fieldList["`id_radio_resumen`"] = $theValue;

		// Updating event
		if (Recordset_Updating($fieldList, $oldrs)) {

			// Update
			$sSql = "UPDATE `radio` SET ";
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
	$table = "radio";
	global $conn, $x_id_radio;
	$id = $x_id_radio;

	$id_medio = $_REQUEST['x_id_medio'];
	$fecha = fecha_sql($_REQUEST['x_fecha']);
	$hora_ini = $_REQUEST['x_tiempo_desde'];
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
	$sql = "UPDATE radio SET costo='$costo',tarifa='$tarifa' WHERE id_radio = $id";
	$conn->query($sql);

	// categorias
	$sql = "DELETE FROM radio_categorias WHERE id_radio = $id";
	$conn->query($sql);
	if (isset($_REQUEST['id_categoria'])){
		for ($i = 0; $i < sizeof($_REQUEST['id_categoria']); $i++) {
		$sql = "INSERT INTO radio_categorias (id_radio,id_categoria) VALUES ($id,".$_REQUEST['id_categoria'][$i].")";
		$conn->query($sql);
		};
	};
	// upload
	if ($_FILES['file']['size'] != 0){
		move_uploaded_file($_FILES['file']['tmp_name'],"../uploads/radio_noticias/$id.mp3");
	}
}
?>
