<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "generos", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "generos_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "generos_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "generos_MasterKey", true);
define("ewSessionTblMasterWhere", "generos_MasterWhere", true);
define("ewSessionTblDetailWhere", "generos_DetailWhere", true);
define("ewSessionTblAdvSrch", "generos_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "generos_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "generos_psearchtype", true);
define("ewSessionTblSearchWhere", "generos_SearchWhere", true);
define("ewSessionTblSort", "generos_Sort", true);
define("ewSessionTblOrderBy", "generos_OrderBy", true);
define("ewSessionTblKey", "generos_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `generos`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "`genero` ASC", true);
define("ewSqlOrderBySessions", "x_genero,ASC", true);
define("ewSqlKeyWhere", "`id_genero` = @id_genero", true);
define("ewSqlUserIDFilter", "", true);
?>
