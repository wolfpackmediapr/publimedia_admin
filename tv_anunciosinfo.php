<?php

// PHPMaker 4 configuration
// Table level constants
require_once "lib/common.php";
define("ewTblVar", "tv_anuncios", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "tv_anuncios_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "tv_anuncios_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "tv_anuncios_MasterKey", true);
define("ewSessionTblMasterWhere", "tv_anuncios_MasterWhere", true);
define("ewSessionTblDetailWhere", "tv_anuncios_DetailWhere", true);
define("ewSessionTblAdvSrch", "tv_anuncios_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "tv_anuncios_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "tv_anuncios_psearchtype", true);
define("ewSessionTblSearchWhere", "tv_anuncios_SearchWhere", true);
define("ewSessionTblSort", "tv_anuncios_Sort", true);
define("ewSessionTblOrderBy", "tv_anuncios_OrderBy", true);
define("ewSessionTblKey", "tv_anuncios_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `tv_anuncios`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_tv_anuncio` = @id_tv_anuncio", true);
define("ewSqlUserIDFilter", "", true);
define("ewSqlLimit", "LIMIT 500", true);
?>
