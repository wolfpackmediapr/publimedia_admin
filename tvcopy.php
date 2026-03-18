<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

$id = @$_REQUEST['id_tv'];

// copiar noticia
$rs = $conn->query("SELECT * FROM tv WHERE id_tv = ${id}");
$row_rs = $rs->fetch_assoc(); 
	$fecha = $row_rs['fecha'];
	$resumen = $row_rs['resumen'];
$rs->close();
$conn->query("INSERT INTO tv (fecha,resumen) VALUES ('${fecha}','${resumen}') ");
$lid = $conn->insert_id;

// copiar categorias
$rs = $conn->query("SELECT * FROM tv_categorias WHERE id_tv = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO tv_categorias (id_tv,id_categoria) VALUES (${lid},'".$row_rs['id_categoria']."')");
}; $rs->close();

// copiar Participantes de la Noticia
$rs = $conn->query("SELECT * FROM tv_autoridades WHERE id_tv = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO tv_autoridades (id_tv,nombre,cargo) VALUES (${lid},'".addslashes($row_rs['nombre'])."','".addslashes($row_rs['cargo'])."')");
}; $rs->close();

// copiar instituciones
$rs = $conn->query("SELECT * FROM tv_instituciones WHERE id_tv = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO tv_instituciones (id_tv,id_institucion,nombre) VALUES (${lid},'".$row_rs['id_institucion']."','".addslashes($row_rs['nombre'])."')");
}; $rs->close();

// copiar clientes
$rs = $conn->query("SELECT * FROM tv_clientes WHERE id_tv = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO tv_clientes (id_tv,id_cliente) VALUES (${lid},'".$row_rs['id_cliente']."')");
}; $rs->close();

$conn->close();

// ir a editar
header("Location: tvedit.php?id_tv=${lid} ");

?>
