<?php

// PHPMaker 4 configuration
// Table level constants
require_once "lib/common.php";
require_once "lib/image_toolbox.php";

define("ewTblVar", "anuncios", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "anuncios_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "anuncios_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "anuncios_MasterKey", true);
define("ewSessionTblMasterWhere", "anuncios_MasterWhere", true);
define("ewSessionTblDetailWhere", "anuncios_DetailWhere", true);
define("ewSessionTblAdvSrch", "anuncios_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "anuncios_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "anuncios_psearchtype", true);
define("ewSessionTblSearchWhere", "anuncios_SearchWhere", true);
define("ewSessionTblSort", "anuncios_Sort", true);
define("ewSessionTblOrderBy", "anuncios_OrderBy", true);
define("ewSessionTblKey", "anuncios_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `anuncios`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "`fecha` DESC", true);
define("ewSqlOrderBySessions", "x_fecha,DESC", true);
define("ewSqlKeyWhere", "`id_anuncio` = @id_anuncio", true);
define("ewSqlUserIDFilter", "", true);
define("ewSqlLimit", "LIMIT 500", true);
?>
