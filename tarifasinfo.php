<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "tarifas", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "tarifas_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "tarifas_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "tarifas_MasterKey", true);
define("ewSessionTblMasterWhere", "tarifas_MasterWhere", true);
define("ewSessionTblDetailWhere", "tarifas_DetailWhere", true);
define("ewSessionTblAdvSrch", "tarifas_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "tarifas_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "tarifas_psearchtype", true);
define("ewSessionTblSearchWhere", "tarifas_SearchWhere", true);
define("ewSessionTblSort", "tarifas_Sort", true);
define("ewSessionTblOrderBy", "tarifas_OrderBy", true);
define("ewSessionTblKey", "tarifas_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `tarifas`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_tarifa` = @id_tarifa", true);
define("ewSqlUserIDFilter", "", true);
?>
