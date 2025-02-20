<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "clientes", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "clientes_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "clientes_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "clientes_MasterKey", true);
define("ewSessionTblMasterWhere", "clientes_MasterWhere", true);
define("ewSessionTblDetailWhere", "clientes_DetailWhere", true);
define("ewSessionTblAdvSrch", "clientes_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "clientes_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "clientes_psearchtype", true);
define("ewSessionTblSearchWhere", "clientes_SearchWhere", true);
define("ewSessionTblSort", "clientes_Sort", true);
define("ewSessionTblOrderBy", "clientes_OrderBy", true);
define("ewSessionTblKey", "clientes_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `clientes`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_cliente` = @id_cliente", true);
define("ewSqlUserIDFilter", "", true);
?>
