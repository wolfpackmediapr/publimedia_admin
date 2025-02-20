<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "tarifas_det", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "tarifas_det_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "tarifas_det_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "tarifas_det_MasterKey", true);
define("ewSessionTblMasterWhere", "tarifas_det_MasterWhere", true);
define("ewSessionTblDetailWhere", "tarifas_det_DetailWhere", true);
define("ewSessionTblAdvSrch", "tarifas_det_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "tarifas_det_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "tarifas_det_psearchtype", true);
define("ewSessionTblSearchWhere", "tarifas_det_SearchWhere", true);
define("ewSessionTblSort", "tarifas_det_Sort", true);
define("ewSessionTblOrderBy", "tarifas_det_OrderBy", true);
define("ewSessionTblKey", "tarifas_det_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `tarifas_det`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_tarifa_det` = @id_tarifa_det", true);
define("ewSqlMasterSelect", "SELECT * FROM `tarifas`", true);
define("ewSqlMasterWhere", "", true);
define("ewSqlMasterGroupBy", "", true);
define("ewSqlMasterHaving", "", true);
define("ewSqlMasterOrderBy", "", true);
define("ewSqlMasterFilter", "`id_tarifa` = @id_tarifa", true);
define("ewSqlDetailFilter", "`id_tarifa` = @id_tarifa", true);
define("ewSqlUserIDFilter", "", true);
?>
