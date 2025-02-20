<?php

// PHPMaker 4 configuration
// Table level constants
require_once "lib/common.php";
define("ewTblVar", "radio_anuncios", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "radio_anuncios_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "radio_anuncios_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "radio_anuncios_MasterKey", true);
define("ewSessionTblMasterWhere", "radio_anuncios_MasterWhere", true);
define("ewSessionTblDetailWhere", "radio_anuncios_DetailWhere", true);
define("ewSessionTblAdvSrch", "radio_anuncios_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "radio_anuncios_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "radio_anuncios_psearchtype", true);
define("ewSessionTblSearchWhere", "radio_anuncios_SearchWhere", true);
define("ewSessionTblSort", "radio_anuncios_Sort", true);
define("ewSessionTblOrderBy", "radio_anuncios_OrderBy", true);
define("ewSessionTblKey", "radio_anuncios_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `radio_anuncios`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_radio_anuncio` = @id_radio_anuncio", true);
define("ewSqlUserIDFilter", "", true);
define("ewSqlLimit", "LIMIT 500", true);
?>
