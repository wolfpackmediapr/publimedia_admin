<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "tarifas_radiotv", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "tarifas_radiotv_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "tarifas_radiotv_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "tarifas_radiotv_MasterKey", true);
define("ewSessionTblMasterWhere", "tarifas_radiotv_MasterWhere", true);
define("ewSessionTblDetailWhere", "tarifas_radiotv_DetailWhere", true);
define("ewSessionTblAdvSrch", "tarifas_radiotv_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "tarifas_radiotv_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "tarifas_radiotv_psearchtype", true);
define("ewSessionTblSearchWhere", "tarifas_radiotv_SearchWhere", true);
define("ewSessionTblSort", "tarifas_radiotv_Sort", true);
define("ewSessionTblOrderBy", "tarifas_radiotv_OrderBy", true);
define("ewSessionTblKey", "tarifas_radiotv_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `tarifas_radiotv`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_tarifa_radiotv` = @id_tarifa_radiotv", true);
define("ewSqlUserIDFilter", "", true);
?>
