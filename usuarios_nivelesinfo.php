<?php

// PHPMaker 4 configuration
// Table level constants

define("ewTblVar", "usuarios_niveles", true);
define("ewTblRecPerPage", "RecPerPage", true);
define("ewSessionTblRecPerPage", "usuarios_niveles_RecPerPage", true);
define("ewTblStartRec", "start", true);
define("ewSessionTblStartRec", "usuarios_niveles_start", true);
define("ewTblShowMaster", "showmaster", true);
define("ewSessionTblMasterKey", "usuarios_niveles_MasterKey", true);
define("ewSessionTblMasterWhere", "usuarios_niveles_MasterWhere", true);
define("ewSessionTblDetailWhere", "usuarios_niveles_DetailWhere", true);
define("ewSessionTblAdvSrch", "usuarios_niveles_AdvSrch", true);
define("ewTblBasicSrch", "psearch", true);
define("ewSessionTblBasicSrch", "usuarios_niveles_psearch", true);
define("ewTblBasicSrchType", "psearchtype", true);
define("ewSessionTblBasicSrchType", "usuarios_niveles_psearchtype", true);
define("ewSessionTblSearchWhere", "usuarios_niveles_SearchWhere", true);
define("ewSessionTblSort", "usuarios_niveles_Sort", true);
define("ewSessionTblOrderBy", "usuarios_niveles_OrderBy", true);
define("ewSessionTblKey", "usuarios_niveles_Key", true);

// Table level SQL
define("ewSqlSelect", "SELECT * FROM `usuarios_niveles`", true);
define("ewSqlWhere", "", true);
define("ewSqlGroupBy", "", true);
define("ewSqlHaving", "", true);
define("ewSqlOrderBy", "", true);
define("ewSqlOrderBySessions", "", true);
define("ewSqlKeyWhere", "`id_usuario_nivel` = @id_usuario_nivel", true);
define("ewSqlUserIDFilter", "", true);
?>
