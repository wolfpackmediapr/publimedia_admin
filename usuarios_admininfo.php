<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "usuarios_admin", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "usuarios_admin_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "usuarios_admin_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "usuarios_admin_MasterKey", true);
define("ewSessionTblMasterWhere", "usuarios_admin_MasterWhere", true);
define("ewSessionTblDetailWhere", "usuarios_admin_DetailWhere", true);
define("ewSessionTblAdvSrch", "usuarios_admin_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "usuarios_admin_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "usuarios_admin_psearchtype", true);
define("ewSessionTblSearchWhere", "usuarios_admin_SearchWhere", true);
define("ewSessionTblSort", "usuarios_admin_Sort", true);
define("ewSessionTblOrderBy", "usuarios_admin_OrderBy", true);
define("ewSessionTblKey", "usuarios_admin_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `usuarios_admin`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_usuario_admin` = @id_usuario_admin", true);
define("ewSqlUserIDFilter", "", true);
?>
