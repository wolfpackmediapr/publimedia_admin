<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "instituciones_cat", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "instituciones_cat_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "instituciones_cat_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "instituciones_cat_MasterKey", true);
define("ewSessionTblMasterWhere", "instituciones_cat_MasterWhere", true);
define("ewSessionTblDetailWhere", "instituciones_cat_DetailWhere", true);
define("ewSessionTblAdvSrch", "instituciones_cat_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "instituciones_cat_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "instituciones_cat_psearchtype", true);
define("ewSessionTblSearchWhere", "instituciones_cat_SearchWhere", true);
define("ewSessionTblSort", "instituciones_cat_Sort", true);
define("ewSessionTblOrderBy", "instituciones_cat_OrderBy", true);
define("ewSessionTblKey", "instituciones_cat_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `instituciones_cat`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_institucion_cat` = @id_institucion_cat", true);
define("ewSqlUserIDFilter", "", true);
?>
