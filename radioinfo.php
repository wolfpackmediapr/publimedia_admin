<?php

// PHPMaker 4 configuration
// Table level constants
require_once "lib/common.php";
define("ewTblVar", "radio", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "radio_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "radio_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "radio_MasterKey", true);
define("ewSessionTblMasterWhere", "radio_MasterWhere", true);
define("ewSessionTblDetailWhere", "radio_DetailWhere", true);
define("ewSessionTblAdvSrch", "radio_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "radio_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "radio_psearchtype", true);
define("ewSessionTblSearchWhere", "radio_SearchWhere", true);
define("ewSessionTblSort", "radio_Sort", true);
define("ewSessionTblOrderBy", "radio_OrderBy", true);
define("ewSessionTblKey", "radio_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT DISTINCT radio.* FROM radio
LEFT OUTER JOIN radio_instituciones ON (radio.id_radio = radio_instituciones.id_radio)
LEFT OUTER JOIN radio_autoridades ON (radio.id_radio = radio_autoridades.id_radio)
LEFT OUTER JOIN radio_categorias ON (radio.id_radio = radio_categorias.id_radio)
", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "`fecha` DESC, `tiempo_desde` DESC", true);
define("ewSqlOrderBySessions", "x_fecha,DESC, x_tiempo_desde,DESC", true);
define("ewSqlKeyWhere", "radio.id_radio = @id_radio", true);
define("ewSqlUserIDFilter", "", true);
define("ewSqlLimit", "LIMIT 500", true);
?>
