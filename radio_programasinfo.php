<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "radio_programas", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "radio_programas_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "radio_programas_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "radio_programas_MasterKey", true);
define("ewSessionTblMasterWhere", "radio_programas_MasterWhere", true);
define("ewSessionTblDetailWhere", "radio_programas_DetailWhere", true);
define("ewSessionTblAdvSrch", "radio_programas_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "radio_programas_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "radio_programas_psearchtype", true);
define("ewSessionTblSearchWhere", "radio_programas_SearchWhere", true);
define("ewSessionTblSort", "radio_programas_Sort", true);
define("ewSessionTblOrderBy", "radio_programas_OrderBy", true);
define("ewSessionTblKey", "radio_programas_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `radio_programas`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_radio_programa` = @id_radio_programa", true);
define("ewSqlUserIDFilter", "", true);
?>
