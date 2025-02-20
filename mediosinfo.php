<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "medios", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "medios_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "medios_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "medios_MasterKey", true);
define("ewSessionTblMasterWhere", "medios_MasterWhere", true);
define("ewSessionTblDetailWhere", "medios_DetailWhere", true);
define("ewSessionTblAdvSrch", "medios_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "medios_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "medios_psearchtype", true);
define("ewSessionTblSearchWhere", "medios_SearchWhere", true);
define("ewSessionTblSort", "medios_Sort", true);
define("ewSessionTblOrderBy", "medios_OrderBy", true);
define("ewSessionTblKey", "medios_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `medios`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "`medio` ASC,`nombre` ASC", true);
define("ewSqlOrderBySessions", "x_medio,ASC,x_nombre,ASC", true);
define("ewSqlKeyWhere", "`id_medio` = @id_medio", true);
define("ewSqlUserIDFilter", "", true);
?>
