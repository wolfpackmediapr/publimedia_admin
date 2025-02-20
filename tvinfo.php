<?php

// PHPMaker 4 configuration
// Table level constants
require_once "lib/common.php";
define("ewTblVar", "tv", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "tv_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "tv_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "tv_MasterKey", true);
define("ewSessionTblMasterWhere", "tv_MasterWhere", true);
define("ewSessionTblDetailWhere", "tv_DetailWhere", true);
define("ewSessionTblAdvSrch", "tv_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "tv_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "tv_psearchtype", true);
define("ewSessionTblSearchWhere", "tv_SearchWhere", true);
define("ewSessionTblSort", "tv_Sort", true);
define("ewSessionTblOrderBy", "tv_OrderBy", true);
define("ewSessionTblKey", "tv_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT tv.* FROM tv
LEFT OUTER JOIN tv_instituciones ON (tv.id_tv = tv_instituciones.id_tv)
LEFT OUTER JOIN tv_autoridades ON (tv.id_tv = tv_autoridades.id_tv)
LEFT OUTER JOIN tv_categorias ON (tv.id_tv = tv_categorias.id_tv)
", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "`fecha` DESC, `tiempo_desde` DESC",  true);
define("ewSqlOrderBySessions", "x_fecha,DESC, x_tiempo_desde,DESC", true);
define("ewSqlKeyWhere", "tv.id_tv = @id_tv", true);
define("ewSqlUserIDFilter", "", true);
define("ewSqlLimit", "LIMIT 500", true);
// 
//  
?>
