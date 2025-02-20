<?php

// PHPMaker 4 configuration
// Table level constants
require_once "lib/common.php";
define("ewTblVar", "noticias", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "noticias_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "noticias_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "noticias_MasterKey", true);
define("ewSessionTblMasterWhere", "noticias_MasterWhere", true);
define("ewSessionTblDetailWhere", "noticias_DetailWhere", true);
define("ewSessionTblAdvSrch", "noticias_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "noticias_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "noticias_psearchtype", true);
define("ewSessionTblSearchWhere", "noticias_SearchWhere", true);
define("ewSessionTblSort", "noticias_Sort", true);
define("ewSessionTblOrderBy", "noticias_OrderBy", true);
define("ewSessionTblKey", "noticias_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT DISTINCT noticias.* FROM noticias
LEFT OUTER JOIN noticias_instituciones ON (noticias.id_noticia = noticias_instituciones.id_noticia)
LEFT OUTER JOIN noticias_autoridades ON (noticias.id_noticia = noticias_autoridades.id_noticia)
LEFT OUTER JOIN noticias_categorias ON (noticias.id_noticia = noticias_categorias.id_noticia)
", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "`fecha` DESC", true);
define("ewSqlOrderBySessions", "x_fecha,DESC", true);
define("ewSqlKeyWhere", "noticias.id_noticia = @id_noticia", true);
define("ewSqlUserIDFilter", "", true);
define("ewSqlLimit", "LIMIT 500", true);

?>
