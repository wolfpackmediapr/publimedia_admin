<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "radio_tarifas", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "radio_tarifas_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "radio_tarifas_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "radio_tarifas_MasterKey", true);
define("ewSessionTblMasterWhere", "radio_tarifas_MasterWhere", true);
define("ewSessionTblDetailWhere", "radio_tarifas_DetailWhere", true);
define("ewSessionTblAdvSrch", "radio_tarifas_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "radio_tarifas_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "radio_tarifas_psearchtype", true);
define("ewSessionTblSearchWhere", "radio_tarifas_SearchWhere", true);
define("ewSessionTblSort", "radio_tarifas_Sort", true);
define("ewSessionTblOrderBy", "radio_tarifas_OrderBy", true);
define("ewSessionTblKey", "radio_tarifas_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `radio_tarifas`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_radio_tarifa` = @id_radio_tarifa", true);
define("ewSqlUserIDFilter", "", true);
?>
