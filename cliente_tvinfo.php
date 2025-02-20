<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "tv", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "cliente_tv_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "cliente_tv_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "cliente_tv_MasterKey", true);
define("ewSessionTblMasterWhere", "cliente_tv_MasterWhere", true);
define("ewSessionTblDetailWhere", "cliente_tv_DetailWhere", true);
define("ewSessionTblAdvSrch", "cliente_tv_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "cliente_tv_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "cliente_tv_psearchtype", true);
define("ewSessionTblSearchWhere", "cliente_tv_SearchWhere", true);
define("ewSessionTblSort", "cliente_tv_Sort", true);
define("ewSessionTblOrderBy", "cliente_tv_OrderBy", true);
define("ewSessionTblKey", "cliente_tv_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT `tv`.`id_tv`, `tv`.`id_medio`, `tv`.`fecha`, `tv`.`programa`, `tv`.`resumen`, `tv_clientes`.`id_cliente` FROM `tv` inner join `tv_clientes` on `tv`.`id_tv` = `tv_clientes`.`id_tv` ", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_tv` = @id_tv", true);
define("ewSqlUserIDFilter", "", true);
?>
