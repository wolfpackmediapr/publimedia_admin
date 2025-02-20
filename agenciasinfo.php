<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "agencias", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "agencias_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "agencias_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "agencias_MasterKey", true);
define("ewSessionTblMasterWhere", "agencias_MasterWhere", true);
define("ewSessionTblDetailWhere", "agencias_DetailWhere", true);
define("ewSessionTblAdvSrch", "agencias_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "agencias_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "agencias_psearchtype", true);
define("ewSessionTblSearchWhere", "agencias_SearchWhere", true);
define("ewSessionTblSort", "agencias_Sort", true);
define("ewSessionTblOrderBy", "agencias_OrderBy", true);
define("ewSessionTblKey", "agencias_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `agencias`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_agencia` = @id_agencia", true);
define("ewSqlUserIDFilter", "", true);
?>
