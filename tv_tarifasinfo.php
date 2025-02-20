<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "tv_tarifas", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "tv_tarifas_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "tv_tarifas_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "tv_tarifas_MasterKey", true);
define("ewSessionTblMasterWhere", "tv_tarifas_MasterWhere", true);
define("ewSessionTblDetailWhere", "tv_tarifas_DetailWhere", true);
define("ewSessionTblAdvSrch", "tv_tarifas_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "tv_tarifas_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "tv_tarifas_psearchtype", true);
define("ewSessionTblSearchWhere", "tv_tarifas_SearchWhere", true);
define("ewSessionTblSort", "tv_tarifas_Sort", true);
define("ewSessionTblOrderBy", "tv_tarifas_OrderBy", true);
define("ewSessionTblKey", "tv_tarifas_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `tv_tarifas`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_tv_tarifa` = @id_tv_tarifa", true);
define("ewSqlUserIDFilter", "", true);
?>
