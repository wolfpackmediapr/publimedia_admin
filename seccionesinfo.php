<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "secciones", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "secciones_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "secciones_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "secciones_MasterKey", true);
define("ewSessionTblMasterWhere", "secciones_MasterWhere", true);
define("ewSessionTblDetailWhere", "secciones_DetailWhere", true);
define("ewSessionTblAdvSrch", "secciones_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "secciones_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "secciones_psearchtype", true);
define("ewSessionTblSearchWhere", "secciones_SearchWhere", true);
define("ewSessionTblSort", "secciones_Sort", true);
define("ewSessionTblOrderBy", "secciones_OrderBy", true);
define("ewSessionTblKey", "secciones_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `secciones`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_seccion` = @id_seccion", true);
define("ewSqlUserIDFilter", "", true);
?>
