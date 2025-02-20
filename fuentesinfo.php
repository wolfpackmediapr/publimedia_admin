<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "fuentes", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "fuentes_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "fuentes_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "fuentes_MasterKey", true);
define("ewSessionTblMasterWhere", "fuentes_MasterWhere", true);
define("ewSessionTblDetailWhere", "fuentes_DetailWhere", true);
define("ewSessionTblAdvSrch", "fuentes_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "fuentes_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "fuentes_psearchtype", true);
define("ewSessionTblSearchWhere", "fuentes_SearchWhere", true);
define("ewSessionTblSort", "fuentes_Sort", true);
define("ewSessionTblOrderBy", "fuentes_OrderBy", true);
define("ewSessionTblKey", "fuentes_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `fuentes`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_fuente` = @id_fuente", true);
define("ewSqlUserIDFilter", "", true);
?>
