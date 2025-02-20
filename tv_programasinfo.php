<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "tv_programas", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "tv_programas_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "tv_programas_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "tv_programas_MasterKey", true);
define("ewSessionTblMasterWhere", "tv_programas_MasterWhere", true);
define("ewSessionTblDetailWhere", "tv_programas_DetailWhere", true);
define("ewSessionTblAdvSrch", "tv_programas_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "tv_programas_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "tv_programas_psearchtype", true);
define("ewSessionTblSearchWhere", "tv_programas_SearchWhere", true);
define("ewSessionTblSort", "tv_programas_Sort", true);
define("ewSessionTblOrderBy", "tv_programas_OrderBy", true);
define("ewSessionTblKey", "tv_programas_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `tv_programas`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_tv_programa` = @id_tv_programa", true);
define("ewSqlUserIDFilter", "", true);
?>
