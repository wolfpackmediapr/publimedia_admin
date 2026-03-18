<?php 
require_once 'db.config.php';
$conn = new mysqli(HOST,USER,PASS,DB);

$id = @$_REQUEST['id_noticia'];

// copiar noticia
$rs = $conn->query("SELECT * FROM noticias WHERE id_noticia = ${id}");
$row_rs = $rs->fetch_assoc(); 
	$fecha = $row_rs['fecha'];
	$titulo = $row_rs['titulo'];
	$resumen = $row_rs['resumen'];
$rs->close();
$conn->query("INSERT INTO noticias(fecha,titulo,resumen) VALUES ('${fecha}','${titulo}','${resumen}') ");
$lid = $conn->insert_id;

// copiar categorias
$rs = $conn->query("SELECT * FROM noticias_categorias WHERE id_noticia = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO noticias_categorias (id_noticia,id_categoria) VALUES (${lid},'".$row_rs['id_categoria']."')");
}; $rs->close();

// copiar Participantes de la Noticia
$rs = $conn->query("SELECT * FROM noticias_autoridades WHERE id_noticia = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO noticias_autoridades (id_noticia,nombre,cargo) VALUES (${lid},'".addslashes($row_rs['nombre'])."','".addslashes($row_rs['cargo'])."')");
}; $rs->close();

// copiar instituciones
$rs = $conn->query("SELECT * FROM noticias_instituciones WHERE id_noticia = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO noticias_instituciones (id_noticia,id_institucion,nombre) VALUES (${lid},'".$row_rs['id_institucion']."','".addslashes($row_rs['nombre'])."')");
}; $rs->close();

// copiar clientes
$rs = $conn->query("SELECT * FROM noticias_clientes WHERE id_noticia = ${id}");
while ($row_rs = $rs->fetch_assoc()) {;
	$conn->query("INSERT INTO noticias_clientes (id_noticia,id_cliente) VALUES (${lid},'".$row_rs['id_cliente']."')");
}; $rs->close();

$conn->close();

// ir a editar
header("Location: noticiasedit.php?id_noticia=${lid} ");



?>
