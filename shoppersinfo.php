<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "shoppers", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "shoppers_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "shoppers_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "shoppers_MasterKey", true);
define("ewSessionTblMasterWhere", "shoppers_MasterWhere", true);
define("ewSessionTblDetailWhere", "shoppers_DetailWhere", true);
define("ewSessionTblAdvSrch", "shoppers_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "shoppers_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "shoppers_psearchtype", true);
define("ewSessionTblSearchWhere", "shoppers_SearchWhere", true);
define("ewSessionTblSort", "shoppers_Sort", true);
define("ewSessionTblOrderBy", "shoppers_OrderBy", true);
define("ewSessionTblKey", "shoppers_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `shoppers`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_shopper` = @id_shopper", true);
define("ewSqlUserIDFilter", "", true);
?>
