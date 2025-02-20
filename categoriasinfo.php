<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "categorias", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "categorias_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "categorias_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "categorias_MasterKey", true);
define("ewSessionTblMasterWhere", "categorias_MasterWhere", true);
define("ewSessionTblDetailWhere", "categorias_DetailWhere", true);
define("ewSessionTblAdvSrch", "categorias_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "categorias_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "categorias_psearchtype", true);
define("ewSessionTblSearchWhere", "categorias_SearchWhere", true);
define("ewSessionTblSort", "categorias_Sort", true);
define("ewSessionTblOrderBy", "categorias_OrderBy", true);
define("ewSessionTblKey", "categorias_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `categorias`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_categoria` = @id_categoria", true);
define("ewSqlUserIDFilter", "", true);
?>
