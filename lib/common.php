<?php

function fecha($value) { // fecha de aaaa/mm/dd a mm/dd/aaaa 
 if ( ! empty($value) ) return substr($value,5,2) ."/". substr($value,8,2) ."/". substr($value,0,4);
};

function fecha_sql($value) { // fecha de mm/dd/aaaa a aaaa/mm/dd
 if ($value != "") return substr($value,6,4) ."-". substr($value,0,2) ."-". substr($value,3,2);
};

function fechahora($value) { // fecha de 'YYYY-MM-DD HH:MM:SS' a 'DD-MM-YYYY HH:MM:SS' 
 if ( ! empty($value) ) return substr($value,5,2) ."/". substr($value,8,2) ."/". substr($value,0,4)." ".substr($value,11,8);
}

function fechaclip($value) { // fecha de mm/dd/aaaa a 2006-07/26 
 if ($value != "") return substr($value,6,4) ."-". substr($value,0,2) ."/". round(substr($value,3,2),0);
}

function fecha_clip2($date) { // fecha de m/d/aa a mm/dd/aaaa
 if ($date != ""){
 list( $month, $day, $year ) = split( '[/.-]', $date );
 return str_pad($month, 2, "0", STR_PAD_LEFT)."/".str_pad($day, 2, "0", STR_PAD_LEFT)."/".str_pad($year, 4, "20", STR_PAD_LEFT);  
 }
};

function fechashopper($value) { // fecha de mm/dd/aaaa a 2006-07/26 
 if ( ! empty($value) ) return substr($value,5,2) ."-". substr($value,8,2) ."-". substr($value,0,4);
}

function hoy() { 
 return date("m/d/Y");
};

function numero($value,$dec=0) {
 if ( ! empty($value) ) { return number_format($value, $dec, '.', ','); } else {return 0;};
}

function check($name,$est){
?>
<input type="checkbox" name="<?php echo $name ?>" value="1" <?php if ($est == "1") echo "checked" ?>
<?php
}

function dia_sem($value) { // fecha aaaa/mm/dd 
 if ( ! empty($value) ) {
 return tx_dia( date( "w" , mktime(0,0,0,substr($value,5,2),substr($value,8,2),substr($value,0,4)) ) );
 };
};

function check_img($est){
  switch ($est) {
	case "":
	    echo '<img src="../img_sis/op_off.gif" style="width:15px; height:15px"/>';
		break;
	case "1": 
		echo  '<img src="../img_sis/op_on.gif" style="width:15px; height:15px">'; 
}

function value($colName, $type, $method = '', $reference = 0) {
	global $$colName;
	global $$reference;
	if ($reference != ""){ $colName = $reference; }
	
	switch ($method) {
		case '':
			// por los check
			if ( isset($_REQUEST["$colName"]) ) {$val = $_REQUEST["$colName"]; } else { $val = "";}
			$value = $val;
			break;    
		case "post":
			if ( isset($_POST["$colName"]) ) {$val = $_POST["$colName"]; } else { $val = "";}
			$value = $val;
			break;    
		case "get":
			if ( isset($_GET["$colName"]) ) {$val = $_GET["$colName"]; } else { $val = "";}
			$value = $val;
			break;
		case "session":	
			$value = $_SESSION["$colName"];
			break;
		case "var":	
			$value = $$colName;
			break;
		case "value":	
			$value = $reference;
			break;
	}
	$value = (!get_magic_quotes_gpc()) ? addslashes($value) : $value;
	switch ($type) {
		case "text":
			$value = ($value != "") ? "'" . $value . "'" : "NULL";
			break;    
		case "long":
		case "int":
		  $value = ($value != "") ? intval(str_replace(",", ".", str_replace(".", "", $value))) : "0";
		  break;
		case "double":
		  $value = ($value != "") ? "'" . str_replace(array(".",","), ".", $value ) . "'" : "NULL";
		  break;
		case "date":
		  $value = ($value != "") ? "'" . fecha_sql($value) . "'" : "NULL";
		  break;
		case "datetime":
		  $value = ($value != "") ? "'" . fechahora_sql($value) . "'" : "NULL";
		  break;
		case "now":
		  $value = 'now()';
		  break;
	}
	return $value;
}	
	
class insert {
    var $table;
	var $columns;
	var $sql; 

	function table($table){
	 $this->table = $table;
	}	
	function addColumn($colName, $type, $method = '', $reference = 0, $default = '') {
     $this->columns[] = array ( "colName" => $colName, "type" => $type, "method" => $method, "reference" => $reference);
	}
	function sql(){
	$sql = "INSERT INTO ". $this->table ." (";
	for ($i = 0; $i < sizeof($this->columns); $i = $i + 1) {
	  $sql = $sql . $this->columns[$i]['colName'].",";
	};
	$sql = substr($sql, 0, -1).") VALUES (";
	reset($this->columns);
	
	for ($i = 0; $i < sizeof($this->columns); $i = $i + 1) {
	  $sql = $sql . value($this->columns[$i]['colName'],$this->columns[$i]['type'],$this->columns[$i]['method'],$this->columns[$i]['reference']).",";
	};
	
	$sql = substr($sql, 0, -1).")";
	return $sql;
	}
};// class


class update {
    var $table;
	var $columns;
	var $field_id;
	var $id;
	var $sql; 

	function table($table){
	 $this->table = $table;
	}
	function addColumn($colName, $type, $method = 0, $reference = 0, $default = '') {
     $this->columns[] = array ( "colName" => $colName, "type" => $type, "method" => $method, "reference" => $reference);
	}
	function field_id($field_id){
	 $this->field_id = $field_id;
	}
	function id($id){
	 $this->id = $id;
	}
	function sql(){
	$sql = "UPDATE ". $this->table ." SET ";
	for ($i = 0; $i < sizeof($this->columns); $i = $i + 1) {
	  $sql = $sql . $this->columns[$i]['colName']."=".value($this->columns[$i]['colName'],$this->columns[$i]['type'],$this->columns[$i]['method'],$this->columns[$i]['reference']).",";
	};
	$sql = substr($sql, 0, -1)." WHERE $this->field_id = $this->id";
	return $sql;
	}
};// class


function select($field_value, $field_label, $field_selected, $sql, $control_name, $selecione=0, $extra="") {
	  global $lang;
      global $conn;
      $rs = $conn->query($sql);
	  $ret="<select name=\"$control_name\" $extra >";
	  if ($selecione == 1) {$ret.="<option value=''>".$lang['seleccione']."</option>";};
	  if ($selecione == 2) {$ret.="<option value='0'>".$lang['seleccione']."</option>";};
      while ($row_rs = $rs->fetch_assoc()) {;
        if ( $row_rs[$field_value] == $field_selected ) {;
         $ret.='<option value="'.htmlspecialchars($row_rs[$field_value]).'" selected>'.htmlspecialchars($row_rs[$field_label]).'</option>';
        } else {;
          $ret.='<option value="'.htmlspecialchars($row_rs[$field_value]).'">'.htmlspecialchars($row_rs[$field_label]).'</option>';
        };
      };
     $rs->close();
     $ret.="</select>";
	 print $ret;
};

function select_array($array, $select, $control_name, $selecione = 0) {
	global $lang;
	  $ret="<select class='text-peq' name=".$control_name.">";
	  //if ($selecione == 1) {$ret.="<option value=''>".$lang['seleccione']."</option>";};
	  if ($selecione == 1) {$ret.="<option value=''>Seleccione</option>";};
	  foreach ($array as $value => $field) {
        if ( $value == $select ) {;
         $ret.='<option value="'.htmlspecialchars($value).'" selected>'.htmlspecialchars($field).'</option>';
        } else {;
         $ret.='<option value="'.htmlspecialchars($value).'">'.htmlspecialchars($field).'</option>';
        };
	  };
	  $ret.="</select>";
	 print $ret;
};

function valor($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") {
  $theValue = (!get_magic_quotes_gpc()) ? addslashes($theValue) : $theValue;

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "0";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}

 function ftq($campo,$text){
       $output = array();
       $output2 = array();
       $arr = explode('"',$text);
       for ($i=0;$i<count($arr);$i++){
           if ($i%2==0){
            $output=array_merge($output,explode(" ",$arr[$i]));
           } else $output[] = $arr[$i];
       }
        foreach($output as $word) if (trim($word)!="") $output2[]=$word;
	     $ret = "";
		foreach ($output2 as $valor) {
		 $ret .= "(".$campo." LIKE '%".$valor."%') OR";
		};
		$ret = substr($ret,0,strlen($ret)-2);
		return $ret;
// if ($tema != "") $wsql .= " ( ".ftq('noticias_temas.tema',$tema)." ) AND";
};

function check_list($field_value, $field_label, $field_array, $sql, $control_name) {
	  global $conn;
      $rs = $conn->query($sql);
	  $ret="";
 	  $xarray[] = ""; 
	  if ($field_array == "") $field_array = $xarray;
      while ($row_rs = $rs->fetch_assoc()) {;
        if ( array_search($row_rs[$field_value],$field_array) ) {;
			$ret.="<div style='float:left; width:200px'><input name=\"$control_name"."[]\" type=\"checkbox\" value=\"".htmlspecialchars($row_rs[$field_value])."\" checked=\"checked\"/>".htmlspecialchars( $row_rs[$field_label] )."</div>";
        } else {;
			$ret.="<div style='float:left; width:200px'><input name=\"$control_name"."[]\" type=\"checkbox\" value=\"".htmlspecialchars($row_rs[$field_value])."\"/>".htmlspecialchars( $row_rs[$field_label] )."</div>";
        };
      };
     $rs->close();
	 print $ret;
};

// solo para reporte de anuncios prensa
function check_list_selected($field_value, $field_label, $field_array, $sql, $control_name) {
      global $conn;
      $rs = $conn->query($sql);
	  $ret="";
 	  $xarray[] = ""; 
	  if ($field_array == "") $field_array = $xarray;
      while ($row_rs = $rs->fetch_assoc()) {;
			$ret.="<div style='float:left; width:200px'><input name=\"$control_name"."[]\" type=\"checkbox\" value=\"".htmlspecialchars($row_rs[$field_value])."\" checked=\"checked\"/>".htmlspecialchars( utf8_encode($row_rs[$field_label]) )."</div>";
      };
     $rs->close();
	 print $ret;
};

function check_array($array, $field_array, $control_name) {
	  $ret="";
	  $xarray[] = ""; 
	  if ($field_array == "") $field_array = $xarray;
	  foreach ($array as $value) {
        if ( array_search($value,$field_array) ) {;
			$ret.="<input name=\"$control_name"."[]\" type=\"checkbox\" value=\"".htmlspecialchars($value)."\" checked=\"checked\"/>".htmlspecialchars($value)."<br>";
        } else {;
			$ret.="<input name=\"$control_name"."[]\" type=\"checkbox\" value=\"".htmlspecialchars($value)."\"/>".htmlspecialchars($value)."<br>";
        };
	  };
	 print $ret;
};

function radio_array($array, $selected, $control_name) {
	  $ret="";
	  foreach ($array as $key => $value) {
        if ( $key == $selected ) {;
			$ret.="<input type=\"radio\" name=\"$control_name\" value=\"$key\" checked=\"checked\"/>".htmlspecialchars($value);
        } else {;
			$ret.="<input type=\"radio\" name=\"$control_name\" value=\"$key\"/>".htmlspecialchars($value);
        };
	  };
	 print $ret;
};

function tx_dia($est){
  switch ($est) {
    	   case "0": return "Domingo";
	break; case "1": return "Lunes";
    break; case "2": return "Martes";
    break; case "3": return "Miercoles";
	break; case "4": return "Jueves";
	break; case "5": return "Viernes";
	break; case "6": return "Sabado";
  }
}

function tx_mes($est){
  switch ($est) {
    	   case "1": return "Enero";
    break; case "2": return "Febrero";
    break; case "3": return "Marzo";
    break; case "4": return "Abril";
    break; case "5": return "Mayo";
    break; case "6": return "Junio";
    break; case "7": return "Julio";
    break; case "8": return "Agosto";
    break; case "9": return "Septiembre";
    break; case "10": return "Octubre";
    break; case "11": return "Noviembre";
    break; case "12": return "Diciembre";
  }
}

function fe_dia_sem($value) { // fecha aaaa/mm/dd 
 if ( ! empty($value) ) {
 return tx_dia( date( "w" , mktime(0,0,0,substr($value,5,2),substr($value,8,2),substr($value,0,4)) ) ) . " " . substr($value,8,2) . " de " . tx_mes(substr($value,5,2));
 };
};

function idioma_c($est){
  global $lang;
?>
  <select name="idioma">
	<option value="es" <? if ($est == "es") echo "selected" ?>><?= $lang['es'] ?></option>
	<option value="en" <? if ($est == "en") echo "selected" ?>><?= $lang['en'] ?></option>
  </select>
<?php
}

function medio_c($est){
  global $lang;
?>
  <select name="medio">
	<option value="1" <? if ($est == "1") echo "selected" ?>><?= $lang['prensa'] ?></option>
	<option value="2" <? if ($est == "2") echo "selected" ?>><?= $lang['radio'] ?></option>
	<option value="3" <? if ($est == "3") echo "selected" ?>><?= $lang['tv'] ?></option>
  </select>
<?php
}

function medio_t($est){
  global $lang;
  switch ($est) {
    	   case "1": return $lang['prensa'];
    break; case "2": return $lang['radio'];
    break; case "3": return $lang['tv'];
  }
}


function titular_c($est){
  global $lang;
?>
  <select name="titular">
	<option value="1" <?php if ($est == "1") echo "selected" ?>><?= $lang['llamativo'] ?></option>
	<option value="2" <?php if ($est == "2") echo "selected" ?>><?= $lang['informativo'] ?></option>
  </select>
<?php
}

function titular_t($est){
  global $lang;
  switch ($est) {
    	   case "1": return $lang['llamativo'];
    break; case "2": return $lang['informativo'];
  }
}

function tono_t($est){
  switch ($est) {
    	   case "p": return 'Positiva';
    break; case "b": return 'Balanceada';
	break; case "n": return 'Negativa';
  }
}

function tono_img($est){
 if ($est != ''){
  switch ($est) {
    	   case "p": return '<img src="images/tono_pos.gif">';
    break; case "b": return '<img src="images/tono_bal.gif">';
	break; case "n": return '<img src="images/tono_neg.gif">';
  }
 }
}

function fpag($id){
  global $espacio_anu, $color_anu, $lang;

$idx = $id - 1;
?>
<tr id="pag<?= $id ?>" bgcolor="#FFFFFF">
 <td><div align="center"><input name="pagina<?= $idx ?>" type="text" style="text-align:center;" size="5" maxlength="20"></div></td>
 <td><?php select_array($color_anu, "", "color$idx")?></td>
 <td>
  <table border="0" cellspacing="1" cellpadding="0">
   <tr>
    <td>
    <input name="espacio_tipo<?= $idx ?>" type="radio" value="se" checked onClick="$('se<?= $idx ?>').show();$('co<?= $idx ?>').hide()">Selecionar
	<input name="espacio_tipo<?= $idx ?>" type="radio" value="co" onClick="$('co<?= $idx ?>').show();$('se<?= $idx ?>').hide()">Colocar Pul./Col
    </td><td>
	<div id="se<?= $idx ?>"><?php select_array($espacio_anu, "", "espacio$idx",1)?></div>
	<div id="co<?= $idx ?>" style="display:none"><input name="pulgadas<?= $idx ?>" type="text" value="" size="3" maxlength="20"><?= $lang['pulgadas_columnales'] ?></div>
	</td>
   </tr>
  </table>
	<td><input name="file<?= $idx ?>" type="file" /></td>
 </td>
</tr>
<?php
}

function fpag_edit($id,$pag,$color,$tipo,$espacio,$pul){
  global $espacio_anu, $color_anu, $lang;

$idx = $id - 1;
?>
<tr id="pag<?= $id ?>" bgcolor="#FFFFFF">
 <td><div align="center"><input name="pagina<?= $idx ?>" value="<?= $pag ?>" type="text" style="text-align:center;" size="5" maxlength="20"></div></td>
 <td><?php select_array($color_anu, $color, "color$idx")?></td>
 <td>
  <table border="0" cellspacing="1" cellpadding="0">
   <tr>
    <td>
    <input name="espacio_tipo<?= $idx ?>" type="radio" value="se" <?php if ($tipo == 'se') echo 'checked'; ?> onClick="$('se<?= $idx ?>').show();$('co<?= $idx ?>').hide()">Selecionar
	<input name="espacio_tipo<?= $idx ?>" type="radio" value="co" <?php if ($tipo == 'co') echo 'checked'; ?> onClick="$('co<?= $idx ?>').show();$('se<?= $idx ?>').hide()">Colocar Pul./Col
	</td><td>
	<div id="se<?= $idx ?>"><?php select_array($espacio_anu, $espacio, "espacio$idx",1)?></div>
	<div id="co<?= $idx ?>" style="display:none"><input name="pulgadas<?= $idx ?>" type="text" value="<?= $pul ?>" size="3" maxlength="20"><?= $lang['pulgadas_columnales'] ?></div>
    <script language="JavaScript" type="text/javascript">
	<?php if ($tipo == 'se'){ 
	echo "$('se".$idx."').show();$('co".$idx."').hide()"; 
	} else { 
	echo "$('co".$idx."').show();$('se".$idx."').hide()"; 
	} ?>
	</script>
	</td>
   </tr>
  </table>
	<td><input name="file<?= $idx ?>" type="file" /></td>
 </td>
</tr>
<?php
}

function foto_tipo_c($est,$selecione=0){
  global $lang;
?>
  <select name="tipo">
    <?php if ($selecione == 1) echo "<option value='' >".$lang['seleccione']."</option>" ?>
	<?php if ($selecione == 2) echo "<option value='0' >".$lang['seleccione']."</option>" ?>
	<option value="1" <?php if ($est == "1") echo "selected" ?>><?= $lang['foto'] ?></option>
	<option value="2" <?php if ($est == "2") echo "selected" ?>><?= $lang['ilustracion'] ?></option>
	<option value="5" <?php if ($est == "5") echo "selected" ?>><?= $lang['clipping'] ?></option>
  </select>
<?php
}

function foto_tipo_t($est){
  global $lang;
  switch ($est) {
    	   case "1": return $lang['foto'];
    break; case "2": return $lang['ilustracion'];
    break; case "5": return $lang['clipping'];
  }
}

function foto_color_c($est, $selecione=0){
  global $lang;
?>
  <select name="color">
    <?php if ($selecione == 1) echo "<option value='' >".$lang['seleccione']."</option>" ?>
	<?php if ($selecione == 2) echo "<option value='0' >".$lang['seleccione']."</option>" ?>
	<option value="1" <?php if ($est == "1") echo "selected" ?>><?= $lang['blanco_negro'] ?></option>
	<option value="2" <?php if ($est == "2") echo "selected" ?>><?= $lang['color'] ?></option>
  </select>
<?php
}

function foto_color_t($est){
  global $lang;
  switch ($est) {
    	   case "1": return $lang['blanco_negro'];
    break; case "2": return $lang['color'];
  }
}

function foto_tamano_c($est, $selecione=0){
  global $lang;
?>
  <select name="tamano">
	<?php if ($selecione == 1) echo "<option value='' >".$lang['seleccione']."</option>" ?>
	<?php if ($selecione == 2) echo "<option value='0' >".$lang['seleccione']."</option>" ?>
	<option value="1" <?php if ($est == "1") echo "selected" ?>><?= $lang['grande'] ?></option>
	<option value="2" <?php if ($est == "2") echo "selected" ?>><?= $lang['mediano'] ?></option>
	<option value="3" <?php if ($est == "3") echo "selected" ?>><?= $lang['pequeno'] ?></option>
  </select>
<?php
}

function foto_tamano_t($est){
  global $lang;
  switch ($est) {
    	   case "1": return $lang['grande'];
    break; case "2": return $lang['mediano'];
	break; case "3": return $lang['pequeno'];
  }
}


function estatus_c($est){
  global $lang;
?>
  <select name="estatus">
	<option value="1" <?php if ($est == "1") echo "selected" ?>><?= $lang['activo'] ?></option>
	<option value="0" <?php if ($est == "0") echo "selected" ?>><?= $lang['suspendido'] ?></option>
  </select>
<?php
}

function estatus_t($est){
  global $lang;
  switch ($est) {
    	   case "1": return $lang['activo'];
    break; case "0": return $lang['suspendido'];
  }
}

function tamano_unidad_t($est){
  global $lang;
  switch ($est) {
    	   case "pul": return $lang['pulgadas'];
    break; case "pie": return $lang['pies'];
  }
}

function tamano_unidad_c($est){
  global $lang;
?>
   <input name="tamano_unidad" type="radio" value="pul" <?php if ($est == "pul") echo "checked" ?>> <?= $lang['pulgadas'] ?>&sup2; 
   <input name="tamano_unidad" type="radio" value="pie" <?php if ($est == "pie") echo "checked" ?>> <?= $lang['pies'] ?>&sup2; 
<?php
}

function tipou_c($est){
  global $lang;
?>
  <select name="tipo">
	<option value="admin" <?php if ($est == "admin") echo "selected" ?>><?= $lang['administrador'] ?></option>
	<option value="data" <?php if ($est == "data") echo "selected" ?>><?= $lang['entrar_datos'] ?></option>
  </select>
<?php
}

function tipou_t($est){
  global $lang;
  switch ($est) {
    	   case "admin": return $lang['administrador'];
    break; case "data": return $lang['entrar_datos'];
  }
}

function campo_c($est){
  global $lang;
?>
  <select name="campo">
	<option value="crit" <?php if ($est == "admin") echo "selected" ?>><?= $lang['criterio_autoridad'] ?></option>
	<option value="inst" <?php if ($est == "inst") echo "selected" ?>><?= $lang['institucion'] ?></option>
  </select>
<?php
}

function campo_t($est){
  global $lang;
  switch ($est) {
    	   case "crit": return $lang['criterio_autoridad'];
    break; case "inst": return $lang['institucion'];
  }
}

function select_imagenes(){
$wsql = "";
if ($_SESSION['id_grupo'] != 0) { // Pertenece a un grupo
	$wsql .= "(imagenes.id_grupo = $_SESSION[id_grupo]) AND";
} elseif ($_SESSION['id_cliente'] != 0) { // Pertenece a un cliente
	$wsql .= "(imagenes.id_cliente = $_SESSION[id_cliente]) AND";
};
return $wsql;
}// 

$cant_color = 20;

$arr_color = array(
  1 => "0099FF",
  2 => "66CC66",
  3 => "CD6AC0",
  4 => "FF5904",
  5 => "996600", //Variant of brown
  6 => "CCCC00", //Chrome Yellow+Green
  7 => "999999", //Grey
  8 => "0099CC", //Blue Shade
  9 => "FF0000", //Bright Red
 10 => "006F00", //Dark Green
 11 => "0099FF", //Blue (Light)
 12 => "FF66CC", //Dark Pink
 13 => "669966", //Dirty green
 14 => "7C7CB4", //Violet shade of blue
 15 => "FF9933", //Orange
 16 => "9900FF", //Violet
 17 => "99FFCC", //Blue+Green Light
 18 => "CCCCFF", //Light violet
 19 => "669900", //Shade of green
 20 => "1941A5"); //Dark Blue


function radio_tarifa($id_medio, $fecha, $hora_ini, $tiempo = 30){ // fecha aaaa/mm/dd
global $conn;
// dia semana de 0=dom a 6=sab
$dia_sem = date( "w" , mktime(0,0,0,substr($fecha,5,2),substr($fecha,8,2),substr($fecha,0,4)) );
if ($dia_sem == 0) $dia_sem = 7;
$sql = "SELECT radio_tarifas.".$tiempo."s AS tarifa FROM radio_tarifas WHERE
  (radio_tarifas.id_medio = $id_medio) AND 
  ('$hora_ini' BETWEEN radio_tarifas.hora_ini AND radio_tarifas.hora_fin) AND 
  (radio_tarifas.d$dia_sem = 1)";
//echo $sql;
//die;
$rs = $conn->query($sql);
	if ($conn->error) {return 0;};
$row_rs = $rs->fetch_assoc();
$tarifa = $row_rs['tarifa'];
$rs->close();
if ($tarifa == '') $tarifa = 0;
return $tarifa;
}

function tv_tarifa($id_medio, $fecha, $hora_ini, $tiempo = 30){ // fecha aaaa/mm/dd
global $conn;
// dia semana de 0=dom a 6=sab
$dia_sem = date( "w" , mktime(0,0,0,substr($fecha,5,2),substr($fecha,8,2),substr($fecha,0,4)) );
if ($dia_sem == 0) $dia_sem = 7;
$sql = "SELECT tv_tarifas.".$tiempo."s AS tarifa FROM tv_tarifas WHERE
  (tv_tarifas.id_medio = $id_medio) AND 
  ('$hora_ini' BETWEEN tv_tarifas.hora_ini AND tv_tarifas.hora_fin) AND 
  (tv_tarifas.d$dia_sem = 1)";
//echo $sql;
//die;
$rs = $conn->query($sql);
  if ($conn->error) {return 0;};
$row_rs = $rs->fetch_assoc();
$tarifa = $row_rs['tarifa'];
$rs->close();
if ($tarifa == '') $tarifa = 0;
return $tarifa;
}


function id_tarifa_det($id_medio, $seccion, $pagina, $espacio, $fecha){
global $conn;
//mktime(hora,min,sec,mes,dia,año)
$dia_sem = date( "w" , mktime(0,0,0,substr($fecha,5,2),substr($fecha,8,2),substr($fecha,0,4)) );
if ($dia_sem == '0') { $dias = '3'; } else { $dias = '2'; }
$sql = "SELECT 
  `tarifas_det`.id_tarifa_det
FROM
  `tarifas_det`
  INNER JOIN `tarifas` ON (`tarifas_det`.id_tarifa = `tarifas`.id_tarifa)
WHERE
  (`tarifas`.id_medio = $id_medio) AND 
  (($pagina BETWEEN `tarifas_det`.pag_desde AND `tarifas_det`.pag_hasta) OR 
  (`tarifas_det`.seccion = '$seccion') OR 
  (`tarifas_det`.espacio = '$espacio') OR 
  ((`tarifas_det`.pag_desde = 0) AND 
  (`tarifas_det`.pag_hasta = 0) AND 
  (`tarifas_det`.seccion IS NULL) AND 
  (`tarifas_det`.espacio IS NULL))) AND 
  ((`tarifas_det`.dias = $dias) OR 
  (`tarifas_det`.dias = 1))
ORDER BY
  `tarifas_det`.pag_desde DESC,
  `tarifas_det`.seccion DESC,
  `tarifas_det`.espacio DESC";
$rs = $conn->query($sql);
if ($conn->error) {return 0;}; 
 // Aqui
 // $sql;
$row_rs = $rs->fetch_assoc();
$id_tarifa_det = $row_rs['id_tarifa_det'];
$rs->close();
return $id_tarifa_det;
}

function cal_tarifa($id_tarifa_det){
global $conn;
if ($id_tarifa_det == '') {$id_tarifa_det = 0;};
$rs = $conn->query("SELECT tarifa FROM tarifas_det WHERE id_tarifa_det = $id_tarifa_det");
$row_rs = $rs->fetch_assoc();
$tarifa = $row_rs['tarifa'];
$rs->close();
return $tarifa;
}

function cal_costo($id_tarifa_det, $pulgadas, $color){
global $conn;
$rs = $conn->query("SELECT
  tarifas_det.tarifa,
  tarifas_det.total,
  tarifas.un_color,
  tarifas.dos_colores,
  tarifas.full_color
FROM
  tarifas_det
  LEFT OUTER JOIN tarifas ON (tarifas_det.id_tarifa = tarifas.id_tarifa)
WHERE
  (tarifas_det.id_tarifa_det = $id_tarifa_det)");
  if ($conn->error) {return 0;};
$row_rs = $rs->fetch_assoc();
$tarifa = $row_rs['tarifa'];
$total = $row_rs['total'];
$un_color = $row_rs['un_color'];
$dos_colores = $row_rs['dos_colores'];
$full_color = $row_rs['full_color'];
$rs->close();
	if ($total == 1){
		$costo = $tarifa ;
	} else {
		$costo = $tarifa * $pulgadas;
	}

  switch ($color) {
	case "1": $costo = $costo + $un_color; break;
	case "2": $costo = $costo + $dos_colores; break;
	case "3": $costo = $costo + $full_color;
  }
return $costo;
}


function esp_pul($id_medio, $espacio){
$pulgadas = 0;
  if ($espacio <= 3){
	if ($id_medio == '3'){
		  switch ($espacio) {
		  	case "1": $pulgadas = 81; break; // Pag completa
			case "2": $pulgadas = 40.5; break; // 1/2 pag
			case "3": $pulgadas = 20.25; break; // 1/4 pag
			}
	} 
	else {
		  switch ($espacio) {
		  	case "1": $pulgadas = 78; break; // Pag completa
			case "2": $pulgadas = 39; break; // 1/2 pag
			case "3": $pulgadas = 19.5; break; // 1/4 pag
			}
	} // if medio
  }
  else { // if espacio
		  switch ($espacio) {
		  	case "4": $pulgadas = 6; break;
			case "5": $pulgadas = 12; break;
			case "6": $pulgadas = 18; break;
			case "7": $pulgadas = 24; break;
			case "8": $pulgadas = 30; break;
  		}
  } 
return $pulgadas;
}

function dias_anu_c($est){
?>
  <select name="dias">
	<option value="1" <?php if ($est == "1") echo "selected" ?>>Todos los dias</option>
	<option value="2" <?php if ($est == "2") echo "selected" ?>>Lunes a Sabado</option>
	<option value="3" <?php if ($est == "3") echo "selected" ?>>Domingos</option>
  </select>
<?php
}

function dias_anu_t($est){
  switch ($est) {
    	   case "1": return "Todos los dias";
	break; case "2": return "Lunes a Sabado";
    break; case "3": return "Domingos";
  }
}




$color_anu = array(
	'0' => 'Blanco y negro',	
	'1' => 'Un color',
	'2' => 'Dos Colores',
	'3' => 'Full color',
);

$espacio_anu = array(
	'1' => 'Página Completa',
	'2' => '1/2 Página',
	'3' => '1/4 Página',
	'4' => 'Cintillo 1"/6Col',
	'5' => 'Cintillo 2"/6Col',
	'6' => 'Cintillo 3"/6Col',
	'7' => 'Cintillo 4"/6Col',
	'8' => 'Cintillo 5"/6Col',
);

$medios_anu = array(
	'1' => 'ENDI',
	'2' => 'VOC',
	'3' => 'SJS',
	'4' => 'PH',
);

$direccion = array(
	'p' => 'Positiva',
	'b' => 'Balanceada',
	'n' => 'Negativa'
);

$edicion = array(
	'1' => 'Mañana',
	'2' => 'Medio Dia',
	'3' => 'Tarde',
	'4' => 'Noche',
);

$tv_seg = array(
	'10' => '10s',
	'15' => '15s',
	'20' => '20s',
	'30' => '30s',
	'45' => '45s',
	'60' => '60s',
	'90' => '90s',
);

function pulcol_t($tipo, $espacio, $pulgadas){
	global $espacio_anu;
	if ($tipo == 'se') {
		echo "$pulgadas (".$espacio_anu[$espacio].")"; 
	} 
	else {
		echo "$pulgadas"; 
	}
}

function pulcol_text($tipo, $espacio, $pulgadas){
global $espacio_anu;
	if ($tipo == 'se') {
		return "$pulgadas (".$espacio_anu[$espacio].")"; 
		} 
	else {
		return "$pulgadas"; 
		}
}


function detalle($div,$name,$file,$form,$id) {
	}

echo '<script type="text/javascript">
function '.$name.'List(){
new Ajax.Updater(\''.$div.'\', \''.$file.'?id_ma='.$id.'\');
}

function '.$name.'Add(){
new Ajax.Updater(\''.$div.'\', \''.$file.'?rsac=add&id_ma='.$id.'\');
}

function '.$name.'Added(){
var params = Form.serialize(\''.$form.'\');
new Ajax.Request(\''.$file.'?rsac=added\', { parameters: params, onComplete:'.$name.'List });
}

function '.$name.'Edit(id){
new Ajax.Updater(\''.$div.'\', \''.$file.'?id_ma='.$id.'\', { parameters: \'id=\'+id } );
}

function '.$name.'Edited(){
var params = Form.serialize(\''.$form.'\');
new Ajax.Request(\''.$file.'?rsac=edited\', { parameters: params, onComplete:'.$name.'List});
}

function '.$name.'Delete(id){
new Ajax.Request(\''.$file.'?rsac=deleted\', { parameters: \'id=\'+id , onComplete:'.$name.'List});
}
'.$name.'List();
</script> ';
} 
?>
