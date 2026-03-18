<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

$id = @$_REQUEST['id_radio'];

// copiar noticia
$rs = $conn->query("SELECT * FROM radio WHERE id_radio = ${id}");
$row_rs = $rs->fetch_assoc(); 
	$fecha = $row_rs['fecha'];
	$resumen = $row_rs['resumen'];
$rs->close();
$conn->query("INSERT INTO radio (fecha,resumen) VALUES ('${fecha}','${resumen}') ");
$lid = $conn->insert_id;

// copiar categorias
$rs = $conn->query("SELECT * FROM radio_categorias WHERE id_radio = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO radio_categorias (id_radio,id_categoria) VALUES (${lid},'".$row_rs['id_categoria']."')");
}; $rs->close();

// copiar Participantes de la Noticia
$rs = $conn->query("SELECT * FROM radio_autoridades WHERE id_radio = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO radio_autoridades (id_radio,nombre,cargo) VALUES (${lid},'".addslashes($row_rs['nombre'])."','".addslashes($row_rs['cargo'])."')");
}; $rs->close();

// copiar instituciones
$rs = $conn->query("SELECT * FROM radio_instituciones WHERE id_radio = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO radio_instituciones (id_radio,id_institucion,nombre) VALUES (${lid},'".$row_rs['id_institucion']."','".addslashes($row_rs['nombre'])."')");
}; $rs->close();

// copiar clientes
$rs = $conn->query("SELECT * FROM radio_clientes WHERE id_radio = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO radio_clientes (id_radio,id_cliente) VALUES (${lid},'".$row_rs['id_cliente']."')");
}; $rs->close();

$conn->close();

// ir a editar
header("Location: radioedit.php?id_radio=${lid} ");



?>
