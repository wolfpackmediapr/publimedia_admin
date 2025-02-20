<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "radio", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "cliente_radio_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "cliente_radio_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "cliente_radio_MasterKey", true);
define("ewSessionTblMasterWhere", "cliente_radio_MasterWhere", true);
define("ewSessionTblDetailWhere", "cliente_radio_DetailWhere", true);
define("ewSessionTblAdvSrch", "cliente_radio_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "cliente_radio_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "cliente_radio_psearchtype", true);
define("ewSessionTblSearchWhere", "cliente_radio_SearchWhere", true);
define("ewSessionTblSort", "cliente_radio_Sort", true);
define("ewSessionTblOrderBy", "cliente_radio_OrderBy", true);
define("ewSessionTblKey", "cliente_radio_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT `radio`.`id_radio`, `radio`.`id_medio`, `radio`.`fecha`, `radio`.`programa`, `radio`.`resumen`, `radio_clientes`.`id_cliente` FROM `radio` inner join `radio_clientes` on `radio`.`id_radio` = `radio_clientes`.`id_radio` ", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_radio` = @id_radio", true);
define("ewSqlUserIDFilter", "", true);
?>
