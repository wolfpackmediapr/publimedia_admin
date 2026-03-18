<?
if (!isset($_SESSION)) {
  session_start();
}
if ( !isset($_SESSION['id_usuario']) ) {   
  header("Location: "."login.php"); 
  exit;
}
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);
require_once 'lib/common.php';
require_once 'lang/'.$_SESSION['idioma'].'.php';


?>
<html>
<head>
<title>Publimedia On-line</title>
<link href="panel.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="lib/spry/xpath.js"></script>
<script type="text/javascript" src="lib/spry/SpryData.js"></script>
<script type="text/javascript" src="lib/common.js"></script>
<script language="JavaScript" type="text/javascript" src="lib/checkboxgroup.js"></script>
<script type="text/javascript" src="lib/calendar/calendar.js"></script>
<script type="text/javascript" src="lib/calendar/lang/calendar-es.js"></script>
<script type="text/javascript" src="lib/calendar/calendar-setup.js"></script>
<script src="lib/spry/SpryValidationCheckbox.js" type="text/javascript"></script>
<link href="lib/calendar/calendar-win2k-1.css" rel="stylesheet" type="text/css"/>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script type="text/javascript">
var dscat = new Spry.Data.XMLDataSet("rdata_cat.php", "data/item");
var dsins = new Spry.Data.XMLDataSet("{dscat::url}", "data/item");
</script>
<script language="JavaScript" type="text/javascript">
var ins = new CheckBoxGroup();
ins.addToGroup("id_ins*");
ins.setControlBox("insm");
ins.setMasterBehavior("all");
</script>
<link href="raytrackings.css" rel="stylesheet" type="text/css">
<link href="panel.css" rel="stylesheet" type="text/css">
<link href="lib/spry/SpryValidationCheckbox.css" rel="stylesheet" type="text/css">
</head>
<body>
<table width="100%" border="0" cellpadding="3" cellspacing="1" class="ewTableTitle">
  <tr>
    <td>Competition Reports</td>
  </tr>
</table>
<?php if ( isset($_REQUEST['result']) ){?>
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="ewTableAltRow">
  <tr>
    <td width="19%"><div align="center"><img src="images/ico_note.gif" width="16" height="16"></div></td>
    <td width="81%" height="50"><?= $lang['sin_resultados'] ?>
    </td>
  </tr>
</table>
<?php }?>
<form name="form1" action="reporte_prensa_anuncios_det.php?accion=buscar" method="get">
  <table width="100%" border="0" cellspacing="1" cellpadding="2">
    <tr>
      <td width="15%" class="tb-bg-in"><div align="right">
          <?= $lang['medio'] ?>
          :</div></td>
      <td class="tb-bg-in"><? check_list_selected("id_medio", "nombre", "", "SELECT * FROM medios WHERE medio = 1", "id_medio")?></td>
    </tr>
    <tr>
      <td class="tb-bg-in"><div align="right">
          <?= $lang['fecha'] ?>
          :</div></td>
      <td class="tb-bg-in"><?= $lang['desde'] ?>
        :
        <input name="fe_desde" id="fe_desde" type="text" class="textbox" value="<?= hoy() ?>" size="8" maxlength="20">
        <input type="image" id="b_fe_desde" src="lib/calendar/cal.gif" />
        <script type="text/javascript"> 
	 <!--
	 Calendar.setup( {inputField:"fe_desde",ifFormat:"%m/%d/%Y",button:"b_fe_desde",firstDay:1,weekNumbers:false,showOthers:true} );
	 //-->
      </script>
        <?= $lang['hasta'] ?>
        :
        <input name="fe_hasta" id="fe_hasta" type="text" class="textbox" value="<?= hoy() ?>" size="8" maxlength="20">
        <input type="image" id="b_fe_hasta" src="lib/calendar/cal.gif" />
        <script type="text/javascript"> 
	 <!--
	 Calendar.setup( {inputField:"fe_hasta",ifFormat:"%m/%d/%Y",button:"b_fe_hasta",firstDay:1,weekNumbers:false,showOthers:true} );
	 //-->
      </script></td>
    </tr>
    <tr>
      <td valign="top" class="tb-bg-in"><div align="right">
          <?= $lang['institucion'] ?>
          :</div></td>
      <td class="tb-bg-in"><table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#CCCCCC">
          <tr>
            <td width="200" class="tb-bg-sep">Categorias</td>
            <td class="tb-bg-sep">Instituciones (Select All
              <input name="insm" type="checkbox" id="insm" onClick="ins.check(this)" value="checkbox">
              ) </td>
          </tr>
          <tr>
            <td valign="top" class="tb-bg-in"><div style="height:200px; overflow:auto;">
                <div id="cat" spry:region="dscat">
                  <table width="100%" border="0" cellpadding="0" cellspacing="0" id="dscat_Table">
                    <tr spry:repeat="dscat" onClick="dscat.setCurrentRow('{ds_RowID}')">
                      <td style="border-bottom:#CCCCCC 1px solid" spry:hover="tb-bg-in-hover" spry:select="tb-bg-in-hover" onMouseOver="this.style.cursor = 'hand';">{name}</td>
                    </tr>
                  </table>
                </div>
              </div></td>
            <td valign="top" class="tb-bg-in"><div style="height:200px; overflow:auto;">
                <div id="cat" spry:region="dsins">
                  <table width="100%" border="0" cellpadding="0" cellspacing="0" id="dsins_Table">
                    <tr spry:repeat="dsins">
                      <td width="20"><input name="id_ins[]" type="checkbox" id="id_ins[]" value="{id}"></td>
                      <td style="border-bottom:#CCCCCC 1px solid">{name}</td>
                    </tr>
                  </table>
                </div>
              </div></td>
          </tr>
        </table>
    </tr>
    <tr>
      <td valign="top" class="tb-bg-in"><div align="right">Tipo:</div></td>
      <td class="tb-bg-in"><span id="sprycheckbox1">
        <input name="competitive" type="checkbox" id="competitive" value="1" checked>
        Compettive <br>
        <input name="publicity" type="checkbox" id="publicity" value="1">
        Publicity 
        <span class="checkboxMinSelectionsMsg">Debe seleccionar al menos una opcion.</span></span></td>
    </tr>
    <tr>
      <td valign="top" class="tb-bg-in"><div align="right">Opciones:</div></td>
      <td class="tb-bg-in"><input name="show_graph" type="checkbox" id="show_graph" value="1" checked>
        Mostrar Graficas <br>
        <input name="show_img" type="checkbox" id="show_img" value="1">
        Mostrar Anuncios </td>
    </tr>
    <tr>
      <td class="tb-bg-in">&nbsp;</td>
      <td class="tb-bg-in"><input name="Submit" type="submit" class="form-btn" value="<?= $lang['buscar'] ?>"></td>
    </tr>
  </table>
</form>
<script type="text/javascript">
<!--
var sprycheckbox1 = new Spry.Widget.ValidationCheckbox("sprycheckbox1", {isRequired:false, minSelections:1});
//-->
</script>
</body>
</html>
<?php $conn->close();?>
