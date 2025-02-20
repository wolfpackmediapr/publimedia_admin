<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "noticias", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "cliente_presa_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "cliente_presa_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "cliente_presa_MasterKey", true);
define("ewSessionTblMasterWhere", "cliente_presa_MasterWhere", true);
define("ewSessionTblDetailWhere", "cliente_presa_DetailWhere", true);
define("ewSessionTblAdvSrch", "cliente_presa_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "cliente_presa_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "cliente_presa_psearchtype", true);
define("ewSessionTblSearchWhere", "cliente_presa_SearchWhere", true);
define("ewSessionTblSort", "cliente_presa_Sort", true);
define("ewSessionTblOrderBy", "cliente_presa_OrderBy", true);
define("ewSessionTblKey", "cliente_presa_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT `noticias`.`id_noticia`, `noticias`.`id_medio`, `noticias`.`fecha`, `noticias`.`titulo`, `noticias`.`resumen`, `noticias_clientes`.`id_cliente` FROM `noticias` inner join `noticias_clientes` on `noticias`.`id_noticia` = `noticias_clientes`.`id_noticia` ", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_noticia` = @id_noticia", true);
define("ewSqlUserIDFilter", "", true);
?>
